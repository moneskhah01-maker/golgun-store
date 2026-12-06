<?php
/**
 * Site footer — newsletter, links, wordmark (design's .ftr).
 */
defined( 'ABSPATH' ) || exit;
?>
</main>
<footer class="ftr" id="site-footer">
	<div class="wrap">
		<p class="label mono"><i></i>نامه‌ی ماهانه<i></i></p>
		<h2 class="h2">فرمول‌های تازه، فقط اگر <span class="it">مناسب</span> شما باشند.</h2>
		<form class="sub" data-sub method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="gg_contact">
			<input type="hidden" name="topic" value="عضویت در نامه‌ی ماهانه">
			<?php wp_nonce_field( 'gg_contact', 'gg_nonce' ); ?>
			<input type="email" name="email" placeholder="ایمیل شما" aria-label="ایمیل" required>
			<input type="hidden" name="message" value="درخواست عضویت">
			<button type="submit">عضویت</button>
		</form>
		<p class="note">ماهی یک ایمیل، فیلترشده با فهرست پرهیز شما.</p>
		<nav class="fc-links" aria-label="پاورقی">
			<a href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">همه‌ی فرمول‌ها</a>
			<a href="<?php echo esc_url( gg_url( 'categories' ) ); ?>">دسته‌ها</a>
			<a href="<?php echo esc_url( gg_product_url( 'discovery-set' ) ); ?>">ست آشنایی</a>
			<a href="<?php echo esc_url( gg_url( 'journal' ) ); ?>">مجله</a>
			<a href="<?php echo esc_url( gg_url( 'about' ) ); ?>">رویکرد ما</a>
			<a href="<?php echo esc_url( gg_url( 'faq' ) ); ?>">پرسش‌ها</a>
			<a href="<?php echo esc_url( gg_url( 'faq', array() ) . '#shipping' ); ?>">ارسال و بازگشت کالا</a>
			<a href="<?php echo esc_url( gg_url( 'contact' ) ); ?>">تماس</a>
			<a href="<?php echo esc_url( gg_url( 'account' ) ); ?>">حساب کاربری</a>
		</nav>
		<div class="fc-mark" aria-hidden="true">گلگون</div>
	</div>
	<div class="fc-bar mono">
		<div class="wrap">
			<span>گلگون · مراقبت پوست گیاهی با فهرست کامل مواد</span>
			<span><a href="<?php echo esc_url( gg_url( 'faq' ) . '#privacy' ); ?>">حریم خصوصی</a> · <a href="<?php echo esc_url( gg_url( 'faq' ) . '#terms' ); ?>">قوانین</a> · <a href="#top">بازگشت به بالا ↑</a></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
