<?php
/**
 * Journal — cover story, topics + search, editorial mosaic, topic index, ingredient glossary.
 * Also serves topic pages and journal search; everything follows Posts and Categories in the dashboard.
 */
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query, $post;

$gg_home   = is_home();
$gg_first  = $gg_home && ! is_paged();
$gg_topics = gg_topics();
$gg_cur    = is_category() ? get_queried_object() : null;
$gg_jurl   = gg_url( 'journal' );
$gg_cover  = $gg_first ? gg_cover_id() : 0;
$gg_spans  = gg_mosaic( count( $wp_query->posts ) );
$gg_trail  = array( array( 'خانه', home_url( '/' ) ) );
$gg_trail  = $gg_home ? array_merge( $gg_trail, array( array( 'مجله', null ) ) ) : array_merge( $gg_trail, array( array( 'مجله', $gg_jurl ), array( is_search() ? 'جست‌وجو' : wp_strip_all_tags( get_the_archive_title() ), null ) ) );
if ( $gg_cur ) {
	$gg_trail[2][0] = $gg_cur->name;
}
?>
<section class="page-head jr-head"><div class="wrap">
	<?php gg_crumbs( $gg_trail ); ?>
	<div class="head">
		<?php if ( is_search() ) : ?>
			<h1 class="h1">جست‌وجوی «<span class="it"><?php echo esc_html( get_search_query() ); ?></span>&#x061C;»</h1>
			<div class="side"><p class="lead"><?php echo esc_html( gg_fa_digits( (int) $wp_query->found_posts ) ); ?> یادداشت پیدا شد.</p></div>
		<?php elseif ( $gg_cur ) : ?>
			<h1 class="h1"><?php echo gg_cat_title( $gg_cur->name ); // phpcs:ignore ?></h1>
			<?php if ( $gg_cur->description ) : ?><div class="side"><p class="lead"><?php echo esc_html( wp_strip_all_tags( $gg_cur->description ) ); ?></p></div><?php endif; ?>
		<?php elseif ( ! $gg_home ) : ?>
			<h1 class="h1"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php else : ?>
			<h1 class="h1">مجله‌ی <span class="it">زیبایی</span> و مراقبت</h1>
			<div class="side"><p class="lead">راهنمای کوتاه و کاربردی برای مراقبت از پوست، آرایش، مو و انتخاب درست محصولات بهداشتی و زیبایی.</p></div>
		<?php endif; ?>
	</div>
</div></section>

<?php if ( $gg_cover ) : $post = get_post( $gg_cover ); setup_postdata( $post ); $gg_topic = gg_post_topic(); $gg_minutes = gg_post_minutes(); // phpcs:ignore ?>
<section class="jr-cover"><div class="wrap">
	<article class="cover">
		<div class="cover-pic"><?php echo gg_post_img( '(max-width:860px) 100vw, 760px', true ); // phpcs:ignore ?></div>
		<div class="cover-tx grad">
			<p class="cover-top"><span class="chip tag rose">یادداشت ویژه</span><?php if ( $gg_topic ) : ?><a href="<?php echo esc_url( get_category_link( $gg_topic ) ); ?>"><?php echo esc_html( $gg_topic->name ); ?></a><?php endif; ?></p>
			<div>
				<h2><a href="<?php the_permalink(); ?>"><?php echo gg_post_title(); // phpcs:ignore ?></a></h2>
				<?php if ( has_excerpt() ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
			<div class="cover-foot"><span class="btn" aria-hidden="true">ادامه مطلب<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></span><span class="cover-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( gg_post_date() ); ?></time><?php if ( '' !== $gg_minutes ) : ?><span><?php echo esc_html( $gg_minutes ); ?> دقیقه مطالعه</span><?php endif; ?></span></div>
		</div>
		<a class="cover-hit" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"></a>
	</article>
</div></section>
<?php wp_reset_postdata(); endif; ?>

<?php if ( have_posts() || ! $gg_home || ! $gg_cover ) : ?>
<section class="jr-list"><div class="wrap">
	<div class="jr-bar">
		<nav class="cat-chips" aria-label="موضوع‌ها">
			<a href="<?php echo esc_url( $gg_jurl ); ?>"<?php echo $gg_home ? ' aria-current="page"' : ''; ?>>همه</a>
			<?php foreach ( $gg_topics as $gg_t ) : ?>
				<a href="<?php echo esc_url( get_category_link( $gg_t ) ); ?>"<?php echo $gg_cur && $gg_cur->term_id === $gg_t->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $gg_t->name ); ?> <small><?php echo esc_html( gg_fa_digits( $gg_t->count ) ); ?></small></a>
			<?php endforeach; ?>
		</nav>
		<form class="field jr-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo gg_icon( 'search' ); // phpcs:ignore ?><input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="جست‌وجو در مجله" aria-label="جست‌وجو در مجله"><input type="hidden" name="post_type" value="post"></form>
	</div>

	<h2 class="screen-reader-text">یادداشت‌ها</h2>
	<?php if ( have_posts() ) : $gg_i = 0; ?>
		<div class="mosaic">
			<?php while ( have_posts() ) : the_post(); get_template_part( 'parts/journal-item', null, array( 'span' => $gg_spans[ $gg_i++ ] ?? 4 ) ); endwhile; ?>
		</div>
		<?php
		$gg_pages = paginate_links( array( 'type' => 'array', 'prev_text' => 'قبلی', 'next_text' => 'بعدی' ) );
		if ( $gg_pages ) :
			?><nav class="pager" aria-label="صفحه‌ها"><?php echo implode( '', array_map( 'gg_fa_digits_text', $gg_pages ) ); // phpcs:ignore ?></nav><?php endif; ?>
	<?php elseif ( ! $gg_cover ) : ?>
		<div class="empty"><?php if ( is_search() ) : ?><b>یادداشتی پیدا نشد.</b><p>واژه‌ی دیگری را امتحان کنید یا همه‌ی یادداشت‌ها را ببینید.</p><?php else : ?><b>هنوز یادداشتی اینجا نیست.</b><p>به‌زودی می‌نویسیم؛ تا آن موقع بقیه‌ی یادداشت‌ها را ببینید.</p><?php endif; ?><a class="btn sm" href="<?php echo esc_url( $gg_jurl ); ?>">مشاهده همه مقاله‌ها<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a></div>
	<?php endif; ?>
