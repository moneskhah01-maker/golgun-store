<?php
/**
 * Seeds the store with the design's pages, categories, products (with their formulas) and journal posts.
 * Run once with WP-CLI from the WordPress folder:
 *   php wp-cli.phar eval-file <theme>/setup/seed.php --path=<wp>
 * Idempotent: products and pages are matched by slug and updated, not duplicated.
 */
if ( ! defined( 'ABSPATH' ) ) { exit( "run with wp eval-file\n" ); }

// ---- categories
$cats = array(
	'serums' => 'سرم‌ها', 'moisturisers' => 'مرطوب‌کننده‌ها', 'cleansers' => 'پاک‌کننده‌ها',
	'oils' => 'روغن‌های صورت', 'mists' => 'میست‌ها', 'sets' => 'ست‌ها',
);
foreach ( $cats as $slug => $name ) {
	if ( ! term_exists( $slug, 'product_cat' ) ) { wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) ); }
}

// ---- ingredient dictionary: Persian name, INCI, role
$ING = array(
	'aloe'      => array( 'آب برگ آلوئه‌ورا', 'Aloe Barbadensis Leaf Juice', 'آبرسانی سبک' ),
	'cucumber'  => array( 'عصاره‌ی خیار', 'Cucumis Sativus Fruit Extract', 'خنک‌کننده‌ی قرمزی قابل‌مشاهده' ),
	'centella'  => array( 'عصاره‌ی سنتلا', 'Centella Asiatica Extract', 'آرام‌کننده‌ی پوست واکنش‌پذیر' ),
	'squalane'  => array( 'اسکوالان زیتون', 'Squalane', 'نگه‌داشتن رطوبت در لایه‌ی بیرونی' ),
	'oat'       => array( 'عصاره‌ی دانه‌ی جو دوسر', 'Avena Sativa Kernel Extract', 'تسکین سد پوستی سفت‌شده' ),
	'glycerin'  => array( 'گلیسیرین گیاهی', 'Glycerin', 'کشاندن آب به پوست' ),
	'shea'      => array( 'کره‌ی شی', 'Butyrospermum Parkii Butter', 'نرم‌کردن لکه‌های خشک' ),
	'jojoba'    => array( 'روغن جوجوبا', 'Simmondsia Chinensis Seed Oil', 'متعادل‌کردن نواحی چرب' ),
	'sunflower' => array( 'روغن آفتابگردان', 'Helianthus Annuus Seed Oil', 'روغن سبک و زودجذب' ),
	'lavender'  => array( 'روغن اسطوخودوس', 'Lavandula Angustifolia Oil', 'عطر؛ می‌تواند تحریک کند' ),
	'linalool'  => array( 'لینالول', 'Linalool', 'بخشی از عطر اسطوخودوس' ),
	'water'     => array( 'آب چشمه', 'Aqua', 'پایه‌ی فرمول' ),
	'oatmilk'   => array( 'شیر جو دوسر', 'Avena Sativa Kernel Flour', 'پاک‌سازی ملایم' ),
	'ceramide'  => array( 'سرامید NP', 'Ceramide NP', 'ترمیم سد پوستی' ),
	'vitE'      => array( 'ویتامین E', 'Tocopherol', 'محافظت از روغن‌ها' ),
);

