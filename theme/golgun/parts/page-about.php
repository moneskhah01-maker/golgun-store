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
					<p class="label mono">رویکرد ما <i></i></p>
					<h1 class="h1">خط‌های کمتر روی برچسب، اعتماد <span class="it">بیشتر</span> به بطری.</h1>
					<p class="lead">گلگون را شروع کردیم چون پشت کرم‌های خودمان را هم نمی‌توانستیم بخوانیم. امروز هیچ فرمولی بیش از ده ماده ندارد و کنار هر ماده، سهم و دلیلش چاپ شده است.</p>
				</div>
				<div class="hero-meta">
					<div><b>۸</b>فرمول</div>
					<div><b>۱۵</b>ماده در کل</div>
					<div><b>۱</b>گلخانه</div>
				</div>
			</div>
			<div class="hero-pic"><img src="<?php echo esc_url( gg_img( 'hero-woman.jpg' ) ); ?>" alt="زنی با چهره‌ای آرام و نوری نرم روی پوست"></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="head">
			<div><p class="label mono">چهار قانون <i></i></p><h2 class="h2">آنچه هر بطری <span class="it">قول</span> می‌دهد.</h2></div>
			<div class="side"><p class="lead">این قانون‌ها برای همه‌ی فرمول‌های ما برقرارند. اگر روزی یکی از آن‌ها استثنا بخورد، روی جلد بطری نوشته می‌شود.</p></div>
		</div>
		<div class="principles">
			<div class="principle"><b>۱۰</b><h4>ماده، حداکثر</h4><p>آن‌قدر کوتاه که در ده ثانیه خوانده شود و هر واکنشی را بشود ردیابی کرد.</p></div>
			<div class="principle"><b>٪</b><h4>سهم‌ها روی برچسب</h4><p>هر ماده با درصدش، به ترتیب مقدار.</p></div>
			<div class="principle"><b>۰</b><h4>عطر افزوده</h4><p>نه عطر، نه ترکیب پنهان. فقط یک روغن ۰٫۴٪ اسطوخودوس دارد و همین را می‌گوید.</p></div>
			<div class="principle"><b>۲</b><h4>روز، از مزرعه تا بطری</h4><p>گیاهان چند قدم آن‌طرف‌تر از آزمایشگاه رشد می‌کنند و تازه پر می‌شوند.</p></div>
		</div>
	</div>
</section>

<section class="sec white">
	<div class="wrap">
		<div class="gh">
			<div class="txt">
				<div>
					<p class="label mono">گلخانه <i></i></p>
					<h2 class="h2"><span class="it">امروز</span> صبح چیده، تا ظهر در بطری.</h2>
					<p class="lead">سنتلا، جو دوسر و آلوئه‌ورا در یک گلخانه‌ی شیشه‌ای، چند قدم آن‌طرف‌تر از آزمایشگاه ما رشد می‌کنند؛ پس گیاهی که در بطری می‌رود نه راه زیادی می‌رود و نه مدت زیادی منتظر می‌ماند.</p>
				</div>
				<div class="gh-stats">
					<div><b>&lt;۲<small>روز</small></b><span>از برداشت تا بطری پر</span></div>
					<div><b>۱<small>محل</small></b><span>برای کشت، ترکیب و پر کردن</span></div>
					<div><b>۰</b><span>سم شیمیایی، هرگز</span></div>
				</div>
				<a class="link" href="<?php echo esc_url( $gg_note_url ); ?>"><span>چطور انتخاب می‌کنیم چه بکاریم</span><span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
			</div>
			<div class="pic"><img src="<?php echo esc_url( gg_img( 'greenhouse.jpg' ) ); ?>" alt="گلخانه‌ای کوچک و شیشه‌ای روی جزیره‌ای شناور از خزه و برگ‌های سنتلا"></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="story">
			<figure class="ph" style="margin:0"><img src="<?php echo esc_url( gg_img( 'woman-dropper.jpg' ) ); ?>" alt="زنی که قطره‌چکان شیشه‌ای در دست دارد" loading="lazy"></figure>
			<div>
				<p class="label mono">یک فرمول چطور ساخته می‌شود <i></i></p>
				<h2 class="h2">هر خط باید جایش را <span class="it">به دست</span> بیاورد.</h2>
				<p class="lead" style="margin-top:24px">هر فرمول تازه با کاری که باید انجام دهد شروع می‌شود، نه با فهرستی از عصاره‌های پرطرفدار. مواد را یکی‌یکی اضافه می‌کنیم و هر نسخه را روی داوطلبانی با پوست واکنش‌پذیر امتحان می‌کنیم. اگر حذف یک خط تفاوتی ایجاد نکند که آن‌ها حس کنند، آن خط حذف می‌شود.</p>
				<div class="timeline" style="margin-top:40px">
					<div><small class="mono">هفته‌ی ۱</small><h4>هدف</h4><p>یک کار، یک نوع پوست.</p></div>
					<div><small class="mono">هفته‌های ۲ تا ۸</small><h4>نسخه‌ها</h4><p>هر بار یک ماده.</p></div>
					<div><small class="mono">هفته‌های ۹ تا ۱۲</small><h4>داوطلبان</h4><p>اول پوست‌های واکنش‌پذیر.</p></div>
					<div><small class="mono">هفته‌ی ۱۳</small><h4>حذف</h4><p>آنچه حس نمی‌شود، کنار می‌رود.</p></div>
					<div><small class="mono">هفته‌ی ۱۴</small><h4>برچسب</h4><p>سهم همه‌ی مواد چاپ می‌شود.</p></div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sec-tight" style="padding-bottom:var(--sec)">
	<div class="wrap">
		<div class="glossary set-panel blush-diag">
			<div><p class="label mono">خودتان ببینید <i></i></p><h2 class="h2">برچسب را <span class="it">پیش</span> از خرید بخوانید.</h2></div>
			<div class="banner-side">
				<p class="lead">صفحه‌ی هر محصول همه‌ی مواد را با سهم و دلیلشان فهرست می‌کند و آن‌ها را با فهرست پرهیز شما می‌سنجد.</p>
				<a class="btn green" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">دیدن فرمول‌ها<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
			</div>
		</div>
	</div>
</section>
