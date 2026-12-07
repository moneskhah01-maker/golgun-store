<?php
/** Empty bag, in the same frame as the bag page. */
defined( 'ABSPATH' ) || exit;
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'سبد', null ) ) ); ?>
	<h1 class="h1">سبد <span class="it">خرید</span></h1>
</div></section>
<section class="sec-tight"><div class="wrap">
	<?php woocommerce_output_all_notices(); ?>
	<div class="empty"><b>سبد خرید شما خالی است.</b><p>می‌توانید محصولات را از فروشگاه انتخاب کنید.</p>
		<a class="btn" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">رفتن به فروشگاه<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a></div>
</div></section>
