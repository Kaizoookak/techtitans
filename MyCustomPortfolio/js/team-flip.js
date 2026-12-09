/* Tech Titans - Meet Our Team
   Stage 1: click a profile card to flip it and read "About me".
   Stage 2: press "View Full Profile" on the back to open a larger window
            with that member's complete details.
   Stage 3: close the window and you are back at the team cards, ready to
            open another member.

   Closing the card:   "Back to profile" button, click the card again, or Escape.
   Closing the window: X button, "Back to team", click the dark area, or Escape.
   Each card works on its own; the other cards are never touched.
   Without this script the cards simply stay as normal profile cards. */
(function () {
    "use strict";

    var cards = document.querySelectorAll(".team-flip");

    if (!cards.length) {
        return;
    }

    // modern.css shows the "About me" buttons only when this class exists.
    document.documentElement.classList.add("tt-flip-ready");

    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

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


    /* =====================================================
       FULL PROFILE WINDOW
    ===================================================== */

    var modal = document.getElementById("team-profile-modal");
    var dataNode = document.getElementById("team-profile-data");
    var profiles = [];

    try {
        profiles = dataNode ? JSON.parse(dataNode.textContent) : [];
    } catch (error) {
        profiles = [];
    }

    var modalReady = !!(modal && typeof modal.showModal === "function" && profiles.length);
    var lastTrigger = null;
    var isClosing = false;

    function field(name) {
        return modal.querySelector('[data-profile="' + name + '"]');
    }

    // Only allow safe link types in the contact buttons.
    function safeLink(value) {
        return /^(mailto:|tel:|https?:\/\/)/i.test(String(value)) ? value : "#";
    }

    function makeElement(tag, className, text) {
        var element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (typeof text === "string") {
            element.textContent = text;
        }

        return element;
    }

    function fillProfile(profile) {
        var photo = field("photo");
        photo.src = profile.photo;
        photo.alt = profile.name;

        field("name").textContent = profile.name;
        field("role").textContent = profile.role;
        field("about").textContent = profile.about;

        field("email").href = safeLink(profile.email);
        field("phone").href = safeLink(profile.phone);
        field("facebook").href = safeLink(profile.facebook);

        var skillList = field("skills");
        skillList.replaceChildren();

        profile.skills.forEach(function (skill) {
            var item = makeElement("li");
            var tools = makeElement("div", "profile-skill-tools");

            skill.tools.forEach(function (tool) {
                tools.appendChild(makeElement("span", "", tool));
            });

            item.appendChild(makeElement("strong", "", skill.name));
            item.appendChild(makeElement("p", "", skill.description));
            item.appendChild(tools);
            skillList.appendChild(item);
        });

        var responsibilityList = field("responsibilities");
        responsibilityList.replaceChildren();

        profile.responsibilities.forEach(function (text) {
            responsibilityList.appendChild(makeElement("li", "", text));
        });
    }

    function openProfile(index, trigger) {
        var profile = profiles[index];

        if (!modalReady || !profile || modal.open) {
            return;
        }

        lastTrigger = trigger;
        fillProfile(profile);

        // Stop the page behind from scrolling, without the page jumping sideways.
        var scrollbar = window.innerWidth - document.documentElement.clientWidth;
        document.documentElement.style.setProperty("--tt-scrollbar", Math.max(0, scrollbar) + "px");
        document.documentElement.classList.add("tt-modal-open");

        modal.showModal();

        // Always start at the top of the details.
        modal.querySelector(".profile-modal-card").scrollTop = 0;
        modal.querySelector(".profile-modal-main").scrollTop = 0;
        modal.querySelector(".profile-modal-side").scrollTop = 0;
    }

    function closeProfile() {
        if (!modalReady || !modal.open || isClosing) {
            return;
        }

        isClosing = true;
        modal.classList.add("is-closing");

        window.setTimeout(function () {
            modal.close();
        }, reduceMotion.matches ? 0 : 260);
    }

    if (modalReady) {
        // Runs however the window was closed.
        modal.addEventListener("close", function () {
            isClosing = false;
            modal.classList.remove("is-closing");
            document.documentElement.classList.remove("tt-modal-open");
            document.documentElement.style.removeProperty("--tt-scrollbar");

            // Back to the card the visitor came from.
            if (lastTrigger) {
                lastTrigger.focus({ preventScroll: true });
            }
        });

        // Escape: use our smooth closing animation instead of an instant close.
        modal.addEventListener("cancel", function (event) {
            event.preventDefault();
            closeProfile();
        });

        // Click on the dark area outside the window.
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeProfile();
            }
        });

        modal.querySelector(".profile-modal-close").addEventListener("click", closeProfile);
        modal.querySelector(".profile-modal-back").addEventListener("click", closeProfile);
    }


    /* =====================================================
       FLIP CARDS
    ===================================================== */

    cards.forEach(function (card) {
        var front = card.querySelector(".team-face-front");
        var back = card.querySelector(".team-face-back");
        var openButton = card.querySelector(".team-flip-btn");
        var backButton = card.querySelector(".team-flip-back");
        var profileButton = card.querySelector(".team-profile-open");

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

        // "View Full Profile": open the window for THIS card's member.
        if (profileButton) {
            if (modalReady) {
                profileButton.addEventListener("click", function () {
                    openProfile(Number(profileButton.getAttribute("data-profile-index")), profileButton);
                });
            } else {
                // Very old browsers: hide the button rather than show one that does nothing.
                profileButton.style.display = "none";
            }
        }

        // Click anywhere on the front (links keep working as links).
        front.addEventListener("click", function (event) {
            if (event.target.closest("a") || hasTextSelected()) {
                return;
            }

            setFlipped(true, true);
        });

        // Click on the back to return (links, the profile button, and selecting text are left alone).
        back.addEventListener("click", function (event) {
            if (event.target.closest("a, .team-profile-open") || hasTextSelected()) {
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