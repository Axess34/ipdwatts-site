(function () {
  const toggle = document.querySelector(".nav-toggle");
  const links = document.querySelector(".nav-links");
  if (toggle && links) {
    toggle.addEventListener("click", function () {
      const open = links.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  const path = (location.pathname.replace(/\/+$/, "") || "/").toLowerCase();
  document.querySelectorAll(".nav-links a").forEach(function (a) {
    const href = (a.getAttribute("href") || "").toLowerCase().replace(/\/+$/, "") || "/";
    const hrefPath = href.replace(/^https?:\/\/[^/]+/, "");
    if (hrefPath === path) a.classList.add("is-current");
    if (path.indexOf("/books") === 0 && hrefPath === "/books") {
      a.classList.add("is-current");
    }
  });

  const formFlag = new URLSearchParams(location.search).get("form");
  const err = document.getElementById("form-error");
  if (err && (formFlag === "invalid" || formFlag === "error")) {
    err.hidden = false;
    err.textContent = formFlag === "error"
      ? "Something went wrong. Please try again in a moment."
      : "Please check the required fields and try again.";
  }
})();
