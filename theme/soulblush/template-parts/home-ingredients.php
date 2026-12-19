<?php
/** Home: eco-certified organic ingredients (3 numbered columns). */
defined( 'ABSPATH' ) || exit;
$items = array(
	array( 'glycerin', 'Glycerites', 'Indulge your skin in the luxurious hydration of our Glycerite Elixir' ),
	array( 'herbs', 'Herbs', 'Immerse your skin in the healing embrace of nature with our Herbal Infusions' ),
	array( 'oils', 'Essential oils', 'Transform your routine into a ritual of self-care, and let the therapeutic aromas' ),
);
?>
<section class="sb-section sb-ing" id="ingredients">
	<div class="container">
		<h2 class="sb-ing__title" data-ing>Crafted with <em>eco-certified</em> organic ingredients</h2>
		<ol class="sb-ing__list">
			<?php foreach ( $items as $i => $it ) : ?>
				<li class="sb-ing__item" data-ing>
					<img src="<?php echo esc_url( sb_asset( 'img/ing/' . $it[0] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $it[1] ); ?>" loading="lazy">
					<div class="sb-ing__row">
						<span class="sb-ing__n"><?php echo (int) $i + 1; ?>.</span>
						<div><h3><?php echo esc_html( $it[1] ); ?></h3><p><?php echo esc_html( $it[2] ); ?></p></div>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
