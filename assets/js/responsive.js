document.addEventListener("DOMContentLoaded", function () {
    const logoUrl = "/assets/img/logo.svg?v=6";

    // Pasang favicon jika belum ada di <head>
    if (!document.querySelector('link[rel="icon"]')) {
        const iconLink = document.createElement("link");
        iconLink.rel = "icon";
        iconLink.type = "image/svg+xml";
        iconLink.href = logoUrl;
        document.head.appendChild(iconLink);
    }

    const sidebar = document.querySelector(".sidebar, #sidebar, aside");
    const topbar = document.querySelector(".topbar, .top-header, header, nav.navbar, .main-content > div:first-child, main > div:first-child");

    // Sisipkan logo kecil di topbar jika belum ada
    if (topbar && !topbar.querySelector(".lovelya-brand-logo")) {
        const brandBadge = document.createElement("span");
        brandBadge.className = "lovelya-brand-logo";
        brandBadge.innerHTML = '<img src="' + logoUrl + '" alt="Lovelya Wedding" class="lovelya-logo-img">';
        topbar.insertBefore(brandBadge, topbar.firstChild);
    }

    // Sisipkan logo di bagian atas form/panel login jika halaman tidak memiliki sidebar
    if (!sidebar) {
        const loginTarget = document.querySelector(".login-card, .auth-card, .login-right, .auth-right, .form-panel, form");
        if (loginTarget && !document.querySelector(".lovelya-login-logo")) {
            const loginLogoWrap = document.createElement("div");
            loginLogoWrap.className = "lovelya-login-logo";
            loginLogoWrap.innerHTML = '<img src="' + logoUrl + '" alt="Lovelya Wedding Logo" class="lovelya-logo-img lovelya-logo-lg"><span>Lovelya Wedding</span>';
            loginTarget.insertBefore(loginLogoWrap, loginTarget.firstChild);
        }
        return;
    }

    const oldFab = document.getElementById("mobileMenuFab");
    if (oldFab) oldFab.remove();

    let btn = document.getElementById("mobileMenuBtn");
    if (!btn) {
        btn = document.createElement("button");
        btn.id = "mobileMenuBtn";
        btn.type = "button";
        btn.setAttribute("aria-label", "Menu Navigasi");
        btn.innerHTML = "&#9776; Menu";

        if (topbar) {
            topbar.insertBefore(btn, topbar.firstChild);
        } else {
            document.body.insertBefore(btn, document.body.firstChild);
        }
    }

    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const isOpen = document.body.classList.toggle("mobile-nav-open");
        btn.innerHTML = isOpen ? "&#10005; Tutup" : "&#9776; Menu";
    });

    document.addEventListener("click", function (e) {
        if (
            document.body.classList.contains("mobile-nav-open") &&
            !sidebar.contains(e.target) &&
            e.target !== btn
        ) {
            document.body.classList.remove("mobile-nav-open");
            btn.innerHTML = "&#9776; Menu";
        }
    });

    sidebar.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
            document.body.classList.remove("mobile-nav-open");
            btn.innerHTML = "&#9776; Menu";
        });
    });
});
