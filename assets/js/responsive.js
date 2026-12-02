document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.querySelector(".sidebar, #sidebar, aside");
    if (!sidebar) return;

    // Cegah duplikasi tombol jika sudah ada
    let btn = document.getElementById("mobileMenuFab");
    if (!btn) {
        btn = document.createElement("button");
        btn.id = "mobileMenuFab";
        btn.type = "button";
        btn.setAttribute("aria-label", "Buka Menu Navigasi");
        btn.innerHTML = "&#9776; Menu";
        document.body.appendChild(btn);
    }

    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const isOpen = document.body.classList.toggle("mobile-nav-open");
        btn.innerHTML = isOpen ? "&#10005; Tutup" : "&#9776; Menu";
    });

    // Tutup drawer saat pengguna menekan area gelap di luar sidebar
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

    // Tutup drawer otomatis setelah memilih tautan menu
    sidebar.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
            document.body.classList.remove("mobile-nav-open");
            btn.innerHTML = "&#9776; Menu";
        });
    });
});
