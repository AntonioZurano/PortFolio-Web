(function () {
    var storageKey = "antonio-portfolio-theme";
    var root = document.documentElement;
    var theme = "light";

    root.classList.add("js");

    try {
        var stored = window.localStorage.getItem(storageKey);
        if (stored === "light" || stored === "dark") {
            theme = stored;
        } else if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {
            theme = "dark";
        }
    } catch (error) {
        try {
            if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {
                theme = "dark";
            }
        } catch (mediaError) {
            theme = "light";
        }
    }

    root.setAttribute("data-theme", theme);
    root.style.colorScheme = theme;
})();
