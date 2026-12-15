<?php
/**
 * One-time catalogue set-up: the owner's category tree and the two menus.
 * Runs once, the first time a shop manager opens the dashboard after this version is deployed.
 * It only ADDS what is missing (matched by slug), so later edits in the dashboard are never overwritten.
 */
defined( 'ABSPATH' ) || exit;

/** [ slug, name, image in assets/img, description, children ] */
function gg_catalog_tree() {
	$leaf = function ( $slug, $name ) { return array( $slug, $name, 'cat/' . $slug . '.jpg', '', array() ); };
	return array(
		array( 'makeup', 'آرایشی', 'cat/makeup.jpg', 'رنگ و پوشش برای صورت، چشم و لب، کنار ابزارهایی که دست را دقیق‌تر می‌کنند.', array(
			array( 'face-makeup', 'آرایش صورت', 'cat/face-makeup.jpg', 'از پرایمر تا فیکس؛ لایه به لایه، برای پوستی یکدست.', array(
				$leaf( 'foundation', 'کرم پودر' ),
				$leaf( 'primer', 'پرایمر' ),
				$leaf( 'blush', 'رژگونه' ),
				$leaf( 'concealer', 'کانسیلر' ),
				$leaf( 'contour', 'کانتور' ),
				$leaf( 'highlighter', 'هایلایتر' ),
				$leaf( 'setting-spray-powder', 'اسپری و پودر فیکس' ),
			) ),
			array( 'eye-makeup', 'آرایش چشم', 'cat/eye-makeup.jpg', 'خط، حجم و سایه؛ از ملایمِ روز تا پررنگِ شب.', array(
				$leaf( 'eye-pencil', 'مداد چشم' ),
				$leaf( 'eyeliner', 'خط چشم' ),
				$leaf( 'mascara', 'ریمل' ),
				$leaf( 'eyeshadow', 'سایه' ),
				$leaf( 'brow-gel-soap', 'ژل و صابون ابرو' ),
			) ),
			array( 'lip-makeup', 'آرایش لب', 'cat/lip-makeup.jpg', 'از مات مخملی تا براق شفاف.', array(
				$leaf( 'lipstick', 'رژ' ),
				$leaf( 'lip-liner', 'مداد و خط لب' ),
				$leaf( 'lip-gloss', 'لیپ گلاس' ),
				$leaf( 'lip-tint', 'تینت' ),
			) ),
			array( 'makeup-tools', 'ابزار آرایشی', 'cat/makeup-tools.jpg', 'چیزهای کوچکی که نتیجه را عوض می‌کنند.', array(
				$leaf( 'brush-sets', 'ست براش' ),
				$leaf( 'sponges-blenders', 'اسفنج و بیوتی بلندر' ),
				$leaf( 'sharpeners', 'تراش' ),
				$leaf( 'makeup-bags', 'کیف لوازم آرایشی' ),
				$leaf( 'mirrors', 'آینه' ),
			) ),
		) ),
		array( 'skincare', 'مراقبتی', 'stack.jpg', 'مراقبت روزانه‌ی صورت و بدن، قدم به قدم.', array(
			array( 'face-care', 'مراقبت صورت', 'arm-dropper.jpg', 'پاک‌سازی، آبرسانی و ترمیم؛ هر گام یک فرمول کوتاه.', array() ),
			array( 'body-care', 'مراقبت بدن', 'cat/body-care.jpg', 'نرمی و آبرسانی برای پوست بدن.', array() ),
		) ),
		array( 'hygiene', 'محصولات بهداشتی', 'cat/hygiene.jpg', 'پاکیزگی روزانه، ملایم با پوست و آسان برای استفاده.', array() ),
		array( 'hair', 'مو', 'cat/hair.jpg', 'شامپو، ماسک و مراقبت مو، برای موهایی که حالت می‌گیرند.', array() ),
		array( 'fragrance-spray', 'عطر و اسپری', 'cat/fragrance.jpg', 'رایحه‌ای سبک برای هر روز.', array() ),
		array( 'appliances', 'لوازم برقی', 'cat/appliances.jpg', 'سشوار، اتو و ابزار برقی برای حالت‌دادن به مو.', array() ),
	);
}

