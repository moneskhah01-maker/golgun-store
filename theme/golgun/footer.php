<?php
/**
 * Site footer — newsletter, links, wordmark (design's .ftr).
 */
defined( 'ABSPATH' ) || exit;
?>
</main>
<footer class="ftr" id="site-footer">
	<div class="wrap">
		<p class="label mono"><i></i>خبرنامه<i></i></p>
		<h2 class="h2">از <span class="it">محصولات جدید</span> باخبر شوید.</h2>
		<form class="sub" data-sub method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="gg_newsletter">
			<?php wp_nonce_field( 'gg_newsletter', 'gg_nonce' ); ?>
			<input type="email" name="email" maxlength="254" placeholder="ایمیل شما" aria-label="ایمیل" required>
			<input type="text" name="gg_website" hidden tabindex="-1" autocomplete="off"><input type="hidden" name="gg_t" value="<?php echo esc_attr( gg_form_stamp() ); ?>">
			<button type="submit">عضویت در خبرنامه</button>
		</form>
		<?php if ( '1' === ( $_GET['subscribed'] ?? '' ) ) : ?><p role="status">ممنون؛ ایمیل شما ثبت شد.</p><?php elseif ( 'error' === ( $_GET['subscribed'] ?? '' ) ) : ?><p role="alert">ثبت نشد، دوباره امتحان کنید.</p><?php endif; ?>
		<p class="note">حداکثر ماهی یک ایمیل می‌فرستیم.</p>
		<nav class="fc-links" aria-label="پاورقی">
			<?php foreach ( gg_menu( 'footer' ) as $gg_m ) : ?><a href="<?php echo esc_url( $gg_m['url'] ); ?>"><?php echo esc_html( $gg_m['title'] ); ?></a><?php endforeach; ?>
		</nav>
	</div>
	<div class="fc-bar mono">
		<div class="wrap">
			<span>© <?php echo esc_html( gg_fa_digits( gg_to_jalali( (int) current_time( 'Y' ), (int) current_time( 'n' ), (int) current_time( 'j' ) )[0] ) ); ?> فروشگاه اینترنتی <?php echo esc_html( gg_brand() ); ?>. تمامی حقوق محفوظ است.</span>
			<span><a href="<?php echo esc_url( gg_url( 'faq' ) . '#privacy' ); ?>">حریم خصوصی</a> · <a href="<?php echo esc_url( gg_url( 'faq' ) . '#terms' ); ?>">قوانین</a> · <a href="#top">بازگشت به بالا ↑</a></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
