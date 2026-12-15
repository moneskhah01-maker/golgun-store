<?php
/** Contact and newsletter requests. Submissions are available to site administrators. */
defined( 'ABSPATH' ) || exit;

function gg_form_field( $key, $max ) {
	$value = $_POST[ $key ] ?? '';
	return is_string( $value ) && strlen( $value ) <= $max ? wp_unslash( $value ) : null;
}

/** "time.signature" printed in the forms; a form sent back in under three seconds, or with a forged time, is a bot. */
function gg_form_stamp() {
	$t = (string) time();
	return $t . '.' . substr( wp_hash( 'gg_form_t|' . $t ), 0, 16 );
}

function gg_form_stamp_ok( $stamp ) {
	if ( ! is_string( $stamp ) || ! preg_match( '/^(\d{10})\.([0-9a-f]{16})$/', $stamp, $m ) ) {
		return false;
	}
	$age = time() - (int) $m[1];
	return hash_equals( substr( wp_hash( 'gg_form_t|' . $m[1] ), 0, 16 ), $m[2] ) && $age >= 3 && $age <= 2 * DAY_IN_SECONDS;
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
	if ( in_array( null, array( $name, $email, $topic, $message, $order ), true ) || '' !== gg_form_field( 'gg_website', 400 ) || ! gg_form_stamp_ok( gg_form_field( 'gg_t', 40 ) ) ) {
		gg_form_result( 400, $newsletter );
	}
	$email   = sanitize_email( $email );
	$message = $newsletter ? 'درخواست عضویت' : sanitize_textarea_field( $message );
	if ( ! is_email( $email ) || '' === $message ) {
		gg_form_result( 400, $newsletter );
	}

	// Do not retain IP addresses, email addresses, or untrusted proxy headers in counters.
	// Per address, per network (an IPv6 visitor owns a whole /64) and a ceiling for the whole site,
	// so changing the address or the IPv6 suffix cannot fill the database.
	$limits = array( 'email:' . strtolower( $email ) => 5, 'site' => 120 );
	$ip     = (string) ( $_SERVER['REMOTE_ADDR'] ?? '' );
	if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
		$limits[ 'ip6:' . bin2hex( substr( inet_pton( $ip ), 0, 8 ) ) ] = 30;
	} elseif ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
		$limits[ 'ip:' . $ip ] = filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ? 30 : 120;
	}
	// A newsletter address that is already on the list is simply thanked again.
	if ( $newsletter && get_posts( array( 'post_type' => 'gg_message', 'post_status' => 'private', 'meta_key' => '_gg_email', 'meta_value' => $email, 'title' => 'عضویت در نامه‌ی ماهانه', 'fields' => 'ids', 'numberposts' => 1, 'no_found_rows' => true ) ) ) {
		gg_form_result( 200, true );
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

/** The sender of a message, shown read-only to the administrators who can open it. */
add_filter( 'manage_gg_message_posts_columns', function ( $cols ) {
	$out = array();
	foreach ( $cols as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'title' === $k ) {
			$out['gg_from'] = 'فرستنده';
		}
	}
	return $out;
} );
add_action( 'manage_gg_message_posts_custom_column', function ( $col, $id ) {
	if ( 'gg_from' === $col ) {
		echo esc_html( trim( get_post_meta( $id, '_gg_name', true ) . ' ' ) ) . '<br><a href="mailto:' . esc_attr( antispambot( (string) get_post_meta( $id, '_gg_email', true ) ) ) . '">' . esc_html( (string) get_post_meta( $id, '_gg_email', true ) ) . '</a>';
	}
}, 10, 2 );
add_action( 'add_meta_boxes_gg_message', function () {
	add_meta_box( 'gg-from', 'فرستنده', function ( $post ) {
		echo '<p><b>' . esc_html( (string) get_post_meta( $post->ID, '_gg_name', true ) ) . '</b><br>' . esc_html( (string) get_post_meta( $post->ID, '_gg_email', true ) ) . '</p>';
	}, 'gg_message', 'side', 'high' );
} );
