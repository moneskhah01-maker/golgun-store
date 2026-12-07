<?php
/**
 * Shop and category pages — design's shop.html on WooCommerce's main query.
 * Works for any category at any depth: breadcrumb, title, description, sub-category tiles/chips and products all follow the dashboard.
 */
defined( 'ABSPATH' ) || exit;
global $wp_query;
$gg_term  = is_product_category() ? get_queried_object() : null;
$gg_tid   = $gg_term ? (int) $gg_term->term_id : 0;
$gg_base  = $gg_term ? get_term_link( $gg_term ) : gg_url( 'shop' );
$gg_kids  = gg_cat_children( $gg_tid, true );
$gg_deep  = array_filter( $gg_kids, function ( $t ) { return (bool) gg_cat_children( $t->term_id, true ); } );
// top-level category: picture tiles; below that: chips (its own children, or its siblings when it has none)
$gg_tiles = $gg_term && 0 === (int) $gg_term->parent && $gg_kids;
$gg_leafs = $gg_term && $gg_term->parent && $gg_kids;
$gg_chips = $gg_kids ? $gg_kids : ( $gg_term ? gg_cat_children( $gg_term->parent, true ) : array() );
$gg_up    = $gg_kids ? $gg_base : ( $gg_term && $gg_term->parent ? get_term_link( (int) $gg_term->parent, 'product_cat' ) : gg_url( 'shop' ) );

$gg_conc  = isset( $_GET['concern'] ) ? sanitize_key( wp_unslash( $_GET['concern'] ) ) : '';
$gg_conc  = isset( gg_concern_labels()[ $gg_conc ] ) ? $gg_conc : '';
$gg_order = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
$gg_list  = array_filter( array_map( 'wc_get_product', wp_list_pluck( $wp_query->posts, 'ID' ) ) );
$gg_total = (int) $wp_query->found_posts;
$gg_fits  = count( array_filter( $gg_list, function ( $p ) { return gg_fits( $p->get_id() ); } ) );
// the avoid list and skin concerns only make sense where products carry a formula
$gg_form  = $gg_conc || array_filter( $gg_list, function ( $p ) { return (bool) gg_ingredients( $p->get_id() ); } );
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( $gg_term ? gg_cat_trail( $gg_term ) : array( array( 'خانه', home_url( '/' ) ), array( 'فروشگاه', null ) ) ); ?>
	<div class="head">
		<?php if ( $gg_term ) : ?>
			<h1 class="h1"><?php echo gg_cat_title( $gg_term->name ); // phpcs:ignore ?></h1>
			<?php if ( $gg_term->description ) : ?><div class="side"><p class="lead"><?php echo esc_html( wp_strip_all_tags( $gg_term->description ) ); ?></p></div><?php endif; ?>
		<?php else : ?>
			<h1 class="h1">همه‌ی محصولات، <span class="it">فیلترشده</span> برای شما.</h1>
			<div class="side"><p class="lead">هر محصولی که ماده‌ای از فهرست پرهیز شما دارد، پیش از باز کردن مشخص است.</p></div>
		<?php endif; ?>
	</div>
</div></section>

<?php if ( $gg_tiles ) : ?>
<section class="sub-sec"><div class="wrap"><?php get_template_part( 'parts/cat-tiles', null, array( 'terms' => $gg_kids ) ); ?></div></section>
<?php endif; ?>

<?php if ( $gg_leafs ) : ?>
<section class="sub-sec"><div class="wrap"><div class="leafs">
	<?php foreach ( $gg_kids as $gg_c ) : $gg_src = gg_cat_image( $gg_c ); ?>
		<a class="leaf" href="<?php echo esc_url( get_term_link( $gg_c ) ); ?>"><span class="pic"><?php if ( $gg_src ) : ?><img src="<?php echo esc_url( $gg_src ); ?>" alt="" loading="lazy"><?php endif; ?></span><b><?php echo esc_html( $gg_c->name ); ?></b><small><?php echo esc_html( gg_cat_note( $gg_c ) ); ?></small></a>
	<?php endforeach; ?>
