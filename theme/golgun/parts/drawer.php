<?php
/** Mobile menu — categories as nested accordions, then the site links. */
defined( 'ABSPATH' ) || exit;
?>
<div class="drawer" id="drawer" hidden>
	<div class="drawer-in">
		<?php foreach ( gg_cat_children( 0, true ) as $gg_t ) : ?>
			<?php if ( ! gg_cat_children( $gg_t->term_id, true ) ) : ?>
			<a class="dr-cat dr-flat" href="<?php echo esc_url( get_term_link( $gg_t ) ); ?>"><span><?php echo esc_html( $gg_t->name ); ?><small><?php echo esc_html( gg_cat_note( $gg_t ) ); ?></small></span><i><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></i></a>
			<?php continue; endif; ?>
			<details class="dr-cat" name="dr-cat">
				<summary><span><?php echo esc_html( $gg_t->name ); ?><small><?php echo esc_html( gg_cat_note( $gg_t ) ); ?></small></span><i><?php echo gg_icon( 'plus' ); // phpcs:ignore ?></i></summary>
				<div class="dr-body">
					<?php foreach ( gg_cat_children( $gg_t->term_id, true ) as $gg_c ) : $gg_src = gg_cat_image( $gg_c, 'thumbnail' ); $gg_leaves = gg_cat_children( $gg_c->term_id, true ); ?>
						<div class="dr-sub">
							<a class="dr-h" href="<?php echo esc_url( get_term_link( $gg_c ) ); ?>"><span class="th"><?php if ( $gg_src ) : ?><img src="<?php echo esc_url( $gg_src ); ?>" alt="" loading="lazy"><?php endif; ?></span><span><b><?php echo esc_html( $gg_c->name ); ?></b><small><?php echo esc_html( gg_cat_short( $gg_c ) ); ?></small></span><?php echo gg_icon( 'chev' ); // phpcs:ignore ?></a>
							<?php if ( $gg_leaves ) : ?><div class="dr-chips"><?php foreach ( $gg_leaves as $gg_l ) : ?><a href="<?php echo esc_url( get_term_link( $gg_l ) ); ?>"><?php echo gg_cat_dot( $gg_l ); // phpcs:ignore ?><?php echo esc_html( $gg_l->name ); ?></a><?php endforeach; ?></div><?php endif; ?>
						</div>
					<?php endforeach; ?>
					<a class="link" href="<?php echo esc_url( get_term_link( $gg_t ) ); ?>"><span>مشاهده همه‌ی «<?php echo esc_html( $gg_t->name ); ?>»</span></a>
				</div>
			</details>
		<?php endforeach; ?>
		<nav class="dr-links" aria-label="منوی موبایل">
			<?php foreach ( gg_menu( 'primary' ) as $gg_m ) : ?>
				<a href="<?php echo esc_url( $gg_m['url'] ); ?>"<?php echo $gg_m['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $gg_m['title'] ); ?></a>
				<?php foreach ( $gg_m['children'] as $gg_s ) : ?><a class="in" href="<?php echo esc_url( $gg_s['url'] ); ?>"><?php echo esc_html( $gg_s['title'] ); ?></a><?php endforeach; ?>
			<?php endforeach; ?>
			<a href="<?php echo esc_url( gg_url( 'account' ) ); ?>">حساب کاربری</a>
		</nav>
	</div>
</div>
<div class="mega-scrim" data-mega-scrim></div>
