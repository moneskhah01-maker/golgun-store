<?php
/**
 * Login / register — design's account.html (auth card with tabs + perks panel).
 * Field names, nonces and actions are WooCommerce's own, so sign-in and sign-up work unchanged.
 */
defined( 'ABSPATH' ) || exit;
$gg_can_register = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
do_action( 'woocommerce_before_customer_login_form' );
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'حساب کاربری', null ) ) ); ?>
	<div class="head">
		<h1 class="h1">فهرست شما، روی <span class="it">هر</span> دستگاه.</h1>
		<div class="side"><p class="lead">وارد شوید تا فهرست پرهیز، سفارش‌ها و تجدید سفارش‌هایتان یک‌جا بماند.</p></div>
	</div>
</div></section>
<section class="sec-tight"><div class="wrap">
	<div class="auth-grid">
		<div class="card-box">
			<?php if ( $gg_can_register ) : ?>
			<div class="auth-tabs" role="tablist">
				<button type="button" role="tab" data-tab="in" aria-selected="true">ورود</button>
				<button type="button" role="tab" data-tab="up" aria-selected="false">ساخت حساب</button>
			</div>
			<?php endif; ?>

			<form class="woocommerce-form woocommerce-form-login login auth-form" method="post" data-auth="in">
				<?php do_action( 'woocommerce_login_form_start' ); ?>
				<p class="woocommerce-form-row form-row">
					<label for="username">ایمیل یا نام کاربری&nbsp;<span class="required" aria-hidden="true">*</span></label>
					<input type="text" class="woocommerce-Input input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" />
				</p>
				<p class="woocommerce-form-row form-row">
					<label for="password">رمز عبور&nbsp;<span class="required" aria-hidden="true">*</span></label>
					<input class="woocommerce-Input input-text" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
				</p>
				<?php do_action( 'woocommerce_login_form' ); ?>
				<div class="row-between">
					<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
						<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" checked /> <span>مرا به خاطر بسپار</span>
					</label>
					<a class="u" href="<?php echo esc_url( wp_lostpassword_url() ); ?>">رمز را فراموش کرده‌اید؟</a>
				</div>
				<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<button type="submit" class="btn full green woocommerce-form-login__submit" name="login" value="ورود">ورود<span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></button>
				<?php do_action( 'woocommerce_login_form_end' ); ?>
			</form>

			<?php if ( $gg_can_register ) : ?>
			<form method="post" class="woocommerce-form woocommerce-form-register register auth-form" data-auth="up" hidden <?php do_action( 'woocommerce_register_form_tag' ); ?>>
				<?php do_action( 'woocommerce_register_form_start' ); ?>
				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
					<p class="woocommerce-form-row form-row">
						<label for="reg_username">نام کاربری&nbsp;<span class="required" aria-hidden="true">*</span></label>
						<input type="text" class="woocommerce-Input input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" />
					</p>
				<?php endif; ?>
				<p class="woocommerce-form-row form-row">
					<label for="reg_email">ایمیل&nbsp;<span class="required" aria-hidden="true">*</span></label>
					<input type="email" class="woocommerce-Input input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required aria-required="true" />
				</p>
				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
					<p class="woocommerce-form-row form-row">
						<label for="reg_password">رمز عبور&nbsp;<span class="required" aria-hidden="true">*</span></label>
						<input type="password" class="woocommerce-Input input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
					</p>
				<?php else : ?>
					<p class="fine-left" style="margin:0">پیوند تعیین رمز عبور به ایمیل شما فرستاده می‌شود.</p>
				<?php endif; ?>
				<?php do_action( 'woocommerce_register_form' ); ?>
				<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
				<button type="submit" class="btn full green woocommerce-form-register__submit" name="register" value="ساخت حساب">ساخت حساب<span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></button>
				<?php do_action( 'woocommerce_register_form_end' ); ?>
			</form>
			<?php endif; ?>
		</div>

		<div class="perks petal-rise">
			<p class="label mono" style="margin:0">با حساب کاربری <i></i></p>
			<h2 class="h2" style="font-size:40px">همه چیز <span class="it">مناسب</span>، همه‌جا.</h2>
			<ul>
				<li><i>✓</i>فهرست پرهیز شما روی هر دستگاه و در هر ایمیل</li>
				<li><i>✓</i>یادآوری تجدید سفارش بر اساس سرعت مصرف هر بطری</li>
				<li><i>✓</i>تاریخچه‌ی سفارش با شماره‌ی سری ساخت، برای هر واکنش</li>
			</ul>
		</div>
	</div>
</div></section>
<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
