<?php
/** Category picture tiles with their sub-categories as chips. $args['terms'] = WP_Term[] */
defined( 'ABSPATH' ) || exit;
$gg_terms = $args['terms'] ?? array();
$gg_n     = count( $gg_terms );
// the widest row that leaves no orphan: 4 across by default, 3 for 3/5/6/9, 2 for a pair
$gg_cols  = $gg_n <= 2 ? $gg_n : ( in_array( $gg_n, array( 3, 5, 6, 9 ), true ) ? 3 : 4 );
?>
<div class="subs" data-cols="<?php echo esc_attr( $gg_cols ); ?>">
	<?php foreach ( $gg_terms as $gg_c ) : $gg_src = gg_cat_image( $gg_c, $gg_cols <= 2 ? 'full' : 'gg-card' ); $gg_leaves = gg_cat_children( $gg_c->term_id, true ); ?>
		<article class="sub-card">
			<a class="cat" href="<?php echo esc_url( get_term_link( $gg_c ) ); ?>">
				<?php if ( $gg_src ) : ?><img src="<?php echo esc_url( $gg_src ); ?>" alt="" loading="lazy"><?php endif; ?>
				<span class="cap"><span><b><?php echo esc_html( $gg_c->name ); ?></b><small><?php echo esc_html( gg_cat_note( $gg_c ) ); ?></small></span><span class="go"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></span>
			</a>
			<?php if ( $gg_leaves ) : ?>
				<div class="sub-chips"><?php foreach ( $gg_leaves as $gg_l ) : ?><a href="<?php echo esc_url( get_term_link( $gg_l ) ); ?>"><?php echo gg_cat_dot( $gg_l ); // phpcs:ignore ?><?php echo esc_html( $gg_l->name ); ?></a><?php endforeach; ?></div>
			<?php elseif ( $gg_c->description ) : ?>
				<p class="sub-note"><?php echo esc_html( wp_strip_all_tags( $gg_c->description ) ); ?></p>
			<?php endif; ?>
		</article>
	<?php endforeach; ?>
</div>
