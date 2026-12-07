<?php
/** 404 — design's 404.html (main content only). */
defined( 'ABSPATH' ) || exit;
?>
<section>
	<div class="wrap">
		<div class="nf petal-rise">
			<div>
				<b>۴۰۴</b>
				<h1 class="h2">صفحه‌ی موردنظر <span class="it">پیدا نشد.</span></h1>
				<p class="lead" style="margin:18px auto 32px;max-width:420px">ممکن است نشانی صفحه تغییر کرده یا اشتباه وارد شده باشد.</p>
				<div class="nf-cta">
					<a class="btn" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">مشاهده محصولات<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
					<a class="link" href="<?php echo esc_url( gg_url( 'home' ) ); ?>"><span>بازگشت به صفحه اصلی</span></a>
				</div>
			</div>
		</div>
	</div>
</section>
