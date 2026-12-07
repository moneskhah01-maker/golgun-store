<?php
/** FAQ — design's faq.html (main content only). Group ids are link targets: keep them. */
defined( 'ABSPATH' ) || exit;
$gg_note     = get_page_by_path( 'why-ten-ingredients', OBJECT, 'post' );
$gg_note_url = $gg_note ? get_permalink( $gg_note ) : gg_url( 'journal' );
?>
<section class="page-head">
	<div class="wrap">
		<?php gg_crumbs( array( array( 'خانه', gg_url( 'home' ) ), array( 'پرسش‌ها', null ) ) ); ?>
		<div class="head">
			<h1 class="h1">پرسش‌ها، با&nbsp;پاسخ‌های <span class="it">ساده</span>.</h1>
			<div class="side"><p class="lead">اگر پرسش شما این‌جا نیست، یکی از فرمول‌سازهای ما ظرف یک روز کاری به ایمیلتان پاسخ می‌دهد.</p></div>
		</div>
	</div>
</section>

<section class="sec-tight">
	<div class="wrap">
		<div class="faq-grid">
			<nav class="faq-nav" aria-label="موضوع پرسش‌ها">
				<a href="#ordering">سفارش</a>
				<a href="#shipping">ارسال و بازگشت</a>
				<a href="#ingredients">ترکیبات</a>
				<a href="#avoid">فهرست پرهیز شما</a>
				<a href="#privacy">حساب کاربری و حریم خصوصی</a>
				<a href="#terms">شرایط</a>
			</nav>

			<div>
				<label class="faq-search"><svg class="a" viewBox="0 0 16 16" style="color:var(--ink-3)"><circle cx="7" cy="7" r="4.5"/><path d="m10.5 10.5 3 3"/></svg><input id="faq-search" placeholder="جست‌وجو در پرسش‌ها، مثلاً بازگشت" aria-label="جست‌وجو در پرسش‌ها"></label>

				<div class="faq-group" id="ordering">
					<h3>سفارش</h3>
					<details class="qa" open><summary>چه روش‌های پرداختی دارید؟</summary><div class="ans">کارت‌به‌کارت و پرداخت در محل؛ درگاه آنلاین به‌زودی.</div></details>
					<details class="qa"><summary>می‌توانم بعد از پرداخت سفارشم را تغییر دهم؟</summary><div class="ans">بله، تا دو ساعت. به ایمیل تأیید سفارش پاسخ دهید تا اندازه را عوض کنیم، محصولی اضافه کنیم یا سفارش را لغو کنیم. بعد از آن، سفارش معمولاً بسته‌بندی شده است.</div></details>
					<details class="qa"><summary>برای اولین سفارش تخفیف دارید؟</summary><div class="ans">در نامه ماهانه عضو شوید تا ۱۰٪ تخفیف برای اولین سفارشتان بگیرید.</div></details>
				</div>

				<div class="faq-group" id="shipping">
					<h3>ارسال و بازگشت</h3>
					<details class="qa"><summary>هزینه‌ی ارسال چقدر است؟</summary><div class="ans">ارسال عادی در ۳ تا ۵ روز کاری &#8294;€4.90&#8297; است و برای سفارش‌های از &#8294;€60&#8297; به بالا رایگان. ارسال سریع روز بعد، برای سفارش‌های پیش از ساعت ۱۴، &#8294;€9&#8297; است.</div></details>
					<details class="qa"><summary>به کجا ارسال می‌کنید؟</summary><div class="ans">ارسال به سراسر ایران. بسته‌ها را در کاغذ قابل استفاده‌ی دوباره و بدون پرکننده‌ی پلاستیکی می‌پیچیم.</div></details>
					<details class="qa"><summary>محصول باز شده را هم می‌شود برگرداند؟</summary><div class="ans">بله. اگر فرمولی به پوستتان نساخت، تا ۳۰ روز، باز شده یا نشده، آن را برگردانید تا کل مبلغ را پس بدهیم. بگویید چه پیش آمد تا فرمولی پیشنهاد کنیم که مناسب‌تان باشد.</div></details>
				</div>

				<div class="faq-group" id="ingredients">
					<h3>ترکیبات</h3>
					<details class="qa"><summary>چرا ده ماده یا کمتر؟</summary><div class="ans">هر ماده احتمال کوچکی برای واکنش است. فهرست کوتاه کمک می‌کند بدانید چه چیزی روی پوستتان است و اگر مشکلی پیش آمد، مقصر را پیدا کنید. <a class="u" href="<?php echo esc_url( $gg_note_url ); ?>">یادداشت کامل را بخوانید</a>.</div></details>
					<details class="qa"><summary>درصدها دقیق‌اند؟</summary><div class="ans">بالای ۱٪ به نزدیک‌ترین عدد صحیح و زیر ۱٪ تا یک رقم اعشار گرد می‌شوند. ترتیب مواد روی برچسب، ترتیب مقدارشان در بطری است.</div></details>
					<details class="qa"><summary>محصولی بو دارد؟</summary><div class="ans">فقط روغن آرامش دشت، که ۰٫۴٪ روغن اسطوخودوس دارد. این روی جلد بطری نوشته شده و اگر اسطوخودوس در فهرست پرهیز شما باشد، در فروشگاه علامت می‌خورد.</div></details>
					<details class="qa"><summary>فرمول‌ها روی حیوانات آزمایش می‌شوند؟</summary><div class="ans">نه. نه فرمول‌ها و نه هیچ‌کدام از مواد آن‌ها.</div></details>
				</div>

				<div class="faq-group" id="avoid">
					<h3>فهرست پرهیز شما</h3>
					<details class="qa"><summary>فهرست پرهیز چطور کار می‌کند؟</summary><div class="ans">موادی را که پوستتان به آن‌ها واکنش نشان می‌دهد با کلمه‌های روزمره اضافه کنید. ما هر کدام را با همه‌ی نام‌هایی که ممکن است روی برچسب پشتشان پنهان شود تطبیق می‌دهیم و هر فرمولی را که آن را دارد، در کل فروشگاه علامت می‌زنیم.</div></details>
					<details class="qa"><summary>فهرستم کجا ذخیره می‌شود؟</summary><div class="ans">تا وقتی حساب کاربری نسازید، در همین مرورگر. با حساب کاربری، در همه‌ی دستگاه‌هایتان همراهتان است. <a class="u" href="<?php echo esc_url( gg_url( 'account' ) ); ?>">مدیریت فهرست</a>.</div></details>
				</div>

				<div class="faq-group" id="privacy">
					<h3>حساب کاربری و حریم خصوصی</h3>
					<details class="qa"><summary>با فهرست پرهیز من چه می‌کنید؟</summary><div class="ans">فقط برای فیلتر کردن فروشگاه و نامه ماهانه برای شما از آن استفاده می‌کنیم. هرگز فروخته یا با کسی به اشتراک گذاشته نمی‌شود و هر وقت بخواهید می‌توانید از حساب کاربری‌تان پاکش کنید.</div></details>
					<details class="qa"><summary>چطور حساب کاربری‌ام را حذف کنم؟</summary><div class="ans">از صفحه‌ی حساب کاربری، یا با نوشتن به ما. داده‌های شما ظرف ۳۰ روز پاک می‌شود، به جز سوابق سفارش که برای مالیات باید نگه داریم.</div></details>
				</div>

				<div class="faq-group" id="terms">
					<h3>شرایط</h3>
					<details class="qa"><summary>شرایط خرید در یک نگاه چیست؟</summary><div class="ans">سفارش را تا دو ساعت پس از پرداخت می‌توانید تغییر دهید یا لغو کنید، هر فرمول را تا ۳۰ روز، باز شده یا نشده، برگردانید و هر وقت خواستید حذف داده‌هایتان را بخواهید. برای هر پرسش دیگری <a class="u" href="<?php echo esc_url( gg_url( 'contact' ) ); ?>">به ما بنویسید</a>.</div></details>
				</div>

				<div class="help gh-green">
					<div>
						<p class="mono" style="margin:0 0 10px;color:#AFC3A5">هنوز مطمئن نیستید؟</p>
						<h3>از یک <span class="it">فرمول‌ساز</span> بپرسید.</h3>
					</div>
					<a class="btn" href="<?php echo esc_url( gg_url( 'contact' ) ); ?>" style="background:#fff;color:var(--ink)">به ما بنویسید<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
				</div>
			</div>
		</div>
	</div>
</section>
