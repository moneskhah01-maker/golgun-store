<?php
/**
 * Products with options (shades) and the product details shown under the gallery.
 *
 * Each WooCommerce product may also store (all optional, edited in the "جزئیات فروشگاهی" box):
 *  _gg_shades     : [ 'slug', 'hex', 'name', 'note' ] per shade; slug is the attribute term slug (e.g. 101)
 *  _gg_shade_tip  : one line on how to choose a shade
 *  _gg_specs      : [ label, value ] rows of the specification table
 *  _gg_faq        : [ question, answer ] rows
 *  _gg_seo_title, _gg_seo_desc : browser title and search description
 * A variable product sells its options with the shade picker; the long description is the product's own text.
 */
defined( 'ABSPATH' ) || exit;

/** Rows stored as an array of arrays; anything else reads as empty. */
function gg_meta_rows( $id, $key ) {
	$rows = get_post_meta( $id, $key, true );
	return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : array();
}

/** Shade facts keyed by attribute term slug. */
function gg_shades( $id ) {
	$out = array();
	foreach ( gg_meta_rows( $id, '_gg_shades' ) as $s ) {
		if ( ! empty( $s['slug'] ) ) {
			$out[ (string) $s['slug'] ] = array(
				'hex'  => preg_match( '/^#[0-9a-f]{6}$/i', $s['hex'] ?? '' ) ? $s['hex'] : '',
				'name' => (string) ( $s['name'] ?? '' ),
				'note' => (string) ( $s['note'] ?? '' ),
			);
		}
	}
	return $out;
}

/** The one attribute a variable product varies by, or null. Products with two or more option sets are not sold here. */
function gg_option_attribute( $product ) {
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return null;
	}
	$attrs = array_filter( $product->get_attributes(), function ( $a ) { return $a->get_variation(); } );
	return 1 === count( $attrs ) ? reset( $attrs ) : null;
}

/** "Label of the attribute" and the display name of one of its values. */
function gg_option_value_name( $attr, $slug ) {
	if ( $attr->is_taxonomy() ) {
		$t = get_term_by( 'slug', $slug, $attr->get_name() );
		return $t ? $t->name : $slug;
	}
	return $slug;
}

/** The options a shopper can choose, in the attribute's own order, with their variation and price. */
function gg_product_options( $product ) {
	$attr = gg_option_attribute( $product );
	if ( ! $attr ) {
		return array();
	}
	$key    = 'attribute_' . sanitize_title( $attr->get_name() );
	$byslug = array();
	foreach ( $product->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		if ( ! $v || ! $v->exists() || 'publish' !== $v->get_status() ) {
			continue;
		}
		$slug = (string) $v->get_meta( $key, true );
		if ( '' === $slug ) {
			$va   = $v->get_variation_attributes();
			$slug = (string) ( $va[ $key ] ?? '' );
		}
		if ( '' !== $slug ) {
			$byslug[ $slug ] = $v;
		}
	}
	$shades = gg_shades( $product->get_id() );
	$slugs  = $attr->is_taxonomy() ? wc_get_product_terms( $product->get_id(), $attr->get_name(), array( 'fields' => 'slugs' ) ) : $attr->get_options();
	$out    = array();
	foreach ( $slugs as $slug ) {
		$slug = (string) $slug;
		if ( ! isset( $byslug[ $slug ] ) ) {
			continue;
		}
		$v     = $byslug[ $slug ];
		$out[] = array(
			'slug'  => $slug,
			'label' => gg_option_value_name( $attr, $slug ),
			'vid'   => $v->get_id(),
			'buy'   => $v->is_purchasable() && $v->is_in_stock(),
			'price' => gg_price( $v ),
			'hex'   => $shades[ $slug ]['hex'] ?? '',
			'name'  => $shades[ $slug ]['name'] ?? '',
			'note'  => $shades[ $slug ]['note'] ?? '',
		);
	}
	return array( 'key' => $key, 'label' => wc_attribute_label( $attr->get_name(), $product ), 'items' => $out );
}

