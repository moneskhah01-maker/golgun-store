<?php
/**
 * One journal card — design's blog.html `.post`. Call inside the loop (after the_post / setup_postdata).
 * $args['excerpt'] = false hides the excerpt (the "Keep reading" cards on article.html).
 */
defined( 'ABSPATH' ) || exit;
$gg_args    = isset( $args ) && is_array( $args ) ? $args : array();
$gg_excerpt = ! isset( $gg_args['excerpt'] ) || $gg_args['excerpt'];
$gg_cats    = get_the_category();
$gg_cat     = $gg_cats ? $gg_cats[0] : null;
$gg_thumb   = get_post_thumbnail_id();
$gg_src     = $gg_thumb ? wp_get_attachment_image_url( $gg_thumb, 'gg-card' ) : '';
$gg_src     = $gg_src ? $gg_src : gg_img( 'greenhouse.jpg' );
$gg_alt     = $gg_thumb ? get_post_meta( $gg_thumb, '_wp_attachment_image_alt', true ) : '';
$gg_alt     = $gg_alt ? $gg_alt : get_the_title();
$gg_words   = preg_split( '/\s+/u', trim( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) ), -1, PREG_SPLIT_NO_EMPTY );
$gg_min     = max( 1, (int) ceil( count( $gg_words ) / 200 ) );
$gg_min     = strtr( (string) $gg_min, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
$gg_label   = ( $gg_cat ? $gg_cat->name . ' · ' : '' ) . $gg_min . ' دقیقه';
?>
<a class="post" href="<?php the_permalink(); ?>"<?php if ( $gg_cat ) : ?> data-topic="<?php echo esc_attr( $gg_cat->slug ); ?>"<?php endif; ?>><div class="im"><img src="<?php echo esc_url( $gg_src ); ?>" alt="<?php echo esc_attr( $gg_alt ); ?>" loading="lazy"></div><span class="mono"><?php echo esc_html( $gg_label ); ?></span><h3><?php echo esc_html( get_the_title() ); ?></h3><?php if ( $gg_excerpt ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></a>
