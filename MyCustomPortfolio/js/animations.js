/* Tech Titans - scroll animations (Step 3)
   - Section titles, intros and big cards fade in as they scroll into view.
   - The Our Skills bars wait until the card is visible, then fill up.
   - Does nothing for visitors who prefer reduced motion, so their
     page simply shows everything normally. */
(function () {
    "use strict";

    var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
        return;
    }

    // modern.css only hides things when this class exists,
    // so if this script ever fails the page is still fully visible.
    document.documentElement.classList.add("tt-anim");

    // What to animate, and which way it slides in.
    // stagger: true = siblings appear one after another.
    var targets = [
        { selector: ".content-section > .section-label, .content-section > h2, .content-section > p", direction: "up", stagger: true },
        { selector: ".skills-section-heading > *", direction: "up", stagger: true },
        { selector: ".about-discovery-heading", direction: "left", stagger: false },
        { selector: ".skills-unified-card", direction: "up", stagger: false },
        { selector: ".contact-panel-intro", direction: "left", stagger: false },
        { selector: ".contact-form-wrap", direction: "right", stagger: false }
    ];

    var siblingCounts = new Map();
    var items = [];

    targets.forEach(function (target) {
        document.querySelectorAll(target.selector).forEach(function (element) {
            if (element.classList.contains("tt-reveal")) {
                return;
            }

            var index = 0;

            if (target.stagger) {
                index = siblingCounts.get(element.parentNode) || 0;
                siblingCounts.set(element.parentNode, index + 1);
            }

            element.classList.add("tt-reveal", "tt-reveal-" + target.direction);
            element.style.setProperty("--tt-delay", (index * 0.09).toFixed(2) + "s");
            items.push(element);
        });
    });

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) {
                return;
            }

            var element = entry.target;
            element.classList.add("is-in");
            observer.unobserve(element);

            // When the skills card appears, let its bars start filling.
            if (element.classList.contains("skills-unified-card")) {
                var section = element.closest(".skills-section");

                if (section) {
                    section.classList.add("is-in-view");
                }
            }
        });
    }, { threshold: 0.12, rootMargin: "0px 0px -6% 0px" });

    items.forEach(function (element) {
        observer.observe(element);
    });

    // Pause the animated section backgrounds while their section is off-screen.
    var sectionObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            entry.target.classList.toggle("is-onscreen", entry.isIntersecting);
        });
    }, { rootMargin: "100px 0px" });

    document.querySelectorAll(".content-section").forEach(function (section) {
        sectionObserver.observe(section);
    });
})();