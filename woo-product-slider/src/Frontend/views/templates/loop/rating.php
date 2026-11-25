<?php
/**
 * Average rating.
 *
 * This template can be overridden by copying it to yourtheme/woo-product-slider/templates/loop/rating.php
 *
 * @package    woo-product-slider
 * @subpackage woo-product-slider/Frontend
 */

if ( ! defined( 'ABSPATH' ) ) {
	die; // Cannot access directly.
}

if ( class_exists( 'WooCommerce' ) && $product_rating ) {
	$average = $product->get_average_rating();
	if ( $average > 0 ) {
		?>
		<div class="star-rating" title="<?php /* translators: %s: average product rating. */ echo esc_attr( sprintf( __( 'Rated %s out of 5', 'woo-product-slider' ), $average ) ); ?>">
			<span style="width:<?php echo esc_attr( ( ( $average / 5 ) * 100 ) ); ?>%"><strong itemprop="ratingValue" class="rating"><?php echo esc_attr( $average ); ?></strong>
			<?php echo esc_html__( 'out of 5', 'woo-product-slider' ); ?></span>
		</div>
		<?php
	}
}
