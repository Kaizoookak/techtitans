// js/main.js

document.addEventListener("DOMContentLoaded", () => {
    initMobileMenu();
    initActiveNav();
    initScrollReveal();
});


/* ---------- Mobile menu (hamburger) ---------- */
function initMobileMenu() {
    const header = document.getElementById("site-header");
    const toggle = header ? header.querySelector(".nav-toggle") : null;
    const panel = document.getElementById("primary-nav");

    if (!header || !toggle || !panel) {
        return;
    }

    function setOpen(open) {
        header.classList.toggle("is-open", open);
        toggle.setAttribute("aria-expanded", open ? "true" : "false");
        toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    }

    toggle.addEventListener("click", () => {
        setOpen(!header.classList.contains("is-open"));
    });

    // Close the menu after choosing a link
    panel.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => setOpen(false));
    });

    // Close with the Escape key
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && header.classList.contains("is-open")) {
            setOpen(false);
            toggle.focus();
        }
    });

    // Close when clicking outside the header
    document.addEventListener("click", (event) => {
        if (header.classList.contains("is-open") && !header.contains(event.target)) {
            setOpen(false);
        }
    });

    // Close automatically when the window becomes wide
    window.matchMedia("(min-width: 901px)").addEventListener("change", (event) => {
        if (event.matches) {
            setOpen(false);
        }
    });
}


/* ---------- Highlight the nav link of the section on screen ---------- */
function initActiveNav() {
    const links = Array.from(document.querySelectorAll(".nav-menu a[href*='#']"));

    if (!links.length || !("IntersectionObserver" in window)) {
        return;
    }

    const sections = new Map();

    links.forEach((link) => {
        const url = new URL(link.href, window.location.href);

        // Only links that point to a section on the current page
        if (url.pathname !== window.location.pathname || !url.hash) {
            return;
        }

        const section = document.querySelector(url.hash);
        if (section) {
            sections.set(section, link);
        }
    });

    if (!sections.size) {
        return;
    }

    function setActive(activeLink) {
        links.forEach((link) => {
            const isActive = link === activeLink;
            link.classList.toggle("is-active", isActive);

            if (isActive) {
                link.setAttribute("aria-current", "true");
            } else {
                link.removeAttribute("aria-current");
            }
        });
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                setActive(sections.get(entry.target));
            }
        });
    }, { rootMargin: "-40% 0px -55% 0px", threshold: 0 });

    sections.forEach((link, section) => observer.observe(section));
}


/* ---------- Fade-in when cards scroll into view ---------- */
function initScrollReveal() {
    const targets = document.querySelectorAll(
        ".highlight-card, .group-photo, .team-card, .project-card, .team-contact-item, .contact-card"
    );

    // Older browsers / no support: just show everything
    if (!("IntersectionObserver" in window)) {
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const el = entry.target;
            el.classList.add("is-visible");
            observer.unobserve(el);

            // After the fade-in, hand control back to the element's own
            // hover styles. The delay is cleared too, so hover has no lag.
            setTimeout(() => {
                el.classList.remove("reveal", "is-visible");
                el.style.transitionDelay = "";
            }, 900);
        });
    }, { threshold: 0.15 });

    targets.forEach((el, index) => {
        el.classList.add("reveal");
        // small stagger so cards in a row appear one after another
        el.style.transitionDelay = ((index % 4) * 80) + "ms";
        observer.observe(el);
    });
}