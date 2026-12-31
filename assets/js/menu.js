(function () {
    var storageKey = "antonio-portfolio-theme";
    var root = document.documentElement;
    var nav = document.getElementById("menu-principal");
    var navToggle = document.querySelector(".nav-toggle");
    var themeToggle = document.querySelector(".theme-toggle");
    var mobileQuery = window.matchMedia("(max-width: 960px)");
    var darkQuery = window.matchMedia("(prefers-color-scheme: dark)");

    function readStoredTheme() {
        try {
            var stored = window.localStorage.getItem(storageKey);
            if (stored === "light" || stored === "dark") {
                return stored;
            }
        } catch (error) {
            return null;
        }
        return null;
    }

    function systemTheme() {
        return darkQuery.matches ? "dark" : "light";
    }

    function applyTheme(theme) {
        root.setAttribute("data-theme", theme);
        root.style.colorScheme = theme;
        if (!themeToggle) {
            return;
        }
        var nextTheme = theme === "dark" ? "claro" : "oscuro";
        themeToggle.setAttribute("aria-label", "Activar tema " + nextTheme);
        themeToggle.setAttribute("aria-pressed", theme === "dark" ? "true" : "false");
    }

    function setManualTheme(theme) {
        applyTheme(theme);
        try {
            window.localStorage.setItem(storageKey, theme);
        } catch (error) {
            /* The page keeps working when storage is unavailable. */
        }
    }

    function closeMenu(restoreFocus) {
        if (!nav || !navToggle) {
            return;
        }
        nav.classList.remove("is-open");
        navToggle.setAttribute("aria-expanded", "false");
        navToggle.setAttribute("aria-label", "Abrir menú");
        if (mobileQuery.matches) {
            nav.hidden = true;
        } else {
            nav.hidden = false;
        }
        if (restoreFocus) {
            navToggle.focus();
        }
    }

    function openMenu() {
        if (!nav || !navToggle) {
            return;
        }
        nav.hidden = false;
        nav.classList.add("is-open");
        navToggle.setAttribute("aria-expanded", "true");
        navToggle.setAttribute("aria-label", "Cerrar menú");
        var firstLink = nav.querySelector("a");
        if (firstLink) {
            firstLink.focus();
        }
    }

    function syncMenu() {
        if (!nav || !navToggle) {
            return;
        }
        if (mobileQuery.matches) {
            if (!nav.classList.contains("is-open")) {
                nav.hidden = true;
                navToggle.setAttribute("aria-expanded", "false");
                navToggle.setAttribute("aria-label", "Abrir menú");
            }
        } else {
            nav.hidden = false;
            nav.classList.remove("is-open");
            navToggle.setAttribute("aria-expanded", "false");
            navToggle.setAttribute("aria-label", "Abrir menú");
        }
    }

    applyTheme(readStoredTheme() || root.getAttribute("data-theme") || systemTheme());

    if (themeToggle) {
        themeToggle.addEventListener("click", function () {
            var current = root.getAttribute("data-theme") === "dark" ? "dark" : "light";
            setManualTheme(current === "dark" ? "light" : "dark");
        });
    }

    if (typeof darkQuery.addEventListener === "function") {
        darkQuery.addEventListener("change", function () {
            if (!readStoredTheme()) {
                applyTheme(systemTheme());
            }
        });
    }

    if (nav && navToggle) {
        navToggle.addEventListener("click", function () {
            if (nav.classList.contains("is-open")) {
                closeMenu(true);
            } else {
                openMenu();
            }
        });

        nav.addEventListener("click", function (event) {
            if (event.target.closest("a") && mobileQuery.matches) {
                closeMenu(false);
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && nav.classList.contains("is-open")) {
                closeMenu(true);
            }
        });

        document.addEventListener("click", function (event) {
            if (!mobileQuery.matches || !nav.classList.contains("is-open")) {
                return;
            }
            if (!nav.contains(event.target) && !navToggle.contains(event.target)) {
                closeMenu(false);
            }
        });

        document.addEventListener("focusin", function (event) {
            if (!mobileQuery.matches || !nav.classList.contains("is-open")) {
                return;
            }
            if (!nav.contains(event.target) && !navToggle.contains(event.target)) {
                closeMenu(false);
            }
        });

        if (typeof mobileQuery.addEventListener === "function") {
            mobileQuery.addEventListener("change", syncMenu);
        } else if (typeof mobileQuery.addListener === "function") {
            mobileQuery.addListener(syncMenu);
        }

        syncMenu();
    }

    /* Legacy sidebar used only by blog.html. The blog stays outside the main menu. */
    var legacyToggle = document.querySelector(".layout__menu-toggle");
    var legacyAside = document.querySelector(".layout__aside");
    var blogQuery = window.matchMedia("(max-width: 800px)");

    function setBlogMenu(open, restoreFocus) {
        if (!legacyToggle || !legacyAside) {
            return;
        }
        legacyAside.classList.toggle("layout__aside--visible", open);
        legacyToggle.setAttribute("aria-expanded", open ? "true" : "false");
        legacyToggle.setAttribute("aria-label", open ? "Cerrar menú" : "Abrir menú");
        if (restoreFocus) {
            legacyToggle.focus();
        }
    }

    if (legacyToggle && legacyAside) {
        legacyToggle.addEventListener("click", function () {
            setBlogMenu(!legacyAside.classList.contains("layout__aside--visible"), false);
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && legacyAside.classList.contains("layout__aside--visible")) {
                setBlogMenu(false, true);
            }
        });

        function syncBlogMenu() {
            if (!blogQuery.matches) {
                setBlogMenu(false, false);
            }
        }

        if (typeof blogQuery.addEventListener === "function") {
            blogQuery.addEventListener("change", syncBlogMenu);
        } else if (typeof blogQuery.addListener === "function") {
            blogQuery.addListener(syncBlogMenu);
        }
    }
})();
