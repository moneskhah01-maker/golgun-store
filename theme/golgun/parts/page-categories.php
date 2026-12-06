<?php
/** Categories — design's categories.html. */
defined( 'ABSPATH' ) || exit;
$cats = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) );
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'دسته‌ها', null ) ) ); ?>
	<div class="head"><h1 class="h1">بر اساس گام، یا بر اساس <span class="it">نیاز</span> پوستتان.</h1>
	<div class="side"><p class="lead">شش دسته، در هر گام یک فرمول کوتاه. برای دیدن هر بطری، یک گام را انتخاب کنید.</p></div></div>
</div></section>
<section><div class="wrap"><div class="cat-grid">
	<?php foreach ( $cats as $c ) :
		$img = get_term_meta( $c->term_id, 'thumbnail_id', true );
		$src = $img ? wp_get_attachment_image_url( $img, 'gg-card' ) : gg_img( 'p-serum.jpg' ); ?>
		<a class="cat" href="<?php echo esc_url( get_term_link( $c ) ); ?>"><img src="<?php echo esc_url( $src ); ?>" alt="" loading="lazy">
			<span class="cap"><span><b><?php echo esc_html( $c->name ); ?></b><small><?php echo esc_html( gg_fa_digits( $c->count ) ); ?> فرمول</small></span><span class="go"><?php echo gg_icon( 'arrow' ); ?></span></span></a>
	<?php endforeach; ?>
</div></div></section>
<section class="sec"><div class="wrap">
	<div class="head"><div><p class="label mono">بر اساس دغدغه <i></i></p><h2 class="h2">از آنچه <span class="it">حس</span> می‌کنید شروع کنید.</h2></div>
	<div class="side"><p class="lead">هر دغدغه فروشگاه را با فرمول‌های مرتبط باز می‌کند. فهرست پرهیز شما همچنان اعمال می‌شود.</p></div></div>
	<div class="concerns">
		<?php $i = 1; foreach ( gg_concern_labels() as $k => $label ) : ?>
			<a class="concern blush-diag" href="<?php echo esc_url( gg_url( 'shop', array( 'concern' => $k ) ) ); ?>"><span class="mono"><?php echo esc_html( gg_fa_digits( str_pad( $i++, 2, '0', STR_PAD_LEFT ) ) ); ?></span>
				<div><h3><?php echo esc_html( $label ); ?></h3></div><span class="link"><span>دیدن فرمول‌ها</span></span></a>
		<?php endforeach; ?>
	</div>
</div></section>
