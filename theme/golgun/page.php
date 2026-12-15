<?php
/**
 * Static pages. Pages whose slug matches a design part use that part;
 * any other page shows its own content in the design's head + body frame.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$slug  = get_post_field( 'post_name', get_queried_object_id() );
$parts = array( 'about', 'faq', 'contact' );
if ( is_404() ) {
	get_template_part( 'parts/page-404' );
} elseif ( post_password_required( get_queried_object_id() ) ) {
	gg_password_form();
} elseif ( in_array( $slug, $parts, true ) ) {
	get_template_part( 'parts/page-' . $slug );
} elseif ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
	while ( have_posts() ) : the_post(); the_content(); endwhile;
} elseif ( 'categories' === $slug ) {
	get_template_part( 'parts/page-categories' );
} else {
	while ( have_posts() ) : the_post(); ?>
		<section class="page-head"><div class="wrap">
			<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( get_the_title(), null ) ) ); ?>
			<h1 class="h1"><?php the_title(); ?></h1>
		</div></section>
		<section class="sec-tight"><div class="wrap prose"><?php the_content(); ?></div></section>
	<?php endwhile;
}
get_footer();