/** Put a bundled theme image into the media library once and return its id. */
function gg_catalog_image( $file ) {
	$src = get_theme_file_path( 'assets/img/' . $file );
	if ( ! $file || ! is_readable( $src ) ) {
		return 0;
	}
	$have = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_gg_seed_file', 'meta_value' => $file, 'numberposts' => 1, 'fields' => 'ids' ) ); // phpcs:ignore
	if ( $have ) {
		return (int) $have[0];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$name = 'golgun-' . str_replace( '/', '-', $file );
	$tmp  = wp_tempnam( $name );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_gg_seed_file', $file );
	return (int) $id;
}

function gg_catalog_seed() {
	$log  = array();
	$todo = array();
	$walk = function ( $nodes, $parent ) use ( &$walk, &$log, &$todo ) {
		foreach ( $nodes as $i => $n ) {
			list( $slug, $name, $img, $desc, $kids ) = $n;
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $t ) {
				$id = (int) $t->term_id;
				if ( 0 === (int) $t->parent && $parent ) {
					wp_update_term( $id, 'product_cat', array( 'parent' => $parent ) );
					update_term_meta( $id, 'order', $i );
					$log[] = "moved $slug";
				}
			} else {
				$r = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug, 'parent' => $parent, 'description' => $desc ) );
				if ( is_wp_error( $r ) ) {
					$log[] = "error $slug: " . $r->get_error_message();
					continue;
				}
				$id = (int) $r['term_id'];
				update_term_meta( $id, 'order', $i );
				$log[] = "added $slug";
			}
			if ( $img && ! get_term_meta( $id, 'thumbnail_id', true ) ) {
				$todo[ $id ] = $img;
			}
			$walk( $kids, $id );
		}
	};
	$walk( gg_catalog_tree(), 0 );
	update_option( 'gg_catalog_images', $todo, false );

	// Menus: created from the design's links, then edited freely in Appearance → Menus.
	$loc   = get_nav_menu_locations();
	$pages = array(
		'shop'    => (int) get_option( 'woocommerce_shop_page_id' ),
		'journal' => (int) get_option( 'page_for_posts' ),
		'account' => (int) get_option( 'woocommerce_myaccount_page_id' ),
	);
	foreach ( array( 'categories', 'about', 'faq', 'contact' ) as $slug ) {
		$p              = get_page_by_path( $slug );
		$pages[ $slug ] = $p ? $p->ID : 0;
	}
	$make = function ( $location, $menu_name, $links ) use ( &$loc, $pages, &$log ) {
		if ( ! empty( $loc[ $location ] ) && wp_get_nav_menu_object( $loc[ $location ] ) ) {
			return;
		}
		$m  = wp_get_nav_menu_object( $menu_name );
		$id = $m ? $m->term_id : wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $id ) ) {
			$log[] = "menu error $location";
			return;
		}
		if ( ! wp_get_nav_menu_items( $id ) ) {
			foreach ( $links as $l ) {
				$item = array( 'menu-item-title' => $l[0], 'menu-item-status' => 'publish' );
				if ( isset( $pages[ $l[1] ] ) ) {
					if ( ! $pages[ $l[1] ] ) {
						continue;
					}
					$item += array( 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $l[1] ], 'menu-item-type' => 'post_type' );
				} else {
					$item += array( 'menu-item-type' => 'custom', 'menu-item-url' => $l[1] );
				}
				wp_update_nav_menu_item( $id, 0, $item );
			}
		}
		$loc[ $location ] = (int) $id;
		$log[]            = "menu $location";
	};
	$make( 'primary', 'منوی اصلی گلگون', array( array( 'فروشگاه', 'shop' ), array( 'دسته‌ها', 'categories' ), array( 'مجله', 'journal' ), array( 'درباره ما', 'about' ), array( 'پرسش‌ها', 'faq' ) ) );
	$make( 'footer', 'منوی پاورقی گلگون', array(
		array( 'همه‌ی محصولات', 'shop' ),
		array( 'دسته‌ها', 'categories' ),
		array( 'ست آشنایی', gg_product_url( 'discovery-set' ) ),
		array( 'مجله', 'journal' ),
		array( 'درباره ما', 'about' ),
		array( 'پرسش‌ها', 'faq' ),
		array( 'ارسال و بازگشت کالا', gg_url( 'faq' ) . '#shipping' ),
		array( 'تماس', 'contact' ),
		array( 'حساب کاربری', 'account' ),
	) );
	set_theme_mod( 'nav_menu_locations', $loc );
	clean_taxonomy_cache( 'product_cat' );
	return $log;
}

