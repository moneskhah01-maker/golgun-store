<?php
/**
 * Dynamic catalogue and menus.
 *
 * - The category tree always comes from WooCommerce (Products → Categories): add, rename, move,
 *   reorder (drag & drop), re-illustrate or hide a category there and the mega menu, the mobile
 *   drawer, the categories page and the shop chips follow. Nothing about categories is hard-coded.
 * - The header and footer links come from Appearance → Menus (locations "primary" and "footer").
 *   The menu item that points at the categories page (or carries the CSS class gg-mega) opens the mega menu.
 */
defined( 'ABSPATH' ) || exit;

/** Every category grouped by parent id, in the store's own order. */
function gg_cat_index() {
	static $by = null;
	if ( null !== $by ) {
		return $by;
	}
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$by    = array();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'menu_order' => 'ASC' ) );
	$skip  = (int) get_option( 'default_product_cat' );
	foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) {
		if ( $t->term_id === $skip && ! $t->count ) {
			continue; // WooCommerce's empty "uncategorised"
		}
		$by[ (int) $t->parent ][] = $t;
	}
	return $by;
}

/** Direct children of a category (0 = top level). */
function gg_cat_children( $parent = 0, $for_menu = false ) {
	$list = gg_cat_index()[ (int) $parent ] ?? array();
	return $for_menu ? array_values( array_filter( $list, function ( $t ) { return ! get_term_meta( $t->term_id, '_gg_hide', true ); } ) ) : $list;
}

/** Image of a category: its own thumbnail, else the nearest ancestor's, else ''. */
function gg_cat_image( $term, $size = 'gg-card' ) {
	$ids = array_merge( array( $term->term_id ), get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );
	foreach ( $ids as $id ) {
		$img = (int) get_term_meta( $id, 'thumbnail_id', true );
		$src = $img ? wp_get_attachment_image_url( $img, $size ) : '';
		if ( $src ) {
			return $src;
		}
	}
	return '';
}

/** Round thumbnail of a category for menus and chips. */
function gg_cat_dot( $term ) {
	$src = gg_cat_image( $term, 'thumbnail' );
	return '<span class="dot">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="" loading="lazy">' : '' ) . '</span>';
}

/** Category names carry the design's accent on their last word. */
function gg_cat_title( $name ) {
	$w    = preg_split( '/\s+/u', trim( $name ) );
	$last = array_pop( $w );
	return ( $w ? esc_html( implode( ' ', $w ) ) . ' ' : '' ) . '<span class="it">' . esc_html( $last ) . '</span>';
}

/** "۴ زیردسته" / "۸ محصول" / "به‌زودی" */
function gg_cat_note( $term ) {
	$kids = count( gg_cat_children( $term->term_id, true ) );
	if ( $kids ) {
		return gg_fa_digits( $kids ) . ' زیردسته';
	}
	return $term->count ? gg_fa_digits( $term->count ) . ' محصول' : 'به‌زودی';
}

/** Breadcrumb trail of a category: home / shop / ancestors / itself. */
function gg_cat_trail( $term, $link_last = false ) {
	$trail = array( array( 'خانه', home_url( '/' ) ), array( 'فروشگاه', gg_url( 'shop' ) ) );
	foreach ( array_reverse( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) ) as $id ) {
		$a       = get_term( $id, 'product_cat' );
		$trail[] = array( $a->name, get_term_link( $a ) );
	}
	$trail[] = array( $term->name, $link_last ? get_term_link( $term ) : null );
	return $trail;
}

/** The deepest category of a product (what its breadcrumb and label show). */
function gg_product_cat( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	usort( $terms, function ( $a, $b ) {
		return count( get_ancestors( $b->term_id, 'product_cat', 'taxonomy' ) ) <=> count( get_ancestors( $a->term_id, 'product_cat', 'taxonomy' ) );
	} );
	return $terms[0];
}

/* ------------------------------------------------------------------ menus */

/** A menu as a plain nested array; falls back to the design's links until a menu is assigned. */
function gg_menu( $location ) {
	static $cache = array();
	if ( isset( $cache[ $location ] ) ) {
		return $cache[ $location ];
	}
	$loc   = get_nav_menu_locations();
	$items = ! empty( $loc[ $location ] ) ? wp_get_nav_menu_items( $loc[ $location ] ) : array();
	if ( ! $items ) {
		$cache[ $location ] = gg_menu_fallback( $location );
		return $cache[ $location ];
	}
	_wp_menu_item_classes_by_context( $items );
	$cat_page = get_page_by_path( 'categories' );
	$by       = array();
	foreach ( $items as $i ) {
		$by[ (int) $i->menu_item_parent ][] = $i;
	}
	$build = function ( $parent ) use ( &$build, $by, $cat_page ) {
		$out = array();
		foreach ( $by[ $parent ] ?? array() as $i ) {
			$is_page = 'page' === $i->object;
			$mega    = in_array( 'gg-mega', (array) $i->classes, true ) || ( $cat_page && $is_page && (int) $i->object_id === $cat_page->ID );
			$cur     = ! empty( $i->current ) || ! empty( $i->current_item_ancestor );
			if ( $mega ) {
				$cur = $cur || ( function_exists( 'is_product_category' ) && is_product_category() );
			} elseif ( $is_page && function_exists( 'wc_get_page_id' ) && (int) $i->object_id === wc_get_page_id( 'shop' ) ) {
				$cur = is_shop() || is_product();
			} elseif ( $is_page && (int) $i->object_id === (int) get_option( 'page_for_posts' ) ) {
				$cur = is_home() || is_singular( 'post' ) || is_category() || ( is_search() && 'post' === get_query_var( 'post_type' ) );
			}
			$out[] = array( 'title' => $i->title, 'url' => $i->url, 'target' => $i->target, 'mega' => $mega, 'current' => $cur, 'children' => $build( (int) $i->ID ) );
		}
		return $out;
	};
	$cache[ $location ] = $build( 0 );
	return $cache[ $location ];
}

