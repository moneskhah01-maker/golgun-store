<?php
/**
 * Home page — the design's index.html, sections 00 to 07.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$all   = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$avoid = gg_avoid_list();
?>
<!-- hero -->
<section class="hero" aria-labelledby="h-hero">
	<div class="wrap">
		<div class="hero-grid">
			<div class="hero-copy grad">
				<div>
					<p class="label mono">فروشگاه آنلاین گلگون <i></i> آرایشی و بهداشتی</p>
					<h1 class="h1" id="h-hero">انتخاب درست، <span class="it">زیبایی</span> ماندگار.</h1>
					<p class="lead">محصولات آرایشی، مراقبتی و بهداشتی را یک‌جا ببینید، ترکیباتشان را بخوانید و آنلاین سفارش بدهید.</p>
					<div class="hero-cta">
						<a class="btn" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">خرید محصولات<span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a>
						<a class="link" href="<?php echo esc_url( gg_url( 'categories' ) ); ?>"><span>مشاهده دسته‌بندی‌ها</span></a>
					</div>
				</div>
				<div class="hero-meta">
					<div><b>۱۰</b>ماده یا کمتر در هر فرمول</div>
					<div><b>۰٪</b>عطر افزوده</div>
					<div><b>۵ میلی‌لیتر</b>نمونه‌ی آزمون پوست</div>
				</div>
			</div>
			<div class="hero-pic">
				<img src="<?php echo esc_url( gg_img( 'hero-woman.jpg' ) ); ?>" alt="زنی با پوست مرطوب که یک لوله‌ی گلگون سبز مریمی را روی گونه‌اش گرفته است">
				<?php
				$match = get_page_by_path( 'moss-barrier-cream', OBJECT, 'product' );
				if ( $match ) :
					$mi = gg_ingredients( $match->ID );
					$mc = gg_clashes( $match->ID ); ?>
				<div class="match">
					<div class="top mono"><span>مناسب شما</span><span>۰۱ / ۰۴</span></div>
					<b><?php echo esc_html( get_the_title( $match ) ); ?></b>
					<div class="bars" aria-hidden="true"><?php foreach ( $mi as $x ) { echo '<i></i>'; } ?></div>
					<div class="row"><span><?php echo esc_html( gg_fa_digits( count( $mi ) ) ); ?> ماده · <?php echo esc_html( gg_fa_digits( count( $mc ) ) ); ?> مورد از فهرست شما</span><a class="go" href="<?php echo esc_url( get_permalink( $match ) ); ?>" aria-label="دیدن <?php echo esc_attr( get_the_title( $match ) ); ?>"><?php echo gg_icon( 'arrow' ); ?></a></div>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<ul class="hero-perks">
			<li><i><?php echo gg_icon( 'truck' ); // phpcs:ignore ?></i><span><b>ارسال رایگان</b><small>برای خرید از &#8294;€60&#8297; به بالا</small></span></li>
			<li><i><?php echo gg_icon( 'back' ); // phpcs:ignore ?></i><span><b>۳۰ روز مهلت بازگشت</b><small>حتی اگر محصول را باز کرده باشید</small></span></li>
			<li><i><?php echo gg_icon( 'drop' ); // phpcs:ignore ?></i><span><b>اول نمونه، بعد خرید</b><small>نمونه‌های کوچک از &#8294;€9&#8297;</small></span></li>
			<li><i><?php echo gg_icon( 'card' ); // phpcs:ignore ?></i><span><b>پرداخت راحت</b><small>کارت‌به‌کارت یا موقع تحویل</small></span></li>
		</ul>
	</div>
</section>

<!-- 01 approach -->
<section class="sec" id="approach" aria-labelledby="h-01">
	<div class="wrap approach">
		<div class="copy">
			<div>
				<p class="label mono"><b>۰۱</b><i></i>درباره ما</p>
				<h2 class="h2" id="h-01">گیاهی بودن همیشه <span class="it">ملایم</span> نیست.</h2>
				<p class="lead">اسطوخودوس، مرکبات و بابونه می‌توانند پوست حساس را تحریک کنند، و کلمه‌ای مثل «عطر» می‌تواند ده‌ها ترکیب را پنهان کند. ما هر ماده را با سهمش از فرمول، روی بطری و در همین سایت چاپ می‌کنیم.</p>
			</div>
			<a class="link" href="<?php echo esc_url( gg_url( 'about' ) ); ?>"><span>بیشتر درباره ما</span><span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a>
		</div>
		<figure class="ph" style="margin:0"><img src="<?php echo esc_url( gg_img( 'cucumber.jpg' ) ); ?>" alt="برش‌های نازک خیار که پشت نور سفید دیده می‌شوند"><span class="chip tag">Cucumis sativus</span></figure>
		<div class="facts">
			<div class="fact"><b>۱۰</b><p>ماده، حداکثر، در هر فرمولی که می‌سازیم</p><small class="mono">قانون فرمول</small></div>
			<div class="fact"><b>۰<sup>٪</sup></b><p>عطر یا اسانس افزوده، در کل محصولات</p><small class="mono">قانون فرمول</small></div>
			<div class="fact"><b>۱</b><p>صفحه‌ی واژه‌نامه برای هر ماده‌ای که استفاده می‌کنیم</p><small class="mono">واژه‌نامه‌ی ترکیبات</small></div>
		</div>
	</div>
</section>

<!-- 02 filter -->
<section class="sec mist" id="filter" aria-labelledby="h-02">
	<div class="wrap">
		<div class="head">
			<div>
				<p class="label mono"><b>۰۲</b><i></i>راهنمای خرید</p>
				<h2 class="h2" id="h-02">محصول <span class="it">مناسب پوستتان</span> را پیدا کنید.</h2>
			</div>
			<div class="side"><p class="lead">به چه ترکیبی حساسیت دارید؟ نامش را بنویسید تا ببینید کدام محصولات برای پوست شما مناسب‌اند.</p></div>
		</div>
		<div class="finder">
			<form class="panel blush-diag" onsubmit="return false" aria-label="فیلتر مواد">
				<h3>به چه ترکیبی حساسیت دارید؟</h3>
				<label class="field"><?php echo gg_icon( 'search' ); ?><input placeholder="مثلاً اسطوخودوس، الکل" aria-label="ماده‌ای که باید کنار گذاشته شود" data-avoid-input></label>
				<div class="chips" id="avoid" data-avoid-chips></div>
				<div class="alias"><b>اسطوخودوس</b> روی برچسب‌ها با این نام‌ها هم می‌آید:
					<ul><li>Lavandula Angustifolia Oil</li><li>Linalool</li><li>Parfum (ممکن است شامل آن باشد)</li></ul>
				</div>
				<div class="count"><b data-fit-count>۰</b><p>محصول برای شما مناسب است.<br>انتخابتان برای خریدهای بعدی ذخیره می‌شود.</p></div>
			</form>
			<div class="picks">
				<div class="picks-top mono"><span>محصولات پیشنهادی</span><label class="toggle"><input type="checkbox" data-home-hide hidden><i></i>فقط محصولات مناسب من</label></div>
				<div class="slider" data-slider role="group" aria-roledescription="اسلایدشو" aria-label="محصولات پیشنهادی">
					<div class="sl-view"><div class="sl-track">
						<?php foreach ( wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 12, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) { gg_product_card( $p ); } ?>
					</div></div>
					<div class="sl-nav"><div class="sl-bar" aria-hidden="true"><i></i></div><button type="button" class="prev" aria-label="محصول قبلی"><?php echo gg_icon( 'chev' ); // phpcs:ignore ?></button><button type="button" class="next" aria-label="محصول بعدی"><?php echo gg_icon( 'chev' ); // phpcs:ignore ?></button></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 03 greenhouse -->
<section class="sec" id="greenhouse" aria-labelledby="h-03">
	<div class="wrap">
		<div class="gh">
			<div class="txt">
				<div>
					<p class="label mono"><b>۰۳</b><i></i>گلخانه</p>
					<h2 class="h2" id="h-03">همین صبح <span class="it">چیده</span> شد، تا ظهر بسته‌بندی شد.</h2>
					<p class="lead">سنتلا، جو دوسر و آلوئه‌ورا در یک گلخانه‌ی شیشه‌ای کنار آزمایشگاه ما رشد می‌کنند، پس گیاهی که وارد بطری می‌شود مسیر کوتاهی طی می‌کند و زیاد منتظر نمی‌ماند.</p>
				</div>
				<div class="gh-stats">
					<div><b>&lt;۲<small>روز</small></b><span>از برداشت تا بطری پرشده</span></div>
					<div><b>۱<small>محل</small></b><span>برای کشت، ترکیب و پرکردن</span></div>
					<div><b>۰</b><span>سم شیمیایی، هرگز</span></div>
				</div>
				<a class="link" href="<?php echo esc_url( gg_url( 'about' ) ); ?>"><span>بیشتر بخوانید</span><span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a>
			</div>
			<div class="pic"><img src="<?php echo esc_url( gg_img( 'greenhouse.jpg' ) ); ?>" alt="یک گلخانه‌ی کوچک شیشه‌ای روی جزیره‌ای شناور از خزه و برگ سنتلا"></div>
		</div>
	</div>
</section>

<!-- 04 formula -->
<?php
$fslugs = array( 'moss-barrier-cream', 'still-water-serum', 'field-calm-oil' );
$fpics  = array( 'moss-barrier-cream' => 'sphere.jpg', 'still-water-serum' => 'arm-dropper.jpg', 'field-calm-oil' => 'centella.jpg' );
$fprods = array();
foreach ( $fslugs as $s ) {
	$po = get_page_by_path( $s, OBJECT, 'product' );
	if ( $po ) { $fprods[ $s ] = wc_get_product( $po->ID ); }
}
if ( $fprods ) : ?>
<section class="sec cream" id="formula" aria-labelledby="h-04">
	<div class="wrap">
		<div class="center">
			<p class="label mono"><b>۰۴</b><i></i>ترکیبات محصول</p>
			<h2 class="h2" id="h-04">داخل هر محصول <span class="it">چیست؟</span></h2>
		</div>
		<div class="tabs" role="tablist" aria-label="فرمول" data-formula-tabs>
			<?php $first = true; foreach ( $fprods as $s => $fp ) : ?>
				<button role="tab" type="button" data-formula="<?php echo esc_attr( $s ); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"><?php echo esc_html( $fp->get_name() ); ?></button>
			<?php $first = false; endforeach; ?>
		</div>
		<?php $first = true; foreach ( $fprods as $s => $fp ) :
			$ing = gg_ingredients( $fp->get_id() );
			$all_n = count( $ing );
			$ing = array_values( array_filter( $ing, function ( $x ) { return 'Aqua' !== $x['inci']; } ) );
			usort( $ing, function ( $a, $b ) { return $b['pct'] <=> $a['pct']; } );
			$top = array_slice( $ing, 0, 4 );
			$pc  = function ( $v ) { return gg_fa_digits( $v < 10 ? '0' . $v : $v ) . '٪'; };
			?>
			<div data-formula-panel="<?php echo esc_attr( $s ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
				<div class="formula">
					<div class="ing l">
						<?php foreach ( array_slice( $top, 0, 2 ) as $x ) : ?>
							<div><span class="pc"><?php echo esc_html( $pc( $x['pct'] ) ); ?></span><h4><?php echo esc_html( $x['name'] ); ?></h4><p><?php echo esc_html( $x['role'] ); ?></p></div>
						<?php endforeach; ?>
					</div>
					<figure class="pic" style="margin:0"><img src="<?php echo esc_url( gg_img( $fpics[ $s ] ) ); ?>" alt="بافت <?php echo esc_attr( $fp->get_name() ); ?>"></figure>
					<div class="ing r">
						<?php foreach ( array_slice( $top, 2, 2 ) as $x ) : ?>
							<div><span class="pc"><?php echo esc_html( $pc( $x['pct'] ) ); ?></span><h4><?php echo esc_html( $x['name'] ); ?></h4><p><?php echo esc_html( $x['role'] ); ?></p></div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="f-stats">
					<div><small class="mono">مواد</small><b><?php echo esc_html( gg_fa_digits( $all_n ) ); ?></b></div>
					<div><small class="mono">عطر</small><b>۰٪</b></div>
					<div><small class="mono">حجم</small><b><?php echo esc_html( (string) get_post_meta( $fp->get_id(), '_gg_size', true ) ); ?></b></div>
					<div><small class="mono">قیمت</small><b><?php echo esc_html( gg_money( $fp->get_price() ) ); ?></b></div>
				</div>
			</div>
		<?php $first = false; endforeach; ?>
	</div>
</section>
<?php endif; ?>

<!-- 05 collection -->
<section class="sec coll" id="collection" aria-labelledby="h-05">
	<div class="wrap">
		<div class="head">
			<div>
				<p class="label mono"><b>۰۵</b><i></i>فروشگاه</p>
				<h2 class="h2" id="h-05">محصولات <span class="it">منتخب</span></h2>
			</div>
			<div class="side"><p class="lead">منتخب محصولات مراقبت پوست گلگون؛ برای دیدن ترکیبات و خرید، محصول را انتخاب کنید.</p><a class="link" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>"><span>مشاهده همه محصولات</span><span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a></div>
		</div>
		<div class="grid4">
			<?php foreach ( $all as $p ) { gg_product_card( $p ); } ?>
		</div>
		<div class="coll-foot mono"><span>ده ماده یا کمتر در هر فرمول</span><span>فهرست کامل ترکیبات در صفحه‌ی هر محصول</span></div>
	</div>
</section>

<!-- 06 texture -->
<section class="sec cream" aria-label="بافت‌ها">
	<div class="wrap tex">
		<figure class="ph" style="margin:0"><img src="<?php echo esc_url( gg_img( 'face-paste.jpg' ) ); ?>" alt="زنی خندان با چشمان بسته و رگه‌ای از گل سبز روی گونه"><span class="chip tag">کرم سد خزه</span></figure>
		<figure class="ph" style="margin:0"><img src="<?php echo esc_url( gg_img( 'centella.jpg' ) ); ?>" alt="برگ سنتلا در ژل شفاف با حباب"><span class="chip tag">Centella asiatica</span></figure>
		<div class="note"><p>آن‌قدر سبک که در کمتر از یک دقیقه جذب شود.</p><span class="mono" style="color:var(--greenhouse)">یادداشت بافت</span></div>
		<figure class="ph" style="margin:0"><img src="<?php echo esc_url( gg_img( 'arm-dropper.jpg' ) ); ?>" alt="قطره‌ی سرم که از قطره‌چکان شیشه‌ای روی ساعد می‌چکد"><span class="chip tag">سرم آب آرام · ۳۰ میلی‌لیتر</span></figure>
	</div>
</section>

<!-- 07 discovery set -->
<section class="sec warm" aria-labelledby="h-07">
	<div class="wrap">
		<div class="set set-panel blush-diag">
			<div>
				<p class="label mono"><b>۰۶</b><i></i>ست آشنایی</p>
				<h2 class="h2" id="h-07">قبل از خرید، <span class="it">نمونه</span> را امتحان کنید.</h2>
				<p class="lead">سه محصول مراقبت پوست را در حجم ۵ میلی‌لیتری سفارش بدهید. اگر محصولی با پوست شما سازگار نباشد، پیش از ارسال جایگزینش می‌کنیم.</p>
				<div class="builder">
					<div class="avoid mono">حساسیت‌های شما <span data-builder-avoid></span></div>
					<ul>
						<li><span class="t"><?php echo gg_icon( 'check' ); ?></span>سرم آب آرام<small>۵ میلی‌لیتر</small></li>
						<li><span class="t"><?php echo gg_icon( 'check' ); ?></span>کرم سد خزه<small>۵ میلی‌لیتر</small></li>
						<li class="swap"><span class="t"><?php echo gg_icon( 'swap' ); ?></span><span><s>روغن آرامش دشت</s> ← شیر پاک‌کن شبنم</span><small>۵ میلی‌لیتر</small></li>
					</ul>
					<div class="foot">
						<div><b>&#8294;€19&#8297;</b><p>ارسال رایگان برای این ست</p></div>
						<a class="btn green" href="<?php echo esc_url( gg_product_url( 'discovery-set' ) ); ?>">خرید ست آشنایی<span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a>
					</div>
				</div>
			</div>
			<figure class="ph" style="margin:0"><img src="<?php echo esc_url( gg_img( 'sample-set.jpg' ) ); ?>" alt="ست آشنایی گلگون: سرم آب آرام، کرم سد خزه و شیر پاک‌کن شبنم در حجم ۵ میلی‌لیتری" loading="lazy" width="1500" height="1600"><span class="chip tag">۳ نمونه‌ی ۵ میلی‌لیتری</span></figure>
		</div>
	</div>
</section>
<?php
get_footer();
