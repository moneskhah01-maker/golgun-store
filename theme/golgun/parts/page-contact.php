<?php
/** Contact — design's contact.html (main content only). Posts to inc/forms.php (action gg_contact). */
defined( 'ABSPATH' ) || exit;
$gg_sent = isset( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<section class="page-head">
	<div class="wrap">
		<?php gg_crumbs( array( array( 'خانه', gg_url( 'home' ) ), array( 'تماس', null ) ) ); ?>
		<div class="head">
			<h1 class="h1">تماس با <span class="it"><?php echo esc_html( gg_brand() ); ?></span></h1>
			<div class="side"><p class="lead">سؤالی درباره‌ی محصولات یا سفارشتان دارید؟ پیام بگذارید؛ ظرف یک روز کاری پاسخ می‌دهیم.</p></div>
		</div>
	</div>
</section>

<section class="sec-tight">
	<div class="wrap">
		<div class="contact-grid">
			<form class="card-box" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="gg_contact">
				<?php wp_nonce_field( 'gg_contact', 'gg_nonce' ); ?>
				<?php if ( '1' === $gg_sent ) : ?>
					<div class="info-card blush-diag" role="status" style="margin-bottom:22px"><span class="mono">پیام رسید</span><b>ممنون، پیامتان به دست ما رسید.</b><p>ظرف یک روز کاری پاسخ می‌دهیم.</p></div>
				<?php elseif ( 'error' === $gg_sent ) : ?>
					<div class="info-card" role="alert" style="margin-bottom:22px"><span class="mono">ارسال نشد</span><b>اطلاعات فرم را بررسی کنید و دوباره تلاش کنید.</b></div>
				<?php endif; ?>
				<div class="fgrid">
					<label class="input"><span>نام</span><input name="name" maxlength="100" required autocomplete="name"></label>
					<label class="input"><span>ایمیل</span><input name="email" type="email" maxlength="254" required autocomplete="email" dir="ltr"></label>
					<label class="input"><span>موضوع</span>
						<select name="topic"><option>سؤال درباره‌ی محصول</option><option>پیگیری سفارش</option><option>بازگشت کالا</option><option>حساسیت پوستی</option><option>همکاری و خرید عمده</option></select>
					</label>
					<label class="input"><span>شماره سفارش، اگر دارید</span><input name="order" maxlength="20" inputmode="numeric" dir="ltr"></label>
					<label class="input w2"><span>پیام</span><textarea name="message" maxlength="4000" required></textarea></label>
				</div>
				<input type="text" name="gg_website" hidden tabindex="-1" autocomplete="off"><input type="hidden" name="gg_t" value="<?php echo esc_attr( gg_form_stamp() ); ?>">
				<button class="btn green" type="submit" style="margin-top:22px">ارسال پیام<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
			</form>

			<div class="info-cards">
				<div class="info-card blush-diag"><span class="mono">ایمیل پشتیبانی</span><b><a href="<?php echo esc_url( 'mailto:' . gg_support_email() ); ?>" dir="ltr"><?php echo esc_html( gg_support_email() ); ?></a></b><p>برای پیگیری سفارش، شماره‌ی سفارش را هم بنویسید.</p></div>
				<div class="info-card"><span class="mono">حساسیت به محصول</span><b>استفاده را قطع کنید و به ما خبر بدهید</b><p>نام محصول و شماره‌ی سفارش را بنویسید تا راهنمایی‌تان کنیم.</p></div>
				<div class="info-card"><span class="mono">زمان پاسخ‌گویی</span><b>ظرف یک روز کاری</b><p>پاسخ پیامتان را به ایمیلی که وارد کرده‌اید می‌فرستیم.</p></div>
				<figure class="ph" style="margin:0;aspect-ratio:16/10"><img src="<?php echo esc_url( gg_img( 'sphere.jpg' ) ); ?>" alt="کره‌ای از کرم روی سطحی نرم" loading="lazy"></figure>
			</div>
		</div>
	</div>
</section>
