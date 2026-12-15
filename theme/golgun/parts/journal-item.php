<?php
/** One card of the journal mosaic. $args['span'] = columns of 12. Call inside the loop. */
defined( 'ABSPATH' ) || exit;
$gg_span  = (int) ( $args['span'] ?? 4 );
$gg_topic = gg_post_topic();
$gg_minutes = gg_post_minutes();
$gg_sizes = array( 12 => '(max-width:860px) 100vw, 640px', 7 => '(max-width:860px) 100vw, 740px', 6 => '(max-width:860px) 120px, 632px', 5 => '(max-width:860px) 120px, 524px', 4 => '(max-width:860px) 120px, 416px' );
?>
<article class="jc s<?php echo esc_attr( $gg_span ); ?>">
	<div class="jc-pic"><?php echo gg_post_img( $gg_sizes[ $gg_span ] ?? '416px' ); // phpcs:ignore ?></div>
	<div class="jc-tx">
		<p class="jc-meta"><?php if ( $gg_topic ) : ?><a href="<?php echo esc_url( get_category_link( $gg_topic ) ); ?>"><?php echo esc_html( $gg_topic->name ); ?></a><?php endif; ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( gg_post_date() ); ?></time><?php if ( '' !== $gg_minutes && '۱' !== $gg_minutes ) : ?><span><?php echo esc_html( $gg_minutes ); ?> دقیقه</span><?php endif; ?></p>
		<h3><a href="<?php the_permalink(); ?>"><?php echo gg_post_title(); // phpcs:ignore ?></a></h3>
		<?php if ( has_excerpt() ) : ?><p class="jc-ex"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
	</div>
</article>
