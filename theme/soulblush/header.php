<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/svg-sprite' ); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'soulblush' ); ?></a>

<!-- Intro loader -->
<div class="sb-loader" aria-hidden="true">
	<div class="sb-loader__inner">
		<img class="sb-loader__badge" src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" width="132" height="132">
		<span class="sb-loader__bar"><i></i></span>
	</div>
</div>
<!-- Page transition curtain -->
<div class="sb-curtain" aria-hidden="true"><svg class="sb-curtain__leaf"><use href="#b-leaf"/></svg></div>
<!-- Custom cursor (desktop, pointer:fine) -->
<div class="sb-cursor" aria-hidden="true"><span class="sb-cursor__label"></span></div>

<div class="sb-topbar" role="note">
	<div class="sb-marquee" data-marquee>
		<div class="sb-marquee__track">
			<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<span class="sb-marquee__group">
				<span>Get your natural skin in a natural way</span><i></i>
				<span>Eco-certified organic ingredients</span><i></i>
				<span>Crafted in Mangaluru</span><i></i>
				<span>Skin · Hair · Lips · Body · Junior care</span><i></i>
			</span>
			<?php endfor; ?>
		</div>
	</div>
</div>

<header class="sb-header" data-header>
	<div class="sb-header__bar">
		<a class="sb-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
			<img src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" width="46" height="46">
			<span class="sb-brand__word">Soul<b>Blush</b></span>
		</a>

		<nav class="sb-nav" aria-label="<?php esc_attr_e( 'Primary', 'soulblush' ); ?>">
			<ul class="sb-nav__list">
				<?php foreach ( sb_menu() as $item ) : ?>
					<li class="sb-nav__item<?php echo $item['children'] ? ' has-sub' : ''; ?>">
						<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?><?php if ( $item['children'] ) { sb_icon( 'plus', 'sb-nav__caret' ); } ?></a>
						<?php if ( $item['children'] ) : ?>
						<ul class="sb-sub">
							<?php foreach ( $item['children'] as $c ) : ?>
								<li><a href="<?php echo esc_url( $c['url'] ); ?>"><svg class="ico"><use href="#i-leaf"/></svg><?php echo esc_html( $c['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<span class="sb-nav__pill" aria-hidden="true"></span>
		</nav>

		<div class="sb-actions">
			<button class="sb-iconbtn" type="button" data-open="search" aria-label="<?php esc_attr_e( 'Search', 'soulblush' ); ?>"><?php sb_icon( 'search' ); ?></button>
			<a class="sb-iconbtn sb-iconbtn--account" href="<?php echo esc_url( sb_account_url() ); ?>" aria-label="<?php esc_attr_e( 'My account', 'soulblush' ); ?>"><?php sb_icon( 'user' ); ?></a>
			<button class="sb-bagbtn magnetic" type="button" data-open="cart" aria-label="<?php esc_attr_e( 'Open bag', 'soulblush' ); ?>">
				<?php sb_icon( 'bag' ); ?>
				<span class="sb-bagbtn__txt"><?php esc_html_e( 'Bag', 'soulblush' ); ?></span>
				<?php $n = sb_cart_count(); ?>
				<span class="sb-cart-count<?php echo $n ? ' has-items' : ''; ?>" data-count="<?php echo (int) $n; ?>"><?php echo (int) $n; ?></span>
			</button>
			<button class="sb-burger" type="button" data-open="menu" aria-label="<?php esc_attr_e( 'Menu', 'soulblush' ); ?>"><i></i><i></i></button>
		</div>
	</div>
</header>

<!-- Mobile menu -->
<div class="sb-menu" data-panel="menu" aria-hidden="true">
	<div class="sb-menu__inner">
		<ul class="sb-menu__list">
			<?php foreach ( sb_menu() as $item ) : ?>
				<li><a href="<?php echo esc_url( $item['url'] ); ?>"><span><?php echo esc_html( $item['label'] ); ?></span></a></li>
				<?php foreach ( $item['children'] as $c ) : ?>
					<li class="is-sub"><a href="<?php echo esc_url( $c['url'] ); ?>"><span><?php echo esc_html( $c['label'] ); ?></span></a></li>
				<?php endforeach; ?>
			<?php endforeach; ?>
		</ul>
		<div class="sb-menu__foot">
			<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', sb_phone() ) ); ?>"><?php echo esc_html( sb_phone() ); ?></a>
			<span>Mangaluru, Karnataka</span>
		</div>
	</div>
</div>

<!-- Search -->
<div class="sb-search" data-panel="search" aria-hidden="true" role="dialog" aria-label="<?php esc_attr_e( 'Search', 'soulblush' ); ?>">
	<button class="sb-search__close sb-iconbtn" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'soulblush' ); ?>"><?php sb_icon( 'close' ); ?></button>
	<form class="sb-search__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label for="sb-q"><?php esc_html_e( 'What is your skin craving?', 'soulblush' ); ?></label>
		<div class="sb-search__field">
			<input id="sb-q" type="search" name="s" placeholder="<?php esc_attr_e( 'Try “rose”, “onion seed”, “lip balm”…', 'soulblush' ); ?>" autocomplete="off">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'soulblush' ); ?>"><?php sb_icon( 'arrow' ); ?></button>
		</div>
		<div class="sb-search__chips">
			<?php foreach ( array( 'Glow serum', 'Face wash', 'Lip balm', 'Hair oil', 'Multani mitti', 'Sunscreen' ) as $chip ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 's' => $chip, 'post_type' => 'product' ), home_url( '/' ) ) ); ?>"><?php echo esc_html( $chip ); ?></a>
			<?php endforeach; ?>
		</div>
	</form>
</div>

<!-- Cart drawer -->
<div class="sb-scrim" data-scrim></div>
<aside class="sb-drawer" data-panel="cart" aria-hidden="true" aria-label="<?php esc_attr_e( 'Shopping bag', 'soulblush' ); ?>">
	<div class="sb-drawer__head">
		<h2><?php esc_html_e( 'Your bag', 'soulblush' ); ?> <span class="sb-drawer-count"><?php echo (int) sb_cart_count(); ?></span></h2>
		<button class="sb-iconbtn" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'soulblush' ); ?>"><?php sb_icon( 'close' ); ?></button>
	</div>
	<div class="sb-drawer__body">
		<div class="widget_shopping_cart_content">
			<?php if ( function_exists( 'woocommerce_mini_cart' ) ) { woocommerce_mini_cart(); } ?>
		</div>
	</div>
</aside>

<div class="sb-toast" role="status" aria-live="polite"></div>

<main id="main" class="sb-main">
