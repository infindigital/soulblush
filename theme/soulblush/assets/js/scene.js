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
	/* HERO: pinned, scroll-driven colour story                          */
	/* ---------------------------------------------------------------- */
	function hex(h) { h = h.replace('#', ''); return [0, 2, 4].map(function (i) { return parseInt(h.substr(i, 2), 16); }); }
	function initHero() {
		var sec = $('[data-hero2]'); if (!sec) return;
		var pin = $('[data-pin]', sec), cards = $$('[data-card]', sec), idxBtns = $$('[data-idx]', sec), bar = $('[data-bar]', sec), cur = $('[data-cur]', sec);
		var wrap = $('[data-cards]', sec), n = cards.length;
		var cols = cards.map(function (c, i) { return hex(sec.getAttribute('data-bg-' + i) || window.getComputedStyle(sec).getPropertyValue('--bg').trim() || '#f8e8a2'); });
		// colours come from the markup (data-bg on each card tag list)
		var bgs = (sec.getAttribute('data-bgs') || '').split(',').filter(Boolean).map(hex);
		if (bgs.length === n) cols = bgs;
		var state = { p: 0 }, activeIdx = -1;

		function render(p) {
			var cw = wrap.offsetWidth;
			cards.forEach(function (c, i) {
				var q = i - p, x, sc, o, y = 0;
				if (q >= 0) { x = q * cw * .68; sc = 1 - q * .1; y = q * 16; o = q > 2.3 ? 0 : 1; }
				else { x = q * cw * .45; sc = 1 + q * .06; o = Math.max(0, 1 + q * 1.7); y = q * -30; }
				gsap.set(c, { x: x, y: y, scale: Math.max(.6, sc), opacity: o, zIndex: Math.round(100 - Math.abs(q) * 10 - (q > 0 ? 0 : 5)), filter: 'brightness(' + (1 - Math.min(Math.abs(q), 2) * .08) + ')' });
				var tag = c.querySelector('.sb-h2card__tag'); tag.style.opacity = Math.max(0, 1 - Math.abs(q) * 1.6); tag.style.pointerEvents = Math.abs(q) < .4 ? 'auto' : 'none';
			});
			var f = Math.floor(Math.max(0, Math.min(n - 1, p))), t = Math.max(0, Math.min(1, p - f)), a = cols[f], b = cols[Math.min(n - 1, f + 1)];
			var col = 'rgb(' + [0, 1, 2].map(function (k) { return Math.round(a[k] + (b[k] - a[k]) * t); }).join(',') + ')';
			sec.style.setProperty('--bg', col);
			if (bar) bar.style.transform = 'scaleX(' + (n > 1 ? p / (n - 1) : 1) + ')';
			var ai = Math.round(p);
			if (ai !== activeIdx) { activeIdx = ai; idxBtns.forEach(function (b2, i) { b2.classList.toggle('is-active', i === ai); }); if (cur) cur.textContent = ('0' + (ai + 1)).slice(-2); }
		}
		render(0);
		w.addEventListener('resize', function () { render(state.p); });

		var intro = function () {
			if (reduce) return;
			gsap.from($$('[data-in]', sec), { opacity: 0, y: 34, duration: 1.1, stagger: .1, ease: 'expo.out' });
			gsap.from(cards[0], { y: 90, opacity: 0, duration: 1.4, ease: 'expo.out' });
			gsap.from(cards.slice(1), { opacity: 0, duration: 1.2, delay: .6, ease: 'power2.out', clearProps: 'none' });
		};
		if (w.SBRevealed) intro(); else w.addEventListener('sb:reveal', intro, { once: true });

		if (!ST || reduce) { cards.slice(1).forEach(function (c) { c.style.display = 'none'; }); return; }
		var dist = function () { return (n - 1) * Math.max(380, w.innerHeight * .55); };
		var st = ST.create({
			trigger: sec, start: 'top top', end: function () { return '+=' + dist(); }, pin: pin, pinSpacing: true, anticipatePin: 1, invalidateOnRefresh: true,
			snap: { snapTo: 1 / (n - 1), duration: { min: .25, max: .7 }, delay: .08, ease: 'power2.inOut' },
			onUpdate: function (self) { gsap.to(state, { p: self.progress * (n - 1), duration: .55, ease: 'power3.out', overwrite: true, onUpdate: function () { render(state.p); } }); }
		});
		idxBtns.forEach(function (b, i) { b.addEventListener('click', function () { var y = st.start + (st.end - st.start) * (i / (n - 1)); w.scrollTo({ top: y, behavior: 'smooth' }); }); });
		cards.forEach(function (c, i) { c.addEventListener('click', function (e) { if (Math.abs(i - state.p) > .5 && !e.target.closest('a')) { var y = st.start + (st.end - st.start) * (i / (n - 1)); w.scrollTo({ top: y, behavior: 'smooth' }); } }); });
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

	function boot() { initHero(); initCoverflow(); initSpot(); initPowders(); if (ST) ST.refresh(); }
	if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', boot); else boot();
})(window, document);
