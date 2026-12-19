/*! Preview-only behaviour (local cart, shop filter/sort/search). Not loaded by the WordPress theme. */
(function () {
	'use strict';
	var d = document, w = window;
	function $(s, c) { return (c || d).querySelector(s); }
	function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
	function money(n) { return '₹' + (Math.round(n) === n ? n.toLocaleString('en-IN') : n.toFixed(2)); }

	/* ---------------- local cart ---------------- */
	var KEY = 'sb-preview-cart';
	var cart = [];
	try { cart = JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { cart = []; }
	function save() { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (e) { /* private mode */ } }
	function count() { return cart.reduce(function (a, i) { return a + i.q; }, 0); }
	function total() { return cart.reduce(function (a, i) { return a + i.q * i.price; }, 0); }

	function render() {
		var n = count();
		$$('.sb-cart-count').forEach(function (el) { el.textContent = n; el.setAttribute('data-count', n); el.classList.toggle('has-items', n > 0); });
		$$('.sb-drawer-count').forEach(function (el) { el.textContent = n; });
		var host = $('.sb-preview-cart'); if (!host) return;
		if (!cart.length) {
			host.innerHTML = '<div class="sb-mini__empty"><svg><use href="#b-leaf"/></svg><b>Your bag is empty</b><span>Let’s find something your skin will love.</span><a class="btn btn--primary btn--sm" href="shop.html">Browse the shop</a></div>';
			return;
		}
		var h = '<div class="sb-mini">';
		cart.forEach(function (i) {
			h += '<div class="sb-mini__item"><img src="' + i.img + '" alt=""><span class="sb-mini__name">' + i.name + '</span>' +
				'<div class="quantity" style="height:40px;transform:scale(.88);transform-origin:left"><button type="button" class="sb-qbtn" data-q="-1" data-id="' + i.id + '" aria-label="Decrease">−</button><input class="qty" value="' + i.q + '" readonly><button type="button" class="sb-qbtn" data-q="1" data-id="' + i.id + '" aria-label="Increase">+</button></div>' +
				'<span class="sb-mini__q">' + money(i.price * i.q) + '</span>' +
				'<button type="button" class="sb-mini__rm" data-rm="' + i.id + '" aria-label="Remove">×</button></div>';
		});
		h += '</div><p class="woocommerce-mini-cart__total"><strong>Subtotal</strong><span class="amount">' + money(total()) + '</span></p>' +
			'<p class="woocommerce-mini-cart__buttons"><a class="button" href="#cart">View bag</a><a class="button checkout" href="#checkout">Checkout</a></p>';
		host.innerHTML = h;
	}
	function add(b, qty) {
		var id = b.getAttribute('data-add');
		var it = cart.filter(function (c) { return c.id === id; })[0];
		if (it) it.q += qty; else cart.push({ id: id, name: b.getAttribute('data-name'), price: parseFloat(b.getAttribute('data-price')), img: b.getAttribute('data-img'), q: qty });
		save(); render();
		b.classList.add('added'); setTimeout(function () { b.classList.remove('added'); }, 1600);
		if (w.SBUI) { w.SBUI.toast(b.getAttribute('data-name') + ' added to your bag'); setTimeout(function () { w.SBUI.open('cart'); }, 450); }
	}
	d.addEventListener('click', function (e) {
		var a = e.target.closest('[data-add]');
		if (a) {
			e.preventDefault();
			var qin = a.classList.contains('single_add_to_cart_button') ? $('.quantity input.qty') : null;
			add(a, qin ? Math.max(1, parseInt(qin.value, 10) || 1) : 1);
			return;
		}
		var q = e.target.closest('[data-q]');
		if (q && q.closest('.sb-preview-cart')) {
			var it = cart.filter(function (c) { return c.id === q.getAttribute('data-id'); })[0];
			if (it) { it.q += parseInt(q.getAttribute('data-q'), 10); if (it.q < 1) cart = cart.filter(function (c) { return c !== it; }); save(); render(); }
			return;
		}
		var r = e.target.closest('[data-rm]');
		if (r) { cart = cart.filter(function (c) { return c.id !== r.getAttribute('data-rm'); }); save(); render(); }
	});
	render();

	/* ---------------- shop: filter / sort / search ---------------- */
	var grid = $('[data-preview-grid]');
	if (grid) {
		var items = $$('li.sb-li', grid);
		var params = new URLSearchParams(location.search);
		var cat = params.get('product_cat') || 'all';
		var term = (params.get('s') || '').toLowerCase();
		var apply = function (animate) {
			var shown = 0;
			items.forEach(function (li) {
				var ok = (cat === 'all' || li.getAttribute('data-cats') === cat) && (!term || li.getAttribute('data-name').indexOf(term) > -1);
				li.classList.toggle('is-hidden', !ok); if (ok) shown++;
			});
			$$('.sb-pill').forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-cat') === cat); });
			var nr = $('.sb-noresults'); if (nr) nr.hidden = shown > 0;
			if (animate && w.gsap) w.gsap.fromTo(items.filter(function (li) { return !li.classList.contains('is-hidden'); }), { opacity: 0, y: 40, scale: .96 }, { opacity: 1, y: 0, scale: 1, duration: .8, stagger: .045, ease: 'power3.out', clearProps: 'transform' });
			if (w.ScrollTrigger) w.ScrollTrigger.refresh();
		};
		$$('.sb-pill').forEach(function (p) {
			p.addEventListener('click', function (e) {
				e.preventDefault(); e.stopPropagation();
				cat = p.getAttribute('data-cat'); term = '';
				history.replaceState(null, '', cat === 'all' ? 'shop.html' : 'shop.html?product_cat=' + cat);
				apply(true);
			}, true);
		});
		var sel = $('.woocommerce-ordering select');
		if (sel) sel.addEventListener('change', function () {
			var sorters = {
				price: function (a, b) { return +a.dataset.price - +b.dataset.price; },
				'price-desc': function (a, b) { return +b.dataset.price - +a.dataset.price; },
				title: function (a, b) { return a.dataset.name.localeCompare(b.dataset.name); }
			};
			var by = sorters[sel.value] || function (a, b) { return items.indexOf(a) - items.indexOf(b); };
			items.slice().sort(by).forEach(function (li) { grid.appendChild(li); });
			apply(true);
		});
		apply(false);
	}
	var sf = $('.sb-search__form');
	if (sf) sf.addEventListener('submit', function (e) {
		e.preventDefault();
		var v = $('input[name=s]', sf).value.trim();
		location.href = 'shop.html' + (v ? '?s=' + encodeURIComponent(v) : '');
	});

	/* ---------------- single product: gallery + tabs ---------------- */
	$$('.flex-control-thumbs img').forEach(function (t) {
		t.addEventListener('click', function () {
			$$('.flex-control-thumbs img').forEach(function (x) { x.classList.remove('flex-active'); });
			t.classList.add('flex-active');
			var m = $('#sb-main-img'); if (!m) return;
			if (w.gsap) w.gsap.fromTo(m, { opacity: 0, scale: 1.04 }, { opacity: 1, scale: 1, duration: .7 });
			m.src = t.getAttribute('data-full');
		});
	});
	$$('.wc-tabs a').forEach(function (a) {
		a.addEventListener('click', function (e) {
			e.preventDefault();
			$$('.wc-tabs li').forEach(function (li) { li.classList.remove('active'); });
			a.parentNode.classList.add('active');
			$$('.woocommerce-Tabs-panel').forEach(function (p) { p.hidden = ('#' + p.id) !== a.getAttribute('href'); });
		});
	});
})();
