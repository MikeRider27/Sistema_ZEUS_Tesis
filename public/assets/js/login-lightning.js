/*
 * Sistema ZEUS — login storm.
 *
 * Procedural cloud-to-ground lightning drawn on a canvas, following how a
 * real strike looks:
 *   1. stepped leader: a faint, branching channel works its way down;
 *   2. return stroke: when it touches the ground the whole channel (and its
 *      branches) lights up white-hot with a blue glow and the sky flashes;
 *   3. restrikes: the channel flickers two or three times, then fades.
 * Every strike has a new random shape. Some land close (thick, bright) and
 * some far away (thin, dim, smaller flash), which gives the scene depth.
 */
(function () {
    'use strict';

    var canvas = document.querySelector('.zl-canvas');
    var flash = document.querySelector('.zl-flash');
    if (!canvas || !canvas.getContext) return;

    var ctx = canvas.getContext('2d');
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var W = 0, H = 0, DPR = 1;

    function resize() {
        var r = canvas.getBoundingClientRect();
        DPR = Math.min(window.devicePixelRatio || 1, 2);
        W = r.width; H = r.height;
        canvas.width = Math.round(W * DPR);
        canvas.height = Math.round(H * DPR);
        ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
    }

    function rand(a, b) { return a + Math.random() * (b - a); }

    function gauss() { // roughly normal, mean 0, sd ~1
        return (Math.random() + Math.random() + Math.random() + Math.random() - 2) * 1.7;
    }

    /* ---------- geometry ---------- */

    // A channel is a random walk biased downwards (and towards a target x).
    function walk(x, y, opts, depth, out) {
        var pts = [{ x: x, y: y }];
        var dir = opts.dir || 0;            // sideways bias for branches
        var len = 0;
        var maxLen = opts.maxLen || Infinity;
        var step = opts.step;

        while (y < opts.groundY && len < maxLen) {
            var dy = rand(step * .55, step * 1.25);
            var pull = opts.targetX !== undefined ? (opts.targetX - x) * .025 : 0;
            var dx = gauss() * step * .55 + dir * step * .6 + pull;
            x += dx; y += dy;
            len += Math.sqrt(dx * dx + dy * dy);
            pts.push({ x: x, y: y });

            // fork into a branch now and then (fewer the deeper we are)
            if (depth < 3 && Math.random() < (depth === 0 ? .09 : .05)) {
                walk(x, y, {
                    groundY: opts.groundY,
                    step: step * .8,
                    dir: (Math.random() < .5 ? -1 : 1) * rand(.6, 1.4),
                    maxLen: rand(40, 220) / (depth + 1) * opts.scale,
                    scale: opts.scale
                }, depth + 1, out);
            }
        }

        out.push({ pts: pts, depth: depth });
    }

    function makeStrike() {
        var far = Math.random() < .35;
        var scale = far ? rand(.45, .65) : rand(.9, 1.15);
        // keep strikes on the right side, the copy lives on the left
        var x0 = W * (far ? rand(.62, .95) : rand(.6, .88));
        var groundY = far ? H * rand(.72, .82) : H + 10;
        var channels = [];

        walk(x0, -10, {
            groundY: groundY,
            step: 14 * scale,
            targetX: x0 + rand(-.12, .12) * W,
            scale: scale
        }, 0, channels);

        // main channel first so the leader reveals it in order
        channels.sort(function (a, b) { return a.depth - b.depth; });
        var main = channels[0].pts;

        return {
            channels: channels,
            far: far,
            scale: scale,
            ground: main[main.length - 1],
            groundY: groundY,
            born: performance.now(),
            leaderMs: rand(170, 280),
            // intensity over time after the return stroke: [ms, level]
            flicker: makeFlicker()
        };
    }

    function makeFlicker() {
        var f = [[0, 1], [55, .25]];
        var t = 55, n = 1 + Math.floor(Math.random() * 3);
        for (var i = 0; i < n; i++) {
            t += rand(40, 110); f.push([t, rand(.7, 1)]);
            t += rand(35, 70);  f.push([t, rand(.15, .35)]);
        }
        t += rand(40, 80); f.push([t, .55]);
        t += rand(350, 550); f.push([t, 0]);
        return f;
    }

    function levelAt(flicker, ms) {
        for (var i = 1; i < flicker.length; i++) {
            if (ms < flicker[i][0]) {
                var a = flicker[i - 1], b = flicker[i];
                // hard steps for the strobing, smooth only for the final fade
                return i === flicker.length - 1 ? a[1] + (b[1] - a[1]) * ((ms - a[0]) / (b[0] - a[0])) : a[1];
            }
        }
        return 0;
    }

    /* ---------- drawing ---------- */

    function strokePath(pts, upToY) {
        ctx.beginPath();
        ctx.moveTo(pts[0].x, pts[0].y);
        for (var i = 1; i < pts.length; i++) {
            if (pts[i].y > upToY) break;
            ctx.lineTo(pts[i].x, pts[i].y);
        }
        ctx.stroke();
    }

    function drawChannels(s, upToY, level, leader) {
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        for (var i = s.channels.length - 1; i >= 0; i--) {
            var c = s.channels[i];
            var w = (c.depth === 0 ? 1 : c.depth === 1 ? .5 : .3) * s.scale;
            var a = level * (c.depth === 0 ? 1 : c.depth === 1 ? .75 : .5) * (s.far ? .7 : 1);
            if (leader) { a *= .45; w *= .6; }

            // wide blue glow, tighter light-blue glow, white-hot core
            ctx.shadowColor = 'rgba(80, 170, 235, 1)';
            ctx.shadowBlur = 28 * s.scale;
            ctx.strokeStyle = 'rgba(60, 141, 188, ' + (a * .45) + ')';
            ctx.lineWidth = 9 * w;
            strokePath(c.pts, upToY);

            ctx.shadowBlur = 10 * s.scale;
            ctx.strokeStyle = 'rgba(166, 220, 255, ' + (a * .9) + ')';
            ctx.lineWidth = 3.6 * w;
            strokePath(c.pts, upToY);

            ctx.shadowBlur = 0;
            ctx.strokeStyle = 'rgba(255, 255, 255, ' + a + ')';
            ctx.lineWidth = Math.max(1.6 * w, .6);
            strokePath(c.pts, upToY);
        }
    }

    function drawImpact(s, level) {
        if (s.far) return;
        var g = ctx.createRadialGradient(s.ground.x, H, 0, s.ground.x, H, 160 * s.scale);
        g.addColorStop(0, 'rgba(255, 255, 255, ' + (.85 * level) + ')');
        g.addColorStop(.25, 'rgba(166, 220, 255, ' + (.45 * level) + ')');
        g.addColorStop(1, 'rgba(60, 141, 188, 0)');
        ctx.fillStyle = g;
        ctx.fillRect(s.ground.x - 200, H - 200, 400, 200);
    }

    function setFlash(level, s) {
        if (!flash) return;
        var x = s ? (s.ground.x / W * 100).toFixed(1) : 75;
        flash.style.background = 'radial-gradient(ellipse at ' + x + '% 30%, rgba(214, 240, 255, .55) 0%, rgba(60, 141, 188, .25) 35%, rgba(60, 141, 188, 0) 75%)';
        flash.style.opacity = level;
    }

    /* ---------- loop ---------- */

    var strike = null, nextAt = 0;

    function frame(now) {
        // panel hidden (mobile layout): idle until it is visible again
        if (!W || !H) { requestAnimationFrame(frame); return; }

        ctx.clearRect(0, 0, W, H);

        if (!strike && now >= nextAt) strike = makeStrike();

        if (strike) {
            var age = now - strike.born;

            if (age < strike.leaderMs) {
                // stepped leader creeping down
                var y = (age / strike.leaderMs) * strike.groundY;
                drawChannels(strike, y, 1, true);
                setFlash(.08, strike);
            } else {
                var ms = age - strike.leaderMs;
                var level = levelAt(strike.flicker, ms);
                if (level <= 0 && ms > 200) {
                    strike = null;
                    setFlash(0);
                    // sometimes a quick follow-up strike, otherwise a pause
                    nextAt = now + (Math.random() < .25 ? rand(250, 700) : rand(2200, 5200));
                } else {
                    drawChannels(strike, Infinity, level, false);
                    drawImpact(strike, level);
                    setFlash(level * (strike.far ? .45 : 1), strike);
                }
            }
        }

        requestAnimationFrame(frame);
    }

    function drawStatic() {
        // reduced motion: one still strike, no flashing
        ctx.clearRect(0, 0, W, H);
        var s = makeStrike();
        s.far = false;
        drawChannels(s, Infinity, .9, false);
        drawImpact(s, .6);
        setFlash(.35, s);
    }

    resize();
    window.addEventListener('resize', function () {
        resize();
        if (reduceMotion) drawStatic();
    });

    if (reduceMotion) {
        drawStatic();
    } else {
        nextAt = performance.now() + 400;
        requestAnimationFrame(frame);
    }
})();