/** Journal topics named for a beauty store (2026-12-07). Only touches a topic that still has its first name. */
function gg_topics_rename() {
	$map = array(
		'ingredients' => array( 'مواد', 'ترکیبات مؤثر', 'ترکیبات محصولات زیبایی و بهداشتی؛ چه کاری برای پوست می‌کنند و برای چه کسی مناسب‌اند.' ),
		'routines'    => array( 'روتین‌ها', 'روتین مراقبت پوست', 'قدم‌به‌قدم، از پاک‌سازی تا آبرسانی؛ روتین‌هایی که واقعاً وقت دارید انجامشان دهید.' ),
		'labels'      => array( 'خواندن برچسب', 'راهنمای خرید', 'چطور برچسب را بخوانید و محصولی را بخرید که به پوستتان می‌آید.' ),
		'greenhouse'  => array( 'گلخانه', 'زیبایی طبیعی', 'گیاهان و عصاره‌هایی که زیبایی را ساده‌تر می‌کنند.' ),
	);
	foreach ( $map as $slug => $n ) {
		$t = get_term_by( 'slug', $slug, 'category' );
		if ( $t && $t->name === $n[0] ) {
			wp_update_term( $t->term_id, 'category', array( 'name' => $n[1], 'description' => $t->description ? $t->description : $n[2] ) );
		}
	}
	$p = get_page_by_path( 'why-ten-ingredients', OBJECT, 'post' );
	if ( $p && ! metadata_exists( 'post', $p->ID, 'gg_accent' ) ) {
		add_post_meta( $p->ID, 'gg_accent', 'ده', true );
	}
}
add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( ! wp_doing_ajax() && 1 > (int) get_option( 'gg_topics_ver' ) && current_user_can( 'manage_categories' ) ) {
		update_option( 'gg_topics_ver', 1 );
		gg_topics_rename();
	}
} );

/** Import the next few category pictures (resizing is slow on shared hosting). Returns how many are left. */
function gg_catalog_images_step( $max = 5 ) {
	$todo = (array) get_option( 'gg_catalog_images', array() );
	foreach ( array_slice( $todo, 0, $max, true ) as $id => $img ) {
		unset( $todo[ $id ] );
		update_option( 'gg_catalog_images', $todo, false ); // before the work, so one bad file can never block the rest
		if ( ! get_term_meta( $id, 'thumbnail_id', true ) ) {
			$att = gg_catalog_image( $img );
			if ( $att ) {
				update_term_meta( $id, 'thumbnail_id', $att );
			}
		}
	}
	return count( $todo );
}

add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( ! wp_doing_ajax() && current_user_can( 'manage_woocommerce' ) && get_option( 'gg_catalog_images' ) ) {
		gg_catalog_images_step();
	}
}, 20 );

add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( wp_doing_ajax() || 1 <= (int) get_option( 'gg_catalog_ver' ) || ! current_user_can( 'manage_woocommerce' ) || ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}
	update_option( 'gg_catalog_ver', 1 ); // first, so a slow image import can never run twice
	update_option( 'gg_catalog_log', gg_catalog_seed(), false );
} );

