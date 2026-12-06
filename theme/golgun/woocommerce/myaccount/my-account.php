<?php
/** Account — design's account.html frame. */
defined( 'ABSPATH' ) || exit;
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'حساب کاربری', null ) ) ); ?>
	<h1 class="h1">فهرست شما، <span class="it">روی</span> هر دستگاه.</h1>
</div></section>
<section class="sec-tight"><div class="wrap">
<?php if ( ! is_user_logged_in() ) : ?>
	<div class="auth-grid"><div class="card-box"><?php woocommerce_login_form(); ?></div>
	<div class="perks petal-rise"><p class="label mono" style="margin:0">با حساب کاربری <i></i></p>
		<h2 class="h2" style="font-size:40px">همه چیز <span class="it">مناسب</span> است، همه‌جا.</h2>
		<ul><li><i>✓</i>فهرست پرهیز شما روی هر دستگاه</li><li><i>✓</i>یادآوری تجدید سفارش</li><li><i>✓</i>تاریخچه‌ی سفارش با شماره‌ی بچ</li></ul></div></div>
<?php else : ?>
	<?php do_action( 'woocommerce_account_content' ); ?>
<?php endif; ?>
</div></section>
