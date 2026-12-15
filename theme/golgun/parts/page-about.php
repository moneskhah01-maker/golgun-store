<?php
/** About — design's about.html (main content only). */
defined( 'ABSPATH' ) || exit;
$gg_note     = get_page_by_path( 'why-ten-ingredients', OBJECT, 'post' );
$gg_note_url = $gg_note ? get_permalink( $gg_note ) : gg_url( 'journal' );
?>
<section class="hero">
	<div class="wrap">
		<div class="hero-grid about-hero">
			<div class="hero-copy grad">
				<div>
					<p class="label mono">درباره ما <i></i></p>
					<h1 class="h1"><?php echo esc_html( gg_brand() ); ?>، همراه <span class="it">زیبایی</span> شما.</h1>
					<p class="lead"><?php echo esc_html( gg_brand() ); ?> فروشگاه آنلاین لوازم آرایشی، مراقبتی و بهداشتی است. هدف ما ساده است: هر محصول را روشن و کامل معرفی کنیم تا با خیال راحت انتخاب و خرید کنید.</p>
					<div class="hero-cta"><a class="btn" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">مشاهده محصولات<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a><a class="link" href="<?php echo esc_url( gg_url( 'contact' ) ); ?>"><span>تماس با ما</span></a></div>
				</div>
				<div class="hero-meta">
					<div><b>۶</b>دسته‌بندی محصول</div>
					<div><b>۳۰ روز</b>مهلت بازگشت کالا</div>
					<div><b>۱ روز</b>زمان پاسخ‌گویی</div>
				</div>
			</div>
			<div class="hero-pic"><img src="<?php echo esc_url( gg_img( 'hero-woman.jpg' ) ); ?>" alt="زنی با چهره‌ای آرام و نوری نرم روی پوست"></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="head">
			<div><p class="label mono">مزایای خرید <i></i></p><h2 class="h2">چرا از <span class="it"><?php echo esc_html( gg_brand() ); ?></span> بخریم؟</h2></div>
			<div class="side"><p class="lead">از انتخاب محصول تا بعد از تحویل، کنار شما هستیم.</p></div>
		</div>
		<div class="principles">
			<div class="principle"><b>۰۱</b><h4>معرفی کامل محصول</h4><p>ترکیبات، حجم و روش مصرف در صفحه‌ی هر محصول نوشته شده است.</p></div>
			<div class="principle"><b>۰۲</b><h4>انتخاب متناسب با پوست</h4><p>حساسیت‌هایتان را وارد کنید تا محصولات ناسازگار مشخص شوند.</p></div>
			<div class="principle"><b>۰۳</b><h4>بازگشت تا ۳۰ روز</h4><p>اگر محصول مناسبتان نبود، تا ۳۰ روز فرصت بازگشت دارید.</p></div>
			<div class="principle"><b>۰۴</b><h4>پشتیبانی پاسخ‌گو</h4><p>به پیام‌های شما ظرف یک روز کاری جواب می‌دهیم.</p></div>
		</div>
	</div>
</section>

<section class="sec white">
	<div class="wrap">
		<div class="gh">
			<div class="txt">
				<div>
					<p class="label mono">مراقبت طبیعی <i></i></p>
					<h2 class="h2">زیبایی با الهام از <span class="it">طبیعت</span></h2>
					<p class="lead">بخشی از محصولات مراقبت پوست <?php echo esc_html( gg_brand() ); ?> بر پایه‌ی گیاهانی مثل سنتلا، آلوئه‌ورا و جو دوسر است؛ گیاهانی که برای آرامش و رطوبت پوست شناخته می‌شوند.</p>
				</div>
				<div class="gh-stats">
					<div><b>سنتلا</b><span>آرام‌کننده‌ی پوست حساس</span></div>
					<div><b>آلوئه‌ورا</b><span>آبرسانی سبک و خنک</span></div>
					<div><b>جو دوسر</b><span>نرمی پوست خشک</span></div>
				</div>
				<a class="link" href="<?php echo esc_url( $gg_note_url ); ?>"><span>بیشتر بخوانید</span><span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
			</div>
			<div class="pic"><img src="<?php echo esc_url( gg_img( 'greenhouse.jpg' ) ); ?>" alt="گیاهان دارویی و برگ سنتلا"></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="story">
			<figure class="ph" style="margin:0"><img src="<?php echo esc_url( gg_img( 'woman-dropper.jpg' ) ); ?>" alt="زنی که قطره‌چکان شیشه‌ای در دست دارد" loading="lazy"></figure>
			<div>
				<p class="label mono">راهنمای خرید <i></i></p>
				<h2 class="h2">خرید از <?php echo esc_html( gg_brand() ); ?>، <span class="it">قدم به قدم</span></h2>
				<p class="lead" style="margin-top:24px">خرید از <?php echo esc_html( gg_brand() ); ?> ساده است. محصول را انتخاب کنید، نشانی را بنویسید و روش پرداخت را مشخص کنید؛ بقیه‌ی کار با ماست.</p>
				<div class="timeline" style="margin-top:40px">
					<div><small class="mono">قدم ۱</small><h4>انتخاب</h4><p>محصول را پیدا کنید.</p></div>
					<div><small class="mono">قدم ۲</small><h4>سبد خرید</h4><p>تعداد را مشخص کنید.</p></div>
					<div><small class="mono">قدم ۳</small><h4>نشانی</h4><p>محل تحویل را بنویسید.</p></div>
					<div><small class="mono">قدم ۴</small><h4>پرداخت</h4><p>کارت‌به‌کارت یا در محل.</p></div>
					<div><small class="mono">قدم ۵</small><h4>تحویل</h4><p>سفارش به دستتان می‌رسد.</p></div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sec-tight">
	<div class="wrap">
		<div class="glossary set-panel blush-diag">
			<div><p class="label mono">شروع خرید <i></i></p><h2 class="h2">محصول <span class="it">مناسب خودتان</span> را پیدا کنید.</h2></div>
			<div class="banner-side">
				<p class="lead">محصولات آرایشی، مراقبتی و بهداشتی <?php echo esc_html( gg_brand() ); ?> را ببینید و سفارش بدهید.</p>
				<a class="btn green" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">مشاهده محصولات<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
			</div>
		</div>
	</div>
</section>
