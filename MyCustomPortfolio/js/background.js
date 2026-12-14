/* Tech Titans - animated backgrounds, one style per section
   The homepage hero (drifting dots + soft lines) is the quality reference.
   Every other section gets its own calm effect that suits its content:

   - Home      the original dot network (unchanged)
   - About     slowly moving blue light + a few floating shapes; leans
               gently toward the mouse
   - Team      the same soft dot network as the hero, calmer
   - Skills    faint circuit lines; now and then a small pulse of light
               travels along one and the pad at its end glows
   - Projects  a faint grid that drifts slowly, with a spotlight that
               follows the mouse
   - Services  soft blue light with a few tiny particles slowly rising
   - Contact   quiet ambient light; hovering an icon, button or card sends
               out a soft ripple

   Kept light on purpose
   - One animation loop for the whole page; only sections on screen draw.
   - Few shapes (fewer on phones and slower devices).
   - Canvases cannot be clicked (pointer-events: none).
   - Mouse effects never run on touch screens.
   - "Reduce motion" = one still picture, no movement, no pointer effects.
   - Colours follow Light / Dark mode. */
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

    var NETWORK = {
        density: 30000, maxDots: 30, maxDotsSmall: 12, minDots: 8,
        link: 120, linkSmall: 80, glows: 3
    };

    // Each section gets its own scene.
    var SECTIONS = [
        { selector: "#about",    scene: "about" },
        { selector: "#team",     scene: "network" },
        { selector: "#skills",   scene: "circuit" },
        { selector: "#projects", scene: "grid" },
        { selector: "#services", scene: "rise" },
        { selector: "#contact",  scene: "ambient" }
    ];

    // Colours (as "r, g, b") and strengths for each theme.
    var PALETTE = {
        light: {
            line: "8, 102, 223", dot: "22, 128, 255", glow: "22, 128, 255",
            hero:    { dot: 0.50, line: 0.20, halo: 0.30, cursor: 0.13 },
            section: { dot: 0.34, line: 0.12, halo: 0.20, cursor: 0.11 },
            fx: { blob: 0.13, shape: 0.30, trace: 0.15, pulse: 0.55, grid: 0.075, gridLit: 0.20, spot: 0.16, ripple: 0.34 }
        },
        dark: {
            line: "90, 168, 255", dot: "120, 188, 255", glow: "40, 140, 255",
            hero:    { dot: 0.60, line: 0.22, halo: 0.36, cursor: 0.16 },
            section: { dot: 0.50, line: 0.16, halo: 0.30, cursor: 0.14 },
            fx: { blob: 0.20, shape: 0.34, trace: 0.17, pulse: 0.65, grid: 0.075, gridLit: 0.22, spot: 0.20, ripple: 0.38 }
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

    function createStage(element, config, scene) {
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
            scene: scene,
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

            if (stage.scene !== "network") {
                stage.sceneResize();
                stage.draw();
                return;
            }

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

        stage.networkUpdate = function (step) {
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

        stage.networkDraw = function () {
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

        SCENES[scene](stage);
        return stage;
    }


    /* ---------- The scenes (one per kind of section) ---------- */

    var clock = 0;               // milliseconds, updated by the loop (0 = still picture)

    function fxColours() {
        return PALETTE[themeName()];
    }

    // The mouse position inside a section, or null when it is not over it.
    function localPointer(stage) {
        if (!pointer.active || reduceMotion.matches || !stage.visible) {
            return null;
        }

        var rect = stage.rect || stage.element.getBoundingClientRect();
        return { x: pointer.x - rect.left, y: pointer.y - rect.top, rect: rect };
    }

    // A tiny repeatable random number from two whole numbers (so shapes do not jump on resize).
    function hash(a, b, c) {
        var h = (a * 374761393 + b * 668265263 + (c || 0) * 2147483647) | 0;
        h = (h ^ (h >>> 13)) * 1274126177;
        h = h ^ (h >>> 16);
        return ((h >>> 0) % 100000) / 100000;
    }

    var SCENES = {

        /* HOME + TEAM: the original drifting dots and soft lines */
        network: function (stage) {
            stage.sceneResize = function () {};
            stage.update = stage.networkUpdate;
            stage.draw = stage.networkDraw;
        },

        /* ABOUT: slow moving light and a few floating shapes.
           The whole picture leans a little toward the mouse. */
        about: function (stage) {
            var blobs = [
                { x: 0.18, y: 0.28, r: 0.42, sx: 0.00011, sy: 0.00008, p: 0.0 },
                { x: 0.82, y: 0.55, r: 0.36, sx: 0.00009, sy: 0.00012, p: 2.1 },
                { x: 0.45, y: 0.90, r: 0.40, sx: 0.00010, sy: 0.00007, p: 4.2 }
            ];
            var shapes = [];
            var lean = { x: 0, y: 0 };

            stage.sceneResize = function () {
                var count = stage.width < 600 ? 4 : 7;

                if (lowPower) {
                    count = Math.max(3, Math.round(count * 0.6));
                }

                shapes.length = 0;

                for (var i = 0; i < count; i++) {
                    shapes.push({
                        x: hash(i, 1, 11) * stage.width,
                        y: hash(i, 2, 11) * stage.height,
                        size: 7 + hash(i, 3, 11) * 14,
                        kind: i % 3,                       // ring, dot, diamond
                        rise: 0.010 + hash(i, 4, 11) * 0.014,   // pixels per millisecond (very slow)
                        sway: 10 + hash(i, 5, 11) * 18,
                        phase: hash(i, 6, 11) * 6.28,
                        depth: 0.6 + hash(i, 7, 11) * 0.9
                    });
                }
            };

            stage.update = function (step) {
                var p = localPointer(stage);
                var tx = 0;
                var ty = 0;

                if (p && p.x > 0 && p.x < stage.width && p.y > 0 && p.y < stage.height) {
                    tx = (p.x / stage.width - 0.5) * 2;
                    ty = (p.y / stage.height - 0.5) * 2;
                }

                lean.x += (tx - lean.x) * Math.min(0.04 * step, 1);
                lean.y += (ty - lean.y) * Math.min(0.04 * step, 1);

                shapes.forEach(function (shape) {
                    shape.y -= shape.rise * 16.67 * step;

                    if (shape.y < -30) {
                        shape.y = stage.height + 30;
                    }
                });
            };

            stage.draw = function () {
                var theme = fxColours();
                var fx = theme.fx;
                var ctx = stage.ctx;
                var sprite = glowSprite(theme.glow);
                var longest = Math.max(stage.width, stage.height);

                ctx.clearRect(0, 0, stage.width, stage.height);

                // Soft light that slowly wanders
                ctx.globalAlpha = fx.blob;
                blobs.forEach(function (blob) {
                    var size = blob.r * longest * 2;
                    var x = blob.x * stage.width + Math.sin(clock * blob.sx + blob.p) * 70 + lean.x * 26;
                    var y = blob.y * stage.height + Math.cos(clock * blob.sy + blob.p) * 50 + lean.y * 20;
                    ctx.drawImage(sprite, x - size / 2, y - size / 2, size, size);
                });
                ctx.globalAlpha = 1;

                // Floating shapes
                ctx.lineWidth = 1.2;
                ctx.strokeStyle = "rgba(" + theme.line + ", " + fx.shape + ")";
                ctx.fillStyle = "rgba(" + theme.dot + ", " + (fx.shape * 0.8) + ")";

                shapes.forEach(function (shape) {
                    var x = shape.x + Math.sin(clock * 0.0004 + shape.phase) * shape.sway + lean.x * 16 * shape.depth;
                    var y = shape.y + lean.y * 12 * shape.depth;

                    ctx.beginPath();

                    if (shape.kind === 0) {
                        ctx.arc(x, y, shape.size, 0, Math.PI * 2);
                        ctx.stroke();
                    } else if (shape.kind === 1) {
                        ctx.arc(x, y, shape.size * 0.28, 0, Math.PI * 2);
                        ctx.fill();
                    } else {
                        ctx.moveTo(x, y - shape.size);
                        ctx.lineTo(x + shape.size, y);
                        ctx.lineTo(x, y + shape.size);
                        ctx.lineTo(x - shape.size, y);
                        ctx.closePath();
                        ctx.stroke();
                    }
                });
            };
        },

        /* SKILLS: faint circuit traces. Sometimes a small pulse of light runs
           along one trace and the pad at its end glows. No mouse effect, so
           it never competes with the skill bars. */
        circuit: function (stage) {
            var CELL = 76;
            var traces = [];
            var pulses = [];
            var nextPulse = 0;

            function addTrace(col, row) {
                var h = hash(col, row, 5);

                if (h > 0.085) {
                    return;
                }

                // On wide screens keep the busy middle clear: traces live mostly at the sides.
                var x0 = col * CELL;
                if (stage.width > 1000 && x0 > stage.width * 0.26 && x0 < stage.width * 0.74) {
                    return;
                }

                var horizontal = hash(col, row, 6) > 0.5;
                var sign = hash(col, row, 7) > 0.5 ? 1 : -1;
                var flip = hash(col, row, 8) > 0.5 ? 1 : -1;
                var a = 1 + Math.floor(hash(col, row, 9) * 3);
                var b = 1 + Math.floor(hash(col, row, 10) * 2);
                var x = x0;
                var y = row * CELL;
                var pts = [{ x: x, y: y }];

                if (horizontal) {
                    x += sign * a * CELL; pts.push({ x: x, y: y });
                    x += sign * CELL * 0.6; y += flip * CELL * 0.6; pts.push({ x: x, y: y });
                    x += sign * b * CELL; pts.push({ x: x, y: y });
                } else {
                    y += sign * a * CELL; pts.push({ x: x, y: y });
                    x += flip * CELL * 0.6; y += sign * CELL * 0.6; pts.push({ x: x, y: y });
                    y += sign * b * CELL; pts.push({ x: x, y: y });
                }

                var length = 0;
                var cum = [0];

                for (var i = 1; i < pts.length; i++) {
                    length += Math.hypot(pts[i].x - pts[i - 1].x, pts[i].y - pts[i - 1].y);
                    cum.push(length);
                }

                traces.push({ pts: pts, cum: cum, length: length, flare: 0 });
            }

            stage.sceneResize = function () {
                traces.length = 0;
                pulses.length = 0;

                var cols = Math.ceil(stage.width / CELL) + 1;
                var rows = Math.ceil(stage.height / CELL) + 1;

                for (var c = 0; c < cols; c++) {
                    for (var r = 0; r < rows; r++) {
                        addTrace(c, r);
                    }
                }
            };

            function pointAt(trace, d) {
                var i = 1;

                while (i < trace.cum.length - 1 && trace.cum[i] < d) {
                    i++;
                }

                var seg = trace.cum[i] - trace.cum[i - 1] || 1;
                var t = Math.max(0, Math.min(1, (d - trace.cum[i - 1]) / seg));

                return {
                    x: trace.pts[i - 1].x + (trace.pts[i].x - trace.pts[i - 1].x) * t,
                    y: trace.pts[i - 1].y + (trace.pts[i].y - trace.pts[i - 1].y) * t
                };
            }

            stage.update = function (step) {
                var dt = step * 16.67;

                if (clock > nextPulse && pulses.length < 2 && traces.length) {
                    pulses.push({ trace: traces[Math.floor(Math.random() * traces.length)], d: 0 });
                    nextPulse = clock + 1800 + Math.random() * 2600;
                }

                for (var i = pulses.length - 1; i >= 0; i--) {
                    pulses[i].d += dt * 0.08;     // about 80 pixels per second

                    if (pulses[i].d >= pulses[i].trace.length) {
                        pulses[i].trace.flare = 1;
                        pulses.splice(i, 1);
                    }
                }

                traces.forEach(function (trace) {
                    if (trace.flare > 0) {
                        trace.flare = Math.max(0, trace.flare - dt / 1400);
                    }
                });
            };

            stage.draw = function () {
                var theme = fxColours();
                var fx = theme.fx;
                var ctx = stage.ctx;
                var sprite = glowSprite(theme.glow);

                ctx.clearRect(0, 0, stage.width, stage.height);

                // All the traces in one stroke
                ctx.lineWidth = 1.2;
                ctx.lineJoin = "round";
                ctx.strokeStyle = "rgba(" + theme.line + ", " + fx.trace + ")";
                ctx.beginPath();

                traces.forEach(function (trace) {
                    ctx.moveTo(trace.pts[0].x, trace.pts[0].y);

                    for (var i = 1; i < trace.pts.length; i++) {
                        ctx.lineTo(trace.pts[i].x, trace.pts[i].y);
                    }
                });

                ctx.stroke();

                // Pads at both ends of each trace (the end pad glows after a pulse arrives)
                ctx.lineWidth = 1.2;

                traces.forEach(function (trace) {
                    var start = trace.pts[0];
                    var end = trace.pts[trace.pts.length - 1];

                    ctx.fillStyle = "rgba(" + theme.dot + ", " + (fx.trace * 1.8) + ")";
                    ctx.beginPath();
                    ctx.arc(start.x, start.y, 2.4, 0, Math.PI * 2);
                    ctx.fill();

                    ctx.strokeStyle = "rgba(" + theme.line + ", " + (fx.trace * 2.2) + ")";
                    ctx.beginPath();
                    ctx.arc(end.x, end.y, 4.5, 0, Math.PI * 2);
                    ctx.stroke();

                    if (trace.flare > 0) {
                        ctx.globalAlpha = fx.pulse * trace.flare * 0.8;
                        ctx.drawImage(sprite, end.x - 24, end.y - 24, 48, 48);
                        ctx.globalAlpha = 1;
                    }
                });

                // Travelling pulses: a short fading tail and a glowing head
                pulses.forEach(function (pulse) {
                    var tail = 46;
                    var from = Math.max(0, pulse.d - tail);
                    var last = pointAt(pulse.trace, from);
                    var steps = 6;

                    ctx.lineWidth = 1.8;

                    for (var i = 1; i <= steps; i++) {
                        var d = from + (pulse.d - from) * (i / steps);
                        var p = pointAt(pulse.trace, d);

                        ctx.strokeStyle = "rgba(" + theme.dot + ", " + (fx.pulse * (i / steps)) + ")";
                        ctx.beginPath();
                        ctx.moveTo(last.x, last.y);
                        ctx.lineTo(p.x, p.y);
                        ctx.stroke();
                        last = p;
                    }

                    ctx.globalAlpha = fx.pulse;
                    ctx.drawImage(sprite, last.x - 14, last.y - 14, 28, 28);
                    ctx.globalAlpha = 1;
                });
            };
        },

        /* PROJECTS: a faint grid that drifts slowly. Near the mouse the grid
           lights up inside a soft spotlight. */
        grid: function (stage) {
            var GAP = 56;
            var spot = { x: 0, y: 0, alpha: 0 };

            stage.sceneResize = function () {};

            stage.update = function (step) {
                var p = localPointer(stage);
                var inside = !!p && p.x > -80 && p.x < stage.width + 80 && p.y > -80 && p.y < stage.height + 80;

                if (inside) {
                    if (spot.alpha < 0.02) {
                        spot.x = p.x;
                        spot.y = p.y;
                    } else {
                        spot.x += (p.x - spot.x) * Math.min(0.16 * step, 1);
                        spot.y += (p.y - spot.y) * Math.min(0.16 * step, 1);
                    }
                }

                spot.alpha += ((inside ? 1 : 0) - spot.alpha) * Math.min(0.1 * step, 1);
            };

            function gridPath(ctx, offset) {
                ctx.beginPath();

                for (var x = -offset; x <= stage.width + GAP; x += GAP) {
                    ctx.moveTo(x + 0.5, 0);
                    ctx.lineTo(x + 0.5, stage.height);
                }

                for (var y = -offset; y <= stage.height + GAP; y += GAP) {
                    ctx.moveTo(0, y + 0.5);
                    ctx.lineTo(stage.width, y + 0.5);
                }
            }

            stage.draw = function () {
                var theme = fxColours();
                var fx = theme.fx;
                var ctx = stage.ctx;
                var offset = (clock * 0.004) % GAP;      // about 4 pixels per second

                ctx.clearRect(0, 0, stage.width, stage.height);
                ctx.lineWidth = 1;

                ctx.strokeStyle = "rgba(" + theme.line + ", " + fx.grid + ")";
                gridPath(ctx, offset);
                ctx.stroke();

                if (spot.alpha > 0.01) {
                    var radius = 200;

                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(spot.x, spot.y, radius, 0, Math.PI * 2);
                    ctx.clip();

                    // Brighter grid only inside the spotlight, fading out toward its edge
                    ctx.globalAlpha = spot.alpha;
                    ctx.strokeStyle = "rgba(" + theme.line + ", " + fx.gridLit + ")";
                    gridPath(ctx, offset);
                    ctx.stroke();
                    ctx.restore();

                    ctx.globalAlpha = fx.spot * spot.alpha;
                    ctx.drawImage(glowSprite(theme.glow), spot.x - 230, spot.y - 230, 460, 460);
                    ctx.globalAlpha = 1;
                }
            };
        },

        /* SERVICES: soft blue light and a few tiny particles that slowly rise
           and twinkle. Cards keep the attention, so it stays very faint. */
        rise: function (stage) {
            var blobs = [
                { x: 0.12, y: 0.70, r: 0.38, sx: 0.00008, sy: 0.00006, p: 0.6 },
                { x: 0.88, y: 0.30, r: 0.36, sx: 0.00007, sy: 0.00009, p: 2.9 }
            ];
            var motes = [];

            stage.sceneResize = function () {
                var count = stage.width < 600 ? 9 : 18;

                if (lowPower) {
                    count = Math.round(count * 0.6);
                }

                motes.length = 0;

                for (var i = 0; i < count; i++) {
                    motes.push({
                        x: hash(i, 1, 21) * stage.width,
                        y: hash(i, 2, 21) * stage.height,
                        size: 1.3 + hash(i, 3, 21) * 1.9,
                        rise: 0.012 + hash(i, 4, 21) * 0.02,      // pixels per millisecond
                        sway: 6 + hash(i, 5, 21) * 14,
                        phase: hash(i, 6, 21) * 6.28,
                        glow: hash(i, 7, 21) > 0.7
                    });
                }
            };

            stage.update = function (step) {
                motes.forEach(function (mote) {
                    mote.y -= mote.rise * 16.67 * step;

                    if (mote.y < -20) {
                        mote.y = stage.height + 20;
                    }
                });
            };

            stage.draw = function () {
                var theme = fxColours();
                var fx = theme.fx;
                var ctx = stage.ctx;
                var sprite = glowSprite(theme.glow);
                var longest = Math.max(stage.width, stage.height);

                ctx.clearRect(0, 0, stage.width, stage.height);

                ctx.globalAlpha = fx.blob;
                blobs.forEach(function (blob) {
                    var size = blob.r * longest * 2;
                    var x = blob.x * stage.width + Math.sin(clock * blob.sx + blob.p) * 70;
                    var y = blob.y * stage.height + Math.cos(clock * blob.sy + blob.p) * 45;
                    ctx.drawImage(sprite, x - size / 2, y - size / 2, size, size);
                });
                ctx.globalAlpha = 1;

                motes.forEach(function (mote) {
                    var x = mote.x + Math.sin(clock * 0.0005 + mote.phase) * mote.sway;
                    var twinkle = 0.65 + 0.35 * Math.sin(clock * 0.0012 + mote.phase * 2);

                    if (mote.glow) {
                        ctx.globalAlpha = fx.shape * 0.7 * twinkle;
                        ctx.drawImage(sprite, x - 14, mote.y - 14, 28, 28);
                    }

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "rgba(" + theme.dot + ", " + (fx.shape * 1.4 * twinkle).toFixed(3) + ")";
                    ctx.beginPath();
                    ctx.arc(x, mote.y, mote.size, 0, Math.PI * 2);
                    ctx.fill();
                });
            };
        },

        /* CONTACT: calm ambient light. Hovering an icon, button or card sends
           out a soft ripple. Quietest section on purpose. */
        ambient: function (stage) {
            var blobs = [
                { x: 0.20, y: 0.35, r: 0.40, sx: 0.00007, sy: 0.00006, p: 1.0 },
                { x: 0.80, y: 0.70, r: 0.38, sx: 0.00006, sy: 0.00008, p: 3.5 }
            ];
            var ripples = [];

            stage.sceneResize = function () {};

            stage.ripple = function (clientX, clientY) {
                if (reduceMotion.matches || ripples.length > 5) {
                    return;
                }

                var rect = stage.element.getBoundingClientRect();
                var x = clientX - rect.left;
                var y = clientY - rect.top;

                ripples.push({ x: x, y: y, born: clock, delay: 0 });
                ripples.push({ x: x, y: y, born: clock, delay: 260 });
            };

            stage.update = function () {
                for (var i = ripples.length - 1; i >= 0; i--) {
                    if (clock - ripples[i].born - ripples[i].delay > 1600) {
                        ripples.splice(i, 1);
                    }
                }
            };

            stage.draw = function () {
                var theme = fxColours();
                var fx = theme.fx;
                var ctx = stage.ctx;
                var sprite = glowSprite(theme.glow);
                var longest = Math.max(stage.width, stage.height);

                ctx.clearRect(0, 0, stage.width, stage.height);

                ctx.globalAlpha = fx.blob * 0.9;
                blobs.forEach(function (blob) {
                    var size = blob.r * longest * 2;
                    var x = blob.x * stage.width + Math.sin(clock * blob.sx + blob.p) * 60;
                    var y = blob.y * stage.height + Math.cos(clock * blob.sy + blob.p) * 40;
                    ctx.drawImage(sprite, x - size / 2, y - size / 2, size, size);
                });
                ctx.globalAlpha = 1;

                ctx.lineWidth = 1.5;

                ripples.forEach(function (ripple) {
                    var t = (clock - ripple.born - ripple.delay) / 1600;

                    if (t < 0 || t > 1) {
                        return;
                    }

                    var eased = 1 - Math.pow(1 - t, 3);
                    ctx.strokeStyle = "rgba(" + theme.dot + ", " + (fx.ripple * (1 - t)).toFixed(3) + ")";
                    ctx.beginPath();
                    ctx.arc(ripple.x, ripple.y, 12 + eased * 110, 0, Math.PI * 2);
                    ctx.stroke();
                });
            };

            // Ripple when the mouse arrives on something you can click or read
            stage.element.addEventListener("pointerover", function (event) {
                if (event.pointerType === "touch") {
                    return;
                }

                var target = event.target.closest ? event.target.closest(".contact-icon-links a, .contact-team-row, .contact-team-actions a, .contact-submit-btn") : null;

                if (!target || (event.relatedTarget && target.contains(event.relatedTarget))) {
                    return;
                }

                var box = target.getBoundingClientRect();
                stage.ripple(box.left + box.width / 2, box.top + box.height / 2);
            });
        }
    };


    /* ---------- The single animation loop ---------- */

    function anyVisible() {
        return stages.some(function (stage) {
            return stage.visible;
        });
    }

    function tick(time) {
        clock = time;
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

    function addStages(config, scene) {
        document.querySelectorAll(config.selector).forEach(function (element) {
            var stage = createStage(element, config, scene);

            if (stage) {
                stages.push(stage);
            }
        });
    }

    addStages(HERO, "network");

    SECTIONS.forEach(function (section) {
        addStages({
            selector: section.selector,
            className: "section-network",
            density: NETWORK.density, maxDots: NETWORK.maxDots, maxDotsSmall: NETWORK.maxDotsSmall,
            minDots: NETWORK.minDots, link: NETWORK.link, linkSmall: NETWORK.linkSmall, glows: NETWORK.glows
        }, section.scene);
    });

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