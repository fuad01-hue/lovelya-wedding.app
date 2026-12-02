document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.querySelector(".sidebar, #sidebar, aside");
    if (!sidebar) return;

    // Hapus tombol lama jika ada
    const oldFab = document.getElementById("mobileMenuFab");
    if (oldFab) oldFab.remove();

    let btn = document.getElementById("mobileMenuBtn");
    if (!btn) {
        btn = document.createElement("button");
        btn.id = "mobileMenuBtn";
        btn.type = "button";
        btn.setAttribute("aria-label", "Menu Navigasi");
        btn.innerHTML = "&#9776; Menu";

        // Sisipkan tombol ke dalam topbar/breadcrumb paling atas
        const topbar = document.querySelector(".topbar, .top-header, header, nav.navbar, .main-content > div:first-child, main > div:first-child");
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