/**
 * The owner's final list (2026-12-07): face care has no sub-categories, and "lip pencil" is "lip pencil and liner".
 * The six old skincare categories are not deleted: their products move up to face care and they are hidden.
 * What moved is kept in the option gg_catalog_moved, so it can be put back.
 */
function gg_catalog_owner_list() {
	$face = get_term_by( 'slug', 'face-care', 'product_cat' );
	if ( ! $face ) {
		return false;
	}
	$t = get_term_by( 'slug', 'lip-liner', 'product_cat' );
	if ( $t && 'مداد لب' === $t->name ) {
		wp_update_term( $t->term_id, 'product_cat', array( 'name' => 'مداد و خط لب' ) );
	}
	$moved = (array) get_option( 'gg_catalog_moved', array() );
	foreach ( array( 'cleansers', 'serums', 'moisturisers', 'oils', 'mists', 'sets' ) as $slug ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $t ) {
			continue;
		}
		$ids = get_objects_in_term( $t->term_id, 'product_cat' );
		foreach ( is_wp_error( $ids ) ? array() : $ids as $id ) {
			$moved[ $slug ][] = (int) $id;
			wp_add_object_terms( (int) $id, (int) $face->term_id, 'product_cat' );
			wp_remove_object_terms( (int) $id, (int) $t->term_id, 'product_cat' );
			wc_delete_product_transients( (int) $id );
		}
		update_term_meta( $t->term_id, '_gg_hide', 1 );
	}
	update_option( 'gg_catalog_moved', $moved, false );
	return true;
}

add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( ! wp_doing_ajax() && 2 > (int) get_option( 'gg_catalog_ver' ) && 1 <= (int) get_option( 'gg_catalog_ver' ) && current_user_can( 'manage_woocommerce' ) && taxonomy_exists( 'product_cat' ) && gg_catalog_owner_list() ) {
		update_option( 'gg_catalog_ver', 2 );
	}
}, 15 );

/** A hidden category with no products leads to its parent, so old links keep working. */
add_action( 'template_redirect', function () {
	$t = function_exists( 'is_product_category' ) && is_product_category() ? get_queried_object() : null;
	if ( $t && $t->parent && ! $GLOBALS['wp_query']->found_posts && get_term_meta( $t->term_id, '_gg_hide', true ) && empty( $_GET ) ) {
		wp_safe_redirect( get_term_link( (int) $t->parent, 'product_cat' ), 302 );
		exit;
	}
} );

/** Final clean-up (2026-12-07): the six old skincare sub-categories are deleted, but only when they hold no product. */
function gg_catalog_remove_old() {
	foreach ( array( 'cleansers', 'serums', 'moisturisers', 'oils', 'mists', 'sets' ) as $slug ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $t && ! get_objects_in_term( $t->term_id, 'product_cat' ) && ! is_wp_error( $t ) ) {
			wp_delete_term( $t->term_id, 'product_cat' );
		}
	}
}
add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( ! wp_doing_ajax() && 2 <= (int) get_option( 'gg_catalog_ver' ) && 3 > (int) get_option( 'gg_catalog_ver' ) && current_user_can( 'manage_woocommerce' ) ) {
		gg_catalog_remove_old();
		update_option( 'gg_catalog_ver', 3 );
	}
}, 16 );

/** Links to the deleted sub-categories land on face care. */
add_action( 'template_redirect', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( is_404() && preg_match( '#/product-category/skincare/face-care/(cleansers|serums|moisturisers|oils|mists|sets)/?$#', wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) ?: '' ) ) {
		wp_safe_redirect( home_url( '/product-category/skincare/face-care/' ), 301 );
		exit;
	}
} );

