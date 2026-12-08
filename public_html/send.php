<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact/', true, 303);
    exit;
}

$config = require __DIR__ . '/config.php';
$site = (string) ($config['site_name'] ?? 'I.P.D. Watts');

function field(string $key, int $max = 2000): string
{
    $raw = isset($_POST[$key]) ? (string) $_POST[$key] : '';
    $raw = trim($raw);
    $raw = str_replace(array("\r", "\n", "\0"), '', $raw);
    if (strlen($raw) > $max) {
        $raw = substr($raw, 0, $max);
    }
    return $raw;
}

function fail(string $page, string $code)
{
    $page = $page === '/subscribe/' ? '/subscribe/' : '/contact/';
    header('Location: ' . $page . '?form=' . rawurlencode($code), true, 303);
    exit;
}

function valid_inbox($value): string
{
    $email = filter_var(trim((string) $value), FILTER_VALIDATE_EMAIL);
    return $email === false ? '' : $email;
}

$form = field('form', 32);
$honeypot = field('website', 200);
$return = $form === 'subscribe' ? '/subscribe/' : '/contact/';

if ($honeypot !== '') {
    header('Location: /thanks/?type=' . rawurlencode($form), true, 303);
    exit;
}

$email = filter_var(field('email', 320), FILTER_VALIDATE_EMAIL);
if ($email === false) {
    fail($return, 'invalid');
}

if ($form === 'subscribe') {
    $firstName = field('name', 80);
    $surname = field('surname', 80);
    if ($firstName === '' || $surname === '') {
        fail($return, 'invalid');
    }
    $to = valid_inbox($config['subscribe_email'] ?? ($config['to_email'] ?? ''));
    $subject = 'New reader signup';
    $body = "New mailing-list signup on {$site}\n\nName: {$firstName}\nSurname: {$surname}\nEmail: {$email}\n";
    $record = array(
        'type' => 'subscribe',
        'name' => $firstName,
        'surname' => $surname,
        'email' => $email,
    );
} elseif ($form === 'contact') {
    $to = valid_inbox($config['contact_email'] ?? ($config['to_email'] ?? ''));
    $subjectLine = field('subject', 200);
    $message = field('message', 8000);
    if ($subjectLine === '' || $message === '') {
        fail($return, 'invalid');
    }
    $subject = 'Website contact: ' . $subjectLine;
    $body = "New contact message on {$site}\n\nFrom: {$email}\nSubject: {$subjectLine}\n\n{$message}\n";
    $record = array(
        'type' => 'contact',
        'email' => $email,
        'subject' => $subjectLine,
        'message' => $message,
    );
} else {
    fail('/contact/', 'invalid');
}

if ($to === '') {
    fail($return, 'error');
}

// SiteGround will drop mail unless From is an existing mailbox on this domain.
$from = $to;
$configFrom = valid_inbox($config['from_email'] ?? '');
if ($configFrom !== '') {
    $from = $configFrom;
}

$record['received_at'] = gmdate('c');
$record['ip'] = $_SERVER['REMOTE_ADDR'] ?? '';

$headers = implode("\r\n", array(
    'From: "I.P.D. Watts" <' . $from . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: IPDWatts-Site',
));

$sent = mail($to, $subject, $body, $headers, '-f' . $from);
if ($sent !== true) {
    fail($return, 'error');
}

$dir = __DIR__ . '/submissions';
if (!is_dir($dir)) {
    @mkdir($dir, 0750, true);
}
if (is_dir($dir) && is_writable($dir)) {
    $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    @file_put_contents($dir . '/messages.jsonl', $line, FILE_APPEND | LOCK_EX);
}

header('Location: /thanks/?type=' . rawurlencode($form), true, 303);
exit;