/** Shade picker + quantity + add to bag, for a product with options. */
function gg_options_form( $product ) {
	$o = gg_product_options( $product );
	if ( ! $o || ! $o['items'] ) {
		return;
	}
	$id     = $product->get_id();
	$prices = array_unique( array_map( function ( $i ) { return $i['price']; }, $o['items'] ) );
	$any    = (bool) array_filter( $o['items'], function ( $i ) { return $i['buy']; } );
	?>
	<form class="cart gg-opts" method="post" action="<?php echo esc_url( get_permalink( $id ) ); ?>" data-opts<?php echo count( $prices ) > 1 ? ' data-opts-price' : ''; ?>>
		<fieldset class="opt-pick">
			<legend class="opt-top"><b><?php echo esc_html( $o['label'] ); ?></b><span data-opt-name aria-live="polite">یک رنگ را انتخاب کنید</span></legend>
			<div class="opt-list">
				<?php foreach ( $o['items'] as $i ) :
					$title = trim( gg_fa_digits( $i['label'] ) . ( $i['name'] ? ' · ' . $i['name'] : '' ) ); ?>
				<label class="opt<?php echo $i['buy'] ? '' : ' out'; ?>" title="<?php echo esc_attr( $i['buy'] ? $title : $title . ' (ناموجود)' ); ?>">
					<input type="radio" name="<?php echo esc_attr( $o['key'] ); ?>" value="<?php echo esc_attr( $i['slug'] ); ?>" data-vid="<?php echo esc_attr( $i['vid'] ); ?>" data-title="<?php echo esc_attr( $title ); ?>" data-price="<?php echo esc_attr( $i['price'] ); ?>" required<?php disabled( ! $i['buy'] ); ?>>
					<span class="dot"<?php echo $i['hex'] ? ' style="--c:' . esc_attr( $i['hex'] ) . '"' : ''; ?>></span>
					<span class="num"><?php echo esc_html( gg_fa_digits( $i['label'] ) ); ?></span>
				</label>
				<?php endforeach; ?>
			</div>
		</fieldset>
		<input type="hidden" name="variation_id" value="" data-vid>
		<input type="hidden" name="product_id" value="<?php echo esc_attr( $id ); ?>">
		<?php if ( $any ) : ?>
		<div class="buyrow">
			<div class="qty"><button type="button" data-d="-" aria-label="کمتر">−</button><input name="quantity" data-qty value="1" inputmode="numeric" aria-label="تعداد"><button type="button" data-d="+" aria-label="بیشتر">+</button></div>
			<button class="btn green" type="submit" name="add-to-cart" value="<?php echo esc_attr( $id ); ?>" data-add-main>افزودن به سبد خرید<span class="ic"><?php echo gg_icon( 'plus' ); // phpcs:ignore ?></span></button>
		</div>
		<?php else : ?>
		<p class="opt-none">همه‌ی رنگ‌های این محصول فعلاً ناموجود است.</p>
		<?php endif; ?>
	</form>
	<?php
}

/**
 * WooCommerce 11 only adds a product with options when the variation is named. The shade picker's script names it;
 * when the script did not run, find it here from the chosen shade, before WooCommerce handles the form (wp_loaded, 20).
 */
