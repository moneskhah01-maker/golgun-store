<?php
/**
 * WooCommerce glue: product cards in the design's markup, bag count, shop filters.
 */
defined( 'ABSPATH' ) || exit;

/** One product card as in the design (.card). */
function gg_product_card( $product ) {
	if ( ! gg_product_is_public( $product ) ) {
		return;
	}
	$id     = $product->get_id();
	$name   = $product->get_name();
	$url    = get_permalink( $id );
	$img    = get_the_post_thumbnail_url( $id, 'gg-card' ) ?: gg_img( 'p-cream.jpg' );
	$ok     = gg_fits( $id );
	$clash  = gg_clashes( $id );
	$ings   = gg_ingredients( $id );
	$n      = count( $ings );
	$badge  = get_post_meta( $id, '_gg_badge', true );
	$badges = array( 'bestseller' => 'پرفروش', 'new' => 'جدید', 'start' => 'پیشنهاد شروع' );
	$cat    = gg_product_cat( $id );
	$size   = (string) get_post_meta( $id, '_gg_size', true );
	?>
	<article class="card" data-cat="<?php echo esc_attr( $cat ? $cat->slug : '' ); ?>" data-fits="<?php echo $ok ? "1" : "0"; ?>" data-price="<?php echo esc_attr( (float) $product->get_price() ); ?>" data-inci="<?php echo esc_attr( $n ); ?>">
		<div class="im">
			<a href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy"<?php echo $ok ? '' : ' class="dim"'; ?>></a>
			<?php if ( $ok && ( ! $n || ! gg_avoid_list() ) ) : // nothing to match ?>
			<?php elseif ( $ok ) : ?>
				<span class="chip fit">مناسب پوست شما</span>
			<?php else : ?>
				<span class="chip warn">حاوی <?php echo esc_html( $clash[0] ); ?></span>
			<?php endif; ?>
			<?php if ( gg_discount( $product ) ) : ?>
				<span class="chip tag off"><?php echo esc_html( gg_fa_digits( gg_discount( $product ) ) ); ?>٪ تخفیف</span>
			<?php elseif ( $badge && isset( $badges[ $badge ] ) ) : ?>
				<span class="chip tag"><?php echo esc_html( $badges[ $badge ] ); ?></span>
			<?php endif; ?>
			<?php if ( $product->is_type( 'variable' ) ) : ?>
			<a class="add" href="<?php echo esc_url( $url ); ?>" aria-label="انتخاب رنگ <?php echo esc_attr( $name ); ?>"><?php echo gg_icon( 'plus' ); ?></a>
			<?php else : ?>
			<button class="add" type="button" data-add="<?php echo esc_attr( $id ); ?>" aria-label="افزودن <?php echo esc_attr( $name ); ?> به سبد خرید"><?php echo gg_icon( 'plus' ); ?></button>
			<?php endif; ?>
		</div>
		<?php if ( $n || $size ) : ?><div class="meta mono"><?php echo esc_html( implode( ' · ', array_filter( array( $size, $n ? gg_fa_digits( $n ) . ' ترکیب' : '' ) ) ) ); ?></div><?php endif; ?>
		<?php if ( $n ) : ?><div class="ingbar"><?php for ( $i = 0; $i < 10; $i++ ) : ?><i class="<?php echo $i < $n ? '' : 'n'; ?>"></i><?php endfor; ?></div><?php endif; ?>
		<div class="row"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a><span><?php echo gg_price( $product ); // phpcs:ignore ?></span></div>
		<p><?php echo $ok ? esc_html( $cat ? $cat->name : '' ) : 'مشاهده گزینه‌های مناسب'; ?></p>
	</article>
	<?php
}

/** Require the product password before items can enter or remain in the checkout session. */
add_filter( 'woocommerce_is_purchasable', function ( $purchasable, $product ) {
	if ( ! $purchasable || post_password_required( $product->get_id() ) ) {
		return false;
	}
	$parent_id = $product->get_parent_id();
	return ! $parent_id || ! post_password_required( $parent_id );
}, 10, 2 );

/** Keep the header bag count in sync (also updated by golgun.js). */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['[data-bag-count]'] = '<span data-bag-count>' . esc_html( gg_fa_digits( $count ) ) . '</span>';
	return $fragments;
} );

/** The privacy line above the pay button, when the shop still has WooCommerce's English one. */
add_filter( 'woocommerce_get_privacy_policy_text', function ( $text ) {
	return false === stripos( $text, 'Your personal data' ) ? $text : 'اطلاعات شما فقط برای ثبت، ارسال و پیگیری سفارش استفاده می‌شود. <a class="u" href="' . esc_url( gg_url( 'faq' ) . '#privacy' ) . '">حریم خصوصی</a>';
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

/** Amounts in the bag, checkout and e-mails carry Persian digits too. */
add_filter( 'formatted_woocommerce_price', function ( $price ) { return gg_fa_digits( $price ); } );

/**
 * The price shown for a product: [ price now, its own regular price, whether options cost differently ].
 * A product with options shows its cheapest option, compared with that same option's regular price,
 * so a sale on one shade is never shown as a discount on the whole product. Null when there is no price.
 */
function gg_price_parts( $product ) {
	if ( $product->is_type( 'variable' ) ) {
		$p = $product->get_variation_prices( true );
		if ( empty( $p['price'] ) ) {
			return null;
		}
		$vid = array_key_first( $p['price'] );
		return array( (float) $p['price'][ $vid ], (float) ( $p['regular_price'][ $vid ] ?? $p['price'][ $vid ] ), min( $p['price'] ) !== max( $p['price'] ) );
	}
	if ( '' === $product->get_price() ) {
		return null;
	}
	$now = (float) wc_get_price_to_display( $product );
	$reg = '' !== $product->get_regular_price() ? (float) wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) ) : $now;
	return array( $now, $reg, false );
}

/** Whole-number discount of a product on sale, 0 otherwise. */
function gg_discount( $product ) {
	$pp = gg_price_parts( $product );
	return $pp && $product->is_on_sale() && $pp[1] > $pp[0] ? (int) round( ( 1 - $pp[0] / $pp[1] ) * 100 ) : 0;
}

/** Price, with the struck-through regular price beside it when the product is on sale; "از" when options cost differently. */
function gg_price( $product ) {
	$pp = gg_price_parts( $product );
	if ( ! $pp ) {
		return '';
	}
	$from = $pp[2] ? 'از ' : '';
	$now  = esc_html( gg_money( $pp[0] ) );
	if ( ! gg_discount( $product ) ) {
		return $from . '<bdi>' . $now . '</bdi>';
	}
	return $from . '<del><bdi>' . esc_html( gg_money( $pp[1] ) ) . '</bdi></del> <ins><bdi>' . $now . '</bdi></ins>';
}
