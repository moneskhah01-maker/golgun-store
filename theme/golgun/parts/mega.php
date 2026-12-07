<?php
/** Mega menu (desktop) — built from the live category tree. */
defined( 'ABSPATH' ) || exit;
$gg_tops = gg_cat_children( 0, true );
?>
<div class="mega" id="mega" data-mega>
	<div class="mega-box">
		<div class="mega-rail">
			<?php foreach ( $gg_tops as $gg_i => $gg_t ) : $gg_src = gg_cat_image( $gg_t, 'thumbnail' ); ?>
				<a class="mega-tab<?php echo 0 === $gg_i ? ' on' : ''; ?>" href="<?php echo esc_url( get_term_link( $gg_t ) ); ?>" data-mega-tab="<?php echo esc_attr( $gg_t->term_id ); ?>">
					<span class="th"><?php if ( $gg_src ) : ?><img src="<?php echo esc_url( $gg_src ); ?>" alt="" loading="lazy"><?php endif; ?></span>
					<span class="tx"><b><?php echo esc_html( $gg_t->name ); ?></b><small><?php echo esc_html( gg_cat_note( $gg_t ) ); ?></small></span>
					<?php echo gg_icon( 'chev' ); // phpcs:ignore ?>
				</a>
			<?php endforeach; ?>
			<a class="link mega-all" href="<?php echo esc_url( gg_url( 'categories' ) ); ?>"><span>مشاهده همه دسته‌ها</span></a>
		</div>
		<div class="mega-panes">
			<?php foreach ( $gg_tops as $gg_i => $gg_t ) : $gg_kids = gg_cat_children( $gg_t->term_id, true ); ?>
				<div class="mega-pane<?php echo 0 === $gg_i ? ' on' : ''; ?>" data-mega-pane="<?php echo esc_attr( $gg_t->term_id ); ?>">
					<div class="mega-head">
						<p><?php echo esc_html( gg_cat_short( $gg_t ) ); ?></p>
						<a class="link" href="<?php echo esc_url( get_term_link( $gg_t ) ); ?>"><span>مشاهده همه‌ی «<?php echo esc_html( $gg_t->name ); ?>»</span></a>
					</div>
					<?php if ( ! $gg_kids ) : $gg_src = gg_cat_image( $gg_t ); ?>
					<a class="mega-solo" href="<?php echo esc_url( get_term_link( $gg_t ) ); ?>">
						<span class="mega-pic"><?php if ( $gg_src ) : ?><img src="<?php echo esc_url( $gg_src ); ?>" alt="" loading="lazy"><?php endif; ?></span>
						<span class="tx"><small class="chip tag rose"><?php echo esc_html( gg_cat_note( $gg_t ) ); ?></small><b><?php echo esc_html( $gg_t->name ); ?></b><span class="ds"><?php echo esc_html( wp_strip_all_tags( $gg_t->description ) ); ?></span><i class="go"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></i></span>
					</a>
					<?php else : ?>
					<div class="mega-cols" data-n="<?php echo esc_attr( min( 4, count( $gg_kids ) ) ); ?>">
						<?php foreach ( $gg_kids as $gg_c ) : $gg_src = gg_cat_image( $gg_c ); $gg_leaves = gg_cat_children( $gg_c->term_id, true ); ?>
							<div class="mega-col">
								<a class="mega-pic" href="<?php echo esc_url( get_term_link( $gg_c ) ); ?>" tabindex="-1" aria-hidden="true"><?php if ( $gg_src ) : ?><img src="<?php echo esc_url( $gg_src ); ?>" alt="" loading="lazy"><?php endif; ?></a>
								<a class="mega-h" href="<?php echo esc_url( get_term_link( $gg_c ) ); ?>"><?php echo esc_html( $gg_c->name ); ?></a>
								<?php if ( gg_cat_short( $gg_c ) ) : ?><p class="ds"><?php echo esc_html( gg_cat_short( $gg_c ) ); ?></p><?php endif; ?>
								<?php if ( $gg_leaves ) : ?>
									<ul<?php echo count( $gg_leaves ) > 5 && count( $gg_kids ) < 3 ? ' class="two"' : ''; ?>>
										<?php foreach ( $gg_leaves as $gg_l ) : ?><li><a href="<?php echo esc_url( get_term_link( $gg_l ) ); ?>"><?php echo gg_cat_dot( $gg_l ); // phpcs:ignore ?><?php echo esc_html( $gg_l->name ); ?></a></li><?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