function gg_menu_fallback( $location ) {
	$cur  = function_exists( 'is_product_category' ) && is_product_category() ? 'categories' : gg_current_key();
	$item = function ( $title, $url, $key = '' ) use ( $cur ) {
		return array( 'title' => $title, 'url' => $url, 'target' => '', 'mega' => 'categories' === $key, 'current' => $key && $cur === $key, 'children' => array() );
	};
	if ( 'footer' === $location ) {
		return array(
			$item( 'همه‌ی محصولات', gg_url( 'shop' ) ),
			$item( 'دسته‌ها', gg_url( 'categories' ) ),
			$item( 'ست آشنایی', gg_product_url( 'discovery-set' ) ),
			$item( 'مجله', gg_url( 'journal' ) ),
			$item( 'درباره ما', gg_url( 'about' ) ),
			$item( 'پرسش‌ها', gg_url( 'faq' ) ),
			$item( 'ارسال و بازگشت کالا', gg_url( 'faq' ) . '#shipping' ),
			$item( 'تماس', gg_url( 'contact' ) ),
			$item( 'حساب کاربری', gg_url( 'account' ) ),
		);
	}
	return array(
		$item( 'فروشگاه', gg_url( 'shop' ), 'shop' ),
		$item( 'دسته‌ها', gg_url( 'categories' ), 'categories' ),
		$item( 'مجله', gg_url( 'journal' ), 'journal' ),
		$item( 'درباره ما', gg_url( 'about' ), 'about' ),
		$item( 'پرسش‌ها', gg_url( 'faq' ), 'faq' ),
	);
}

/* ------------------------------------------------------------------ shop query */

/** The shop and category pages run on the main query: category, price order and skin concern. */
add_action( 'woocommerce_product_query', function ( $q ) {
	$q->set( 'posts_per_page', 24 );
	$q->set( 'has_password', false );
	$c = isset( $_GET['concern'] ) ? sanitize_key( wp_unslash( $_GET['concern'] ) ) : '';
	if ( $c && isset( gg_concern_labels()[ $c ] ) ) {
		$mq   = array_filter( (array) $q->get( 'meta_query' ) );
		$mq[] = array( 'key' => '_gg_concerns', 'value' => '"' . $c . '"', 'compare' => 'LIKE' );
		$q->set( 'meta_query', $mq );
	}
	if ( ! empty( $_GET['sale'] ) ) { // phpcs:ignore
		$ids = wc_get_product_ids_on_sale();
		$q->set( 'post__in', $ids ? array_merge( (array) $q->get( 'post__in' ), $ids ) : array( 0 ) );
	}
} );

/** An empty category stays out of search results until it has a product. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( function_exists( 'is_product_category' ) && is_product_category() && ! $GLOBALS['wp_query']->found_posts ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );

/* ------------------------------------------------------------------ admin: hide a category from the menus */

function gg_cat_hide_field( $term ) {
	$edit  = $term instanceof WP_Term;
	$on    = $edit && get_term_meta( $term->term_id, '_gg_hide', true );
	$input = '<input type="hidden" name="gg_hide_present" value="1"><label><input type="checkbox" name="gg_hide" value="1"' . checked( (bool) $on, true, false ) . '> این دسته در منوها نشان داده نشود</label>';
	echo $edit ? '<tr class="form-field"><th scope="row">نمایش در منو</th><td>' . $input . '</td></tr>' : '<div class="form-field">' . $input . '</div>'; // phpcs:ignore
}
add_action( 'product_cat_add_form_fields', 'gg_cat_hide_field', 30 );
add_action( 'product_cat_edit_form_fields', 'gg_cat_hide_field', 30 );

function gg_cat_hide_save( $id ) {
	// Only from the category form itself; WordPress has already checked its nonce there.
	if ( isset( $_POST['gg_hide_present'] ) && current_user_can( 'manage_product_terms' ) ) {
		update_term_meta( $id, '_gg_hide', isset( $_POST['gg_hide'] ) ? 1 : 0 );
	}
}
add_action( 'created_product_cat', 'gg_cat_hide_save' );
add_action( 'edited_product_cat', 'gg_cat_hide_save' );
