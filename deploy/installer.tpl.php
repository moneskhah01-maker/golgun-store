<?php
/**
 * Golgun one-time setup, run AFTER WordPress's own install wizard has finished.
 * Step 1 activates WooCommerce and the Golgun theme; step 2 loads the store content and deletes this file.
 * Protected by a random token; does nothing without it. No passwords are stored here.
 */
if ( ! isset( $_GET['t'] ) || ! hash_equals( '__TOKEN__', (string) $_GET['t'] ) ) { http_response_code( 404 ); exit; }
@set_time_limit( 600 );
$step = isset( $_GET['step'] ) ? (int) $_GET['step'] : 1;
header( 'Content-Type: text/plain; charset=utf-8' );
require __DIR__ . '/wp-load.php';
if ( ! is_blog_installed() ) { echo "WordPress is not installed yet — finish the install wizard first.\n"; exit; }

if ( 1 === $step ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	update_option( 'WPLANG', 'fa_IR' );
	update_option( 'timezone_string', 'Asia/Tehran' );
	update_option( 'permalink_structure', '/%postname%/' );
	$a = activate_plugin( 'woocommerce/woocommerce.php' );
	echo is_wp_error( $a ) ? 'woo error: ' . $a->get_error_message() . "\n" : "woocommerce active\n";
	switch_theme( 'golgun' );
	echo "theme golgun\nnext: step 2\n";
	exit;
}

if ( 2 === $step ) {
	if ( class_exists( 'WC_Install' ) ) { WC_Install::install(); echo "wc tables ok\n"; }
	if ( ! get_page_by_path( 'shop' ) && class_exists( 'WC_Install' ) ) { WC_Install::create_pages(); echo "wc pages created\n"; }
	update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
	update_option( 'woocommerce_task_list_hidden', 'yes' );
	update_option( 'woocommerce_checkout_privacy_policy_text', 'اطلاعات شما فقط برای پردازش و ارسال سفارش استفاده می‌شود.' );
	update_option( 'woocommerce_registration_privacy_policy_text', 'اطلاعات شما فقط برای مدیریت حساب کاربری استفاده می‌شود.' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	include get_theme_file_path( 'setup/seed.php' );
	flush_rewrite_rules();
	@unlink( __FILE__ );
	echo "\nDONE — installer removed: " . ( file_exists( __FILE__ ) ? 'NO, delete it manually' : 'yes' ) . "\n";
}
