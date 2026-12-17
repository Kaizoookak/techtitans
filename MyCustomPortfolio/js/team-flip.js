/* Tech Titans - Meet Our Team
   Stage 1: point at a profile card (mouse) or tap it (phone/tablet) and it
            flips to show the name, role and a short introduction.
   Stage 2: press "View Full Profile" on the back to open a larger window
            with that member's complete details.
   Stage 3: close the window and you are back at the team cards.

   Mouse:     hover flips the card, moving away flips it back.
   Touch:     tap the card to flip it, tap it again (or "Flip back") to return.
   Keyboard:  Tab to a card, Enter or Space flips it, Escape flips it back.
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
    var openCard = null;   // the card whose full profile window is open
    var tapCard = null;    // the card last opened by a tap (touch screens)
    var pointerX = -1;     // where the mouse last was (used by the hover flip)
    var pointerY = -1;

    // Runs after the cards' own handlers, so they can compare with the previous position.
    document.addEventListener("pointermove", function (event) {
        pointerX = event.clientX;
        pointerY = event.clientY;
    }, { passive: true });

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

        // The back button names the place the visitor will return to.
        var backLabel = modal.querySelector("[data-profile-back-label]");
        if (backLabel) {
            backLabel.textContent = trigger && trigger.closest && trigger.closest(".contact-section")
                ? "Back to contact"
                : "Back to team";
        }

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

            // Let that card know, so it can turn back if the mouse has left it.
            if (openCard) {
                var closedCard = openCard;
                openCard = null;
                closedCard.dispatchEvent(new CustomEvent("tt-profile-closed"));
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

    // "Meet the team" in the Contact section opens the same full profile window.
    document.querySelectorAll(".contact-team-open").forEach(function (button) {
        if (!modalReady) {
            // Without the window, the row simply stays a normal, non-clickable row.
            button.disabled = true;
            button.classList.add("is-static");
            return;
        }

        button.addEventListener("click", function () {
            openProfile(Number(button.getAttribute("data-profile-index")), button);
        });
    });


    /* =====================================================
       FLIP CARDS
    ===================================================== */

    cards.forEach(function (card) {
        var front = card.querySelector(".team-face-front");
        var back = card.querySelector(".team-face-back");
        var backButton = card.querySelector(".team-flip-back");
        var profileButton = card.querySelector(".team-profile-open");
        var nameNode = back ? back.querySelector("h3") : null;
        var roleNode = front ? front.querySelector(".team-front-role") : null;

        if (!front || !back) {
            return;
        }

        var inside = false;        // is the mouse over this card right now?
        var leaveTimer = 0;
        var source = "";           // how it was opened: "hover", "tap" or "key"
        var lastPointer = "mouse"; // what the visitor last used on this card

        // The whole front acts as the control, so keyboard visitors can reach it.
        front.setAttribute("role", "button");
        front.setAttribute("tabindex", "0");
        front.setAttribute("aria-expanded", "false");
        front.setAttribute("aria-label", "Meet " +
            (nameNode ? nameNode.textContent.trim() : "this member") +
            (roleNode ? ", " + roleNode.textContent.trim() : ""));

        function setFlipped(flipped, how) {
            card.classList.toggle("is-flipped", flipped);
            front.setAttribute("aria-expanded", flipped ? "true" : "false");
            source = flipped ? how : "";

            // Only the visible side can be tabbed to or read by a screen reader.
            setInert(front, flipped);
            setInert(back, !flipped);
        }

        function isFlipped() {
            return card.classList.contains("is-flipped");
        }

        // "View Full Profile": open the window for THIS card's member.
        if (profileButton) {
            if (modalReady) {
                profileButton.addEventListener("click", function () {
                    openCard = card;
                    openProfile(Number(profileButton.getAttribute("data-profile-index")), profileButton);
                });
            } else {
                // Very old browsers: hide the button rather than show one that does nothing.
                profileButton.style.display = "none";
            }
        }


        /* ----- Mouse: hover to flip, move away to flip back ----- */

        card.addEventListener("pointerdown", function (event) {
            lastPointer = event.pointerType || "mouse";
        });

        function hoverOpen(event) {
            // When the page scrolls under a resting mouse, the browser still says the
            // cursor "entered" a card. Only flip when the mouse has really moved.
            var moved = event.clientX !== pointerX || event.clientY !== pointerY;

            if (inside && moved && !isFlipped()) {
                setFlipped(true, "hover");
            }
        }

        card.addEventListener("pointerenter", function (event) {
            if (event.pointerType !== "mouse") {
                return;
            }

            inside = true;
            window.clearTimeout(leaveTimer);
            hoverOpen(event);
        });

        card.addEventListener("pointermove", function (event) {
            if (event.pointerType === "mouse" && inside) {
                hoverOpen(event);
            }
        });

        card.addEventListener("pointerleave", function (event) {
            if (event.pointerType !== "mouse") {
                return;
            }

            inside = false;
            window.clearTimeout(leaveTimer);

            // Keep the card turned while its profile window is open or it was opened another way.
            if (openCard === card || source !== "hover") {
                return;
            }

            // A short pause stops the card flickering if the mouse brushes the edge.
            leaveTimer = window.setTimeout(function () {
                if (!inside && source === "hover") {
                    setFlipped(false, "");
                }
            }, 160);
        });

        // After the profile window closes, turn the card back if the mouse is elsewhere.
        card.addEventListener("tt-profile-closed", function () {
            window.setTimeout(function () {
                if (source === "hover" && !inside && !card.matches(":hover")) {
                    setFlipped(false, "");
                }
            }, 150);
        });


        /* ----- Touch / pen: tap the card to flip it, tap again to return ----- */

        front.addEventListener("click", function (event) {
            if (event.target.closest("a") || hasTextSelected() || isFlipped()) {
                return;
            }

            if (lastPointer === "mouse") {
                // A mouse click that beat the hover (for example right after scrolling).
                setFlipped(true, "hover");
                return;
            }

            if (tapCard && tapCard !== card) {
                tapCard.dispatchEvent(new CustomEvent("tt-close"));
            }

            tapCard = card;
            setFlipped(true, "tap");
        });

        back.addEventListener("click", function (event) {
            if (event.target.closest("a, button") || hasTextSelected()) {
                return;
            }

            // On a touch screen, tapping the back turns it over again.
            if (lastPointer !== "mouse" && source === "tap") {
                setFlipped(false, "");
            }
        });

        if (backButton) {
            backButton.addEventListener("click", function () {
                var wasKey = source === "key";
                setFlipped(false, "");

                if (wasKey) {
                    front.focus({ preventScroll: true });
                }
            });
        }

        // Another card was tapped: this one turns back.
        card.addEventListener("tt-close", function () {
            if (source === "tap") {
                setFlipped(false, "");
            }
        });


        /* ----- Keyboard: Enter or Space to flip, Escape to return ----- */

        front.addEventListener("keydown", function (event) {
            if ((event.key === "Enter" || event.key === " ") && event.target === front) {
                event.preventDefault();
                setFlipped(true, "key");

                var target = profileButton && profileButton.style.display !== "none" ? profileButton : backButton;

                if (target) {
                    target.focus({ preventScroll: true });
                }
            }
        });

        card.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && isFlipped() && !(modal && modal.open)) {
                setFlipped(false, "");
                front.focus({ preventScroll: true });
            }
        });

        // Tabbing away from a card opened with the keyboard turns it back.
        card.addEventListener("focusout", function (event) {
            if (source !== "key" || openCard === card) {
                return;
            }

            if (!event.relatedTarget && !document.hasFocus()) {
                return;
            }

            if (!card.contains(event.relatedTarget)) {
                setFlipped(false, "");
            }
        });
    });
})();