(function () {
    "use strict";

    document.addEventListener("DOMContentLoaded", function () {
        const article = document.querySelector("#project-article-content");
        if (!article) return;

        // Reading progress indicator.
        const progress = document.querySelector(".project-reading-progress");
        function updateProgress() {
            if (!progress) return;
            const rect = article.getBoundingClientRect();
            const articleTop = window.scrollY + rect.top;
            const articleHeight = article.offsetHeight;
            const available = Math.max(1, articleHeight - window.innerHeight);
            const amount = Math.min(100, Math.max(0, ((window.scrollY - articleTop) / available) * 100));
            progress.style.width = amount + "%";
        }
        window.addEventListener("scroll", updateProgress, { passive: true });
        window.addEventListener("resize", updateProgress);
        updateProgress();

        // Build the table of contents from editor-authored H2 headings.
        const toc = document.querySelector("#project-toc");
        const headings = Array.from(article.querySelectorAll("h2"));
        if (toc) {
            headings.forEach(function (heading, index) {
                if (!heading.id) {
                    heading.id = "project-section-" + (index + 1);
                }
                const item = document.createElement("li");
                const link = document.createElement("a");
                link.href = "#" + heading.id;
                link.textContent = heading.textContent.trim();
                item.appendChild(link);
                toc.appendChild(item);
            });
        }

        // Image lightbox for article images.
        const lightbox = document.querySelector("#project-lightbox");
        const lightboxImage = lightbox ? lightbox.querySelector("img") : null;
        const closeButton = lightbox ? lightbox.querySelector("button") : null;

        function closeLightbox() {
            if (!lightbox) return;
            lightbox.classList.remove("is-open");
            lightbox.setAttribute("aria-hidden", "true");
            if (lightboxImage) lightboxImage.src = "";
        }

        article.querySelectorAll("img").forEach(function (image) {
            image.addEventListener("click", function () {
                if (!lightbox || !lightboxImage) return;
                lightboxImage.src = image.currentSrc || image.src;
                lightboxImage.alt = image.alt || "Project image preview";
                lightbox.classList.add("is-open");
                lightbox.setAttribute("aria-hidden", "false");
                if (closeButton) closeButton.focus();
            });
        });

        if (closeButton) closeButton.addEventListener("click", closeLightbox);
        if (lightbox) {
            lightbox.addEventListener("click", function (event) {
                if (event.target === lightbox) closeLightbox();
            });
        }
        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") closeLightbox();
        });
    });
})();
