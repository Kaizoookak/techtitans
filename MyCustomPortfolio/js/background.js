/* Tech Titans - animated background for the whole page
   The homepage hero is the reference: slowly drifting dots joined by soft
   lines. The same effect now sits quietly behind every other section too,
   a little calmer so text and cards stay easy to read.

   What it does
   - Hero + About + Team + Skills + Projects + Contact each get a canvas
     behind their content (the Group Skills band keeps its moving ticker).
   - A few dots have a soft glow around them.
   - Mouse only: dots near the pointer gently drift away from it, and a faint
     blue glow follows the pointer. Touch screens skip this part.
   - Scrolling nudges the section glow up or down a little (parallax).
   - Colours follow Light / Dark mode.

   Kept light on purpose
   - One animation loop for the whole page, and only sections that are on
     screen are drawn. Nothing runs in a hidden tab.
   - Few dots (fewer still on phones and slower devices).
   - Canvases cannot be clicked (pointer-events: none), so buttons, links
     and scrolling always work.
   - "Reduce motion" = one still picture, no movement, no pointer effects. */
(function () {
    "use strict";

    var root = document.documentElement;
    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    /* ---------- What to draw, and where ---------- */

    // The hero keeps its original look. Other sections use calmer settings.
    var HERO = {
        selector: ".hero-home",
        className: "hero-network",
        density: 14000, maxDots: 70, maxDotsSmall: 28, minDots: 16,
        link: 135, linkSmall: 90, glows: 0
    };

    var SECTION = {
        selector: ".content-section:not(.skills-group-section)",
        className: "section-network",
        density: 30000, maxDots: 30, maxDotsSmall: 12, minDots: 8,
        link: 120, linkSmall: 80, glows: 3
    };

    // Colours (as "r, g, b") and strengths for each theme.
    var PALETTE = {
        light: {
            line: "8, 102, 223", dot: "22, 128, 255", glow: "22, 128, 255",
            hero:    { dot: 0.50, line: 0.20, halo: 0.30, cursor: 0.13 },
            section: { dot: 0.34, line: 0.12, halo: 0.20, cursor: 0.11 }
        },
        dark: {
            line: "90, 168, 255", dot: "120, 188, 255", glow: "40, 140, 255",
            hero:    { dot: 0.60, line: 0.22, halo: 0.36, cursor: 0.16 },
            section: { dot: 0.50, line: 0.16, halo: 0.30, cursor: 0.14 }
        }
    };

    var POINTER_RADIUS = 140;   // how far the mouse pushes dots
    var stages = [];
    var frameId = null;
    var lastTime = 0;
    var pointer = { x: 0, y: 0, active: false };
    var glowSprites = {};

    // Slower computers get fewer dots.
    var lowPower = (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2) ||
                   (navigator.deviceMemory && navigator.deviceMemory <= 2);

    function randomBetween(min, max) {
        return min + Math.random() * (max - min);
    }

    function themeName() {
        return root.getAttribute("data-theme") === "dark" ? "dark" : "light";
    }

    // A soft round glow, drawn once and re-used (much cheaper than a gradient every frame).
    function glowSprite(rgb) {
        if (glowSprites[rgb]) {
            return glowSprites[rgb];
        }

        var size = 64;
        var sprite = document.createElement("canvas");
        sprite.width = size;
        sprite.height = size;

        var g = sprite.getContext("2d");
        var gradient = g.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
        gradient.addColorStop(0, "rgba(" + rgb + ", 1)");
        gradient.addColorStop(0.35, "rgba(" + rgb + ", 0.35)");
        gradient.addColorStop(1, "rgba(" + rgb + ", 0)");
        g.fillStyle = gradient;
        g.fillRect(0, 0, size, size);

        glowSprites[rgb] = sprite;
        return sprite;
    }


    /* ---------- One stage = one section with its own canvas ---------- */

    function createStage(element, config) {
        var canvas = document.createElement("canvas");
        canvas.className = config.className;
        canvas.setAttribute("aria-hidden", "true");
        element.insertBefore(canvas, element.firstChild);

        var ctx = canvas.getContext("2d");

        if (!ctx) {
            canvas.parentNode.removeChild(canvas);
            return null;
        }

        var stage = {
            element: element,
            canvas: canvas,
            ctx: ctx,
            config: config,
            isHero: config === HERO,
            nodes: [],
            width: 0,
            height: 0,
            visible: false,
            rect: null,
            cursorX: 0,
            cursorY: 0,
            cursorAlpha: 0
        };

        stage.createNode = function (index) {
            var glowing = index < config.glows;
            var vx = randomBetween(-0.3, 0.3);
            var vy = randomBetween(-0.3, 0.3);

            return {
                x: randomBetween(0, stage.width),
                y: randomBetween(0, stage.height),
                bvx: vx,        // the drift it always returns to
                bvy: vy,
                vx: vx,         // what it is doing right now
                vy: vy,
                radius: glowing ? randomBetween(2.2, 3.2) : randomBetween(1.4, 2.8),
                glow: glowing ? randomBetween(26, 44) : 0
            };
        };

        stage.targetCount = function () {
            var small = stage.width < 600;
            var count = Math.round((stage.width * stage.height) / config.density);
            var max = small ? config.maxDotsSmall : config.maxDots;

            if (lowPower) {
                max = Math.round(max * 0.6);
            }

            return Math.max(config.minDots, Math.min(count, max));
        };

        stage.resize = function () {
            var rect = element.getBoundingClientRect();
            var newWidth = Math.round(rect.width);
            var newHeight = Math.round(rect.height);

            if (!newWidth || !newHeight) {
                return;
            }

            if (newWidth === stage.width && newHeight === stage.height) {
                return;
            }

            var scaleX = stage.width ? newWidth / stage.width : 1;
            var scaleY = stage.height ? newHeight / stage.height : 1;

            stage.width = newWidth;
            stage.height = newHeight;

            var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
            canvas.width = Math.round(stage.width * dpr);
            canvas.height = Math.round(stage.height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            // Keep the existing dots (no flicker), just move them to the new size.
            stage.nodes.forEach(function (node) {
                node.x *= scaleX;
                node.y *= scaleY;
            });

            var target = stage.targetCount();

            while (stage.nodes.length > target) {
                stage.nodes.pop();
            }

            while (stage.nodes.length < target) {
                stage.nodes.push(stage.createNode(stage.nodes.length));
            }

            stage.draw();
        };

        stage.update = function (step) {
            var margin = 20;
            var useMouse = pointer.active && !reduceMotion.matches && stage.visible;
            var localX = 0;
            var localY = 0;

            if (useMouse) {
                var rect = stage.rect || element.getBoundingClientRect();
                localX = pointer.x - rect.left;
                localY = pointer.y - rect.top;
            }

            stage.nodes.forEach(function (node) {
                // Dots near the mouse are pushed away gently, then ease back to their own drift.
                if (useMouse) {
                    var dx = node.x - localX;
                    var dy = node.y - localY;
                    var distSq = dx * dx + dy * dy;

                    if (distSq < POINTER_RADIUS * POINTER_RADIUS && distSq > 1) {
                        var dist = Math.sqrt(distSq);
                        var push = Math.pow(1 - dist / POINTER_RADIUS, 2) * 0.09 * step;
                        node.vx += (dx / dist) * push;
                        node.vy += (dy / dist) * push;
                    }
                }

                node.vx += (node.bvx - node.vx) * 0.03 * step;
                node.vy += (node.bvy - node.vy) * 0.03 * step;

                node.x += node.vx * step;
                node.y += node.vy * step;

                // Dots that leave one edge come back in from the opposite edge.
                if (node.x < -margin) {
                    node.x = stage.width + margin;
                } else if (node.x > stage.width + margin) {
                    node.x = -margin;
                }

                if (node.y < -margin) {
                    node.y = stage.height + margin;
                } else if (node.y > stage.height + margin) {
                    node.y = -margin;
                }
            });

            // The cursor glow eases toward the mouse, and fades in/out at the section edges.
            var inside = useMouse &&
                localX > -60 && localX < stage.width + 60 &&
                localY > -60 && localY < stage.height + 60;

            if (inside) {
                if (stage.cursorAlpha < 0.02) {
                    stage.cursorX = localX;
                    stage.cursorY = localY;
                } else {
                    stage.cursorX += (localX - stage.cursorX) * Math.min(0.14 * step, 1);
                    stage.cursorY += (localY - stage.cursorY) * Math.min(0.14 * step, 1);
                }
            }

            stage.cursorAlpha += ((inside ? 1 : 0) - stage.cursorAlpha) * Math.min(0.1 * step, 1);
        };

        stage.draw = function () {
            var theme = PALETTE[themeName()];
            var power = stage.isHero ? theme.hero : theme.section;
            var maxDistance = stage.width < 600 ? config.linkSmall : config.link;
            var maxSquared = maxDistance * maxDistance;
            var nodes = stage.nodes;
            var i, j, a, b, dx, dy, distSq, alpha, size;

            ctx.clearRect(0, 0, stage.width, stage.height);
            ctx.lineWidth = 1;

            // Soft lines between dots that are close together
            for (i = 0; i < nodes.length; i++) {
                a = nodes[i];

                for (j = i + 1; j < nodes.length; j++) {
                    b = nodes[j];
                    dx = a.x - b.x;
                    dy = a.y - b.y;
                    distSq = dx * dx + dy * dy;

                    if (distSq < maxSquared) {
                        alpha = (1 - Math.sqrt(distSq) / maxDistance) * power.line;
                        ctx.strokeStyle = "rgba(" + theme.line + ", " + alpha.toFixed(3) + ")";
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(b.x, b.y);
                        ctx.stroke();
                    }
                }
            }

            // The dots, and a halo behind the few that glow
            ctx.fillStyle = "rgba(" + theme.dot + ", " + power.dot + ")";

            for (i = 0; i < nodes.length; i++) {
                a = nodes[i];

                if (a.glow) {
                    size = a.glow;
                    ctx.globalAlpha = power.halo;
                    ctx.drawImage(glowSprite(theme.glow), a.x - size / 2, a.y - size / 2, size, size);
                    ctx.globalAlpha = 1;
                }

                ctx.beginPath();
                ctx.arc(a.x, a.y, a.radius, 0, Math.PI * 2);
                ctx.fill();
            }

            // A faint blue glow under the mouse pointer
            if (stage.cursorAlpha > 0.01) {
                size = 260;
                ctx.globalAlpha = power.cursor * stage.cursorAlpha;
                ctx.drawImage(glowSprite(theme.glow), stage.cursorX - size / 2, stage.cursorY - size / 2, size, size);
                ctx.globalAlpha = 1;
            }
        };

        return stage;
    }


    /* ---------- The single animation loop ---------- */

    function anyVisible() {
        return stages.some(function (stage) {
            return stage.visible;
        });
    }

    function tick(time) {
        var step = Math.max(0, Math.min((time - lastTime) / 16.67, 3));
        lastTime = time;

        stages.forEach(function (stage) {
            if (!stage.visible) {
                return;
            }

            stage.rect = stage.element.getBoundingClientRect();
            stage.update(step);
            stage.draw();
        });

        frameId = anyVisible() ? window.requestAnimationFrame(tick) : null;
    }

    function start() {
        if (frameId !== null || reduceMotion.matches || document.hidden || !anyVisible()) {
            return;
        }

        lastTime = performance.now();
        frameId = window.requestAnimationFrame(tick);
    }

    function stop() {
        if (frameId !== null) {
            window.cancelAnimationFrame(frameId);
            frameId = null;
        }
    }

    function drawAll() {
        stages.forEach(function (stage) {
            stage.draw();
        });
    }


    /* ---------- Scroll parallax: the glow behind each section drifts a little as you scroll ---------- */

    var scrollQueued = false;

    function updateParallax() {
        scrollQueued = false;

        if (reduceMotion.matches) {
            return;
        }

        var viewport = window.innerHeight || 1;

        stages.forEach(function (stage) {
            if (!stage.visible) {
                return;
            }

            var rect = stage.element.getBoundingClientRect();
            var progress = (rect.top + rect.height / 2 - viewport / 2) / viewport;
            progress = Math.max(-1.2, Math.min(1.2, progress));
            stage.element.style.setProperty("--tt-par", progress.toFixed(3));
        });
    }

    window.addEventListener("scroll", function () {
        if (!scrollQueued) {
            scrollQueued = true;
            window.requestAnimationFrame(updateParallax);
        }
    }, { passive: true });


    /* ---------- Mouse (never touch) ---------- */

    window.addEventListener("pointermove", function (event) {
        if (event.pointerType === "touch") {
            return;
        }

        pointer.x = event.clientX;
        pointer.y = event.clientY;
        pointer.active = true;
    }, { passive: true });

    root.addEventListener("mouseleave", function () {
        pointer.active = false;
    });


    /* ---------- Set everything up ---------- */

    function addStages(config) {
        document.querySelectorAll(config.selector).forEach(function (element) {
            var stage = createStage(element, config);

            if (stage) {
                stages.push(stage);
            }
        });
    }

    addStages(HERO);
    addStages(SECTION);

    if (!stages.length) {
        return;
    }

    // Only draw sections that are on screen.
    if ("IntersectionObserver" in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                stages.forEach(function (stage) {
                    if (stage.element === entry.target) {
                        stage.visible = entry.isIntersecting;
                    }
                });
            });

            updateParallax();
            start();
        }, { rootMargin: "80px 0px" });

        stages.forEach(function (stage) {
            observer.observe(stage.element);
        });
    } else {
        stages.forEach(function (stage) {
            stage.visible = true;
        });
    }

    // Keep each canvas the size of its section.
    if ("ResizeObserver" in window) {
        var sizer = new ResizeObserver(function (entries) {
            entries.forEach(function (entry) {
                stages.forEach(function (stage) {
                    if (stage.element === entry.target) {
                        stage.resize();
                    }
                });
            });
        });

        stages.forEach(function (stage) {
            sizer.observe(stage.element);
        });
    } else {
        window.addEventListener("resize", function () {
            stages.forEach(function (stage) {
                stage.resize();
            });
        });
    }

    // Pause when the tab is hidden.
    document.addEventListener("visibilitychange", function () {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    // Switching Light / Dark mode: repaint with the new colours straight away.
    new MutationObserver(drawAll).observe(root, { attributes: true, attributeFilter: ["data-theme"] });

    // Respect "reduce motion" even if it is switched on while the page is open.
    function onMotionChange() {
        if (reduceMotion.matches) {
            stop();
            drawAll();
        } else {
            start();
        }
    }

    if (reduceMotion.addEventListener) {
        reduceMotion.addEventListener("change", onMotionChange);
    }

    stages.forEach(function (stage) {
        stage.resize();
    });

    updateParallax();
    start();
})();