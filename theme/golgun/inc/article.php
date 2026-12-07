<?php
/**
 * Article page helpers: table of contents, the product a text is about, [gg_product] card, share links.
 */
defined( 'ABSPATH' ) || exit;

/**
 * The post's body, with an id on every heading, and its table of contents.
 *
 * @return array{0:string,1:array<int,array{id:string,text:string}>}
 */
function gg_article_body() {
	$html = apply_filters( 'the_content', get_the_content() );
	$tag  = preg_match( '/<h2[\s>]/i', $html ) ? 'h2' : 'h3';
	$toc  = array();
	$html = preg_replace_callback( '#<' . $tag . '([^>]*)>(.*?)</' . $tag . '>#isu', function ( $m ) use ( &$toc, $tag ) {
		$text = trim( wp_strip_all_tags( $m[2] ) );
		if ( '' === $text ) {
			return $m[0];
		}
		$id    = preg_match( '/\sid="([^"]+)"/', $m[1], $i ) ? $i[1] : 'part-' . ( count( $toc ) + 1 );
		$attr  = isset( $i[1] ) ? $m[1] : $m[1] . ' id="' . $id . '"';
		$toc[] = array( 'id' => $id, 'text' => $text );
		return '<' . $tag . $attr . '>' . $m[2] . '</' . $tag . '>';
	}, $html );
	return array( $html, $toc );
}

/** Products a text is about: the custom field "gg_products" (slugs), else its product cards and links, else the product names it mentions. */
function gg_article_products( $max = 2 ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}
	$raw   = (string) get_post_field( 'post_content', get_the_ID() );
	$slugs = array_filter( array_map( 'trim', preg_split( '/[,،\s]+/u', (string) get_post_meta( get_the_ID(), 'gg_products', true ) ) ) );
	if ( ! $slugs && preg_match_all( '#(?:/product/|\[gg_product\s+slug=["\']?)([a-z0-9-]+)#i', $raw, $m ) ) {
		$slugs = $m[1];
	}
	$out = array();
	foreach ( array_unique( $slugs ) as $s ) {
		$p       = get_page_by_path( $s, OBJECT, 'product' );
		$product = $p && 'publish' === $p->post_status ? wc_get_product( $p->ID ) : null;
		if ( $product && count( $out ) < $max ) {
			$out[ $product->get_id() ] = $product;
		}
	}
	if ( ! $out ) {
		$text = wp_strip_all_tags( $raw );
		$all  = wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 60, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
		foreach ( $all as $product ) {
			if ( count( $out ) < $max && false !== mb_strpos( $text, $product->get_name() ) ) {
				$out[ $product->get_id() ] = $product;
			}
		}
		if ( ! $out && $all ) {
			$out[ $all[0]->get_id() ] = $all[0];
		}
	}
	return array_values( $out );
}

/** Posts to read next: same topic first, then the newest. */
function gg_article_related( $n = 3 ) {
	$id    = get_the_ID();
	$topic = gg_post_topic();
	$base  = array( 'numberposts' => $n, 'ignore_sticky_posts' => true, 'fields' => 'ids' );
	$ids   = $topic ? get_posts( $base + array( 'category' => $topic->term_id, 'post__not_in' => array( $id ) ) ) : array();
	if ( count( $ids ) < $n ) {
		$ids = array_merge( $ids, get_posts( array( 'numberposts' => $n - count( $ids ), 'post__not_in' => array_merge( array( $id ), $ids ) ) + $base ) );
	}
	return array_map( 'get_post', array_slice( $ids, 0, $n ) );
}

/** A live product card inside a text: [gg_product slug="still-water-serum"]. Name, picture and price always come from the shop. */
add_shortcode( 'gg_product', function ( $a ) {
	$a = shortcode_atts( array( 'slug' => '', 'text' => '' ), $a );
	$p = $a['slug'] ? get_page_by_path( sanitize_title( $a['slug'] ), OBJECT, 'product' ) : null;
	$w = $p && 'publish' === $p->post_status && function_exists( 'wc_get_product' ) ? wc_get_product( $p->ID ) : null;
	if ( ! $w ) {
		return '';
	}
	$img  = get_the_post_thumbnail_url( $p->ID, 'gg-card' );
	$text = $a['text'] ? $a['text'] : wp_trim_words( wp_strip_all_tags( $w->get_short_description() ), 22 );
	return '<a class="a-prod" href="' . esc_url( get_permalink( $p ) ) . '">' . ( $img ? '<span class="im"><img src="' . esc_url( $img ) . '" alt="" loading="lazy"></span>' : '' )
		. '<span class="tx"><small>محصول مرتبط</small><b>' . esc_html( $w->get_name() ) . '</b><span>' . esc_html( $text ) . '</span></span>'
		. '<span class="go"><em>' . gg_price( $w ) . '</em><i>' . gg_icon( 'arrow' ) . '</i></span></a>';
} );
// a card on a line of its own must not be wrapped in <p>
add_filter( 'the_content', function ( $html ) {
	return preg_replace( '#<p>\s*(<a class="a-prod".*?</a>)\s*</p>#su', '$1', $html );
}, 12 );

/** Copy link, Telegram, WhatsApp. */
function gg_article_share() {
	$u = rawurlencode( get_permalink() );
	$t = rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
	?>
	<div class="a-share" role="group" aria-label="اشتراک‌گذاری مقاله">
		<button type="button" data-copy="<?php echo esc_url( get_permalink() ); ?>" aria-label="کپی لینک مقاله"><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M6.6 9.4a2.6 2.6 0 0 0 3.7 0l2.3-2.3a2.6 2.6 0 0 0-3.7-3.7l-.9.9M9.4 6.6a2.6 2.6 0 0 0-3.7 0L3.4 8.9a2.6 2.6 0 0 0 3.7 3.7l.9-.9"/></svg><span>کپی لینک</span></button>
		<a href="https://t.me/share/url?url=<?php echo esc_attr( $u ); ?>&amp;text=<?php echo esc_attr( $t ); ?>" target="_blank" rel="noopener nofollow" aria-label="اشتراک در تلگرام"><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M14 2.6 1.8 7.4l4 1.5 1.5 4.6 2.2-3 3 2.2z M5.8 8.9 14 2.6"/></svg></a>
		<a href="https://wa.me/?text=<?php echo esc_attr( $t . '%20' . $u ); ?>" target="_blank" rel="noopener nofollow" aria-label="اشتراک در واتساپ"><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M2.2 13.8l.9-3A5.8 5.8 0 1 1 5.300 13z"/><path d="M6 5.700c.2 2.200 2 4 4.200 4.300"/></svg></a>
	</div>
	<?php
}

add_action( 'wp_enqueue_scripts', function () {
	if ( is_singular( 'post' ) ) {
		wp_enqueue_style( 'golgun-article', get_theme_file_uri( 'assets/css/article.css' ), array( 'golgun-journal' ), GG_VER );
		wp_enqueue_script( 'golgun-article', get_theme_file_uri( 'assets/js/article.js' ), array(), GG_VER, true );
	}
}, 30 );