add_action( 'wp_loaded', function () {
	if ( empty( $_REQUEST['add-to-cart'] ) || ! empty( $_REQUEST['variation_id'] ) || ! is_numeric( $_REQUEST['add-to-cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$product = wc_get_product( absint( $_REQUEST['add-to-cart'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return;
	}
	$chosen = array();
	foreach ( $_REQUEST as $key => $value ) { // phpcs:ignore WordPress.Security.NonceVerification
		if ( 0 === strpos( $key, 'attribute_' ) && is_string( $value ) ) {
			$chosen[ sanitize_title( wp_unslash( $key ) ) ] = sanitize_title( wp_unslash( $value ) );
		}
	}
	$vid = $chosen ? ( new WC_Product_Data_Store_CPT() )->find_matching_product_variation( $product, $chosen ) : 0;
	if ( $vid ) {
		$_REQUEST['variation_id'] = $_POST['variation_id'] = (string) $vid; // phpcs:ignore WordPress.Security.NonceVerification
	}
}, 19 );

/** "رنگ ۱۰۱ · بژ" for a variation in the bag, else ''. */
function gg_variation_label( $product ) {
	if ( ! $product || ! $product->is_type( 'variation' ) ) {
		return '';
	}
	$parts = array();
	$shade = gg_shades( $product->get_parent_id() );
	foreach ( $product->get_variation_attributes( false ) as $tax => $slug ) {
		$name    = taxonomy_exists( $tax ) && ( $t = get_term_by( 'slug', $slug, $tax ) ) ? $t->name : $slug;
		$label   = wc_attribute_label( $tax );
		$parts[] = trim( $label . ' ' . gg_fa_digits( $name ) . ( ! empty( $shade[ $slug ]['name'] ) ? ' · ' . $shade[ $slug ]['name'] : '' ) );
	}
	return implode( '، ', $parts );
}

/** The bag and the checkout name the product once; the chosen shade has its own line. */
add_filter( 'woocommerce_product_variation_title_include_attributes', '__return_false' );

/** The shade line under the product in checkout and e-mails reads in Persian digits like the rest of the store. */
add_filter( 'woocommerce_get_item_data', function ( $data ) {
	foreach ( $data as &$d ) {
		foreach ( array( 'value', 'display' ) as $k ) {
			if ( isset( $d[ $k ] ) && is_string( $d[ $k ] ) ) {
				$d[ $k ] = gg_fa_digits_text( '>' . $d[ $k ] . '<' );
				$d[ $k ] = substr( $d[ $k ], 1, -1 );
			}
		}
	}
	return $data;
} );

/** Specification rows: the editor's rows, else the visible attributes. */
function gg_product_specs( $product ) {
	$rows = array();
	foreach ( gg_meta_rows( $product->get_id(), '_gg_specs' ) as $r ) {
		if ( isset( $r[0], $r[1] ) && '' !== trim( $r[0] ) ) {
			$rows[] = array( $r[0], $r[1] );
		}
	}
	if ( $rows ) {
		return $rows;
	}
	foreach ( $product->get_attributes() as $a ) {
		if ( $a->get_visible() ) {
			$vals   = $a->is_taxonomy() ? wc_get_product_terms( $product->get_id(), $a->get_name(), array( 'fields' => 'names' ) ) : $a->get_options();
			$rows[] = array( wc_attribute_label( $a->get_name(), $product ), gg_fa_digits( implode( '، ', $vals ) ) );
		}
	}
	return $rows;
}

/** Brand name for search engines: WooCommerce's own brand (Products → Brands). */
function gg_product_brand( $product ) {
	foreach ( array( 'product_brand', 'pa_brand' ) as $tax ) {
		$names = taxonomy_exists( $tax ) ? wp_get_post_terms( $product->get_id(), $tax, array( 'fields' => 'names' ) ) : array();
		if ( $names && ! is_wp_error( $names ) ) {
			return $names[0];
		}
	}
	return '';
}

/* ------------------------------------------------------------------ assets */

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'golgun-product', get_theme_file_uri( 'assets/css/product.css' ), array( 'golgun' ), GG_VER );
		wp_enqueue_script( 'golgun-product', get_theme_file_uri( 'assets/js/product.js' ), array(), GG_VER, true );
	}
}, 40 );

/* ------------------------------------------------------------------ search engines */

/** Title written for search results, when the editor gave one. */
add_filter( 'pre_get_document_title', function ( $title ) {
	if ( function_exists( 'is_product' ) && is_product() ) {
		$t = trim( (string) get_post_meta( get_queried_object_id(), '_gg_seo_title', true ) );
		if ( '' !== $t ) {
			return esc_html( $t );
		}
	}
	return $title;
} );

