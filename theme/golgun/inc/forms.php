<?php
/**
 * Contact form handler and newsletter sign-up. Stores submissions as private messages
 * (no mail is sent unless the site's mail is configured by the owner).
 */
defined( 'ABSPATH' ) || exit;

function gg_handle_contact() {
	if ( ! isset( $_POST['gg_nonce'] ) || ! wp_verify_nonce( $_POST['gg_nonce'], 'gg_contact' ) ) {
		wp_die( 'درخواست نامعتبر است.' );
	}
	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$topic   = sanitize_text_field( wp_unslash( $_POST['topic'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	if ( ! $email || ! $message ) {
		wp_safe_redirect( add_query_arg( 'sent', 'error', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}
	wp_insert_post( array(
		'post_type'    => 'gg_message',
		'post_status'  => 'private',
		'post_title'   => $topic ? $topic : 'پیام تماس',
		'post_content' => $message,
		'meta_input'   => array( '_gg_name' => $name, '_gg_email' => $email ),
	) );
	wp_safe_redirect( add_query_arg( 'sent', '1', wp_get_referer() ?: home_url( '/contact/' ) ) );
	exit;
}
add_action( 'admin_post_nopriv_gg_contact', 'gg_handle_contact' );
add_action( 'admin_post_gg_contact', 'gg_handle_contact' );

add_action( 'init', function () {
	register_post_type( 'gg_message', array(
		'label'        => 'پیام‌های تماس',
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'supports'     => array( 'title', 'editor' ),
	) );
} );