/** "رویکرد ما" becomes "درباره ما" in the menus and as the page's own title (owner, 2026-12-07). Runs once. */
add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( wp_doing_ajax() || get_option( 'gg_about_renamed' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'gg_about_renamed', 1 );
	foreach ( get_posts( array( 'post_type' => array( 'nav_menu_item', 'page' ), 'post_status' => 'publish', 'numberposts' => -1 ) ) as $p ) {
		if ( 'رویکرد ما' === trim( $p->post_title ) ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_title' => 'درباره ما' ) );
		}
	}
} );

/** Site tagline, two product texts and one category text that still spoke as a maker, not a shop (2026-12-07). Only untouched ones change. */
add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( wp_doing_ajax() || get_option( 'gg_shop_words' ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'wc_get_product' ) ) {
		return;
	}
	update_option( 'gg_shop_words', 1 );
	gg_shop_words_apply();
}, 30 );

function gg_shop_words_apply() {
	if ( 'مراقبت پوست گیاهی با فهرست کامل مواد' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'فروشگاه اینترنتی لوازم آرایشی و بهداشتی' );
	}
	$words = array(
		'discovery-set'  => array( 'سه نمونه‌ی ۵ میلی‌لیتری مطابق فهرست پرهیز شما. دو هفته آزمایش پیش از خرید سایز کامل.', 'سه نمونه‌ی ۵ میلی‌لیتری از محصولات مراقبت پوست؛ برای دو هفته استفاده، پیش از خرید سایز کامل.' ),
		'moss-barrier-cream' => array( 'کرمی غنی اما زودجذب که سد پوستی فشرده را با اسکوالان، جو دوسر و سرامید بازسازی می‌کند.', 'کرمی مغذی و زودجذب که با اسکوالان، جو دوسر و سرامید به تقویت سد پوستی کمک می‌کند.' ),
		'field-calm-oil' => array( 'روغن سبک صورت با سنتلای رشدیافته در گلخانه‌ی ما. قرمزی را آرام می‌کند و لکه‌های خشک را نرم می‌کند.', 'روغن سبک صورت با عصاره‌ی سنتلا؛ قرمزی را آرام و لکه‌های خشک را نرم می‌کند.' ),
	);
	foreach ( $words as $slug => $x ) {
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $p ) {
			continue;
		}
		$new = array();
		if ( trim( $p->post_excerpt ) === $x[0] ) {
			$new['post_excerpt'] = $x[1];
		}
		if ( trim( wp_strip_all_tags( $p->post_content ) ) === $x[0] ) {
			$new['post_content'] = $x[1];
		}
		if ( $new ) {
			wp_update_post( wp_slash( $new + array( 'ID' => $p->ID ) ) );
		}
	}
	$roles = array(
		'پایه‌ی فرمول'                => 'پایه‌ی آبی محصول',
		'خنک‌کننده‌ی قرمزی قابل‌مشاهده' => 'خنک‌کردن پوست و کاهش قرمزی',
		'تسکین سد پوستی سفت‌شده'      => 'آرام‌کردن پوست خشک و کشیده',
		'نرم‌کردن لکه‌های خشک'        => 'نرم‌کردن نواحی خشک پوست',
		'کشاندن آب به پوست'          => 'جذب و حفظ رطوبت پوست',
	);
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_gg_ingredients' ) ) as $id ) { // phpcs:ignore
		$rows = gg_ingredients( $id );
		$old  = $rows;
		foreach ( $rows as $i => $r ) {
			if ( isset( $r['role'], $roles[ trim( $r['role'] ) ] ) ) {
				$rows[ $i ]['role'] = $roles[ trim( $r['role'] ) ];
			}
		}
		if ( $rows !== $old ) {
			update_post_meta( $id, '_gg_ingredients', $rows );
		}
	}
	$t = get_term_by( 'slug', 'face-care', 'product_cat' );
	if ( $t && false !== strpos( $t->description, 'فهرست پرهیز' ) ) {
		wp_update_term( $t->term_id, 'product_cat', array( 'description' => 'پاک‌کننده، سرم، کرم و روغن صورت؛ برای پاک‌سازی، آبرسانی و نرمی پوست.' ) );
	}
}

