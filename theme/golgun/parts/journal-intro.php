<?php
/**
 * Journal intro — design's blog.html page head (crumbs, title, lead) and topic chips.
 *
 * $args['part']:
 *   'head'   → only the page-head section.
 *   'topics' → only the chips row; print it inside the posts section's .wrap, after the featured card (design order).
 *   default  → head section, then the chips in their own section (for lists without a featured card).
 * Chip data-topic values are the post category slugs used by setup/posts-data.php.
 */
defined( 'ABSPATH' ) || exit;
$gg_part   = isset( $args['part'] ) ? $args['part'] : 'all';
$gg_topics = array(
	'all'         => 'همه‌ی یادداشت‌ها',
	'ingredients' => 'مواد',
	'routines'    => 'روتین‌ها',
	'labels'      => 'خواندن برچسب',
	'greenhouse'  => 'گلخانه',
);
?>
<?php if ( 'topics' !== $gg_part ) : ?>
<section class="page-head">
	<div class="wrap">
		<?php gg_crumbs( array( array( 'خانه', gg_url( 'home' ) ), array( 'مجله', null ) ) ); ?>
		<div class="head">
			<h1 class="h1">یادداشت‌هایی از <span class="it">گلخانه</span>.</h1>
			<div class="side"><p class="lead">نوشته‌های کوتاه درباره‌ی آنچه در بطری می‌رود، این‌که چطور لایه‌لایه استفاده‌اش کنید و چطور پشت هر برچسبی را بخوانید، چه مال ما باشد چه نه.</p></div>
		</div>
	</div>
</section>
<?php endif; ?>
<?php if ( 'all' === $gg_part ) : ?>
<section><div class="wrap">
<?php endif; ?>
<?php if ( 'head' !== $gg_part ) : ?>
	<div class="topics" id="topics" role="group" aria-label="موضوع">
		<?php foreach ( $gg_topics as $gg_slug => $gg_name ) : ?>
			<button type="button" data-topic="<?php echo esc_attr( $gg_slug ); ?>" aria-pressed="<?php echo 'all' === $gg_slug ? 'true' : 'false'; ?>"><?php echo esc_html( $gg_name ); ?></button>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
<?php if ( 'all' === $gg_part ) : ?>
</div></section>
<?php endif; ?>
