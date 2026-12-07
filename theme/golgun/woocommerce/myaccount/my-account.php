<?php
/** Account — design's account.html frame. */
defined( 'ABSPATH' ) || exit;
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'حساب کاربری', null ) ) ); ?>
	<h1 class="h1">حساب <span class="it">کاربری</span></h1>
</div></section>
<section class="sec-tight"><div class="wrap">
<?php if ( ! is_user_logged_in() ) : ?>
	<div class="auth-grid"><div class="card-box"><?php woocommerce_login_form(); ?></div>
	<div class="perks petal-rise"><p class="label mono" style="margin:0">چرا عضو شویم؟ <i></i></p>
		<h2 class="h2" style="font-size:40px">مزایای <span class="it">حساب کاربری</span></h2>
		<ul><li><i>✓</i>پیگیری وضعیت سفارش‌ها</li><li><i>✓</i>ذخیره‌ی آدرس برای خریدهای بعدی</li><li><i>✓</i>مشاهده‌ی سابقه‌ی خریدها</li></ul></div></div>
<?php else : ?>
	<?php do_action( 'woocommerce_account_content' ); ?>
<?php endif; ?>
</div></section>
