document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.querySelector(".sidebar, #sidebar, aside");
    if (!sidebar) return;

    const btn = document.createElement("button");
    btn.id = "mobileMenuFab";
    btn.type = "button";
    btn.innerHTML = "&#9776; Menu";
    document.body.appendChild(btn);

    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        document.body.classList.toggle("mobile-nav-open");
    });

    document.addEventListener("click", function (e) {
        if (
            document.body.classList.contains("mobile-nav-open") &&
            !sidebar.contains(e.target) &&
            e.target !== btn
        ) {
            document.body.classList.remove("mobile-nav-open");
        }
    });
});