// ---- products: slug, title, category, price, size, badge, concerns, excerpt, formula [key, pct], contains
$P = array(
	array( 'still-water-serum', 'سرم آب آرام', 'serums', 38, '۳۰ میلی‌لیتر', 'bestseller', array( 'dryness', 'redness' ),
		'سرمی سبک با آلوئه و خیار که در کمتر از یک دقیقه فرو می‌رود و لایه‌ی چربی باقی نمی‌گذارد.',
		array( array( 'aloe', 46 ), array( 'water', 30 ), array( 'cucumber', 8 ), array( 'glycerin', 6 ), array( 'centella', 5 ), array( 'oat', 3 ), array( 'vitE', 2 ) ), array() ),
	array( 'moss-barrier-cream', 'کرم سد خزه', 'moisturisers', 42, '۵۰ میلی‌لیتر', '', array( 'barrier', 'dryness' ),
		'کرمی غنی اما زودجذب که سد پوستی فشرده را با اسکوالان، جو دوسر و سرامید بازسازی می‌کند.',
		array( array( 'aloe', 38 ), array( 'water', 22 ), array( 'squalane', 12 ), array( 'shea', 8 ), array( 'cucumber', 6 ), array( 'glycerin', 5 ), array( 'oat', 3 ), array( 'ceramide', 3 ), array( 'vitE', 3 ) ), array() ),
	array( 'dew-cleansing-milk', 'شیر پاک‌کن شبنم', 'cleansers', 28, '۱۵۰ میلی‌لیتر', 'new', array( 'sensitivity' ),
		'شیری نرم که آرایش و ضدآفتاب را بدون احساس کشیدگی بعد از شستشو برمی‌دارد.',
		array( array( 'water', 52 ), array( 'oatmilk', 18 ), array( 'sunflower', 12 ), array( 'glycerin', 8 ), array( 'aloe', 6 ), array( 'oat', 2 ), array( 'vitE', 2 ) ), array() ),
	array( 'field-calm-oil', 'روغن آرامش دشت', 'oils', 36, '۳۰ میلی‌لیتر', '', array( 'redness' ),
		'روغن سبک صورت با سنتلای رشدیافته در گلخانه‌ی ما. قرمزی را آرام می‌کند و لکه‌های خشک را نرم می‌کند.',
		array( array( 'sunflower', 40 ), array( 'jojoba', 25 ), array( 'centella', 15 ), array( 'squalane', 10 ), array( 'vitE', 5 ), array( 'lavender', 0.4 ), array( 'linalool', 0.1 ) ),
		array( 'lavender', 'linalool', 'essential oils' ) ),
	array( 'centella-water-gel', 'ژل آبرسان سنتلا', 'moisturisers', 34, '۵۰ میلی‌لیتر', '', array( 'redness', 'sensitivity' ),
		'ژل کرمی خنک برای پوست ترکیبی. آبرسانی بدون سنگینی یا براقی.',
		array( array( 'water', 48 ), array( 'centella', 20 ), array( 'aloe', 18 ), array( 'glycerin', 8 ), array( 'cucumber', 6 ) ), array() ),
	array( 'cucumber-cooling-mist', 'میست خنک خیار', 'mists', 24, '۱۰۰ میلی‌لیتر', '', array( 'sensitivity' ),
		'میستی ظریف برای خنک‌کردن و تازه‌کردن پوست، روی آرایش یا بین مراحل.',
		array( array( 'water', 70 ), array( 'cucumber', 15 ), array( 'aloe', 10 ), array( 'glycerin', 5 ) ), array() ),
	array( 'discovery-set', 'ست آشنایی', 'sets', 19, '۳ نمونه‌ی ۵ میلی‌لیتری', 'start', array( 'sensitivity', 'dryness' ),
		'سه نمونه‌ی ۵ میلی‌لیتری مطابق فهرست پرهیز شما. دو هفته آزمایش پیش از خرید سایز کامل.',
		array( array( 'aloe', 40 ), array( 'water', 30 ), array( 'squalane', 15 ), array( 'oat', 15 ) ), array() ),
	array( 'layer-ritual-trio', 'ست سه‌مرحله‌ای روتین', 'sets', 96, '3 سایز کامل', '', array( 'barrier', 'sensitivity' ),
		'پاک‌کننده، سرم و کرم در سایز کامل: یک روتین کامل برای پوست حساس.',
		array( array( 'aloe', 34 ), array( 'water', 30 ), array( 'squalane', 12 ), array( 'oat', 12 ), array( 'cucumber', 12 ) ), array() ),
);

