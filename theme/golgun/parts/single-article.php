<?php
/** A journal post — design's article.html. Called by single.php inside the loop. */
defined( 'ABSPATH' ) || exit;
$gg_digits = array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' );
$gg_cats   = get_the_category();
$gg_cat    = $gg_cats ? $gg_cats[0] : null;
$gg_thumb  = get_post_thumbnail_id();
$gg_src    = $gg_thumb ? wp_get_attachment_image_url( $gg_thumb, 'gg-wide' ) : '';
$gg_src    = $gg_src ? $gg_src : gg_img( 'greenhouse.jpg' );
$gg_alt    = $gg_thumb ? get_post_meta( $gg_thumb, '_wp_attachment_image_alt', true ) : '';
$gg_alt    = $gg_alt ? $gg_alt : get_the_title();
$gg_words  = preg_split( '/\s+/u', trim( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) ), -1, PREG_SPLIT_NO_EMPTY );
$gg_min    = strtr( (string) max( 1, (int) ceil( count( $gg_words ) / 200 ) ), $gg_digits );
$gg_date   = strtr( get_the_date(), $gg_digits );
$gg_crumbs = array( array( 'مجله', gg_url( 'journal' ) ) );
if ( $gg_cat ) {
	$gg_crumbs[] = array( $gg_cat->name, null );
}
$gg_related = get_posts( array(
	'numberposts'         => 3,
	'post__not_in'        => array( get_the_ID() ),
	'ignore_sticky_posts' => true,
) );
?>
<article>
	<div class="wrap">
		<header class="art-head">
			<?php gg_crumbs( $gg_crumbs ); ?>
			<h1 class="h1"><?php echo esc_html( get_the_title() ); ?></h1>
			<div class="art-meta mono"><?php if ( $gg_cat ) : ?><span><?php echo esc_html( $gg_cat->name ); ?></span><?php endif; ?><span><?php echo esc_html( $gg_min . ' دقیقه مطالعه' ); ?></span><span><?php echo esc_html( $gg_date ); ?></span></div>
		</header>
		<figure class="art-hero"><img src="<?php echo esc_url( $gg_src ); ?>" alt="<?php echo esc_attr( $gg_alt ); ?>"></figure>

		<div class="art-body">
			<?php the_content(); ?>
		</div>

		<div class="author"><i>گ</i><span><b>تیم آزمایشگاه گلگون</b><br>نوشته‌ی همان کسانی که فرمول‌ها را می‌سازند.</span></div>
	</div>
</article>

<?php if ( $gg_related ) : ?>
<section class="sec">
	<div class="wrap">
		<div class="head">
			<div><p class="label mono">ادامه‌ی خواندن <i></i></p><h2 class="h2"><span class="it">یادداشت‌های</span> بیشتر</h2></div>
			<div class="side"><a class="link" href="<?php echo esc_url( gg_url( 'journal' ) ); ?>"><span>همه‌ی یادداشت‌های مجله</span><span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a></div>
		</div>
		<div class="posts">
			<?php
			global $post;
			foreach ( $gg_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( $post );
				get_template_part( 'parts/journal-card', null, array( 'excerpt' => false ) );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>