/**
 * Euro → Toman, once (owner, 2026-12-07): one fixed rate for every product, and 20% off three of them.
 * The euro prices are kept in the option gg_price_eur, so it can be undone.
 */
function gg_toman_apply( $rate, $discount = true ) {
	if ( 'EUR' !== get_option( 'woocommerce_currency' ) ) {
		return array( 'not euro' );
	}
	if ( get_option( 'gg_price_eur' ) || $rate < 1000 || $rate > 10000000 ) {
		return array( 'refused: already converted once, or the rate is out of range' );
	}
	$off  = array( 'still-water-serum', 'centella-water-gel', 'cucumber-cooling-mist' );
	$keep = array();
	$log  = array();
	foreach ( wc_get_products( array( 'limit' => -1, 'type' => array( 'simple', 'variation' ), 'status' => array( 'publish', 'draft', 'private', 'pending' ) ) ) as $p ) {
		$reg = (float) $p->get_regular_price();
		if ( $reg <= 0 ) {
			continue;
		}
		$keep[ $p->get_id() ] = array( $p->get_regular_price(), $p->get_sale_price() );
		$new                  = round( $reg * $rate, -3 );
		$sale                 = '' !== $p->get_sale_price() ? round( (float) $p->get_sale_price() * $rate, -3 ) : '';
		if ( $discount && in_array( $p->get_slug(), $off, true ) ) {
			$sale = round( $new * .8, -3 );
		}
		$p->set_regular_price( (string) $new );
		$p->set_sale_price( '' === $sale ? '' : (string) $sale );
		$p->save();
		$log[] = $p->get_slug() . ' ' . $new . ( '' === $sale ? '' : ' -> ' . $sale );
	}
	update_option( 'gg_price_eur', $keep, false );
	update_option( 'gg_eur_rate', $rate );
	update_option( 'woocommerce_currency', 'IRT' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_price_num_decimals', '0' );
	update_option( 'woocommerce_price_thousand_sep', '٬' );
	wc_delete_product_transients();
	delete_transient( 'wc_products_onsale' );
	return $log;
}
/* Never by itself: the owner enters the rate and presses the button in the dashboard. */
add_action( 'admin_notices', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	if ( ! current_user_can( 'manage_woocommerce' ) || 'EUR' !== get_option( 'woocommerce_currency' ) ) {
		return;
	}
	?>
	<div class="notice notice-warning"><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="padding:10px 0" onsubmit="return confirm('قیمت همه‌ی محصولات به تومان تبدیل می‌شود. ادامه می‌دهید؟')">
		<input type="hidden" name="action" value="gg_toman"><?php wp_nonce_field( 'gg_toman' ); ?>
		<p style="margin:0 0 8px"><b>تبدیل قیمت‌های فروشگاه از یورو به تومان</b> — نرخ هر یورو را وارد کنید؛ همه‌ی قیمت‌ها با همین نرخ حساب و به هزار تومان گرد می‌شوند.</p>
		<label>نرخ هر یورو (تومان): <input type="number" name="rate" min="1000" step="100" required placeholder="320000" style="width:130px"></label>
		<label style="margin:0 14px"><input type="checkbox" name="off" value="1" checked> ۲۰٪ تخفیف روی سرم آب آرام، ژل آبرسان سنتلا و میست خنک خیار</label>
		<button class="button button-primary">تبدیل به تومان</button>
	</form></div>
	<?php
} );
add_action( 'admin_post_gg_toman', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	check_admin_referer( 'gg_toman' );
	$rate = isset( $_POST['rate'] ) ? (float) $_POST['rate'] : 0;
	if ( ! current_user_can( 'manage_woocommerce' ) || $rate < 1000 ) {
		wp_die( 'نرخ واردشده درست نیست.' );
	}
	update_option( 'gg_toman_log', gg_toman_apply( $rate, ! empty( $_POST['off'] ) ), false );
	wp_safe_redirect( admin_url( 'edit.php?post_type=product' ) );
	exit;
} );
