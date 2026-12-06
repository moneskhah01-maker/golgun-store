<?php
/** A journal article, laid out as the design's article.html. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post();
	get_template_part( 'parts/single-article' );
endwhile;
get_footer();
