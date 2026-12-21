/*! Soul Blush — motion + interaction layer (GSAP 3 · ScrollTrigger · Lenis) */
(function () {
	'use strict';

	var w = window, d = document, html = d.documentElement, body = d.body;
	var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var fine = w.matchMedia('(hover: hover) and (pointer: fine)').matches;
	var gsap = w.gsap, ScrollTrigger = w.ScrollTrigger;
	var lenis = null;
	var SB = w.SB || {};

	function $(s, c) { return (c || d).querySelector(s); }
	function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
	function rand(a, b) { return a + Math.random() * (b - a); }
	function on(el, ev, fn, o) { if (el) el.addEventListener(ev, fn, o); }

	/* ------------------------------------------------------------------ */
	/* Boot: if GSAP is missing, still dismiss the loader and stop.         */
	/* ------------------------------------------------------------------ */
	if (!gsap || !ScrollTrigger) {
		var l0 = $('.sb-loader'); if (l0) l0.style.display = 'none';
		wireUI();
		return;
	}
	gsap.registerPlugin(ScrollTrigger);
	gsap.defaults({ ease: 'power3.out', duration: 1 });
	html.classList.add('sb-motion');

	/* ------------------------------------------------------------------ */
	/* Smooth scroll                                                       */
	/* ------------------------------------------------------------------ */
	if (!reduce && w.Lenis) {
		lenis = new w.Lenis({ lerp: 0.09, wheelMultiplier: 1, smoothWheel: true });
		lenis.on('scroll', ScrollTrigger.update);
		gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
		gsap.ticker.lagSmoothing(0);
	}
	function scrollTo(target, opt) {
		if (lenis) lenis.scrollTo(target, opt || { offset: -90, duration: 1.4 });
		else if (typeof target === 'number') w.scrollTo({ top: target, behavior: 'smooth' });
		else if (target && target.scrollIntoView) target.scrollIntoView({ behavior: 'smooth' });
	}

	/* ------------------------------------------------------------------ */
	/* Split text into masked words                                         */
	/* ------------------------------------------------------------------ */
	function splitInto(el, cls) {
		if (el.dataset.splitDone) return el._words;
		var text = el.textContent.replace(/\s+/g, ' ').trim();
		el.setAttribute('aria-label', text);
		var words = [];
		(function walk(node) {
			Array.prototype.slice.call(node.childNodes).forEach(function (n) {
				if (n.nodeType === 3) {
					var parts = n.textContent.split(/(\s+)/);
					var frag = d.createDocumentFragment();
					parts.forEach(function (p) {
						if (!p) return;
						if (/^\s+$/.test(p)) { frag.appendChild(d.createTextNode(' ')); return; }
						var outer = d.createElement('span'); outer.className = 'w'; outer.setAttribute('aria-hidden', 'true');
						var inner = d.createElement('span'); inner.className = cls || 'wi'; inner.textContent = p;
						outer.appendChild(inner); frag.appendChild(outer); words.push(inner);
					});
					node.replaceChild(frag, n);
				} else if (n.nodeType === 1 && n.tagName !== 'BR') { walk(n); }
			});
		})(el);
		el.dataset.splitDone = '1'; el._words = words;
		return words;
	}

	/* ------------------------------------------------------------------ */
	/* Floating leaves (decor)                                              */
	/* ------------------------------------------------------------------ */
	function initLeaves() {
		$$('.sb-leaves').forEach(function (box) {
			var n = parseInt(box.getAttribute('data-leaves'), 10) || 8;
			if (reduce) n = Math.min(n, 5);
			var kinds = ['b-leaf', 'b-leaf', 'b-leaf-d', 'b-petal', 'b-leaf'];
			for (var i = 0; i < n; i++) {
				var s = d.createElementNS('http://www.w3.org/2000/svg', 'svg');
				s.setAttribute('class', 'lf');
				var u = d.createElementNS('http://www.w3.org/2000/svg', 'use');
				var k = kinds[i % kinds.length];
				u.setAttribute('href', '#' + k);
				s.appendChild(u);
				var h = rand(26, 56), wd = k === 'b-petal' ? h * .85 : h * .62;
				s.style.width = wd + 'px'; s.style.height = h + 'px';
				box.appendChild(s);
				(function (el, i) {
					var xPct = rand(2, 96);
					gsap.set(el, { left: xPct + '%', top: 0, y: -80, rotation: rand(0, 360), scale: rand(.6, 1.1), opacity: rand(.45, .9) });
					if (reduce) { gsap.set(el, { y: rand(0, box.clientHeight || 600) }); return; }
					var dur = rand(14, 26);
					var fall = gsap.to(el, { y: function () { return (box.clientHeight || 800) + 100; }, duration: dur, ease: 'none', repeat: -1, delay: -rand(0, dur) });
					gsap.to(el, { x: rand(-70, 70), rotation: '+=' + rand(-160, 160), duration: rand(3.5, 7), ease: 'sine.inOut', yoyo: true, repeat: -1, delay: -rand(0, 3) });
				})(s, i);
			}
		});
	}

	/* ------------------------------------------------------------------ */
	/* Generic scroll reveals                                               */
	/* ------------------------------------------------------------------ */
	function initReveals() {
		$$('[data-split]').forEach(function (el) {
			if (el.closest('[data-hero]') && el.matches('.sb-hero__title')) return; // hero handled separately
			var words = splitInto(el);
			gsap.from(words, { yPercent: 115, rotate: 4, duration: 1.1, stagger: 0.045, ease: 'power4.out', scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
		});

		$$('[data-reveal]').forEach(function (el) {
			var scale = el.getAttribute('data-reveal') === 'scale';
			gsap.from(el, scale ? { opacity: 0, scale: .92, y: 50, duration: 1.4, scrollTrigger: { trigger: el, start: 'top 90%', once: true } }
				: { opacity: 0, y: 36, duration: 1.1, scrollTrigger: { trigger: el, start: 'top 92%', once: true } });
		});

		$$('[data-stagger]').forEach(function (box) {
			var kids = Array.prototype.slice.call(box.children);
			gsap.from(kids, { opacity: 0, y: 60, scale: .97, duration: 1.1, stagger: 0.09, scrollTrigger: { trigger: box, start: 'top 85%', once: true } });
		});

		$$('[data-parallax]').forEach(function (el) {
			var amt = parseFloat(el.getAttribute('data-parallax')) || 60;
			gsap.fromTo(el, { y: -amt / 2 }, { y: amt / 2, ease: 'none', scrollTrigger: { trigger: el.parentElement || el, start: 'top bottom', end: 'bottom top', scrub: true } });
		});
		$$('[data-parallax-img]').forEach(function (img) {
			gsap.fromTo(img, { scale: 1.14 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: img.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
		});

		// Scroll-scrubbed paragraph: words light up as you read.
		$$('[data-scrub]').forEach(function (p) {
			var words = splitInto(p, 'sw');
			words.forEach(function (x) { x.parentNode.style.overflow = 'visible'; });
			gsap.fromTo(words, { opacity: .14 }, { opacity: 1, ease: 'none', stagger: 0.12, scrollTrigger: { trigger: p, start: 'top 82%', end: 'bottom 52%', scrub: .6 } });
		});

		// Counters.
		$$('[data-count]').forEach(function (el) {
			var end = parseInt(el.getAttribute('data-count'), 10) || 0;
			var o = { v: 0 };
			ScrollTrigger.create({ trigger: el, start: 'top bottom', once: true, onEnter: function () {
				gsap.to(o, { v: end, duration: 2.2, ease: 'power2.out', onUpdate: function () { el.textContent = Math.round(o.v); } });
			} });
		});

		// WooCommerce loop + related products: batch reveal.
		if ($('ul.products')) {
			ScrollTrigger.batch('ul.products > li', {
				start: 'top 94%', once: true,
				onEnter: function (b) { gsap.fromTo(b, { opacity: 0, y: 70, scale: .96 }, { opacity: 1, y: 0, scale: 1, duration: 1.1, stagger: 0.08, overwrite: true, clearProps: 'transform' }); }
			});
			gsap.set('ul.products > li', { opacity: 0 });
		}
		// Single product / cart / checkout / account.
		var singles = '.woocommerce-product-gallery, .summary.entry-summary > *, .woocommerce-tabs, .cart_totals, .woocommerce-cart-form, form.checkout > *, .woocommerce-MyAccount-navigation, .woocommerce-MyAccount-content';
		$$(singles).forEach(function (el, i) {
			gsap.fromTo(el, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 1, delay: Math.min(i * 0.05, .4), clearProps: 'opacity,transform', scrollTrigger: { trigger: el, start: 'top 94%', once: true } });
		});
	}

	/* ------------------------------------------------------------------ */
	/* Hero                                                                 */
	/* ------------------------------------------------------------------ */
	var heroIntro = null;
	function initHero() {
		var hero = $('[data-hero]'); if (!hero) return;
		var stage = $('[data-stage]', hero);
		var slides = $$('[data-slide]', hero);
		var title = $('.sb-hero__title', hero);
		var words = title ? splitInto(title) : [];
		var cur = 0, busy = false, timer = null, DURATION = 6.5;
		var bar = $('[data-hero-bar]', hero), curEl = $('[data-hero-cur]', hero);

		function pad(n) { return (n < 10 ? '0' : '') + n; }

		// Initial (hidden) state, revealed by startHeroIntro().
		gsap.set(words, { yPercent: 118, rotate: 5 });
		gsap.set($$('[data-hero-in]', hero), { opacity: 0, y: 30 });
		gsap.set(['.sb-stage__orb', '.sb-stage__ring'].map(function (s) { return $$(s, hero); }).reduce(function (a, b) { return a.concat(b); }, []), { scale: .6, opacity: 0 });
		gsap.set($$('.sb-stage__sprig, .sb-stage__leaf, .sb-stage__petal', hero), { opacity: 0, scale: .4 });
		slides.forEach(function (s, i) { if (i) gsap.set(s, { autoAlpha: 0 }); });
		gsap.set($('.sb-slide.is-active .sb-slide__main', hero), { opacity: 0, y: 80, scale: .8 });
		gsap.set($$('.sb-slide.is-active .sb-slide__sat, .sb-slide.is-active .sb-slide__card', hero), { opacity: 0, y: 40 });
		gsap.set($$('.sb-fact', hero), { opacity: 0, y: 40 });

		// Bobbing uses yPercent so it never fights parallax (x/y) or transitions (scale/rotation/opacity).
		slides.forEach(function (s) {
			$$('.sb-slide__main', s).forEach(function (el) { gsap.to(el, { yPercent: -3.5, duration: 3.2, ease: 'sine.inOut', yoyo: true, repeat: -1 }); });
			$$('.sb-slide__sat', s).forEach(function (el, i) { gsap.to(el, { yPercent: i ? 5 : -6, duration: 2.6 + i, ease: 'sine.inOut', yoyo: true, repeat: -1 }); });
		});

		heroIntro = function () {
			var tl = gsap.timeline({ defaults: { ease: 'power4.out' } });
			tl.to(hero.querySelectorAll('.sb-stage__orb'), { scale: 1, opacity: 1, duration: 1.6 }, 0)
				.to(hero.querySelectorAll('.sb-stage__ring'), { scale: 1, opacity: 1, duration: 1.8, stagger: .15 }, 0.1)
				.to(words, { yPercent: 0, rotate: 0, duration: 1.3, stagger: .06 }, 0.15)
				.to($$('[data-hero-in]', hero), { opacity: 1, y: 0, duration: 1, stagger: .09 }, 0.55)
				.to($('.sb-slide.is-active .sb-slide__main', hero), { opacity: 1, y: 0, scale: 1, duration: 1.5, ease: 'expo.out' }, 0.35)
				.to($$('.sb-slide.is-active .sb-slide__sat', hero), { opacity: 1, y: 0, duration: 1.2, stagger: .12 }, 0.7)
				.to($$('.sb-slide.is-active .sb-slide__card', hero), { opacity: 1, y: 0, duration: 1.1 }, 0.95)
				.to($$('.sb-stage__sprig, .sb-stage__leaf, .sb-stage__petal', hero), { opacity: 1, scale: 1, duration: 1.4, stagger: .08, ease: 'back.out(1.7)' }, 0.6)
				.to($$('.sb-fact', hero), { opacity: 1, y: 0, duration: 1, stagger: .12 }, 1.0)
				.add(function () { startAuto(); }, 1.4);
		};

		// Mouse parallax across everything with data-depth.
		if (fine && !reduce && stage) {
			var movers = $$('[data-depth]', stage).map(function (el) {
				return { depth: parseFloat(el.getAttribute('data-depth')), x: gsap.quickTo(el, 'x', { duration: 1.1, ease: 'power3' }), y: gsap.quickTo(el, 'y', { duration: 1.1, ease: 'power3' }) };
			});
			on(hero, 'mousemove', function (e) {
				var r = stage.getBoundingClientRect();
				var nx = (e.clientX - (r.left + r.width / 2)) / (w.innerWidth / 2);
				var ny = (e.clientY - (r.top + r.height / 2)) / (w.innerHeight / 2);
				movers.forEach(function (m) { m.x(-nx * m.depth); m.y(-ny * m.depth); });
			});
			on(hero, 'mouseleave', function () { movers.forEach(function (m) { m.x(0); m.y(0); }); });
		}

		function setTint(i) { gsap.to(stage, { '--tint': slides[i].getAttribute('data-tint'), duration: 1.4, ease: 'power2.inOut' }); }
		setTint(0);

		function go(next) {
			if (busy || next === cur) return;
			busy = true;
			var out = slides[cur], inn = slides[next];
			var dir = (next > cur || (cur === slides.length - 1 && next === 0)) ? 1 : -1;
			var outMain = $('.sb-slide__main', out), inMain = $('.sb-slide__main', inn);
			var tl = gsap.timeline({ onComplete: function () { out.classList.remove('is-active'); busy = false; } });
			tl.to([outMain].concat($$('.sb-slide__sat', out)), { opacity: 0, scale: .86, rotation: -6 * dir, duration: .7, ease: 'power3.in', stagger: .04 }, 0)
				.to($('.sb-slide__card', out), { opacity: 0, y: 20, duration: .5, ease: 'power2.in' }, 0)
				.set(out, { autoAlpha: 0 }, .72)
				.set(inn, { autoAlpha: 1 }, .6)
				.add(function () { inn.classList.add('is-active'); }, .6)
				.fromTo(inMain, { opacity: 0, scale: .8, y: 60, rotation: 7 * dir }, { opacity: 1, scale: 1, y: 0, rotation: 0, duration: 1.4, ease: 'expo.out', clearProps: 'rotation' }, .62)
				.fromTo($$('.sb-slide__sat', inn), { opacity: 0, scale: .7, y: 40, rotation: 12 * dir }, { opacity: 1, scale: 1, y: 0, rotation: 0, duration: 1.2, stagger: .1, ease: 'back.out(1.5)', clearProps: 'rotation' }, .78)
				.fromTo($('.sb-slide__card', inn), { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 1 }, .95);
			setTint(next);
			cur = next;
			if (curEl) {
				gsap.fromTo(curEl, { yPercent: 80, opacity: 0 }, { yPercent: 0, opacity: 1, duration: .7 });
				curEl.textContent = pad(cur + 1);
			}
			restartAuto();
		}
		function next() { go((cur + 1) % slides.length); }
		function prev() { go((cur - 1 + slides.length) % slides.length); }
		on($('[data-hero-next]', hero), 'click', next);
		on($('[data-hero-prev]', hero), 'click', prev);

		var barTween = null, paused = false, started = false;
		function startAuto() {
			started = true;
			if (reduce || !bar) return;
			if (barTween) barTween.kill();
			gsap.set(bar, { scaleX: 0 });
			barTween = gsap.to(bar, { scaleX: 1, duration: DURATION, ease: 'none', onComplete: function () { next(); } });
			if (paused) barTween.pause();
		}
		function restartAuto() { if (started) startAuto(); }
		on(stage, 'mouseenter', function () { paused = true; if (barTween) barTween.pause(); });
		on(stage, 'mouseleave', function () { paused = false; if (barTween && !offscreen) barTween.resume(); });
		var offscreen = false;
		ScrollTrigger.create({ trigger: hero, start: 'top top', end: 'bottom top', onToggle: function (s) { offscreen = !s.isActive; if (barTween) { if (offscreen) barTween.pause(); else if (!paused) barTween.resume(); } } });

		// Swipe on touch.
		var sx = null;
		on(stage, 'touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
		on(stage, 'touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 40) (dx < 0 ? next : prev)(); sx = null; });
		on(d, 'keydown', function (e) { if (offscreen) return; if (e.key === 'ArrowRight' && !isTyping(e)) next(); if (e.key === 'ArrowLeft' && !isTyping(e)) prev(); });

		// Gentle scroll-away for the hero stage.
		if (!reduce && stage) gsap.to(stage, { yPercent: 8, scale: .96, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
	}
	function isTyping(e) { var t = e.target; return t && (/^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName) || t.isContentEditable); }

	/* ------------------------------------------------------------------ */
	/* Rail (best sellers): drag, arrows, progress, centre highlight         */
	/* ------------------------------------------------------------------ */
	function initRail() {
		$$('[data-rail]').forEach(function (rail) {
			var items = $$('.sb-rail__item', rail);
			var section = rail.closest('section') || d;
			var bar = $('[data-rail-bar]', section);
			function step() { var it = items[0]; return it ? it.getBoundingClientRect().width + 22 : 300; }
			function update() {
				var max = rail.scrollWidth - rail.clientWidth;
				if (bar) gsap.to(bar, { scaleX: Math.max(.08, max > 0 ? rail.scrollLeft / max : 1), duration: .4, overwrite: true });
				var mid = rail.getBoundingClientRect().left + rail.clientWidth / 2, best = null, bd = 1e9;
				items.forEach(function (it) { var r = it.getBoundingClientRect(); var dd = Math.abs(r.left + r.width / 2 - mid); if (dd < bd) { bd = dd; best = it; } });
				items.forEach(function (it) { it.classList.toggle('is-center', it === best); });
			}
			var raf = 0;
			on(rail, 'scroll', function () { cancelAnimationFrame(raf); raf = requestAnimationFrame(update); }, { passive: true });
			on(w, 'resize', update);
			update();
			on($('[data-rail-prev]', section), 'click', function () { rail.scrollBy({ left: -step(), behavior: 'smooth' }); });
			on($('[data-rail-next]', section), 'click', function () { rail.scrollBy({ left: step(), behavior: 'smooth' }); });

			// mouse drag
			var down = false, sx = 0, sl = 0, moved = 0;
			on(rail, 'pointerdown', function (e) { if (e.pointerType !== 'mouse') return; down = true; moved = 0; sx = e.clientX; sl = rail.scrollLeft; });
			on(w, 'pointermove', function (e) { if (!down) return; var dx = e.clientX - sx; moved = Math.max(moved, Math.abs(dx)); if (moved > 6) rail.classList.add('is-drag'); rail.scrollLeft = sl - dx; });
			on(w, 'pointerup', function () { if (!down) return; down = false; setTimeout(function () { rail.classList.remove('is-drag'); }, 30); });

			// entrance
			gsap.from($('.sb-rail__track', rail), { opacity: 0, x: 160, duration: 1.5, ease: 'expo.out', scrollTrigger: { trigger: rail, start: 'top 90%', once: true } });
		});
	}

	/* ------------------------------------------------------------------ */
	/* Magnetic buttons, tilt cards, custom cursor                          */
	/* ------------------------------------------------------------------ */
	function initPointerFx() {
		if (!fine || reduce) return;

		$$('.magnetic').forEach(function (el) {
			var xt = gsap.quickTo(el, 'x', { duration: .6, ease: 'power3' }), yt = gsap.quickTo(el, 'y', { duration: .6, ease: 'power3' });
			on(el, 'mousemove', function (e) { var r = el.getBoundingClientRect(); xt((e.clientX - r.left - r.width / 2) * .28); yt((e.clientY - r.top - r.height / 2) * .38); });
			on(el, 'mouseleave', function () { xt(0); yt(0); });
		});

		$$('[data-tilt]').forEach(function (el) {
			var rx = gsap.quickTo(el, 'rotationX', { duration: .8, ease: 'power3' }), ry = gsap.quickTo(el, 'rotationY', { duration: .8, ease: 'power3' });
			gsap.set(el, { transformPerspective: 900 });
			on(el, 'mousemove', function (e) { var r = el.getBoundingClientRect(); ry(((e.clientX - r.left) / r.width - .5) * 7); rx(-((e.clientY - r.top) / r.height - .5) * 7); });
			on(el, 'mouseleave', function () { rx(0); ry(0); });
		});

		var cur = $('.sb-cursor'); if (!cur) return;
		var lab = $('.sb-cursor__label', cur);
		var cx = gsap.quickTo(cur, 'x', { duration: .35, ease: 'power3' }), cy = gsap.quickTo(cur, 'y', { duration: .35, ease: 'power3' });
		on(d, 'mousemove', function (e) { cur.classList.add('is-on'); cx(e.clientX); cy(e.clientY); }, { passive: true });
		on(d.documentElement, 'mouseleave', function () { cur.classList.remove('is-on'); });
		on(d, 'mouseover', function (e) {
			var t = e.target.closest ? e.target.closest('[data-cursor], a, button, .sb-round, input, select, label') : null;
			var lbl = t && t.getAttribute ? t.getAttribute('data-cursor') : null;
			cur.classList.toggle('is-label', !!lbl);
			cur.classList.toggle('is-hover', !!t && !lbl);
			if (lbl) lab.textContent = lbl;
		});
	}

	/* ------------------------------------------------------------------ */
	/* Header: scrolled / hide-on-scroll / pill hover / current item         */
	/* ------------------------------------------------------------------ */
	function initHeader() {
		var header = $('[data-header]'); if (!header) return;
		var last = 0;
		function onScroll(y) {
			header.classList.toggle('is-scrolled', y > 40);
			var open = body.classList.contains('sb-lock');
			header.classList.toggle('is-hidden', !open && y > 520 && y > last + 4);
			if (y < last - 4) header.classList.remove('is-hidden');
			last = y;
		}
		if (lenis) lenis.on('scroll', function (e) { onScroll(e.scroll); });
		else on(w, 'scroll', function () { onScroll(w.scrollY); }, { passive: true });
		onScroll(w.scrollY || 0);

		var nav = $('.sb-nav'), pill = $('.sb-nav__pill');
		if (!nav || !pill) return;
		var items = $$('.sb-nav__item', nav);
		var path = location.pathname.replace(/\/$/, '') || '/';
		var pick = null;
		items.forEach(function (li) {
			var a = $('a', li); var p;
			if ((a.getAttribute('href') || '').charAt(0) === '#') return;
			try { p = new URL(a.href, location.href).pathname.replace(/\/$/, '') || '/'; } catch (e) { return; }
			if ((p === '/' && path === '/') || (p !== '/' && path.indexOf(p) === 0)) { li.classList.add('is-current'); pick = li; }
		});
		var px = gsap.quickTo(pill, 'x', { duration: .5, ease: 'power3' }), pw = gsap.quickTo(pill, 'width', { duration: .5, ease: 'power3' });
		var placed = false;
		function moveTo(li) {
			items.forEach(function (i) { i.classList.toggle('is-hot', i === li); });
			if (!li) { gsap.to(pill, { opacity: 0, duration: .3 }); placed = false; return; }
			if (!placed) { gsap.set(pill, { x: li.offsetLeft, width: li.offsetWidth }); placed = true; }
			px(li.offsetLeft); pw(li.offsetWidth); gsap.to(pill, { opacity: 1, duration: .3 });
		}
		items.forEach(function (li) { on(li, 'mouseenter', function () { moveTo(li); }); });
		on(nav, 'mouseleave', function () { moveTo(null); });
	}

	/* ------------------------------------------------------------------ */
	/* Panels: cart drawer · search · mobile menu                            */
	/* ------------------------------------------------------------------ */
	var openPanel = null;
	function panel(name) { return $('[data-panel="' + name + '"]'); }
	function openP(name) {
		if (openPanel) closeP(true);
		var p = panel(name); if (!p) return;
		openPanel = name;
		p.classList.add('is-open'); p.setAttribute('aria-hidden', 'false');
		if (name !== 'search') { var sc = $('[data-scrim]'); if (sc && name === 'cart') sc.classList.add('is-open'); }
		body.classList.add('sb-lock'); if (name === 'menu') body.classList.add('menu-open');
		if (lenis) lenis.stop();
		var f = $('input, a[href], button', name === 'cart' ? $('.sb-drawer__body', p) : p);
		if (name === 'search') setTimeout(function () { var i = $('input[type=search]', p); if (i) i.focus(); }, 350);
		if (name === 'cart') $$('.woocommerce-mini-cart-item, .sb-mini__item', p).forEach(function (el, i) { el.style.animationDelay = (i * 70 + 250) + 'ms'; });
	}
	function closeP(quick) {
		if (!openPanel) return;
		var p = panel(openPanel);
		if (p) { p.classList.remove('is-open'); p.setAttribute('aria-hidden', 'true'); }
		var sc = $('[data-scrim]'); if (sc) sc.classList.remove('is-open');
		body.classList.remove('menu-open');
		openPanel = null;
		if (!quick) { body.classList.remove('sb-lock'); if (lenis) lenis.start(); }
		else { body.classList.remove('sb-lock'); if (lenis) lenis.start(); }
	}
	function toast(msg) {
		var t = $('.sb-toast'); if (!t) return;
		t.innerHTML = '<svg class="ico"><use href="#i-leaf"/></svg><span></span>'; t.lastChild.textContent = msg;
		t.classList.add('is-on'); clearTimeout(t._t); t._t = setTimeout(function () { t.classList.remove('is-on'); }, 2600);
	}
	w.SBUI = { open: openP, close: closeP, toast: toast, scrollTo: scrollTo };

	/* ------------------------------------------------------------------ */
	/* Wire up everything that doesn't depend on GSAP                        */
	/* ------------------------------------------------------------------ */
	function wireUI() {
		$$('[data-open]').forEach(function (b) { on(b, 'click', function (e) { e.preventDefault(); openP(b.getAttribute('data-open')); }); });
		$$('[data-close]').forEach(function (b) { on(b, 'click', function () { closeP(); }); });
		on($('[data-scrim]'), 'click', function () { closeP(); });
		on(d, 'keydown', function (e) { if (e.key === 'Escape') closeP(); });
		$$('.sb-menu a').forEach(function (a) { on(a, 'click', function () { closeP(); }); });
		$$('.sb-menu__list li').forEach(function (li, i) { var s = $('a span', li); if (s) s.style.setProperty('--i', i); });
		on($('[data-top]'), 'click', function () { scrollTo(0, { duration: 1.6 }); if (!lenis) w.scrollTo({ top: 0, behavior: 'smooth' }); });

		// Smooth anchor links.
		$$('a[href^="#"]').forEach(function (a) {
			var id = a.getAttribute('href'); if (id.length < 2) return;
			on(a, 'click', function (e) { var t = $(id); if (t) { e.preventDefault(); scrollTo(t); } });
		});

		// +/- steppers for quantity inputs (WooCommerce renders only the input).
		function steppers(scope) {
			$$('.quantity', scope).forEach(function (q) {
				if (q.dataset.sbq) return; q.dataset.sbq = '1';
				var inp = $('input.qty', q); if (!inp || inp.type === 'hidden') return;
				var mk = function (sym, dir) {
					var b = d.createElement('button'); b.type = 'button'; b.className = 'sb-qbtn'; b.textContent = sym; b.setAttribute('aria-label', dir > 0 ? 'Increase' : 'Decrease');
					on(b, 'click', function () {
						var v = parseFloat(inp.value) || 0, step = parseFloat(inp.step) || 1, min = parseFloat(inp.min); if (isNaN(min)) min = 0;
						var max = parseFloat(inp.max); v = Math.max(min, v + dir * step); if (!isNaN(max)) v = Math.min(max, v);
						inp.value = v; inp.dispatchEvent(new Event('change', { bubbles: true }));
					});
					return b;
				};
				q.insertBefore(mk('−', -1), q.firstChild); q.appendChild(mk('+', 1));
			});
		}
		steppers(d);
		if (w.jQuery) w.jQuery(d.body).on('updated_cart_totals updated_wc_div', function () { steppers(d); });
	}

	/* ------------------------------------------------------------------ */
	/* WooCommerce events → drawer                                          */
	/* ------------------------------------------------------------------ */
	function initWoo() {
		var $j = w.jQuery; if (!$j) return;
		$j(d.body).on('added_to_cart', function (e, fragments, hash, btn) {
			var name = '';
			if (btn && btn.length) { var c = btn.closest('.sb-card'); var t = c.length ? c.find('.sb-card__title').text().trim() : ''; name = t; }
			toast(name ? name + ' added to your bag' : 'Added to your bag');
			setTimeout(function () { openP('cart'); }, 450);
		});
		$j(d.body).on('wc_fragments_refreshed wc_fragments_loaded removed_from_cart', function () {
			var n = parseInt($('.sb-cart-count') ? $('.sb-cart-count').getAttribute('data-count') : '0', 10) || 0;
			$$('.sb-drawer-count').forEach(function (el) { el.textContent = n; });
		});
	}

	/* ------------------------------------------------------------------ */
	/* Page transitions (curtain)                                            */
	/* ------------------------------------------------------------------ */
	function initTransitions() {
		var c = $('.sb-curtain'); if (!c || reduce) return;
		gsap.set(c, { y: 0, yPercent: 101 });
		on(d, 'click', function (e) {
			var a = e.target.closest && e.target.closest('a'); if (!a) return;
			var href = a.getAttribute('href');
			if (!href || href.charAt(0) === '#' || a.target === '_blank' || a.hasAttribute('download') || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
			if (/^(mailto|tel|javascript):/.test(href)) return;
			if (/add-to-cart=|remove_item=|wp-admin|wp-login/.test(href) || a.classList.contains('ajax_add_to_cart') || a.classList.contains('remove') || a.classList.contains('remove_from_cart_button')) return;
			var u; try { u = new URL(a.href, location.href); } catch (er) { return; }
			if (u.origin !== location.origin) return;
			if (u.pathname === location.pathname && u.search === location.search) return;
			e.preventDefault();
			closeP(true);
			gsap.to(c, { yPercent: 0, duration: .7, ease: 'power4.inOut', onComplete: function () { location.href = a.href; } });
		});
		on(w, 'pageshow', function (e) { if (e.persisted) gsap.set(c, { y: 0, yPercent: 101 }); });
	}

	/* ------------------------------------------------------------------ */
	/* Intro                                                                */
	/* ------------------------------------------------------------------ */
	function runIntro() {
		var loader = $('.sb-loader'), c = $('.sb-curtain');
		var seen = false; try { seen = sessionStorage.getItem('sb-seen') === '1'; sessionStorage.setItem('sb-seen', '1'); } catch (e) {}
		function reveal() {
			w.SBRevealed = true; try { w.dispatchEvent(new Event('sb:reveal')); } catch (e) {}
			if (heroIntro) heroIntro();
			else if (c && !reduce && $('.sb-page-hero .container > *')) gsap.fromTo($$('.sb-page-hero .container > *'), { opacity: 0, y: 30 }, { opacity: 1, y: 0, stagger: .1, duration: 1 });
			ScrollTrigger.refresh();
		}
		if (!loader) { reveal(); return; }
		if (seen || reduce) {
			gsap.to(loader, { opacity: 0, duration: .5, onComplete: function () { loader.style.display = 'none'; } });
			reveal(); return;
		}
		var minWait = new Promise(function (r) { setTimeout(r, 1500); });
		var loaded = new Promise(function (r) { if (d.readyState === 'complete') r(); else on(w, 'load', r); setTimeout(r, 4000); });
		Promise.all([minWait, loaded]).then(function () {
			var tl = gsap.timeline();
			tl.to('.sb-loader__badge', { scale: .8, rotate: '+=120', duration: .6, ease: 'power3.in' })
				.to(loader, { yPercent: -100, duration: 1.1, ease: 'expo.inOut' }, '>-0.05')
				.add(reveal, '-=0.55')
				.set(loader, { display: 'none' });
		});
	}

	/* ------------------------------------------------------------------ */
	/* Go                                                                    */
	/* ------------------------------------------------------------------ */
	wireUI();
	initLeaves();
	initHero();
	initReveals();
	initRail();
	initPointerFx();
	initHeader();
	initWoo();
	initTransitions();
	runIntro();

	// Keep trigger positions right once media and fonts settle.
	on(w, 'load', function () { ScrollTrigger.refresh(); });
	if (d.fonts && d.fonts.ready) d.fonts.ready.then(function () { ScrollTrigger.refresh(); });
})();