/** Description, social preview and Product data for a product page. */
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() || post_password_required() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product ) {
		return;
	}
	$id    = $product->get_id();
	$desc  = trim( (string) get_post_meta( $id, '_gg_seo_desc', true ) );
	$desc  = '' !== $desc ? $desc : wp_strip_all_tags( $product->get_short_description() );
	$desc  = mb_substr( trim( preg_replace( '/\s+/u', ' ', $desc ) ), 0, 300 );
	$title = trim( (string) get_post_meta( $id, '_gg_seo_title', true ) );
	$title = '' !== $title ? $title : $product->get_name();
	$url   = get_permalink( $id );
	$imgs  = array_values( array_filter( array_merge(
		array( wp_get_attachment_image_url( $product->get_image_id(), 'full' ) ),
		array_map( function ( $g ) { return wp_get_attachment_image_url( $g, 'full' ); }, $product->get_gallery_image_ids() )
	) ) );
	$toman = gg_is_toman();
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . "\">\n";
	}
	echo '<meta property="og:type" content="product">' . "\n";
	echo '<meta property="og:locale" content="fa_IR">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . "\">\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . "\">\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . "\">\n";
	if ( $imgs ) {
		echo '<meta property="og:image" content="' . esc_url( $imgs[0] ) . "\">\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}

	// Iranian rial is the ISO currency; the store counts in toman (10 rials).
	$cur  = $toman ? 'IRR' : get_woocommerce_currency();
	$mult = $toman ? 10 : 1;
	$cat  = gg_product_cat( $id );
	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => $product->get_name(),
		'url'         => $url,
		'description' => $desc,
		'image'       => $imgs,
		'category'    => $cat ? $cat->name : '',
	);
	if ( $product->get_sku() ) {
		$data['sku'] = $product->get_sku();
	}
	$brand = gg_product_brand( $product );
	if ( $brand ) {
		$data['brand'] = array( '@type' => 'Brand', 'name' => $brand );
	}
	$seller = array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) );
	if ( $product->is_type( 'variable' ) ) {
		$opts = gg_product_options( $product );
		$vals = array();
		$in   = false;
		foreach ( $opts ? $opts['items'] : array() as $i ) {
			$v = wc_get_product( $i['vid'] );
			if ( $v && '' !== $v->get_price() ) {
				$vals[] = (float) $v->get_price() * $mult;
				$in     = $in || $i['buy'];
			}
		}
		if ( $vals ) {
			$data['offers'] = array(
				'@type'         => 'AggregateOffer',
				'priceCurrency' => $cur,
				'lowPrice'      => min( $vals ),
				'highPrice'     => max( $vals ),
				'offerCount'    => count( $vals ),
				'availability'  => $in ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
				'itemCondition' => 'https://schema.org/NewCondition',
				'url'           => $url,
				'seller'        => $seller,
			);
		}
	} elseif ( '' !== $product->get_price() ) {
		$data['offers'] = array(
			'@type'         => 'Offer',
			'priceCurrency' => $cur,
			'price'         => (float) $product->get_price() * $mult,
			'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
			'itemCondition' => 'https://schema.org/NewCondition',
			'url'           => $url,
			'seller'        => $seller,
		);
	}
	$data = array_filter( $data, function ( $v ) { return '' !== $v && array() !== $v; } );
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";

	$faq = gg_meta_rows( $id, '_gg_faq' );
	if ( $faq ) {
		$q = array();
		foreach ( $faq as $r ) {
			if ( isset( $r[0], $r[1] ) ) {
				$q[] = array( '@type' => 'Question', 'name' => $r[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $r[1] ) );
			}
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $q ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
	}
}, 2 );

/* ------------------------------------------------------------------ editor */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'gg-shop-details', 'جزئیات فروشگاهی: رنگ‌ها، مشخصات، پرسش‌ها و سئو', 'gg_shop_details_box', 'product', 'normal', 'high' );
} );

