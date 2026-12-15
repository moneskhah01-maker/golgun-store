<?php
/**
 * A journal article: cover panel, then three columns (contents · text · product), then what to read next.
 * Everything adapts to the text: no headings → no contents list; no picture → the words take the whole cover.
 */
defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	gg_password_form();
	return;
}
list( $gg_html, $gg_toc ) = gg_article_body();
$gg_topic   = gg_post_topic();
$gg_prods   = gg_article_products();
$gg_related = gg_article_related();
$gg_topics  = gg_topics();
$gg_prev    = get_previous_post();
$gg_next    = get_next_post();
$gg_has_toc = count( $gg_toc ) > 1;
$gg_crumbs  = array( array( 'خانه', home_url( '/' ) ), array( 'مجله', gg_url( 'journal' ) ) );
if ( $gg_topic ) {
	$gg_crumbs[] = array( $gg_topic->name, get_category_link( $gg_topic ) );
}
?>
<div class="a-progress" aria-hidden="true"><i></i></div>
<article class="a-page">
	<header class="a-cover<?php echo has_post_thumbnail() ? '' : ' no-pic'; ?>"><div class="wrap"><div class="a-cover-in">
		<div class="a-cover-tx grad">
			<?php gg_crumbs( $gg_crumbs ); ?>
			<div class="a-cover-mid">
				<h1 class="h1"><?php echo gg_post_title(); // phpcs:ignore ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
			<dl class="a-facts">
				<?php if ( $gg_topic ) : ?><div><dt>موضوع</dt><dd><a href="<?php echo esc_url( get_category_link( $gg_topic ) ); ?>"><?php echo esc_html( $gg_topic->name ); ?></a></dd></div><?php endif; ?>
				<div><dt>تاریخ انتشار</dt><dd><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( gg_post_date() ); ?></time></dd></div>
				<div><dt>زمان مطالعه</dt><dd><?php echo esc_html( gg_post_minutes() ); ?> دقیقه</dd></div>
			</dl>
		</div>
		<?php if ( has_post_thumbnail() ) : ?><figure class="a-cover-pic"><?php echo gg_post_img( '(max-width:860px) 100vw, 640px', true ); // phpcs:ignore ?></figure><?php endif; ?>
	</div></div></header>

	<div class="wrap"><div class="a-grid">
		<?php if ( $gg_has_toc ) : ?>
		<details class="a-toc a-card" open>
			<summary>در این مقاله</summary>
			<ol><?php foreach ( $gg_toc as $gg_i ) : ?><li><a href="#<?php echo esc_attr( $gg_i['id'] ); ?>"><?php echo esc_html( $gg_i['text'] ); ?></a></li><?php endforeach; ?></ol>
		</details>
		<?php endif; ?>

		<div class="a-main">
			<div class="art-body"><?php echo $gg_html; // phpcs:ignore ?></div>
			<?php wp_link_pages( array( 'before' => '<nav class="pager">', 'after' => '</nav>' ) ); ?>
			<footer class="a-end">
				<div class="a-by"><i aria-hidden="true"><?php echo esc_html( mb_substr( gg_brand(), 0, 1 ) ); ?></i><span><b>تحریریه‌ی <?php echo esc_html( gg_brand() ); ?></b><small>راهنمای مراقبت از پوست و خرید آگاهانه</small></span></div>
				<?php gg_article_share(); ?>
			</footer>
		</div>

		<aside class="a-side" aria-label="محصولات و مقاله‌های دیگر">
			<?php foreach ( $gg_prods as $gg_n => $gg_p ) : $gg_img = get_the_post_thumbnail_url( $gg_p->get_id(), 'gg-card' ); $gg_c = gg_product_cat( $gg_p->get_id() ); ?>
			<a class="a-buy<?php echo $gg_n ? ' sm' : ''; ?>" href="<?php echo esc_url( get_permalink( $gg_p->get_id() ) ); ?>">
				<?php if ( $gg_img ) : ?><span class="im"><img src="<?php echo esc_url( $gg_img ); ?>" alt="" loading="lazy"></span><?php endif; ?>
				<span class="tx"><small><?php echo esc_html( $gg_c ? $gg_c->name : 'محصول مرتبط' ); ?></small><b><?php echo esc_html( $gg_p->get_name() ); ?></b><em><?php echo gg_price( $gg_p ); // phpcs:ignore ?></em></span>
				<?php if ( ! $gg_n ) : ?><span class="btn sm green">مشاهده و خرید<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></span><?php endif; ?>
			</a>
			<?php endforeach; ?>

			<?php if ( $gg_topics ) : ?>
			<nav class="a-topics a-card" aria-label="موضوع‌های مجله">
				<p>موضوع‌های مجله</p>
				<ul><?php foreach ( $gg_topics as $gg_i ) : ?><li><a href="<?php echo esc_url( get_category_link( $gg_i ) ); ?>"<?php echo $gg_topic && $gg_topic->term_id === $gg_i->term_id ? ' aria-current="true"' : ''; ?>><span><?php echo esc_html( $gg_i->name ); ?></span><small><?php echo esc_html( gg_fa_digits( $gg_i->count ) ); ?></small></a></li><?php endforeach; ?></ul>
			</nav>
			<?php endif; ?>

			<?php $gg_new = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true ) ); ?>
			<?php if ( $gg_new ) : ?>
			<nav class="a-new a-card" aria-label="تازه‌ترین مقاله‌ها">
				<p>تازه‌ترین مقاله‌ها</p>
				<ul><?php foreach ( $gg_new as $gg_i ) : ?><li><a href="<?php echo esc_url( get_permalink( $gg_i ) ); ?>"><span class="im"><?php echo gg_post_img( '72px', false, $gg_i ); // phpcs:ignore ?></span><span><b><?php echo esc_html( get_the_title( $gg_i ) ); ?></b><small><?php echo esc_html( gg_post_date( $gg_i ) ); ?></small></span></a></li><?php endforeach; ?></ul>
			</nav>
			<?php endif; ?>

			<div class="a-promo"><div>
				<span class="im"><img src="<?php echo esc_url( gg_img( 'sample-set.jpg' ) ); ?>" alt="" loading="lazy"></span>
				<p class="t">قبل از خرید، <span class="it">نمونه</span> را امتحان کنید.</p>
				<p>سه محصول مراقبت پوست در حجم ۵ میلی‌لیتری.</p>
				<a class="btn sm" href="<?php echo esc_url( gg_product_url( 'discovery-set' ) ); ?>">خرید ست<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a>
			</div></div>
		</aside>
	</div></div>

	<?php if ( $gg_prev || $gg_next ) : ?>
	<nav class="a-nav" aria-label="مقاله‌ی قبلی و بعدی"><div class="wrap">
		<?php if ( $gg_prev ) : ?><a class="prev" href="<?php echo esc_url( get_permalink( $gg_prev ) ); ?>" rel="prev"><span class="go"><?php echo gg_icon( 'chev' ); // phpcs:ignore ?></span><span><small>مقاله‌ی قبلی</small><b><?php echo esc_html( get_the_title( $gg_prev ) ); ?></b></span></a><?php else : ?><a class="prev" href="<?php echo esc_url( gg_url( 'journal' ) ); ?>"><span class="go"><?php echo gg_icon( 'chev' ); // phpcs:ignore ?></span><span><small>مجله <?php echo esc_html( gg_brand() ); ?></small><b>مشاهده همه مقاله‌ها</b></span></a><?php endif; ?>
		<?php if ( $gg_next ) : ?><a class="next" href="<?php echo esc_url( get_permalink( $gg_next ) ); ?>" rel="next"><span><small>مقاله‌ی بعدی</small><b><?php echo esc_html( get_the_title( $gg_next ) ); ?></b></span><span class="go"><?php echo gg_icon( 'chev' ); // phpcs:ignore ?></span></a><?php else : ?><a class="next" href="<?php echo esc_url( gg_url( 'journal' ) ); ?>"><span><small>مجله <?php echo esc_html( gg_brand() ); ?></small><b>مشاهده همه مقاله‌ها</b></span><span class="go"><?php echo gg_icon( 'chev' ); // phpcs:ignore ?></span></a><?php endif; ?>
	</div></nav>
	<?php endif; ?>
</article>

<?php if ( $gg_related ) : ?>
<section class="sec a-more">
	<div class="wrap">
		<div class="head">
			<div><p class="label mono">مجله <?php echo esc_html( gg_brand() ); ?> <i></i></p><h2 class="h2">مقاله‌های <span class="it">مرتبط</span></h2></div>
			<div class="side"><a class="link" href="<?php echo esc_url( gg_url( 'journal' ) ); ?>"><span>مشاهده همه مقاله‌ها</span><span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a></div>
		</div>
		<div class="mosaic">
			<?php
			global $post;
			foreach ( $gg_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( $post );
				get_template_part( 'parts/journal-item', null, array( 'span' => 4 ) );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>
