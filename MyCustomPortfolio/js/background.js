/* Tech Titans - animated hero background (floating network)
   - Draws slowly drifting dots joined by soft lines.
   - Pauses when the hero is off-screen or the browser tab is hidden.
   - Shows a still picture if the visitor prefers reduced motion. */
(function () {
    "use strict";

    var hero = document.querySelector(".hero-home");
    if (!hero) {
        return;
    }

    var canvas = document.createElement("canvas");
    canvas.className = "hero-network";
    canvas.setAttribute("aria-hidden", "true");
    hero.insertBefore(canvas, hero.firstChild);

    var ctx = canvas.getContext("2d");
    if (!ctx) {
        return;
    }

    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    var nodes = [];
    var width = 0;
    var height = 0;
    var frameId = null;
    var lastTime = 0;
    var heroVisible = true;

    function randomBetween(min, max) {
        return min + Math.random() * (max - min);
    }

    function createNode() {
        return {
            x: randomBetween(0, width),
            y: randomBetween(0, height),
            vx: randomBetween(-0.3, 0.3),
            vy: randomBetween(-0.3, 0.3),
            radius: randomBetween(1.4, 2.8)
        };
    }

    // Fewer dots on small screens keeps phones smooth.
    function targetCount() {
        var count = Math.round((width * height) / 14000);
        return Math.max(16, Math.min(count, width < 600 ? 28 : 70));
    }

    function linkDistance() {
        return width < 600 ? 90 : 135;
    }

    function resize() {
        var rect = hero.getBoundingClientRect();
        var newWidth = Math.round(rect.width);
        var newHeight = Math.round(rect.height);

        if (!newWidth || !newHeight) {
            return;
        }

        if (newWidth === width && newHeight === height) {
            return;
        }

        var scaleX = width ? newWidth / width : 1;
        var scaleY = height ? newHeight / height : 1;

        width = newWidth;
        height = newHeight;

        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        // Keep existing dots (no flicker), just move them to the new size.
        nodes.forEach(function (node) {
            node.x *= scaleX;
            node.y *= scaleY;
        });

        var target = targetCount();
        while (nodes.length > target) {
            nodes.pop();
        }
        while (nodes.length < target) {
            nodes.push(createNode());
        }

        draw();
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);

        var maxDistance = linkDistance();
        var maxSquared = maxDistance * maxDistance;
        var i, j, a, b, dx, dy, distSq, alpha;

        ctx.lineWidth = 1;

        for (i = 0; i < nodes.length; i++) {
            a = nodes[i];

            for (j = i + 1; j < nodes.length; j++) {
                b = nodes[j];
                dx = a.x - b.x;
                dy = a.y - b.y;
                distSq = dx * dx + dy * dy;

                if (distSq < maxSquared) {
                    alpha = (1 - Math.sqrt(distSq) / maxDistance) * 0.2;
                    ctx.strokeStyle = "rgba(8, 102, 223, " + alpha.toFixed(3) + ")";
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();
                }
            }
        }

        ctx.fillStyle = "rgba(22, 128, 255, 0.5)";

        for (i = 0; i < nodes.length; i++) {
            ctx.beginPath();
            ctx.arc(nodes[i].x, nodes[i].y, nodes[i].radius, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function update(step) {
        var margin = 20;

        nodes.forEach(function (node) {
            node.x += node.vx * step;
            node.y += node.vy * step;

            // Dots that leave one edge re-enter from the opposite edge.
            if (node.x < -margin) {
                node.x = width + margin;
            } else if (node.x > width + margin) {
                node.x = -margin;
            }

            if (node.y < -margin) {
                node.y = height + margin;
            } else if (node.y > height + margin) {
                node.y = -margin;
            }
        });
    }

    function tick(time) {
        var step = Math.max(0, Math.min((time - lastTime) / 16.67, 3));
        lastTime = time;

        update(step);
        draw();

        frameId = window.requestAnimationFrame(tick);
    }

    function start() {
        if (frameId !== null || reduceMotion.matches || !heroVisible || document.hidden) {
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

    // Pause when the hero scrolls out of view.
    if ("IntersectionObserver" in window) {
        new IntersectionObserver(function (entries) {
            heroVisible = entries[0].isIntersecting;

            if (heroVisible) {
                start();
            } else {
                stop();
            }
        }).observe(hero);
    }

    // Pause when the tab is hidden.
    document.addEventListener("visibilitychange", function () {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    // Respect "reduce motion" even if it is switched on while the page is open.
    if (reduceMotion.addEventListener) {
        reduceMotion.addEventListener("change", function () {
            if (reduceMotion.matches) {
                stop();
                draw();
            } else {
                start();
            }
        });
    }

    if ("ResizeObserver" in window) {
        new ResizeObserver(resize).observe(hero);
    } else {
        window.addEventListener("resize", resize);
    }

    resize();
    start();
})();