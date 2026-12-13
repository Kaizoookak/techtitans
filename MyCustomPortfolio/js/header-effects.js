/* Tech Titans - header and page extras (Step 5)
   - The header shrinks a little once you scroll and shows a thin
     progress line for how far down the page you are.
   - A round "back to top" button appears after scrolling down.
   - The contact form button shows "Sending..." so it is not clicked twice. */
(function () {
    "use strict";

    var header = document.getElementById("site-header");
    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;


    /* ---------- Scroll progress line (inside the header) ---------- */

    var progressBar = null;

    // Project article pages already have their own reading progress line.
    if (header && !document.querySelector(".project-reading-progress")) {
        progressBar = document.createElement("div");
        progressBar.className = "tt-scroll-progress";
        progressBar.setAttribute("aria-hidden", "true");
        header.appendChild(progressBar);
    }


    /* ---------- Back to top button ---------- */

    var topButton = document.createElement("button");
    topButton.type = "button";
    topButton.className = "tt-to-top";
    topButton.setAttribute("aria-label", "Back to top");
    topButton.innerHTML = '<i class="fas fa-arrow-up" aria-hidden="true"></i>';
    document.body.appendChild(topButton);

    topButton.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    });


    /* ---------- One scroll handler for all of the above ---------- */

    var ticking = false;

    function update() {
        var scrollTop = window.scrollY || window.pageYOffset || 0;
        var maxScroll = document.documentElement.scrollHeight - window.innerHeight;
        var progress = maxScroll > 0 ? Math.min(1, Math.max(0, scrollTop / maxScroll)) : 0;

        if (progressBar) {
            progressBar.style.transform = "scaleX(" + progress.toFixed(4) + ")";
        }

        if (header) {
            header.classList.toggle("is-scrolled", scrollTop > 24);
        }

        topButton.classList.toggle("is-visible", scrollTop > 700);

        ticking = false;
    }

    function requestUpdate() {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(update);
        }
    }

    window.addEventListener("scroll", requestUpdate, { passive: true });
    window.addEventListener("resize", requestUpdate);
    update();


    /* ---------- Contact form: "Sending..." state ---------- */

    var form = document.querySelector(".techtitans-contact-form");

    if (form) {
        var submitButton = form.querySelector(".contact-submit-btn");
        var originalHtml = submitButton ? submitButton.innerHTML : "";

        form.addEventListener("submit", function () {
            if (!submitButton) {
                return;
            }

            // Wait one tick so the browser still sends the form normally.
            window.setTimeout(function () {
                submitButton.disabled = true;
                submitButton.innerHTML = 'Sending... <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>';
            }, 0);
        });

        // If the visitor comes back with the Back button, reset the button.
        window.addEventListener("pageshow", function (event) {
            if (event.persisted && submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = originalHtml;
            }
        });
    }
})();

/* ---------- Light / Dark mode toggle ---------- */
(function () {
    "use strict";

    var root = document.documentElement;
    var button = document.querySelector(".theme-toggle");

    if (!button) {
        return;
    }

    var fadeTimer = 0;

    function currentTheme() {
        return root.getAttribute("data-theme") === "dark" ? "dark" : "light";
    }

    // Keeps the icon, the tooltip and the screen-reader text in step with the theme.
    function refresh() {
        var dark = currentTheme() === "dark";
        var label = dark ? "Switch to light mode" : "Switch to dark mode";

        button.setAttribute("aria-pressed", dark ? "true" : "false");
        button.setAttribute("aria-label", label);
        button.setAttribute("title", label);
    }

    function applyTheme(theme, remember) {
        // A short fade on colours only, so the switch feels smooth but other animations are not touched.
        root.classList.add("tt-theme-fade");
        window.clearTimeout(fadeTimer);
        fadeTimer = window.setTimeout(function () {
            root.classList.remove("tt-theme-fade");
        }, 500);

        root.setAttribute("data-theme", theme);

        if (remember) {
            try {
                localStorage.setItem("tt-theme", theme);
            } catch (error) {
                // Private mode or blocked storage: the choice simply lasts until the page closes.
            }
        }

        refresh();
    }

    button.addEventListener("click", function () {
        applyTheme(currentTheme() === "dark" ? "light" : "dark", true);
    });

    // If the site is open in two tabs, they stay in agreement.
    window.addEventListener("storage", function (event) {
        if (event.key === "tt-theme" && (event.newValue === "dark" || event.newValue === "light")) {
            applyTheme(event.newValue, false);
        }
    });

    refresh();
})();