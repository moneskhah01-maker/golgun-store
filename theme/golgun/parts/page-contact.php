<?php
/** Contact — design's contact.html (main content only). Posts to inc/forms.php (action gg_contact). */
defined( 'ABSPATH' ) || exit;
$gg_sent = isset( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<section class="page-head">
	<div class="wrap">
		<?php gg_crumbs( array( array( 'خانه', gg_url( 'home' ) ), array( 'تماس', null ) ) ); ?>
		<div class="head">
			<h1 class="h1">با یک <span class="it">فرمول‌ساز</span> حرف بزنید.</h1>
			<div class="side"><p class="lead">پرسشی درباره‌ی یک ماده، یک سفارش یا یک واکنش پوستی دارید؟ همان کسانی که فرمول‌ها را می‌سازند، ظرف یک روز کاری پاسخ می‌دهند.</p></div>
		</div>
	</div>
</section>

<section class="sec-tight" style="padding-bottom:var(--sec)">
	<div class="wrap">
		<div class="contact-grid">
			<form class="card-box" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="gg_contact">
				<?php wp_nonce_field( 'gg_contact', 'gg_nonce' ); ?>
				<?php if ( '1' === $gg_sent ) : ?>
					<div class="info-card blush-diag" role="status" style="margin-bottom:22px"><span class="mono">پیام رسید</span><b>ممنون، پیامتان به دست ما رسید.</b><p>ظرف یک روز کاری پاسخ می‌دهیم.</p></div>
				<?php elseif ( 'error' === $gg_sent ) : ?>
					<div class="info-card" role="alert" style="margin-bottom:22px"><span class="mono">ارسال نشد</span><b>ایمیل و متن پیام را وارد کنید.</b><p>بدون این دو نمی‌توانیم پاسخ دهیم.</p></div>
				<?php endif; ?>
				<div class="fgrid">
					<label class="input"><span>نام</span><input name="name" required autocomplete="name"></label>
					<label class="input"><span>ایمیل</span><input name="email" type="email" required autocomplete="email" dir="ltr"></label>
					<label class="input"><span>موضوع</span>
						<select name="topic"><option>یک ماده</option><option>سفارش من</option><option>واکنش پوستی</option><option>بازگشت کالا</option><option>رسانه یا خرید عمده</option></select>
					</label>
					<label class="input"><span>شماره سفارش، اگر دارید</span><input name="order" inputmode="numeric" dir="ltr"></label>
					<label class="input w2"><span>پیام</span><textarea name="message" required></textarea></label>
				</div>
				<button class="btn green" type="submit" style="margin-top:22px">ارسال پیام<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
			</form>

			<div class="info-cards">
				<div class="info-card blush-diag"><span class="mono">سریع‌ترین راه</span><b><a href="<?php echo esc_url( 'mailto:info@golgun.com' ); ?>" dir="ltr">info@golgun.com</a></b><p>تیم آزمایشگاه، دوشنبه تا جمعه پاسخ می‌دهد.</p></div>
				<div class="info-card"><span class="mono">واکنش به یک محصول</span><b>مصرفش را قطع کنید و به ما بنویسید</b><p>شماره‌ی سری ساخت را هم بنویسید. با ده خط یا کمتر، معمولاً می‌توانیم بگوییم کدام ماده بوده است.</p></div>
				<div class="info-card"><span class="mono">ساعت کاری</span><b>دوشنبه تا جمعه، ۹:۰۰ تا ۱۷:۰۰ (CET)</b><p>سفارش‌های آخر هفته دوشنبه ارسال می‌شوند.</p></div>
				<figure class="ph" style="margin:0;aspect-ratio:16/10"><img src="<?php echo esc_url( gg_img( 'sphere.jpg' ) ); ?>" alt="کره‌ای از کرم روی سطحی نرم" loading="lazy"></figure>
			</div>
		</div>
	</div>
</section>
