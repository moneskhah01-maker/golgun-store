<?php
/**
 * WooCommerce glue: product cards in the design's markup, bag count, shop filters.
 */
defined( 'ABSPATH' ) || exit;

/** One product card as in the design (.card). */
function gg_product_card( $product ) {
	$id     = $product->get_id();
	$name   = $product->get_name();
	$url    = get_permalink( $id );
	$img    = get_the_post_thumbnail_url( $id, 'gg-card' ) ?: gg_img( 'p-cream.jpg' );
	$ok     = gg_fits( $id );
	$clash  = gg_clashes( $id );
	$ings   = gg_ingredients( $id );
	$n      = count( $ings );
	$badge  = get_post_meta( $id, '_gg_badge', true );
	$badges = array( 'bestseller' => 'پرفروش', 'new' => 'جدید', 'start' => 'برای شروع' );
	$cat    = gg_product_cat( $id );
	$size   = (string) get_post_meta( $id, '_gg_size', true );
	?>
	<article class="card" data-cat="<?php echo esc_attr( $cat ? $cat->slug : '' ); ?>" data-fits="<?php echo $ok ? "1" : "0"; ?>" data-price="<?php echo esc_attr( (float) $product->get_price() ); ?>" data-inci="<?php echo esc_attr( $n ); ?>">
		<div class="im">
			<a href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy"<?php echo $ok ? '' : ' class="dim"'; ?>></a>
			<?php if ( $ok && ! $n ) : // no formula, nothing to match ?>
			<?php elseif ( $ok ) : ?>
				<span class="chip fit">مناسب شما</span>
			<?php else : ?>
				<span class="chip warn">حاوی <?php echo esc_html( $clash[0] ); ?></span>
			<?php endif; ?>
			<?php if ( $badge && isset( $badges[ $badge ] ) ) : ?>
				<span class="chip tag"><?php echo esc_html( $badges[ $badge ] ); ?></span>
			<?php endif; ?>
			<button class="add" type="button" data-add="<?php echo esc_attr( $id ); ?>" aria-label="افزودن <?php echo esc_attr( $name ); ?> به سبد"><?php echo gg_icon( 'plus' ); ?></button>
		</div>
		<?php if ( $n || $size ) : ?><div class="meta mono"><?php echo esc_html( implode( ' · ', array_filter( array( $size, $n ? gg_fa_digits( $n ) . ' ماده' : '' ) ) ) ); ?></div><?php endif; ?>
		<?php if ( $n ) : ?><div class="ingbar"><?php for ( $i = 0; $i < 10; $i++ ) : ?><i class="<?php echo $i < $n ? '' : 'n'; ?>"></i><?php endfor; ?></div><?php endif; ?>
		<div class="row"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a><span><?php echo esc_html( gg_money( $product->get_price() ) ); ?></span></div>
		<p><?php echo $ok ? esc_html( $cat ? $cat->name : '' ) : 'گزینه‌ی مناسب‌تر را ببینید ←'; ?></p>
	</article>
	<?php
}

/** Keep the header bag count in sync (also updated by golgun.js). */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['[data-bag-count]'] = '<span data-bag-count>' . esc_html( gg_fa_digits( $count ) ) . '</span>';
	return $fragments;
} );

/** Persian quantity and price strings in the cart. */
add_filter( 'woocommerce_price_trim_zeros', '__return_true' );

/** Iranian checkout: no company field; phone required for the courier. */
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	unset( $fields['billing']['billing_company'], $fields['shipping']['shipping_company'] );
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required'] = true;
		$fields['billing']['billing_phone']['label']    = 'تلفن همراه (برای پیک)';
	}
	return $fields;
} );