</div></div></section>
<?php endif; ?>

<section class="shop-body"><div class="wrap">
	<?php if ( $gg_list || ! ( $gg_tiles || $gg_leafs ) ) : ?>
	<div class="shop-tools">
		<?php if ( ! $gg_tiles && ! $gg_leafs && $gg_chips ) : ?>
		<div class="cat-chips" role="group" aria-label="دسته">
			<a href="<?php echo esc_url( $gg_up ); ?>" aria-pressed="<?php echo ! $gg_term || $gg_kids ? 'true' : 'false'; ?>">همه</a>
			<?php foreach ( $gg_chips as $gg_c ) : ?>
				<a href="<?php echo esc_url( get_term_link( $gg_c ) ); ?>" aria-pressed="<?php echo $gg_c->term_id === $gg_tid ? 'true' : 'false'; ?>"><?php echo gg_cat_dot( $gg_c ); // phpcs:ignore ?><?php echo esc_html( $gg_c->name ); ?><?php if ( $gg_c->count ) : ?> <small><?php echo esc_html( gg_fa_digits( $gg_c->count ) ); ?></small><?php endif; ?></a>
			<?php endforeach; ?>
		</div>
		<?php else : ?><h2 class="tools-h">محصولات</h2><?php endif; ?>
		<?php if ( count( $gg_list ) > 1 ) : ?>
		<div class="sortbox"><label class="input"><span>مرتب‌سازی</span>
			<select id="sort" data-base="<?php echo esc_url( $gg_conc ? add_query_arg( 'concern', $gg_conc, $gg_base ) : $gg_base ); ?>">
				<?php
				$gg_sorts = array( 'fit' => 'مناسب‌ها اول', 'date' => 'تازه‌ترین', 'price' => 'قیمت، کم به زیاد', 'price-desc' => 'قیمت، زیاد به کم' );
				if ( $gg_form ) { $gg_sorts['short'] = 'کوتاه‌ترین فرمول'; } else { $gg_sorts['fit'] = 'پیشنهاد گلگون'; }
				foreach ( $gg_sorts as $gg_k => $gg_l ) :
					?><option value="<?php echo esc_attr( $gg_k ); ?>"<?php selected( $gg_order ? $gg_order : 'fit', $gg_k ); ?>><?php echo esc_html( $gg_l ); ?></option><?php endforeach; ?>
			</select></label></div>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<?php if ( $gg_list || $gg_conc ) : ?>
	<div class="shop-layout<?php echo $gg_form ? '' : ' no-filters'; ?>">
		<?php if ( $gg_form ) : ?>
		<aside class="filters" id="filters" aria-label="فیلترها">
			<div class="fblock"><h4>فهرست پرهیز شما</h4><div id="avoid-manage" data-avoid-chips></div></div>
			<div class="fblock"><label class="switch">پنهان کردن موارد ناسازگار <input type="checkbox" id="hide"></label></div>
			<div class="fblock"><h4>دغدغه‌ی پوستی</h4>
				<div class="pill-toggle">
					<?php foreach ( gg_concern_labels() as $gg_k => $gg_l ) : ?>
						<a href="<?php echo esc_url( $gg_k === $gg_conc ? $gg_base : add_query_arg( 'concern', $gg_k, $gg_base ) ); ?>" rel="nofollow" aria-pressed="<?php echo $gg_k === $gg_conc ? 'true' : 'false'; ?>"><?php echo esc_html( $gg_l ); ?></a>
					<?php endforeach; ?>
				</div></div>
			<div class="fblock"><h4>خرید از گلگون</h4><ul class="mini-list"><li>درصد هر ماده روی برچسب</li><li>ارسال رایگان از &#8294;€60&#8297; به بالا</li><li>۳۰ روز مهلت بازگشت</li><li>کارت‌به‌کارت یا پرداخت در محل</li></ul></div>
		</aside>
		<?php endif; ?>
		<div>
			<p class="count-line mono"<?php echo $gg_form ? ' id="count"' : ''; ?> data-total="<?php echo esc_attr( $gg_total ); ?>"><?php echo esc_html( gg_fa_digits( $gg_total ) ); ?> محصول<?php echo $gg_form ? ' · ' . esc_html( gg_fa_digits( $gg_fits ) ) . ' مناسب فهرست شما' : ''; ?></p>
			<div class="<?php echo $gg_form ? 'grid3' : 'grid4'; ?>" id="grid" data-sort="<?php echo esc_attr( $gg_order && 'fit' !== $gg_order ? 'server' : 'fit' ); ?>">
				<?php foreach ( $gg_list as $gg_p ) { gg_product_card( $gg_p ); } ?>
				<?php if ( ! $gg_list ) : ?><div class="empty"><b>محصولی با این فیلتر نیست.</b><p>دغدغه‌ی دیگری را انتخاب کنید یا فیلتر را بردارید.</p><a class="link" href="<?php echo esc_url( $gg_base ); ?>"><span>برداشتن فیلتر</span></a></div><?php endif; ?>
			</div>
			<?php
			$gg_pages = paginate_links( array( 'total' => max( 1, (int) $wp_query->max_num_pages ), 'current' => max( 1, (int) get_query_var( 'paged' ) ), 'type' => 'array', 'prev_text' => 'قبلی', 'next_text' => 'بعدی' ) );
			if ( $gg_pages ) :
				?><nav class="pager" aria-label="صفحه‌ها"><?php echo implode( '', array_map( 'gg_fa_digits_text', $gg_pages ) ); // phpcs:ignore ?></nav><?php endif; ?>
		</div>
	</div>
	<?php else : $gg_src = $gg_term ? gg_cat_image( $gg_term ) : ''; ?>
	<div class="soon">
		<?php if ( $gg_src && ! $gg_tiles && ! $gg_leafs ) : ?><figure><img src="<?php echo esc_url( $gg_src ); ?>" alt="" loading="lazy"></figure><?php endif; ?>
		<div class="soon-tx blush-diag">
			<p class="label mono">به‌زودی <i></i></p>
			<h2 class="h2"><?php echo $gg_tiles || $gg_leafs ? 'این قفسه‌ها' : 'این قفسه'; ?> در حال <span class="it">چیده‌شدن</span> <?php echo $gg_tiles || $gg_leafs ? 'هستند' : 'است'; ?>.</h2>
			<p class="lead">محصولات «<?php echo esc_html( $gg_term ? $gg_term->name : 'فروشگاه' ); ?>» به‌زودی اینجا اضافه می‌شوند.</p>
			<div class="soon-cta"><a class="btn green" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">محصولات موجود<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a><a class="link" href="<?php echo esc_url( gg_url( 'categories' ) ); ?>"><span>همه‌ی دسته‌ها</span></a></div>
		</div>
	</div>
	<?php endif; ?>

	<?php if ( ! $gg_term ) : ?>
	<div class="shop-banner set-panel blush-diag">
		<div><p class="label mono">هنوز مطمئن نیستید <i></i></p><h2 class="h2">با سه <span class="it">نمونه</span> شروع کنید، نه با سایز کامل.</h2></div>
		<div class="banner-side"><p class="lead">سه بطری ۵ میلی‌لیتری مطابق فهرست پرهیز شما. دو هفته برای شناخت کافی است.</p>
			<a class="btn green" href="<?php echo esc_url( gg_product_url( 'discovery-set' ) ); ?>">ست آشنایی · &#8294;€19&#8297;<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a></div>
	</div>
	<?php endif; ?>
</div></section>
