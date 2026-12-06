/* Tech Titans - Meet Our Team flip cards
   - Click a profile card (or its "About me" button) to flip it and read
     that member's About Me side.
   - Click the "Back to profile" button, click the card again, or press
     Escape to flip it back.
   - Each card flips on its own; the other cards are never touched.
   Without this script the cards simply stay as normal profile cards. */
(function () {
    "use strict";

    var cards = document.querySelectorAll(".team-flip");

    if (!cards.length) {
        return;
    }

    // modern.css shows the "About me" buttons only when this class exists.
    document.documentElement.classList.add("tt-flip-ready");

    function setInert(element, inert) {
        if (inert) {
            element.setAttribute("inert", "");
            element.setAttribute("aria-hidden", "true");
        } else {
            element.removeAttribute("inert");
            element.setAttribute("aria-hidden", "false");
        }
    }

    function hasTextSelected() {
        var selection = window.getSelection ? window.getSelection() : null;
        return !!selection && String(selection).length > 0;
    }

    cards.forEach(function (card) {
        var front = card.querySelector(".team-face-front");
        var back = card.querySelector(".team-face-back");
        var openButton = card.querySelector(".team-flip-btn");
        var backButton = card.querySelector(".team-flip-back");

        if (!front || !back || !openButton || !backButton) {
            return;
        }

        function setFlipped(flipped, moveFocus) {
            card.classList.toggle("is-flipped", flipped);
            openButton.setAttribute("aria-expanded", flipped ? "true" : "false");

            // Only the visible side can be tabbed to or read by a screen reader.
            setInert(front, flipped);
            setInert(back, !flipped);

            if (moveFocus) {
                (flipped ? backButton : openButton).focus({ preventScroll: true });
            }
        }

        // Click anywhere on the front (links keep working as links).
        front.addEventListener("click", function (event) {
            if (event.target.closest("a") || hasTextSelected()) {
                return;
            }

            setFlipped(true, true);
        });

        // Click anywhere on the back to return (links and selecting text are left alone).
        back.addEventListener("click", function (event) {
            if (event.target.closest("a") || hasTextSelected()) {
                return;
            }

            setFlipped(false, true);
        });

        // Escape flips the card back.
        card.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && card.classList.contains("is-flipped")) {
                setFlipped(false, true);
            }
        });
    });
})();