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
	/* ---------------------------------------------------------------- */
	/* HERO: full-width banner slider                                    */
	function initBotHero() {
		var root = $('[data-bh]'); if (!root) return;
		var chars = $$('[data-bh-ch]', root), plant = $('[data-bh-plant]', root), fades = $$('[data-bh-fade]', root), bgs = $$('[data-bh-bg]', root);
		if (!w.gsap || reduce) return;
		gsap.set(chars, { yPercent: 115 }); gsap.set(plant, { y: 160, opacity: 0, scale: .92, rotate: -4 }); gsap.set(fades, { y: 18, opacity: 0 });
		function intro() {
			var tl = gsap.timeline({ defaults: { ease: 'expo.out' } });
			tl.to(chars, { yPercent: 0, duration: 1.4, stagger: .06 }, 0)
			  .to(plant, { y: 0, opacity: 1, scale: 1, rotate: 0, duration: 1.8 }, .25)
			  .to(fades, { y: 0, opacity: 1, duration: .9, stagger: .1, clearProps: 'transform,opacity' }, .9)
			  .add(function () {
				gsap.to(plant, { yPercent: -2.2, rotate: 1.2, duration: 5, ease: 'sine.inOut', yoyo: true, repeat: -1 });
			  }, 2);
		}
		if (w.SBRevealed) intro(); else { w.addEventListener('sb:reveal', intro, { once: true }); setTimeout(intro, 6000); }
		if (!coarse) {
			var px = gsap.quickTo(plant, 'x', { duration: 1.2, ease: 'power3.out' });
			root.addEventListener('mousemove', function (e) { var r = root.getBoundingClientRect(); px(((e.clientX - r.left) / r.width - .5) * -34); });
			bgs.forEach(function (b, i) { var bx = gsap.quickTo(b, 'x', { duration: 1.6, ease: 'power3.out' }); root.addEventListener('mousemove', function (e) { var r = root.getBoundingClientRect(); bx(((e.clientX - r.left) / r.width - .5) * (i ? -50 : 50)); }); });
		}
		if (ST) bgs.forEach(function (b, i) { gsap.to(b, { y: i ? -120 : 140, ease: 'none', scrollTrigger: { trigger: root, start: 'top top', end: 'bottom top', scrub: true } }); });
	}

	/* ---------------------------------------------------------------- */
	function initBanner() {
		var root = $('[data-banner]'); if (!root) return;
		var slides = $$('[data-bslide]', root), bars = $$('[data-bar]', root), n = slides.length, cur = 0, busy = false, tween = null, paused = false, offscreen = false;
		function setBars(i) {
			bars.forEach(function (b, k) { var f = $('i', b); gsap.set(f, { scaleX: k < i ? 1 : 0 }); b.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
		}
		function run() {
			if (tween) tween.kill();
			tween = gsap.to($('i', bars[cur]), { scaleX: 1, duration: 6, ease: 'none', onComplete: function () { go(cur + 1, 1); } });
			if (paused || offscreen) tween.pause();
		}
		function go(to, dir) {
			if (busy) return; to = (to + n) % n; if (to === cur) return; busy = true; dir = dir || (to > cur ? 1 : -1);
			if (tween) tween.kill();
			var a = slides[cur], b = slides[to]; cur = to; setBars(to);
			b.classList.add('is-active'); gsap.set(b, { zIndex: 3, autoAlpha: 1 });
			var tl = gsap.timeline({ onComplete: function () { a.classList.remove('is-active'); gsap.set(a, { autoAlpha: 0, zIndex: 1 }); gsap.set(b, { zIndex: 2 }); busy = false; run(); } });
			if (reduce) { tl.set(b, { clipPath: 'none' }); return; }
			tl.fromTo(b, { clipPath: dir > 0 ? 'inset(0 0 0 100%)' : 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0 0 0%)', duration: 1.1, ease: 'expo.inOut' }, 0)
				.fromTo($('.sb-bslide__media img', b), { scale: 1.18 }, { scale: 1, duration: 1.8, ease: 'expo.out' }, 0)
				.fromTo($$('[data-b]', b), { y: 36, opacity: 0 }, { y: 0, opacity: 1, duration: .9, ease: 'power3.out', stagger: .08 }, .45)
				.to($$('[data-b]', a), { y: -20, opacity: 0, duration: .5, ease: 'power2.in' }, 0);
		}
		slides.forEach(function (s, i) { gsap.set(s, i === 0 ? { autoAlpha: 1, zIndex: 2 } : { autoAlpha: 0, zIndex: 1 }); });
		setBars(0);
		$('[data-next]', root).addEventListener('click', function () { go(cur + 1, 1); });
		$('[data-prev]', root).addEventListener('click', function () { go(cur - 1, -1); });
		bars.forEach(function (b, i) { b.addEventListener('click', function () { go(i, i > cur ? 1 : -1); }); });
		root.addEventListener('mouseenter', function () { paused = true; if (tween) tween.pause(); });
		root.addEventListener('mouseleave', function () { paused = false; if (tween && !offscreen) tween.resume(); });
		var sx = null; root.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
		root.addEventListener('touchend', function (e) { if (sx == null) return; var dx = e.changedTouches[0].clientX - sx; sx = null; if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1); }, { passive: true });
		if (ST) ST.create({ trigger: root, start: 'top bottom', end: 'bottom top', onToggle: function (s) { offscreen = !s.isActive; if (tween) { if (offscreen) tween.pause(); else if (!paused) tween.resume(); } } });
		var intro = function () {
			if (!reduce) { gsap.from($$('[data-b]', slides[0]), { y: 40, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: .09 }); gsap.from($('.sb-bslide__media img', slides[0]), { scale: 1.15, duration: 2, ease: 'expo.out' }); }
			run();
		};
		if (w.SBRevealed) intro(); else { w.addEventListener('sb:reveal', intro, { once: true }); setTimeout(function () { if (!tween) intro(); }, 6000); }
	}

	/* ---------------------------------------------------------------- */
	/* Best sellers: snap carousel                                       */
	/* ---------------------------------------------------------------- */
	function initPicks() {
		var tr = $('[data-pk-track]'); if (!tr) return;
		var bar = $('[data-pk-bar]');
		function step() { var it = $('.sb-pk2__item', tr); return it ? it.offsetWidth + 18 : 300; }
		function upd() { var max = tr.scrollWidth - tr.clientWidth; if (bar) { var vis = tr.clientWidth / tr.scrollWidth; bar.style.width = (vis * 100) + '%'; bar.style.left = ((max > 0 ? tr.scrollLeft / max : 0) * (100 - vis * 100)) + '%'; } }
		tr.addEventListener('scroll', upd, { passive: true }); w.addEventListener('resize', upd); upd();
		$('[data-pk-prev]').addEventListener('click', function () { tr.scrollBy({ left: -step() * 2, behavior: 'smooth' }); });
		$('[data-pk-next]').addEventListener('click', function () { tr.scrollBy({ left: step() * 2, behavior: 'smooth' }); });
		// mouse drag
		var down = false, sx = 0, sl = 0, moved = false;
		tr.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse' || e.target.closest('button, .sb-card__add')) return; down = true; moved = false; sx = e.clientX; sl = tr.scrollLeft; });
		w.addEventListener('pointermove', function (e) { if (!down) return; var dx = e.clientX - sx; if (Math.abs(dx) > 5) { moved = true; tr.style.scrollSnapType = 'none'; } tr.scrollLeft = sl - dx; });
		w.addEventListener('pointerup', function () { if (!down) return; down = false; tr.style.scrollSnapType = ''; setTimeout(function () { moved = false; }, 30); });
		tr.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
	}

	/* ---------------------------------------------------------------- */
	/* Video reviews                                                     */
	/* ---------------------------------------------------------------- */
	function initReviews() {
		var root = $('[data-vr]'); if (!root) return;
		var tr = $('[data-vr-track]', root), items = $$('[data-vr-item]', root), dots = $$('[data-vr-dots] i', root), centerIdx = -1;
		if (!items.length) return;
		function update() {
			var mid = tr.scrollLeft + tr.clientWidth / 2, best = 0, bd = 1e9;
			items.forEach(function (it, i) {
				var c = it.offsetLeft + it.offsetWidth / 2, dist = Math.abs(c - mid), t = Math.max(0, 1 - dist / (it.offsetWidth * 1.25));
				it.style.setProperty('--s', (.82 + t * .18).toFixed(3));
				if (dist < bd) { bd = dist; best = i; }
			});
			if (best !== centerIdx) {
				centerIdx = best;
				items.forEach(function (it, i) {
					it.classList.toggle('is-center', i === best);
					var v = $('video', it); if (v) { if (i === best) { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); } else { v.pause(); } }
				});
				dots.forEach(function (dt, i) { dt.classList.toggle('is-on', i === best); });
			}
		}
		tr.addEventListener('scroll', update, { passive: true }); w.addEventListener('resize', update);
		items.forEach(function (it, i) {
			it.addEventListener('click', function (e) { if (i !== centerIdx && !e.target.closest('a')) { tr.scrollTo({ left: it.offsetLeft + it.offsetWidth / 2 - tr.clientWidth / 2, behavior: 'smooth' }); } });
			var m = $('[data-vr-mute]', it), v = $('video', it);
			if (m && v) m.addEventListener('click', function (e) { e.stopPropagation(); v.muted = !v.muted; m.classList.toggle('is-on', !v.muted); });
		});
		dots.forEach(function (dt, i) { dt.addEventListener('click', function () { items[i].click(); }); });
		var pv = $('[data-vr-prev]', root), nx = $('[data-vr-next]', root);
		if (pv) pv.addEventListener('click', function () { items[(centerIdx + items.length - 1) % items.length].click(); });
		if (nx) nx.addEventListener('click', function () { items[(centerIdx + 1) % items.length].click(); });
		// start on the first card (the real video)
		var mi = 0;
		function centre() { tr.scrollLeft = items[mi].offsetLeft + items[mi].offsetWidth / 2 - tr.clientWidth / 2; update(); }
		centre(); w.addEventListener('load', centre);
		if (ST && !reduce) gsap.from(items, { y: 70, opacity: 0, duration: 1, stagger: .07, ease: 'expo.out', scrollTrigger: { trigger: tr, start: 'top 88%', once: true }, clearProps: 'transform,opacity' });
	}

	function initIngredients() {
		var root = $('[data-ing2]'); if (!root || !ST || reduce) return;
		var pills = $$('[data-ing2-pill]', root), panel = $('[data-ing2-panel]', root), img = $('[data-ing2-img]', root), media = $('[data-ing2-media]', root);
		gsap.fromTo(img, { scale: 1.14 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: media, start: 'top bottom', end: 'bottom 40%', scrub: true } });
		var tl = gsap.timeline({ scrollTrigger: { trigger: media, start: 'top 65%', once: true } });
		tl.from(panel, { x: -60, opacity: 0, duration: .9, ease: 'expo.out' })
		  .from(pills, { scale: .6, y: 16, opacity: 0, duration: .7, stagger: .14, ease: 'back.out(1.6)', clearProps: 'transform,opacity' }, .3);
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

	function boot() { initBotHero(); initBanner(); initPicks(); initReviews(); initIngredients(); initSpot(); initPowders(); if (ST) ST.refresh(); }
	if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', boot); else boot();
})(window, document);
