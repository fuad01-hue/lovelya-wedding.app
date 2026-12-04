(function () {
    function initLovelyaNav() {
        let basePath = "";
        const currentScript = document.querySelector('script[src*="responsive.js"]');
        if (currentScript && currentScript.src) {
            const idx = currentScript.src.indexOf("/assets/js/responsive.js");
            if (idx !== -1) {
                basePath = currentScript.src.substring(0, idx);
            }
        }
        const logoUrl = basePath + "/assets/img/logo.svg?v=12";

        // Pasang favicon LW
        let iconLink = document.querySelector('link[rel="icon"]');
        if (!iconLink) {
            iconLink = document.createElement("link");
            iconLink.rel = "icon";
            iconLink.type = "image/svg+xml";
            document.head.appendChild(iconLink);
        }
        iconLink.href = logoUrl;

        // Cari elemen sidebar (mendukung tag aside, class sidebar, atau div kiri dengan >= 3 tautan)
        let sidebar = document.querySelector(".sidebar, #sidebar, aside, nav[class*='sidebar']");
        if (!sidebar) {
            const candidates = document.querySelectorAll("body > div > div:first-child, body > div > nav:first-child");
            for (let i = 0; i < candidates.length; i++) {
                const el = candidates[i];
                if (el.querySelectorAll("a").length >= 3 && el.offsetWidth > 170 && el.offsetWidth < 340) {
                    sidebar = el;
                    break;
                }
            }
        }
        if (!sidebar) return;

        sidebar.setAttribute("data-lw-sidebar", "true");
        if (sidebar.parentElement) {
            sidebar.parentElement.setAttribute("data-lw-shell", "true");
        }

        let mainArea = document.querySelector(".main-content, .content-wrapper, main, .app-content");
        if (!mainArea && sidebar.nextElementSibling) {
            mainArea = sidebar.nextElementSibling;
        }
        if (mainArea) {
            mainArea.setAttribute("data-lw-main", "true");
        }

        const topbar =
            document.querySelector(".topbar, .top-header, header, nav.navbar") ||
            (mainArea ? mainArea.firstElementChild : null);
        if (topbar) {
            topbar.setAttribute("data-lw-topbar", "true");
        }

        // Backdrop layar HP
        let backdrop = document.getElementById("lwMobileBackdrop");
        if (!backdrop) {
            backdrop = document.createElement("div");
            backdrop.id = "lwMobileBackdrop";
            document.body.appendChild(backdrop);
        }

        // Tombol tutup (X) di pojok kanan atas dalam sidebar
        if (!document.getElementById("lwSidebarCloseBtn")) {
            const closeBtn = document.createElement("button");
            closeBtn.id = "lwSidebarCloseBtn";
            closeBtn.type = "button";
            closeBtn.title = "Tutup Sidebar ke Samping";
            closeBtn.setAttribute("aria-label", "Tutup Sidebar");
            closeBtn.innerHTML = "&#10005;";

            const firstBlock = sidebar.firstElementChild;
            if (firstBlock) {
                firstBlock.style.display = "flex";
                firstBlock.style.alignItems = "center";
                firstBlock.style.justifyContent = "space-between";
                firstBlock.appendChild(closeBtn);
            } else {
                sidebar.insertBefore(closeBtn, sidebar.firstChild);
            }

            closeBtn.addEventListener("click", function () {
                if (window.innerWidth <= 860) {
                    closeMobileNav();
                } else {
                    setDesktopCollapsed(true);
                }
            });
        }

        // Tombol Toggle Sidebar di Topbar
        let toggleBtn = document.getElementById("lwSidebarToggle");
        if (!toggleBtn && topbar) {
            toggleBtn = document.createElement("button");
            toggleBtn.id = "lwSidebarToggle";
            toggleBtn.type = "button";
            toggleBtn.title = "Buka / Tutup Menu Samping";
            toggleBtn.innerHTML =
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
                '<rect x="3" y="3" width="18" height="18" rx="3" ry="3"></rect>' +
                '<line x1="9" y1="3" x2="9" y2="21"></line>' +
                '</svg>' +
                '<span>Menu</span>';

            const leftGroup = topbar.firstElementChild;
            if (leftGroup && leftGroup.tagName === "DIV") {
                leftGroup.insertBefore(toggleBtn, leftGroup.firstChild);
            } else {
                topbar.insertBefore(toggleBtn, topbar.firstChild);
            }
        }

        // Bilah Menu Horizontal di Atas (untuk layar HP agar bisa langsung klik menu tanpa buka sidebar)
        if (!document.getElementById("lwMobileTopNav") && topbar && topbar.parentNode) {
            const topNav = document.createElement("nav");
            topNav.id = "lwMobileTopNav";
            topNav.setAttribute("aria-label", "Navigasi Cepat");

            const currentUrl = window.location.href;
            sidebar.querySelectorAll("a").forEach(function (link) {
                const text = link.textContent.replace(/\s+/g, " ").trim();
                if (!text) return;

                const pill = document.createElement("a");
                pill.href = link.getAttribute("href") || "#";
                pill.textContent = text;

                if (link.href === currentUrl || link.classList.contains("active")) {
                    pill.classList.add("lw-top-active");
                }
                if (/logout|keluar/i.test(text) || /logout/i.test(pill.href)) {
                    pill.classList.add("lw-top-logout");
                }
                topNav.appendChild(pill);
            });

            topbar.parentNode.insertBefore(topNav, topbar.nextSibling);
        }

        function openMobileNav() {
            document.body.classList.add("lw-mobile-nav-open");
            document.body.style.overflow = "hidden";
        }

        function closeMobileNav() {
            document.body.classList.remove("lw-mobile-nav-open");
            document.body.style.overflow = "";
        }

        function setDesktopCollapsed(collapsed) {
            document.body.classList.toggle("lw-sidebar-collapsed", collapsed);
            if (mainArea) {
                if (collapsed) {
                    mainArea.style.setProperty("margin-left", "0px", "important");
                    mainArea.style.setProperty("width", "100%", "important");
                    mainArea.style.setProperty("max-width", "100%", "important");
                } else {
                    mainArea.style.removeProperty("margin-left");
                    mainArea.style.removeProperty("width");
                    mainArea.style.removeProperty("max-width");
                }
            }
            try {
                localStorage.setItem("lw_sidebar_collapsed", collapsed ? "1" : "0");
            } catch (e) {}
        }

        try {
            if (window.innerWidth > 860 && localStorage.getItem("lw_sidebar_collapsed") === "1") {
                setDesktopCollapsed(true);
            }
        } catch (e) {}

        if (toggleBtn) {
            toggleBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                if (window.innerWidth <= 860) {
                    if (document.body.classList.contains("lw-mobile-nav-open")) {
                        closeMobileNav();
                    } else {
                        openMobileNav();
                    }
                } else {
                    const isCollapsed = document.body.classList.contains("lw-sidebar-collapsed");
                    setDesktopCollapsed(!isCollapsed);
                }
            });
        }

        backdrop.addEventListener("click", closeMobileNav);

        sidebar.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                if (window.innerWidth <= 860) {
                    closeMobileNav();
                }
            });
        });

        window.addEventListener("resize", function () {
            if (window.innerWidth > 860) {
                closeMobileNav();
                try {
                    setDesktopCollapsed(localStorage.getItem("lw_sidebar_collapsed") === "1");
                } catch (e) {}
            } else if (mainArea) {
                mainArea.style.removeProperty("margin-left");
                mainArea.style.removeProperty("width");
                mainArea.style.removeProperty("max-width");
            }
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLovelyaNav);
    } else {
        initLovelyaNav();
    }
})();