<?php
/** Bag page — design's cart.html. Uses WooCommerce's cart data, shows it in the design's frame. */
defined( 'ABSPATH' ) || exit;
do_action( 'woocommerce_before_cart' );
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'سبد', null ) ) ); ?>
	<h1 class="h1">سبد <span class="it">خرید</span></h1>
</div></section>
<section class="sec-tight"><div class="wrap">
	<?php if ( WC()->cart->is_empty() ) : ?>
		<div class="empty"><b>سبد خرید شما خالی است.</b><p>می‌توانید محصولات را از فروشگاه انتخاب کنید.</p>
			<a class="btn sm" href="<?php echo esc_url( gg_product_url( 'discovery-set' ) ); ?>">ساختن ست آشنایی<span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a></div>
	<?php else : ?>
	<div class="cart-grid">
		<div>
			<form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
				<div class="lines">
				<?php foreach ( WC()->cart->get_cart() as $key => $item ) :
					$p = $item['data']; $pid = $item['product_id']; ?>
					<div class="line">
						<a class="th" href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><img src="<?php echo esc_url( get_the_post_thumbnail_url( $pid, 'gg-card' ) ); ?>" alt=""></a>
						<div class="info"><a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><b><?php echo esc_html( $p->get_name() ); ?></b></a>
							<span class="mono"><?php echo esc_html( implode( ' · ', array_filter( array( function_exists( 'gg_variation_label' ) ? gg_variation_label( $p ) : '', (string) get_post_meta( $pid, '_gg_size', true ) ) ) ) ); ?></span>
							<?php echo ! gg_avoid_list() ? '' : ( gg_fits( $pid ) ? '<span class="ok">' . gg_icon( 'check' ) . ' مناسب پوست شما</span>' : '<span class="no">حاوی ' . esc_html( gg_clashes( $pid )[0] ) . '</span>' ); ?></div>
						<div class="qty"><button type="button" data-d="-" aria-label="کمتر">−</button><input type="number" min="1" inputmode="numeric" name="cart[<?php echo esc_attr( $key ); ?>][qty]" value="<?php echo esc_attr( $item['quantity'] ); ?>" aria-label="تعداد"><button type="button" data-d="+" aria-label="بیشتر">+</button></div>
						<b class="lp"><?php echo wp_kses_post( WC()->cart->get_product_subtotal( $p, $item['quantity'] ) ); ?></b>
						<a class="rm" href="<?php echo esc_url( wc_get_cart_remove_url( $key ) ); ?>">حذف</a>
					</div>
				<?php endforeach; ?>
				</div>
				<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
				<button type="submit" name="update_cart" value="1" class="link" data-update style="margin-top:12px"><span>به‌روزرسانی سبد خرید</span></button>
			</form>
		</div>
		<aside class="summary" aria-label="خلاصه‌ی سفارش">
			<h3>خلاصه‌ی سفارش</h3>
			<div class="sr"><span>جمع کل</span><span><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span></div>
			<div class="sr"><span>ارسال</span><span><?php echo WC()->cart->needs_shipping() ? 'محاسبه در تسویه' : 'رایگان'; ?></span></div>
			<div class="sr total"><span>مبلغ قابل پرداخت</span><b><?php echo wp_kses_post( WC()->cart->get_total() ); ?></b></div>
			<a class="btn full green" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">ادامه فرایند خرید<span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a>
		</aside>
	</div>
	<?php endif; ?>
</div></section>
<?php do_action( 'woocommerce_after_cart' );