function gg_shop_details_box( $post ) {
	wp_nonce_field( 'gg_shop_details', 'gg_shop_details_nonce' );
	$lines = function ( $rows, $keys ) {
		return implode( "\n", array_map( function ( $r ) use ( $keys ) {
			return implode( ' | ', array_map( function ( $k ) use ( $r ) { return (string) ( $r[ $k ] ?? '' ); }, $keys ) );
		}, $rows ) );
	};
	$ta = 'style="width:100%;direction:rtl" rows="6"';
	?>
	<p><label><strong>رنگ‌ها (هر خط یک رنگ):</strong> <code>شماره | کد رنگ | نام | توضیح کوتاه</code><br>
	<textarea name="gg_shades" <?php echo $ta; // phpcs:ignore ?>><?php echo esc_textarea( $lines( gg_meta_rows( $post->ID, '_gg_shades' ), array( 'slug', 'hex', 'name', 'note' ) ) ); ?></textarea></label>
	<small>شماره همان مقدار ویژگی «شماره رنگ» در تب متغیرهاست، مثلاً <code>101 | #F0C69C | بژ | روشن با زیرپوست طلایی</code></small></p>
	<p><label><strong>راهنمای انتخاب رنگ (یک جمله):</strong><br><input type="text" name="gg_shade_tip" value="<?php echo esc_attr( get_post_meta( $post->ID, '_gg_shade_tip', true ) ); ?>" style="width:100%"></label></p>
	<p><label><strong>مشخصات (هر خط یک ردیف):</strong> <code>عنوان | مقدار</code><br>
	<textarea name="gg_specs" <?php echo $ta; // phpcs:ignore ?>><?php echo esc_textarea( $lines( gg_meta_rows( $post->ID, '_gg_specs' ), array( 0, 1 ) ) ); ?></textarea></label></p>
	<p><label><strong>پرسش‌های پرتکرار (هر خط یک پرسش):</strong> <code>پرسش | پاسخ</code><br>
	<textarea name="gg_faq" <?php echo $ta; // phpcs:ignore ?>><?php echo esc_textarea( $lines( gg_meta_rows( $post->ID, '_gg_faq' ), array( 0, 1 ) ) ); ?></textarea></label></p>
	<p><label><strong>عنوان در نتایج جست‌وجو (حداکثر ۶۰ نویسه):</strong><br><input type="text" name="gg_seo_title" maxlength="80" value="<?php echo esc_attr( get_post_meta( $post->ID, '_gg_seo_title', true ) ); ?>" style="width:100%"></label></p>
	<p><label><strong>توضیح در نتایج جست‌وجو (حداکثر ۱۶۰ نویسه):</strong><br><textarea name="gg_seo_desc" rows="2" maxlength="300" style="width:100%"><?php echo esc_textarea( get_post_meta( $post->ID, '_gg_seo_desc', true ) ); ?></textarea></label></p>
	<?php
}

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! isset( $_POST['gg_shop_details_nonce'] ) || ! is_string( $_POST['gg_shop_details_nonce'] ) || ! wp_verify_nonce( $_POST['gg_shop_details_nonce'], 'gg_shop_details' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'gg_shades', 'gg_specs', 'gg_faq', 'gg_shade_tip', 'gg_seo_title', 'gg_seo_desc' ) as $f ) {
		if ( isset( $_POST[ $f ] ) && ! is_string( $_POST[ $f ] ) ) {
			return;
		}
	}
	$split = function ( $field, $n ) {
		$rows = array();
		foreach ( preg_split( '/\R/', wp_unslash( $_POST[ $field ] ?? '' ) ) as $line ) {
			$p = array_map( 'trim', explode( '|', $line, $n ) );
			if ( count( $p ) >= 2 && '' !== $p[0] ) {
				$rows[] = array_map( 'sanitize_text_field', array_pad( $p, $n, '' ) );
			}
		}
		return $rows;
	};
	$shades = array_map( function ( $p ) {
		return array( 'slug' => sanitize_title( $p[0] ), 'hex' => sanitize_hex_color( $p[1] ) ?: '', 'name' => $p[2], 'note' => $p[3] );
	}, $split( 'gg_shades', 4 ) );
	update_post_meta( $post_id, '_gg_shades', $shades );
	update_post_meta( $post_id, '_gg_specs', $split( 'gg_specs', 2 ) );
	update_post_meta( $post_id, '_gg_faq', $split( 'gg_faq', 2 ) );
	update_post_meta( $post_id, '_gg_shade_tip', sanitize_text_field( wp_unslash( $_POST['gg_shade_tip'] ?? '' ) ) );
	update_post_meta( $post_id, '_gg_seo_title', sanitize_text_field( wp_unslash( $_POST['gg_seo_title'] ?? '' ) ) );
	update_post_meta( $post_id, '_gg_seo_desc', sanitize_textarea_field( wp_unslash( $_POST['gg_seo_desc'] ?? '' ) ) );
} );
