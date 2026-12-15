<?php
/** Contact and newsletter requests. Submissions are available to site administrators. */
defined( 'ABSPATH' ) || exit;

function gg_form_field( $key, $max ) {
	$value = $_POST[ $key ] ?? '';
	return is_string( $value ) && strlen( $value ) <= $max ? wp_unslash( $value ) : null;
}

function gg_form_result( $status, $newsletter ) {
	if ( $newsletter && '1' === gg_form_field( 'gg_ajax', 1 ) ) {
		if ( 200 === $status ) {
			wp_send_json_success();
		}
		wp_send_json_error( null, $status );
	}
	$target = gg_url( 'contact' );
	if ( $newsletter ) {
		$target = wp_validate_redirect( wp_get_referer() ?: '', home_url( '/' ) );
	}
	wp_safe_redirect( add_query_arg( $newsletter ? 'subscribed' : 'sent', 200 === $status ? '1' : 'error', $target ), 303 );
	exit;
}

function gg_handle_contact() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		header( 'Allow: POST' );
		wp_die( 'درخواست نامعتبر است.', '', array( 'response' => 405 ) );
	}
	$newsletter = 'gg_newsletter' === ( $_POST['action'] ?? '' );
	$action     = $newsletter ? 'gg_newsletter' : 'gg_contact';
	$nonce      = gg_form_field( 'gg_nonce', 32 );
	if ( ! $nonce || ! wp_verify_nonce( $nonce, $action ) ) {
		gg_form_result( 403, $newsletter );
	}

	$name    = gg_form_field( 'name', 400 );
	$email   = gg_form_field( 'email', 254 );
	$topic   = gg_form_field( 'topic', 400 );
	$message = gg_form_field( 'message', 16000 );
	$order   = gg_form_field( 'order', 80 );
	if ( in_array( null, array( $name, $email, $topic, $message, $order ), true ) || '' !== gg_form_field( 'gg_website', 400 ) ) {
		gg_form_result( 400, $newsletter );
	}
	$email   = sanitize_email( $email );
	$message = $newsletter ? 'درخواست عضویت' : sanitize_textarea_field( $message );
	if ( ! is_email( $email ) || '' === $message ) {
		gg_form_result( 400, $newsletter );
	}

	// Do not retain IP addresses, email addresses, or untrusted proxy headers in counters.
	$limits = array( 'email:' . strtolower( $email ) => 5 );
	$ip = $_SERVER['REMOTE_ADDR'] ?? '';
	if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
		$limits[ 'ip:' . $ip ] = 30;
	}
	$window = 15 * MINUTE_IN_SECONDS;
	$bucket = (string) floor( time() / $window );
	$counts = array();
	foreach ( $limits as $key => $limit ) {
		$id = 'gg_form_' . wp_hash( $bucket . ':' . $key );
		$counts[ $id ] = (int) get_transient( $id );
		if ( $counts[ $id ] >= $limit ) {
			gg_form_result( 429, $newsletter );
		}
	}
	foreach ( $counts as $id => $count ) {
		set_transient( $id, $count + 1, $window );
	}

	$title = $newsletter ? 'عضویت در نامه‌ی ماهانه' : sanitize_text_field( $topic );
	if ( ! $newsletter && '' !== trim( $order ) ) {
		$message .= "\n\nشماره سفارش: " . sanitize_text_field( $order );
	}
	$id = wp_insert_post( wp_slash( array(
		'post_type'    => 'gg_message',
		'post_status'  => 'private',
		'post_title'   => $title ?: 'پیام تماس',
		'post_content' => $message,
		'meta_input'   => array( '_gg_name' => sanitize_text_field( $name ), '_gg_email' => $email ),
	) ), true );
	gg_form_result( $id && ! is_wp_error( $id ) ? 200 : 500, $newsletter );
}
add_action( 'admin_post_nopriv_gg_contact', 'gg_handle_contact' );
add_action( 'admin_post_gg_contact', 'gg_handle_contact' );
add_action( 'admin_post_nopriv_gg_newsletter', 'gg_handle_contact' );
add_action( 'admin_post_gg_newsletter', 'gg_handle_contact' );

add_action( 'init', function () {
	register_post_type( 'gg_message', array(
		'label'           => 'پیام‌های تماس',
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'can_export'      => false,
		'capability_type' => array( 'gg_message', 'gg_messages' ),
		'map_meta_cap'    => true,
		'capabilities'    => array_fill_keys( array(
			'create_posts', 'edit_posts', 'edit_others_posts', 'edit_private_posts', 'edit_published_posts',
			'delete_posts', 'delete_others_posts', 'delete_private_posts', 'delete_published_posts',
			'publish_posts', 'read_private_posts',
		), 'manage_options' ),
		'supports'        => array( 'title', 'editor' ),
	) );
} );