foreach ( $P as $row ) {
	list( $slug, $title, $cat, $price, $size, $badge, $concerns, $excerpt, $formula, $contains ) = $row;
	$existing = get_page_by_path( $slug, OBJECT, 'product' );
	$product  = $existing ? wc_get_product( $existing->ID ) : new WC_Product_Simple();
	$product->set_name( $title );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_regular_price( (string) $price );
	$product->set_short_description( $excerpt );
	$product->set_description( $excerpt );
	$product->set_catalog_visibility( 'visible' );
	$product->set_category_ids( array( get_term_by( 'slug', $cat, 'product_cat' )->term_id ) );
	$product->set_manage_stock( false );
	$product->set_stock_status( 'instock' );
	$id = $product->save();

	$rows = array();
	foreach ( $formula as $f ) {
		$i = $ING[ $f[0] ];
		$rows[] = array( 'name' => $i[0], 'inci' => $i[1], 'role' => $i[2], 'pct' => (float) $f[1] );
	}
	update_post_meta( $id, '_gg_ingredients', $rows );
	update_post_meta( $id, '_gg_contains', $contains );
	update_post_meta( $id, '_gg_concerns', $concerns );
	update_post_meta( $id, '_gg_badge', $badge );
	update_post_meta( $id, '_gg_size', $size );
	echo "product {$slug} #{$id}\n";
}

// ---- pages
$pages = array(
	'shop' => 'فروشگاه', 'cart' => 'سبد خرید', 'checkout' => 'تسویه حساب', 'my-account' => 'حساب کاربری',
	'categories' => 'دسته‌ها', 'journal' => 'مجله', 'about' => 'رویکرد ما', 'contact' => 'تماس', 'faq' => 'پرسش‌ها',
);
foreach ( $pages as $slug => $title ) {
	if ( ! get_page_by_path( $slug ) ) {
		$content = '';
		if ( 'cart' === $slug ) { $content = '[woocommerce_cart]'; }
		if ( 'checkout' === $slug ) { $content = '[woocommerce_checkout]'; }
		if ( 'my-account' === $slug ) { $content = '[woocommerce_my_account]'; }
		$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content ) );
		echo "page {$slug} #{$id}\n";
	}
}
update_option( 'woocommerce_shop_page_id', get_page_by_path( 'shop' )->ID );
update_option( 'woocommerce_cart_page_id', get_page_by_path( 'cart' )->ID );
update_option( 'woocommerce_checkout_page_id', get_page_by_path( 'checkout' )->ID );
update_option( 'woocommerce_myaccount_page_id', get_page_by_path( 'my-account' )->ID );
update_option( 'page_for_posts', get_page_by_path( 'journal' )->ID );
update_option( 'show_on_front', 'page' );
$home = get_page_by_path( 'home' );
if ( ! $home ) { $home = get_post( wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'home', 'post_title' => 'خانه' ) ) ); }
update_option( 'page_on_front', $home->ID );
update_option( 'woocommerce_currency', 'EUR' );
update_option( 'blogname', 'گلگون' );
update_option( 'blogdescription', 'مراقبت پوست گیاهی با فهرست کامل مواد' );
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules();
echo "seed done\n";

