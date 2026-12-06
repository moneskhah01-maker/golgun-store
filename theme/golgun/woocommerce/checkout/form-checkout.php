<?php
/**
 * Checkout — design's checkout.html: steps on one side, order summary on the other.
 * Step 1 contact + address, 2 order note, 3 payment; summary = review table only.
 */
defined( 'ABSPATH' ) || exit;
$checkout = WC()->checkout();
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'سبد', gg_url( 'cart' ) ), array( 'تسویه حساب', null ) ) ); ?>
	<h1 class="h1"><span class="it">تسویه</span> حساب</h1>
</div></section>
<section class="sec-tight"><div class="wrap">
	<?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>
	<form name="checkout" method="post" class="checkout woocommerce-checkout co-grid" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" novalidate>
		<div class="co-steps">
			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
			<div class="co-step">
				<h3><b>۱</b>اطلاعات تماس و آدرس</h3>
				<?php do_action( 'woocommerce_checkout_billing' ); ?>
			</div>
			<div class="co-step">
				<h3><b>۲</b>آدرس تحویل و توضیحات</h3>
				<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
			</div>
			<div class="co-step">
				<h3><b>۳</b>پرداخت</h3>
				<?php woocommerce_checkout_payment(); ?>
			</div>
		</div>
		<aside class="summary" aria-label="خلاصه‌ی سفارش">
			<h3>خلاصه‌ی سفارش</h3>
			<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
				<?php woocommerce_order_review(); ?>
				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</div>
		</aside>
	</form>
	<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
</div></section>
