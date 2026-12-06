<?php
/** Fallback: journal list. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'مجله', null ) ) ); ?>
	<h1 class="h1">یادداشت‌های <span class="it">گلخانه.</span></h1>
</div></section>
<section class="sec-tight"><div class="wrap"><div class="journal-grid">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'parts/journal-card' ); endwhile; else : ?>
		<p>هنوز مطلبی منتشر نشده است.</p>
	<?php endif; ?>
</div></div></section>
<?php get_footer();
