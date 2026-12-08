# ipdwatts.com

Static site for I.P.D. Watts, hosted on 20i. Everything the server serves lives in `public_html/`.

## Making a change

1. Edit files in `public_html/` (on a branch, through a pull request).
2. Merge to `main`.
3. The **Deploy to 20i** action uploads only the changed files. Check the Actions tab for a green tick.

## Server-only files (never in this repo)

- `public_html/config.php`: form email settings.
- `public_html/submissions/`: saved contact and subscribe messages (personal data).

The deploy is set up to never upload or delete these.

## Turning on automatic deploys (one time)

1. In My20i: Manage Hosting > ipdwatts.com > FTP Details. Note the FTP server name, username and password (or create a new FTP user just for GitHub).
2. In GitHub: Settings > Secrets and variables > Actions > **Secrets**, add:
   - `SFTP_HOST`: the FTP server name from 20i FTP Details (for example `ftp.ipdwatts.com`)
   - `SFTP_USER`: the FTP username
   - `SFTP_PASSWORD`: the FTP password

   These must be **repository** secrets, not environment secrets. The upload uses FTP over TLS (port 21). 20i's SSH/SFTP login only accepts SSH keys, so use the FTP details here.
3. Same page > **Variables**, add:
   - `FTP_SERVER_DIR` = the folder the FTP user lands in plus `public_html/`. Usually `/public_html/`. If the FTP user lands inside public_html already, use `./`.
   - `DEPLOY_ENABLED` = `true`
4. Actions tab > Deploy to 20i > **Run workflow** to do the first upload, then check the live site.

The first run uploads every file once (same content as live), and later runs upload only what changed.
