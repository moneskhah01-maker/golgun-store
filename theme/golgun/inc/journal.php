<?php
/**
 * Journal helpers: Persian (Jalali) dates, reading time, topics, and the mosaic layout.
 */
defined( 'ABSPATH' ) || exit;

/** Gregorian → Jalali. Returns [ year, month, day ]. */
function gg_to_jalali( $gy, $gm, $gd ) {
	$m    = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$gy2  = $gm > 2 ? $gy + 1 : $gy;
	$days = 355666 + 365 * $gy + intdiv( $gy2 + 3, 4 ) - intdiv( $gy2 + 99, 100 ) + intdiv( $gy2 + 399, 400 ) + $gd + $m[ $gm - 1 ];
	$jy   = -1595 + 33 * intdiv( $days, 12053 );
	$days %= 12053;
	$jy   += 4 * intdiv( $days, 1461 );
	$days %= 1461;
	if ( $days > 365 ) {
		$jy  += intdiv( $days - 1, 365 );
		$days = ( $days - 1 ) % 365;
	}
	return $days < 186 ? array( $jy, 1 + intdiv( $days, 31 ), 1 + $days % 31 ) : array( $jy, 7 + intdiv( $days - 186, 30 ), 1 + ( $days - 186 ) % 30 );
}

/** "۲۱ آبان ۱۴۰۵" for a post. */
function gg_post_date( $post = null ) {
	list( $y, $m, $d ) = array_map( 'intval', explode( '-', get_post_time( 'Y-n-j', false, $post ) ) );
	list( $y, $m, $d ) = gg_to_jalali( $y, $m, $d );
	$names             = array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
	return gg_fa_digits( $d ) . ' ' . $names[ $m - 1 ] . ' ' . gg_fa_digits( $y );
}

/** Reading time in minutes, Persian digits. */
function gg_post_minutes( $post = null ) {
	if ( post_password_required( $post ) ) {
		return '';
	}
	$words = preg_split( '/\s+/u', trim( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) ), -1, PREG_SPLIT_NO_EMPTY );
	return gg_fa_digits( max( 1, (int) ceil( count( $words ) / 200 ) ) );
}

/** First real topic of a post (WordPress's "uncategorised" doesn't count). */
function gg_post_topic( $post = null ) {
	foreach ( (array) get_the_category( $post ) as $c ) {
		if ( (int) $c->term_id !== (int) get_option( 'default_category' ) ) {
			return $c;
		}
	}
	return null;
}

/** Topics that have posts, biggest first. */
function gg_topics() {
	$t = get_categories( array( 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	return is_wp_error( $t ) ? array() : $t;
}

/** Post title with the design's accent on the word set in the custom field "gg_accent", if any. */
function gg_post_title( $post = null ) {
	$title = esc_html( get_the_title( $post ) );
	if ( post_password_required( $post ) ) {
		return $title;
	}
	$word  = esc_html( trim( (string) get_post_meta( get_post( $post )->ID, 'gg_accent', true ) ) );
	return $word ? preg_replace( '/(?<!\pL)' . preg_quote( $word, '/' ) . '(?!\pL)/u', '<span class="it">' . $word . '</span>', $title, 1 ) : $title;
}

/** The post's picture as a responsive <img>. */
function gg_post_img( $sizes, $eager = false, $post = null ) {
	$id  = post_password_required( $post ) ? 0 : get_post_thumbnail_id( $post );
	$alt = $id ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : '';
	$img = $id ? wp_get_attachment_image( $id, 'full', false, array( 'sizes' => $sizes, 'alt' => $alt, 'loading' => $eager ? 'eager' : 'lazy', 'fetchpriority' => $eager ? 'high' : 'auto', 'class' => '' ) ) : '';
	return $img ? $img : '<img src="' . esc_url( gg_img( 'greenhouse.jpg' ) ) . '" alt="" loading="lazy">';
}

/**
 * Column spans (of 12) for n cards: 7+5, then 4+4+4, repeating; the last row is always filled.
 */
function gg_mosaic( $n ) {
	$out = array();
	while ( $n > 0 ) {
		$row = 0 === count( $out ) % 5 ? array( 7, 5 ) : array( 4, 4, 4 );
		if ( 3 === $n && 2 === count( $row ) ) {
			$row = array( 4, 4, 4 );
		} elseif ( 4 === $n && 3 === count( $row ) ) {
			$row = array( 6, 6, 6, 6 );
		} elseif ( 1 === $n ) {
			$row = array( 12 );
		} elseif ( 2 === $n && 3 === count( $row ) ) {
			$row = array( 6, 6 );
		}
		$out = array_merge( $out, $row );
		$n  -= count( $row );
	}
	return $out;
}

/** The sticky cover story and the topic chips are pulled apart here; the list itself stays the main query. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_home() ) {
		$cover = gg_cover_id();
		$q->set( 'ignore_sticky_posts', true );
		if ( $cover ) {
			$q->set( 'post__not_in', array( $cover ) );
		}
		$q->set( 'posts_per_page', 11 );
	} elseif ( $q->is_category() ) {
		$q->set( 'posts_per_page', 11 );
	}
} );

/** Cover story: the newest sticky post, else the newest post. */
function gg_cover_id() {
	static $id = null;
	if ( null === $id ) {
		$sticky = array_filter( array_map( 'absint', (array) get_option( 'sticky_posts' ) ) );
		$args   = array( 'numberposts' => 1, 'fields' => 'ids', 'post_status' => 'publish', 'suppress_filters' => false );
		$p      = $sticky ? get_posts( $args + array( 'include' => $sticky ) ) : array();
		$p      = $p ? $p : get_posts( $args );
		$id     = $p ? (int) $p[0] : 0;
	}
	return $id;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( is_home() || is_category() || is_tag() || is_date() || is_author() || is_search() || is_singular( 'post' ) ) {
		wp_enqueue_style( 'golgun-journal', get_theme_file_uri( 'assets/css/journal.css' ), array( 'golgun-catalog' ), GG_VER );
	}
}, 20 );

/** Euro amounts inside an article read the same way round as on the cards. */
add_filter( 'the_content', function ( $html ) {
	return preg_replace( '/€\s?[\d۰-۹]+(?:[.,٫][\d۰-۹]+)?/u', '&#8294;$0&#8297;', $html );
} );
