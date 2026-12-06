<?php
/** 404 — design's 404.html (main content only). */
defined( 'ABSPATH' ) || exit;
?>
<section>
	<div class="wrap">
		<div class="nf petal-rise">
			<div>
				<b>۴۰۴</b>
				<h1 class="h2">این صفحه <span class="it">پژمرده</span> شده است.</h1>
				<p class="lead" style="margin:18px auto 32px;max-width:420px">شاید پیوند قدیمی باشد یا نام فرمول عوض شده باشد. هر چه می‌سازیم هنوز در فروشگاه هست.</p>
				<div class="nf-cta">
					<a class="btn" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">دیدن همه‌ی فرمول‌ها<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
					<a class="link" href="<?php echo esc_url( gg_url( 'home' ) ); ?>"><span>بازگشت به خانه</span></a>
				</div>
			</div>
		</div>
	</div>
</section>
