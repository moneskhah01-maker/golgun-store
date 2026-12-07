<?php
/** Categories — one chapter per top-level category, straight from WooCommerce, then the skin concerns. */
defined( 'ABSPATH' ) || exit;
$gg_tops = gg_cat_children( 0, true );
$gg_n    = 0;
// categories with sub-categories get a chapter each; the ones without share a single chapter
$gg_full = array_values( array_filter( $gg_tops, function ( $t ) { return (bool) gg_cat_children( $t->term_id, true ); } ) );
$gg_rest = array_values( array_filter( $gg_tops, function ( $t ) { return ! gg_cat_children( $t->term_id, true ); } ) );
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'دسته‌ها', null ) ) ); ?>
	<div class="head"><h1 class="h1">از هر دسته‌ای <span class="it">شروع</span> کنید.</h1>
	<div class="side"><p class="lead">همه‌ی دسته‌ها و زیردسته‌های گلگون، یک‌جا. یکی را انتخاب کنید و مستقیم سراغ همان قفسه بروید.</p></div></div>
	<nav class="cat-jump" aria-label="پرش به دسته"><?php foreach ( $gg_tops as $gg_t ) : ?><a href="<?php echo esc_url( in_array( $gg_t, $gg_full, true ) ? '#cat-' . $gg_t->slug : get_term_link( $gg_t ) ); ?>"><?php echo gg_cat_dot( $gg_t ); // phpcs:ignore ?><?php echo esc_html( $gg_t->name ); ?></a><?php endforeach; ?></nav>
</div></section>

<?php foreach ( $gg_full as $gg_t ) : $gg_n++; $gg_kids = gg_cat_children( $gg_t->term_id, true ); ?>
<section class="chapter<?php echo 0 === $gg_n % 2 ? ' white' : ''; ?>" id="cat-<?php echo esc_attr( $gg_t->slug ); ?>" aria-labelledby="h-<?php echo esc_attr( $gg_t->slug ); ?>"><div class="wrap">
	<div class="head">
		<div><p class="label mono"><b><?php echo esc_html( gg_fa_digits( sprintf( '%02d', $gg_n ) ) ); ?></b><i></i><?php echo esc_html( gg_cat_note( $gg_t ) ); ?></p><h2 class="h2" id="h-<?php echo esc_attr( $gg_t->slug ); ?>"><?php echo gg_cat_title( $gg_t->name ); // phpcs:ignore ?></h2></div>
		<div class="side"><?php if ( $gg_t->description ) : ?><p class="lead"><?php echo esc_html( wp_strip_all_tags( $gg_t->description ) ); ?></p><?php endif; ?><a class="link" href="<?php echo esc_url( get_term_link( $gg_t ) ); ?>"><span>دیدن همه‌ی «<?php echo esc_html( $gg_t->name ); ?>»</span><span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a></div>
	</div>
	<?php get_template_part( 'parts/cat-tiles', null, array( 'terms' => $gg_kids ? $gg_kids : array( $gg_t ) ) ); ?>
</div></section>
<?php endforeach; ?>

<?php if ( $gg_rest ) : $gg_n++; ?>
<section class="chapter<?php echo 0 === $gg_n % 2 ? ' white' : ''; ?>" id="cat-more"><div class="wrap">
	<div class="head"><div><p class="label mono"><b><?php echo esc_html( gg_fa_digits( sprintf( '%02d', $gg_n ) ) ); ?></b><i></i><?php echo esc_html( gg_fa_digits( count( $gg_rest ) ) ); ?> دسته</p><h2 class="h2">و دسته‌های <span class="it">دیگر</span></h2></div></div>
	<?php get_template_part( 'parts/cat-tiles', null, array( 'terms' => $gg_rest ) ); ?>
</div></section>
<?php endif; ?>

<section class="chapter<?php echo 1 === $gg_n % 2 ? ' white' : ''; ?>"><div class="wrap">
	<div class="head"><div><p class="label mono">بر اساس دغدغه <i></i></p><h2 class="h2">از آنچه <span class="it">حس</span> می‌کنید شروع کنید.</h2></div>
	<div class="side"><p class="lead">هر دغدغه فروشگاه را با فرمول‌های مرتبط باز می‌کند. فهرست پرهیز شما همچنان اعمال می‌شود.</p></div></div>
	<div class="concerns">
		<?php $gg_i = 1; foreach ( gg_concern_labels() as $gg_k => $gg_l ) : ?>
			<a class="concern blush-diag" href="<?php echo esc_url( gg_url( 'shop', array( 'concern' => $gg_k ) ) ); ?>"><span class="mono"><?php echo esc_html( gg_fa_digits( sprintf( '%02d', $gg_i++ ) ) ); ?></span>
				<div><h3><?php echo esc_html( $gg_l ); ?></h3></div><span class="link"><span>دیدن فرمول‌ها</span></span></a>
		<?php endforeach; ?>
	</div>
</div></section>
