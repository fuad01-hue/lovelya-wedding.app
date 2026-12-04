document.addEventListener("DOMContentLoaded", function () {
    const logoUrl = "/assets/img/logo.svg?v=8";

    // Pasang favicon LW di tab browser
    let iconLink = document.querySelector('link[rel="icon"]');
    if (!iconLink) {
        iconLink = document.createElement("link");
        iconLink.rel = "icon";
        iconLink.type = "image/svg+xml";
        document.head.appendChild(iconLink);
    }
    iconLink.href = logoUrl;

    const sidebar = document.querySelector(".sidebar, #sidebar, aside");
    if (!sidebar) {
        // Pada halaman login/register, hapus logo tambahan jika sempat tersisip sebelumnya
        const dupLogo = document.querySelector(".lovelya-login-logo");
        if (dupLogo) dupLogo.remove();
        return;
    }

    const topbar = document.querySelector(".topbar, .top-header, header, nav.navbar, .main-content > div:first-child, main > div:first-child");

    if (topbar && !topbar.querySelector(".lovelya-brand-logo")) {
        const brandBadge = document.createElement("span");
        brandBadge.className = "lovelya-brand-logo";
        brandBadge.innerHTML = '<img src="' + logoUrl + '" alt="LW" class="lovelya-logo-img">';
        topbar.insertBefore(brandBadge, topbar.firstChild);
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
