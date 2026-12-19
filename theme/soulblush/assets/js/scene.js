/* Soul Blush — immersive scenes: hero carousel, coverflow, spotlight, powders. Needs GSAP + ScrollTrigger. */
(function (w, d) {
	'use strict';
	if (!w.gsap) return;
	var gsap = w.gsap, ST = w.ScrollTrigger;
	var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var coarse = w.matchMedia && w.matchMedia('(pointer: coarse)').matches;
	function $(s, c) { return (c || d).querySelector(s); }
	function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
	function rnd(a, b) { return a + Math.random() * (b - a); }
	function pick(a) { return a[Math.floor(Math.random() * a.length)]; }
	var NS = 'http://www.w3.org/2000/svg';

	/* ---------------------------------------------------------------- */
	/* Floating item factory                                             */
	/* ---------------------------------------------------------------- */
	var KINDS = { mint: 'b-mint', mint2: 'b-mint2', rose: 'b-rose', citrus: 'b-citrus', seed: 'b-seed', spark: 'b-spark', leaf: 'b-leaf', leafd: 'b-leaf-d' };
	var ASPECT = { mint: 1.25, mint2: 1.25, rose: 1.18, citrus: 1, seed: 1.67, spark: 1, leaf: 1.6, leafd: 1.6 };

	function makeItem(kind, layer, x, y, size, depth, opacity) {
		var el = d.createElement('span');
		el.className = 'fl fl--' + layer + (kind === 'spark' ? ' fl--spark' : '');
		el.style.left = x + '%'; el.style.top = y + '%'; el.style.width = size + 'px';
		var inner = d.createElement('span'); inner.className = 'fl__in';
		var svg = d.createElementNS(NS, 'svg'); svg.setAttribute('viewBox', '0 0 100 ' + Math.round(100 * (ASPECT[kind] || 1)));
		svg.style.setProperty('--dur', rnd(5.5, 10).toFixed(1) + 's'); svg.style.setProperty('--del', (-rnd(0, 8)).toFixed(1) + 's');
		var r0 = rnd(-40, 40); svg.style.setProperty('--r0', r0 + 'deg'); svg.style.setProperty('--r1', (r0 + rnd(-22, 22)) + 'deg');
		svg.style.setProperty('--dx', rnd(-14, 14) + 'px'); svg.style.setProperty('--dy', rnd(-26, -8) + 'px');
		var use = d.createElementNS(NS, 'use'); use.setAttribute('href', '#' + KINDS[kind]);
		svg.appendChild(use); inner.appendChild(svg); el.appendChild(inner);
		el._depth = depth; el._op = opacity == null ? 1 : opacity; el._in = inner;
		return el;
	}

	var SLOTS = {
		front: [[-4, 6], [95, 12], [-5, 68], [96, 74], [46, 96], [14, 92]],
		mid: [[9, 28], [19, 60], [83, 26], [76, 62], [29, 16], [69, 14], [6, 74], [91, 52]],
		back: [[24, 42], [73, 44], [16, 12], [85, 10], [51, 6], [36, 80], [63, 82], [3, 46], [94, 40]]
	};
	var SIZES = { front: [150, 250], mid: [64, 112], back: [34, 62] };
	var DEPTH = { front: 70, mid: 30, back: 12 };

	function populate(layers, types, opts) {
		opts = opts || {};
		if (w.innerWidth < 700) { opts.scale = (opts.scale || 1) * .55; }
		var made = [], solid = types.filter(function (t) { return t !== 'spark'; });
		if (!solid.length) solid = ['mint'];
		var plan = [['front', 3], ['mid', 7], ['back', 5]];
		var si = 0;
		plan.forEach(function (pl) {
			var layer = pl[0], n = opts.count ? Math.round(pl[1] * opts.count) : pl[1];
			var slots = SLOTS[layer].slice().sort(function () { return Math.random() - .5; });
			for (var i = 0; i < n && i < slots.length; i++) {
				var k = solid[(si++) % solid.length];
				var sz = rnd(SIZES[layer][0], SIZES[layer][1]) * (k === 'seed' ? .5 : 1) * (opts.scale || 1);
				var el = makeItem(k, layer, slots[i][0] + rnd(-2, 2), slots[i][1] + rnd(-2, 2), sz, DEPTH[layer], layer === 'back' ? .75 : 1);
				layers[layer].appendChild(el); made.push(el);
			}
		});
		for (var s = 0; s < (opts.sparks || 12); s++) {
			var lay = s % 3 ? 'back' : 'mid';
			var e2 = makeItem('spark', lay, rnd(2, 98), rnd(4, 94), rnd(14, 34), DEPTH[lay], 1);
			layers[lay].appendChild(e2); made.push(e2);
		}
		return made;
	}

	function itemsIn(items, delay) {
		if (reduce) { items.forEach(function (e) { gsap.set(e._in, { opacity: e._op }); }); return; }
		items.forEach(function (e) {
			gsap.fromTo(e._in, { scale: 0, opacity: 0, y: 70, rotation: rnd(-60, 60) }, { scale: 1, opacity: e._op, y: 0, rotation: 0, duration: rnd(1, 1.7), ease: 'back.out(1.5)', delay: (delay || 0) + rnd(0, .6) });
		});
	}
	function itemsOut(items) {
		items.forEach(function (e) {
			gsap.to(e._in, { scale: .3, opacity: 0, y: -90, rotation: rnd(-50, 50), duration: .7, ease: 'power2.in', onComplete: function () { if (e.parentNode) e.parentNode.removeChild(e); } });
			if (e._mx) { e._mx = null; }
		});
	}
	function bindParallax(items) {
		items.forEach(function (e) { e._qx = gsap.quickTo(e, 'x', { duration: 1.1, ease: 'power3' }); e._qy = gsap.quickTo(e, 'y', { duration: 1.1, ease: 'power3' }); });
	}
	function moveItems(items, nx, ny) { items.forEach(function (e) { if (e._qx) { e._qx(-nx * e._depth * 2); e._qy(-ny * e._depth * 2); } }); }

	/* ---------------------------------------------------------------- */
	/* HERO                                                              */
	/* ---------------------------------------------------------------- */
	function initScene() {
		var sc = $('[data-scene]'); if (!sc) return;
		var slides = $$('[data-slide]', sc), words = $$('[data-word]', sc), titles = $$('[data-title]', sc), ctas = $$('[data-cta]', sc), strip = $$('[data-strip]', sc);
		var layers = { back: $('[data-layer=back]', sc), mid: $('[data-layer=mid]', sc), front: $('[data-layer=front]', sc) };
		var tintA = $('[data-tint-a]', sc), tintB = $('[data-tint-b]', sc);
		var n = slides.length, cur = 0, busy = false, items = [], auto = null, paused = false, offscreen = false, started = false;

		// split words into chars
		words.forEach(function (wd) {
			var t = wd.textContent; wd.setAttribute('aria-hidden', 'true'); wd.textContent = '';
			t.split('').forEach(function (ch) { var s = d.createElement('span'); s.className = 'c'; s.textContent = ch; wd.appendChild(s); });
		});
		function tintOf(i) { return slides[i].getAttribute('data-tint'); }
		sc.style.setProperty('--tint', tintOf(0));
		tintA.style.setProperty('--tint', tintOf(0));

		function typesOf(i) { return (slides[i].getAttribute('data-items') || 'mint,rose,spark').split(','); }
		function spawn(i) {
			var list = populate(layers, typesOf(i));
			bindParallax(list); return list;
		}

		// initial hidden state (revealed by intro)
		items = spawn(0);
		items.forEach(function (e) { gsap.set(e._in, { opacity: 0 }); });
		gsap.set(slides[0], { autoAlpha: 0, y: 120, scale: .82 });
		gsap.set($$('.c', words[0]), { yPercent: 110 });
		gsap.set(titles[0], { autoAlpha: 0, y: 26 });
		gsap.set(ctas[0], { autoAlpha: 0, y: 20 });
		gsap.set($$('.sb-scene__arrow, .sb-scene__all', sc), { autoAlpha: 0 });
		gsap.set(strip, { autoAlpha: 0, y: 40 });

		function setStrip(i) {
			strip.forEach(function (b, k) {
				b.classList.toggle('is-active', k === i); b.setAttribute('aria-selected', k === i ? 'true' : 'false');
				if (k !== i) gsap.set(b, { '--p': 0 });
			});
			var wrap = strip[i].parentNode, tgt = strip[i].offsetLeft - (wrap.clientWidth - strip[i].offsetWidth) / 2;
			if (wrap.scrollWidth > wrap.clientWidth) wrap.scrollTo({ left: tgt, behavior: 'smooth' });
		}
		function schedule() {
			if (auto) auto.kill();
			gsap.set(strip[cur], { '--p': 0 });
			auto = gsap.to(strip[cur], { '--p': 1, duration: 6.5, ease: 'none', onComplete: function () { go(cur + 1, 1); } });
			if (paused || offscreen || !started) auto.pause();
		}

		function go(to, dir) {
			if (busy) return; to = (to + n) % n; if (to === cur) return;
			busy = true; dir = dir || (to > cur ? 1 : -1);
			var from = cur; cur = to;
			if (auto) auto.kill();
			var tl = gsap.timeline({ onComplete: function () { busy = false; schedule(); } });

			// background tint cross-fade
			tintB.style.setProperty('--tint', tintOf(to));
			tl.to(tintB, { opacity: 1, duration: .9, ease: 'power2.inOut', onComplete: function () { tintA.style.setProperty('--tint', tintOf(to)); sc.style.setProperty('--tint', tintOf(to)); gsap.set(tintB, { opacity: 0 }); } }, 0);

			// product
			slides[from].classList.remove('is-active');
			tl.to(slides[from], { y: -110, scale: .78, rotation: -dir * 8, autoAlpha: 0, duration: .65, ease: 'power3.in' }, 0);
			slides[to].classList.add('is-active');
			tl.fromTo(slides[to], { y: 150, scale: .8, rotation: dir * 10, autoAlpha: 0 }, { y: 0, scale: 1, rotation: 0, autoAlpha: 1, duration: 1.15, ease: 'expo.out' }, .35);

			// words
			words[from].classList.remove('is-active');
			tl.to($$('.c', words[from]), { yPercent: -110, duration: .55, ease: 'power3.in', stagger: .025 }, 0);
			words[to].classList.add('is-active');
			tl.fromTo($$('.c', words[to]), { yPercent: 110 }, { yPercent: 0, duration: .9, ease: 'expo.out', stagger: .04 }, .4);

			// title + cta
			titles[from].classList.remove('is-active'); titles[to].classList.add('is-active');
			ctas[from].classList.remove('is-active'); ctas[to].classList.add('is-active');
			tl.to([titles[from], ctas[from]], { autoAlpha: 0, y: -18, duration: .35, ease: 'power2.in' }, 0)
				.fromTo([titles[to], ctas[to]], { autoAlpha: 0, y: 26 }, { autoAlpha: 1, y: 0, duration: .8, ease: 'power3.out', stagger: .08 }, .5);

			// floating botanicals
			var old = items; itemsOut(old);
			items = spawn(to); itemsIn(items, .35);
			bindTilt(); setStrip(to);
		}

		var tiltX, tiltY;
		function bindTilt() {
			var el = $('[data-tilt-el]', slides[cur]);
			tiltX = gsap.quickTo(el, 'rotationY', { duration: 1.2, ease: 'power3' });
			tiltY = gsap.quickTo(el, 'rotationX', { duration: 1.2, ease: 'power3' });
		}
		bindTilt();

		if (!coarse && !reduce) {
			sc.addEventListener('mousemove', function (e) {
				var r = sc.getBoundingClientRect(), nx = (e.clientX - r.left) / r.width - .5, ny = (e.clientY - r.top) / r.height - .5;
				moveItems(items, nx, ny); if (tiltX) { tiltX(nx * 22); tiltY(-ny * 12); }
			});
			sc.addEventListener('mouseleave', function () { moveItems(items, 0, 0); if (tiltX) { tiltX(0); tiltY(0); } });
		}

		// controls
		$('[data-next]', sc).addEventListener('click', function () { go(cur + 1, 1); });
		$('[data-prev]', sc).addEventListener('click', function () { go(cur - 1, -1); });
		strip.forEach(function (b, i) { b.addEventListener('click', function () { go(i, i > cur ? 1 : -1); }); });
		['mouseenter', 'focusin'].forEach(function (ev) { $('.sb-strip', sc).addEventListener(ev, function () { paused = true; if (auto) auto.pause(); }); });
		['mouseleave', 'focusout'].forEach(function (ev) { $('.sb-strip', sc).addEventListener(ev, function () { paused = false; if (auto && started && !offscreen) auto.resume(); }); });
		sc.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') go(cur + 1, 1); if (e.key === 'ArrowLeft') go(cur - 1, -1); });
		// swipe
		var sx = null; sc.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
		sc.addEventListener('touchend', function (e) { if (sx == null) return; var dx = e.changedTouches[0].clientX - sx; sx = null; if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1); }, { passive: true });
		d.addEventListener('visibilitychange', function () { if (!auto) return; if (d.hidden) auto.pause(); else if (!paused && !offscreen && started) auto.resume(); });

		if (ST) {
			ST.create({ trigger: sc, start: 'top top', end: 'bottom top', onToggle: function (s) { offscreen = !s.isActive; if (auto) { if (offscreen) auto.pause(); else if (!paused && started) auto.resume(); } } });
			if (!reduce) {
				var sv = { trigger: sc, start: 'top top', end: 'bottom top', scrub: true };
				gsap.to(layers.front, { yPercent: -22, ease: 'none', scrollTrigger: sv });
				gsap.to(layers.mid, { yPercent: -10, ease: 'none', scrollTrigger: sv });
				gsap.to(layers.back, { yPercent: 6, ease: 'none', scrollTrigger: sv });
				gsap.to($('.sb-scene__words', sc), { yPercent: 14, ease: 'none', scrollTrigger: sv });
				gsap.to($('[data-stage]', sc), { yPercent: 8, scale: .94, ease: 'none', scrollTrigger: sv });
			}
		}

		function intro() {
			if (started) return; started = true;
			var tl = gsap.timeline({ defaults: { ease: 'expo.out' }, onComplete: schedule });
			tl.to(slides[0], { autoAlpha: 1, y: 0, scale: 1, duration: 1.5 }, 0)
				.to($$('.c', words[0]), { yPercent: 0, duration: 1.2, stagger: .05 }, .2)
				.to(titles[0], { autoAlpha: 1, y: 0, duration: 1 }, .45)
				.to(ctas[0], { autoAlpha: 1, y: 0, duration: 1 }, .6)
				.to($$('.sb-scene__arrow, .sb-scene__all', sc), { autoAlpha: 1, duration: 1 }, .9)
				.to(strip, { autoAlpha: 1, y: 0, duration: 1, stagger: .07 }, .8);
			itemsIn(items, .3);
			setStrip(0);
		}
		if (reduce) { gsap.set([slides[0], titles[0], ctas[0], $$('.sb-scene__arrow, .sb-scene__all', sc), strip], { clearProps: 'all' }); gsap.set($$('.c', words[0]), { yPercent: 0 }); itemsIn(items); started = true; schedule(); setStrip(0); return; }
		if (w.SBRevealed) intro(); else { w.addEventListener('sb:reveal', intro, { once: true }); setTimeout(intro, 6000); }
	}

	/* ---------------------------------------------------------------- */
	/* Coverflow                                                         */
	/* ---------------------------------------------------------------- */
	function initCoverflow() {
		var root = $('[data-cf]'); if (!root) return;
		var track = $('.sb-cf__track', root), its = $$('[data-cf-item]', root), dots = $$('[data-picks] .sb-cf__dots i');
		var idx = Math.min(3, its.length - 1), cw = 300;
		function layout(immediate) {
			cw = its[0].offsetWidth;
			its.forEach(function (it, i) {
				var dd = i - idx, a = Math.abs(dd);
				var vis = a <= 3;
				var step = cw * (w.innerWidth < 700 ? .55 : .6);
				var props = { x: dd * step + (dd ? Math.sign(dd) * cw * .16 : 0), z: -a * 150, rotationY: -Math.max(-1, Math.min(1, dd)) * 38 * Math.min(a, 1.4), scale: 1 - Math.min(a, 3) * .06, opacity: vis ? Math.max(0, 1 - a * .22) : 0, duration: immediate ? 0 : .9, ease: 'expo.out', overwrite: true };
				gsap.to(it, props);
				it.style.zIndex = String(100 - a); it.style.pointerEvents = vis ? '' : 'none';
				it.classList.toggle('is-center', dd === 0);
				$$('a, button', it.querySelector('.sb-cf__cap')).forEach(function (x) { x.tabIndex = dd === 0 ? 0 : -1; });
			});
			dots.forEach(function (dt, i) { dt.classList.toggle('is-on', i === idx); });
		}
		function to(i) { idx = Math.max(0, Math.min(its.length - 1, i)); layout(); }
		layout(true);
		w.addEventListener('resize', function () { layout(true); });
		$('[data-cf-prev]', root).addEventListener('click', function () { to(idx - 1); });
		$('[data-cf-next]', root).addEventListener('click', function () { to(idx + 1); });
		dots.forEach(function (dt, i) { dt.style.cursor = 'pointer'; dt.parentNode.setAttribute('aria-hidden', 'false'); dt.addEventListener('click', function () { to(i); }); });
		its.forEach(function (it, i) {
			$('.sb-cf__media', it).addEventListener('click', function (e) { if (moved) { e.preventDefault(); return; } if (i !== idx) { e.preventDefault(); to(i); } });
		});
		// drag
		var down = false, sx = 0, moved = false;
		track.addEventListener('pointerdown', function (e) { if (e.target.closest('.sb-cf__cap')) return; down = true; moved = false; sx = e.clientX; });
		w.addEventListener('pointermove', function (e) { if (!down) return; var dx = e.clientX - sx; if (Math.abs(dx) > 8) { moved = true; track.classList.add('is-drag'); } if (Math.abs(dx) > 70) { to(idx + (dx < 0 ? 1 : -1)); sx = e.clientX; } });
		w.addEventListener('pointerup', function () { down = false; track.classList.remove('is-drag'); setTimeout(function () { moved = false; }, 30); });
		root.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') to(idx + 1); if (e.key === 'ArrowLeft') to(idx - 1); });
		if (ST && !reduce) gsap.from(root, { y: 100, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: root, start: 'top 85%', once: true } });
	}

	/* ---------------------------------------------------------------- */
	/* Static floating layers (spotlight + powders)                      */
	/* ---------------------------------------------------------------- */
	function initStatic(host, types, opts) {
		if (!host) return;
		var layers = { back: d.createElement('div'), mid: d.createElement('div'), front: d.createElement('div') };
		['back', 'mid', 'front'].forEach(function (k) { layers[k].className = 'sb-layer sb-layer--' + k; host.appendChild(layers[k]); });
		var list = populate(layers, types, opts); bindParallax(list);
		if (ST && !reduce) ST.create({ trigger: host.parentNode, start: 'top 85%', once: true, onEnter: function () { itemsIn(list); } });
		else itemsIn(list);
		if (ST) ST.create({ trigger: host.parentNode, start: 'top bottom', end: 'bottom top', scrub: true, onUpdate: function (s) { gsap.set(layers.front, { yPercent: (.5 - s.progress) * 36 }); gsap.set(layers.mid, { yPercent: (.5 - s.progress) * 16 }); } });
		if (!coarse && !reduce) {
			var root = host.parentNode;
			root.addEventListener('mousemove', function (e) { var r = root.getBoundingClientRect(); moveItems(list, (e.clientX - r.left) / r.width - .5, (e.clientY - r.top) / r.height - .5); });
			root.addEventListener('mouseleave', function () { moveItems(list, 0, 0); });
		}
		return list;
	}

	function initSpot() {
		var sp = $('[data-spot]'); if (!sp) return;
		initStatic($('[data-layer-static]', sp), ['citrus', 'mint', 'citrus', 'mint2', 'citrus'], { sparks: 14, scale: .9 });
		var t = $('[data-spot-tilt]', sp);
		if (!coarse && !reduce && t) {
			var qx = gsap.quickTo(t, 'rotationY', { duration: 1.2, ease: 'power3' }), qy = gsap.quickTo(t, 'rotationX', { duration: 1.2, ease: 'power3' });
			var pn = $('.sb-spot2__panel', sp); pn.style.perspective = '1200px';
			pn.addEventListener('mousemove', function (e) { var r = pn.getBoundingClientRect(); qx(((e.clientX - r.left) / r.width - .5) * 24); qy(-((e.clientY - r.top) / r.height - .5) * 12); });
			pn.addEventListener('mouseleave', function () { qx(0); qy(0); });
		}
		if (ST && !reduce) {
			gsap.from($$('.sb-spot2__calls .c', sp), { opacity: 0, x: function (i) { return i < 3 ? -40 : 40; }, duration: 1, stagger: .12, ease: 'power3.out', scrollTrigger: { trigger: sp, start: 'top 60%', once: true } });
			gsap.from($('.sb-spot2__img', sp), { y: 80, opacity: 0, scale: .9, duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: sp, start: 'top 65%', once: true } });
		}
	}

	function initPowders() {
		var pw = $('[data-pw]'); if (!pw) return;
		initStatic($('[data-layer-static]', pw), ['leaf', 'leafd', 'mint2', 'seed', 'leaf'], { sparks: 10, scale: .85 });
		var views = $$('[data-pw-view]', pw), tabs = $$('[data-pw-tab]', pw), cur = 0, busy = false;
		function show(i) {
			if (i === cur || busy) return; busy = true;
			var a = views[cur], b = views[i], dir = i > cur ? 1 : -1;
			tabs[cur].classList.remove('is-active'); tabs[i].classList.add('is-active'); cur = i;
			var tl = gsap.timeline({ onComplete: function () { busy = false; } });
			tl.to(a.children, { autoAlpha: 0, x: -dir * 50, duration: .4, ease: 'power2.in', stagger: .05 })
				.set(a, { autoAlpha: 0 }).set(b, { autoAlpha: 1 })
				.fromTo($('.sb-pw__orb', b), { autoAlpha: 0, x: dir * 90, rotation: dir * 18, scale: .85 }, { autoAlpha: 1, x: 0, rotation: 0, scale: 1, duration: 1, ease: 'expo.out' })
				.fromTo($$('.sb-pw__info > *', b), { autoAlpha: 0, y: 26 }, { autoAlpha: 1, y: 0, duration: .8, ease: 'power3.out', stagger: .07 }, '<.15');
			a.classList.remove('is-active'); b.classList.add('is-active');
			var wrap = tabs[i].parentNode; if (wrap.scrollWidth > wrap.clientWidth) wrap.scrollTo({ left: tabs[i].offsetLeft - (wrap.clientWidth - tabs[i].offsetWidth) / 2, behavior: 'smooth' });
		}
		tabs.forEach(function (t, i) { t.addEventListener('click', function () { show(i); }); });
		views.forEach(function (v, i) { if (i) gsap.set(v, { autoAlpha: 0 }); });
		if (ST && !reduce) gsap.from($$('.sb-pwstrip__item', pw), { y: 50, opacity: 0, duration: .9, stagger: .07, ease: 'power3.out', scrollTrigger: { trigger: $('.sb-pwstrip', pw), start: 'top 90%', once: true }, clearProps: 'opacity,y' });
	}

	function boot() { initScene(); initCoverflow(); initSpot(); initPowders(); if (ST) ST.refresh(); }
	if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', boot); else boot();
})(window, document);