// ---- images: attach the design's photos to products and categories (once)
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
function gg_seed_attach( $file ) {
	$src = get_theme_file_path( 'assets/img/' . $file );
	$existing = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_gg_seed_file', 'meta_value' => $file, 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $existing ) { return $existing[0]; }
	$tmp = wp_tempnam( $file ); copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) { echo 'image error ' . $file . ': ' . $id->get_error_message() . "\n"; return 0; }
	update_post_meta( $id, '_gg_seed_file', $file );
	return $id;
}
$imgs = array(
	'still-water-serum' => array( 'p-serum.jpg', 'arm-dropper.jpg', 'stack.jpg' ),
	'moss-barrier-cream' => array( 'p-cream.jpg', 'face-paste.jpg', 'stack.jpg' ),
	'dew-cleansing-milk' => array( 'p-milk.jpg', 'woman-dropper.jpg', 'stack.jpg' ),
	'field-calm-oil' => array( 'field-oil.jpg', 'centella.jpg', 'stack.jpg' ),
	'centella-water-gel' => array( 'centella.jpg', 'stack.jpg', 'sphere.jpg' ),
	'cucumber-cooling-mist' => array( 'cucumber.jpg', 'arm-dropper.jpg', 'stack.jpg' ),
	'discovery-set' => array( 'driftwood.jpg', 'p-serum.jpg', 'sphere.jpg' ),
	'layer-ritual-trio' => array( 'stack.jpg', 'sphere.jpg', 'driftwood.jpg' ),
);
foreach ( $imgs as $slug => $files ) {
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $post ) { continue; }
	$ids = array_map( 'gg_seed_attach', $files );
	set_post_thumbnail( $post->ID, $ids[0] );
	$p = wc_get_product( $post->ID );
	$p->set_gallery_image_ids( array_slice( $ids, 1 ) );
	$p->save();
}
$catimg = array( 'serums' => 'p-serum.jpg', 'moisturisers' => 'p-cream.jpg', 'cleansers' => 'p-milk.jpg', 'oils' => 'field-oil.jpg', 'mists' => 'cucumber.jpg', 'sets' => 'driftwood.jpg' );
foreach ( $catimg as $slug => $file ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $t ) { update_term_meta( $t->term_id, 'thumbnail_id', gg_seed_attach( $file ) ); }
}

// ---- journal posts (from setup/posts-data.php when present)
$pd = get_theme_file_path( 'setup/posts-data.php' );
if ( file_exists( $pd ) ) {
	$posts = require $pd;
	foreach ( $posts as $row ) {
		if ( get_page_by_path( $row['slug'], OBJECT, 'post' ) ) { continue; }
		$term = term_exists( $row['topic_slug'], 'category' ) ?: wp_insert_term( $row['topic'], 'category', array( 'slug' => $row['topic_slug'] ) );
		$cid  = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		$pid  = wp_insert_post( array(
			'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $row['slug'], 'post_title' => $row['title'],
			'post_excerpt' => $row['excerpt'], 'post_content' => $row['content'], 'post_date' => $row['date'] . ' 10:00:00', 'post_category' => array( $cid ),
		) );
		if ( $pid && ! is_wp_error( $pid ) ) { set_post_thumbnail( $pid, gg_seed_attach( $row['image'] ) ); if ( ! empty( $row['featured'] ) ) { stick_post( $pid ); } echo "post {$row['slug']}\n"; }
	}
}
echo "images done\n";

// ---- payments: no online gateway for now. Card-to-card (bank transfer) and cash on delivery.
update_option( 'woocommerce_cod_settings', array( 'enabled' => 'yes', 'title' => 'پرداخت در محل', 'description' => 'مبلغ را هنگام تحویل بپردازید.', 'enable_for_methods' => '', 'enable_for_virtual' => 'yes' ) );
update_option( 'woocommerce_bacs_settings', array( 'enabled' => 'yes', 'title' => 'کارت‌به‌کارت', 'description' => 'پس از ثبت سفارش، شماره‌ی کارت برای شما نمایش داده می‌شود. شماره‌ی کارت را مدیر سایت در پنل وارد می‌کند.' ) );
update_option( 'woocommerce_default_country', 'IR' );
echo "payments set (cod + bacs)\n";
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_store_pages_only', 'no' );
// force the classic shortcodes (WooCommerce installs block versions by default)
foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]', 'my-account' => '[woocommerce_my_account]' ) as $slug => $sc ) {
	$pg = get_page_by_path( $slug );
	if ( $pg ) { wp_update_post( array( 'ID' => $pg->ID, 'post_content' => $sc ) ); }
}