</div></section>
<script>(function(c){var n=c&&c.parentNode;if(n&&n.scrollWidth>n.clientWidth)n.scrollLeft+=c.getBoundingClientRect().left-n.getBoundingClientRect().left-(n.clientWidth-c.offsetWidth)/2})(document.querySelector('.jr-bar [aria-current]'));</script>
<?php endif; ?>

<?php if ( $gg_home && count( $gg_topics ) > 1 ) : ?>
<section class="jr-index"><div class="wrap"><div class="jx">
	<div class="jx-head"><p class="label mono">فهرست موضوع‌ها <i></i></p><h2 class="h2">از کدام موضوع <span class="it">شروع</span> کنیم؟</h2></div>
	<ul>
		<?php
		foreach ( $gg_topics as $gg_k => $gg_t ) :
			$gg_last = get_posts( array( 'numberposts' => 1, 'category' => $gg_t->term_id ) );
			?>
			<li><a href="<?php echo esc_url( get_category_link( $gg_t ) ); ?>">
				<span class="jx-n"><?php echo esc_html( gg_fa_digits( sprintf( '%02d', $gg_k + 1 ) ) ); ?></span>
				<b><?php echo esc_html( $gg_t->name ); ?></b>
				<span class="jx-last"><?php echo $gg_last ? esc_html( get_the_title( $gg_last[0] ) ) : ''; ?></span>
				<span class="jx-c"><?php echo esc_html( gg_fa_digits( $gg_t->count ) ); ?> یادداشت</span>
				<?php if ( $gg_last ) : ?><span class="jx-pic" aria-hidden="true"><?php echo gg_post_img( '96px', false, $gg_last[0] ); // phpcs:ignore ?></span><?php endif; ?>
				<span class="go"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span>
			</a></li>
		<?php endforeach; ?>
	</ul>
</div></div></section>
<?php endif; ?>

<?php if ( $gg_home ) : ?>
<section class="jr-gloss"><div class="wrap">
	<div class="glossary set-panel blush-diag">
		<div><p class="label mono">واژه‌نامه‌ی ترکیبات <i></i></p><h2 class="h2">هر ترکیب، به زبان <span class="it">ساده.</span></h2></div>
		<div class="banner-side"><p class="lead">نام هر ترکیب روی برچسب، کاری که برای پوست می‌کند و سهمش از محصول.</p>
			<a class="btn green" href="<?php echo esc_url( gg_url( 'faq' ) . '#ingredients' ); ?>">مشاهده واژه‌نامه<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a></div>
	</div>
</div></section>
<?php endif; ?>
<?php get_footer(); ?>
