# Soul Blush — WooCommerce theme redesign

Light, botanical, fully animated redesign of soulblush.in. Palette comes from the logo
(forest `#1c472a`, cream `#ead8b6`, leaf lime `#c0d95c`).

## What's here
- `theme/soulblush/` — the WordPress + WooCommerce theme (classic PHP theme, no build step).
- `preview/` — static pages rendered from the *same* templates using the real catalogue
  (`tools/data/products.json`, 74 products). Open `index.html` at the repo root, or serve the folder
  (`python3 -m http.server`). The preview has a local demo cart; WordPress uses WooCommerce's.
- `tools/build-preview.php` — regenerates `preview/` (`php tools/build-preview.php`).

## Install
1. Zip the `theme/soulblush` folder → WordPress Admin → Appearance → Themes → Add New → Upload.
2. Activate, with WooCommerce installed. Assign a Primary Menu (optional; defaults are built in).
3. Set a static front page (Settings → Reading) or leave "latest posts": `front-page.php` is used either way.
4. Set category thumbnails in Products → Categories to control the collection tiles.
5. Hero slide links resolve by product slug; edit the `$slides` array in `front-page.php` to change them.

## Stack
GSAP + ScrollTrigger + Lenis (bundled locally), Fraunces + Montserrat (self-hosted). WooCommerce's own CSS is
dequeued; `assets/css/shop.css` styles shop, single product, cart, checkout and account.

## Notes
- Cart drawer uses WooCommerce fragments (`woocommerce_mini_cart`), so add-to-cart is AJAX out of the box.
- Hero cut-outs (`assets/img/cut/`) were generated from your product photos; replace with studio cut-outs for best quality.
- Not yet tested inside a live WordPress install (no WP available in the build sandbox) — test on staging first.
- Testimonials are the two on the current site. About / Treatments / Contact pages use your existing WP pages.
