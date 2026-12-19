<?php
/** Glow serum spotlight: product centred with orbiting benefit callouts. $args['glow'] */
$glow = isset( $args['glow'] ) ? $args['glow'] : null;
?>
<section class="sb-section sb-spot2" data-spot>
	<div class="container">
		<header class="sb-head sb-head--center">
			<p class="eyebrow eyebrow--center" data-reveal><span class="dot"></span>Spotlight · Glow serum</p>
			<h2 class="sb-h2" data-split>Five actives. <em>One</em> luminous finish.</h2>
		</header>
		<div class="sb-spot2__panel" data-reveal="scale">
			<div class="sb-spot2__fl" data-layer-static aria-hidden="true"></div>
			<span class="sb-spot2__halo"></span>
			<div class="sb-spot2__tilt" data-spot-tilt>
				<img class="sb-spot2__img" src="<?php echo esc_url( sb_asset( 'img/cut/glow.webp' ) ); ?>" alt="Soul Blush Glow serum" loading="lazy">
			</div>
			<ul class="sb-spot2__calls">
				<li class="c c1"><b>Vitamin C</b><span>Hydrates and plumps up the skin.</span></li>
				<li class="c c2"><b>Niacinamide</b><span>Reduces hyperpigmentation.</span></li>
				<li class="c c3"><b>Hyaluronic acid</b><span>Improves skin firmness.</span></li>
				<li class="c c4"><b>Pineapple ceramides</b><span>Reduce dark spots.</span></li>
				<li class="c c5"><b>Vitamin B5</b><span>Maximises skin’s natural glow.</span></li>
			</ul>
			<div class="sb-spot2__cta">
				<a class="btn btn--primary magnetic" href="<?php echo esc_url( $glow ? $glow['url'] : sb_shop_url() ); ?>"><span>Discover the serum<?php echo $glow ? ' · ' . esc_html( sb_money( $glow['price'] ) ) : ''; ?></span><?php sb_icon( 'arrow' ); ?></a>
			</div>
		</div>
	</div>
</section>
