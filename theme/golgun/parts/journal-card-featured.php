<?php
/** The featured journal card — design's blog.html `.feature`. Call inside the loop (after the_post / setup_postdata). */
defined( 'ABSPATH' ) || exit;
$gg_cats  = get_the_category();
$gg_cat   = $gg_cats ? $gg_cats[0] : null;
$gg_thumb = get_post_thumbnail_id();
$gg_src   = $gg_thumb ? wp_get_attachment_image_url( $gg_thumb, 'gg-wide' ) : '';
$gg_src   = $gg_src ? $gg_src : gg_img( 'greenhouse.jpg' );
$gg_alt   = $gg_thumb ? get_post_meta( $gg_thumb, '_wp_attachment_image_alt', true ) : '';
$gg_alt   = $gg_alt ? $gg_alt : get_the_title();
$gg_words = preg_split( '/\s+/u', trim( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) ), -1, PREG_SPLIT_NO_EMPTY );
$gg_min   = max( 1, (int) ceil( count( $gg_words ) / 200 ) );
$gg_min   = strtr( (string) $gg_min, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
$gg_label = ( $gg_cat ? $gg_cat->name . ' · ' : '' ) . $gg_min . ' دقیقه مطالعه';
?>
<a class="feature" href="<?php the_permalink(); ?>">
	<div class="pic"><img src="<?php echo esc_url( $gg_src ); ?>" alt="<?php echo esc_attr( $gg_alt ); ?>"></div>
	<div class="txt grad">
		<div>
			<span class="chip tag rose">ویژه</span>
			<h2><?php echo esc_html( get_the_title() ); ?></h2>
			<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>
		<div class="feat-foot"><span class="mono"><?php echo esc_html( $gg_label ); ?></span><span class="link"><span>خواندن یادداشت</span><span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></span></div>
	</div>
</a>
