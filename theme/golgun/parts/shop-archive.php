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
$gg_sale  = ! empty( $_GET['sale'] ); // phpcs:ignore
$gg_keep  = array_filter( array( 'concern' => $gg_conc, 'sale' => $gg_sale ? 1 : '' ) );
$gg_order = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
$gg_list  = array_filter( array_map( 'wc_get_product', wp_list_pluck( $wp_query->posts, 'ID' ) ), 'gg_product_is_public' );
$gg_total = (int) $wp_query->found_posts;
$gg_fits  = count( array_filter( $gg_list, function ( $p ) { return gg_fits( $p->get_id() ); } ) );
// the avoid list and skin concerns only make sense where products carry a formula
$gg_form  = $gg_conc || $gg_sale || array_filter( $gg_list, function ( $p ) { return (bool) gg_ingredients( $p->get_id() ); } );
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( $gg_term ? gg_cat_trail( $gg_term ) : array( array( 'خانه', home_url( '/' ) ), array( 'فروشگاه', null ) ) ); ?>
	<div class="head">
		<?php if ( $gg_term ) : ?>
			<h1 class="h1"><?php echo gg_cat_title( $gg_term->name ); // phpcs:ignore ?></h1>
			<?php if ( $gg_term->description ) : ?><div class="side"><p class="lead"><?php echo esc_html( wp_strip_all_tags( $gg_term->description ) ); ?></p></div><?php endif; ?>
		<?php else : ?>
			<h1 class="h1">فروشگاه <span class="it"><?php echo esc_html( gg_brand() ); ?></span></h1>
			<div class="side"><p class="lead">همه‌ی محصولات را ببینید و بر اساس دسته، قیمت یا نیاز پوستتان انتخاب کنید.</p></div>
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
			<select id="sort" data-base="<?php echo esc_url( add_query_arg( $gg_keep, $gg_base ) ); ?>">
				<?php
				$gg_sorts = array( 'fit' => 'پیشنهادی', 'date' => 'جدیدترین', 'price' => 'ارزان‌ترین', 'price-desc' => 'گران‌ترین' );
				if ( $gg_form ) { $gg_sorts['short'] = 'کمترین ترکیبات'; } else { $gg_sorts['fit'] = 'پیشنهاد ' . gg_brand(); }
				foreach ( $gg_sorts as $gg_k => $gg_l ) :
					?><option value="<?php echo esc_attr( $gg_k ); ?>"<?php selected( $gg_order ? $gg_order : 'fit', $gg_k ); ?>><?php echo esc_html( $gg_l ); ?></option><?php endforeach; ?>
			</select></label></div>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<?php if ( $gg_list || $gg_conc || $gg_sale ) : ?>
	<div class="shop-layout<?php echo $gg_form ? '' : ' no-filters'; ?>">
		<?php if ( $gg_form ) : ?>
		<aside class="filters" id="filters" aria-label="فیلترها">
			<div class="fblock"><h4>حساسیت‌های پوستی شما</h4><div id="avoid-manage" data-avoid-chips></div></div>
			<div class="fblock"><label class="switch">فقط کالاهای تخفیف‌دار <input type="checkbox" id="sale" data-on="<?php echo esc_url( add_query_arg( 'sale', 1, $gg_conc ? add_query_arg( 'concern', $gg_conc, $gg_base ) : $gg_base ) ); ?>" data-off="<?php echo esc_url( $gg_conc ? add_query_arg( 'concern', $gg_conc, $gg_base ) : $gg_base ); ?>"<?php checked( $gg_sale ); ?>></label></div>
			<div class="fblock"><h4>نیاز پوست</h4>
				<div class="pill-toggle">
					<?php foreach ( gg_concern_labels() as $gg_k => $gg_l ) : ?>
						<a href="<?php echo esc_url( add_query_arg( array_filter( array( 'concern' => $gg_k === $gg_conc ? '' : $gg_k, 'sale' => $gg_sale ? 1 : '' ) ), $gg_base ) ); ?>" rel="nofollow" aria-pressed="<?php echo $gg_k === $gg_conc ? 'true' : 'false'; ?>"><?php echo esc_html( $gg_l ); ?></a>
					<?php endforeach; ?>
				</div></div>
		</aside>
		<?php endif; ?>
		<div>
			<p class="count-line mono"<?php echo $gg_form ? ' id="count"' : ''; ?> data-total="<?php echo esc_attr( $gg_total ); ?>"><?php echo esc_html( gg_fa_digits( $gg_total ) ); ?> محصول</p>
			<div class="grid4" id="grid" data-sort="<?php echo esc_attr( $gg_order && 'fit' !== $gg_order ? 'server' : 'fit' ); ?>">
				<?php foreach ( $gg_list as $gg_p ) { gg_product_card( $gg_p ); } ?>
				<?php if ( ! $gg_list ) : ?><div class="empty"><b><?php echo $gg_sale ? 'فعلاً کالای تخفیف‌داری نداریم.' : 'محصولی با این فیلتر پیدا نشد.'; ?></b><p><?php echo $gg_sale ? 'به‌زودی دوباره سر بزنید یا همه‌ی محصولات را ببینید.' : 'فیلتر دیگری را انتخاب کنید یا فیلتر فعلی را بردارید.'; ?></p><a class="link" href="<?php echo esc_url( $gg_base ); ?>"><span>حذف فیلتر</span></a></div><?php endif; ?>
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
			<p class="label mono"><?php echo esc_html( $gg_term ? $gg_term->name : 'فروشگاه' ); ?> <i></i></p>
			<h2 class="h2">محصولات این دسته <span class="it">به‌زودی</span> اضافه می‌شوند.</h2>
			<p class="lead">تا آن زمان می‌توانید محصولات موجود فروشگاه را ببینید.</p>
			<div class="soon-cta"><a class="btn green" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>">مشاهده محصولات<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a><a class="link" href="<?php echo esc_url( gg_url( 'categories' ) ); ?>"><span>مشاهده دسته‌بندی‌ها</span></a></div>
		</div>
	</div>
	<?php endif; ?>

	<?php if ( ! $gg_term ) : ?>
	<div class="shop-banner set-panel blush-diag">
		<div><p class="label mono">ست آشنایی <i></i></p><h2 class="h2">قبل از خرید، <span class="it">نمونه</span> را امتحان کنید.</h2></div>
		<div class="banner-side"><p class="lead">سه نمونه‌ی ۵ میلی‌لیتری؛ دو هفته استفاده کنید و بعد تصمیم بگیرید.</p>
			<a class="btn green" href="<?php echo esc_url( gg_product_url( 'discovery-set' ) ); ?>">خرید ست<span class="ic"><?php echo gg_icon( 'arrow' ); // phpcs:ignore ?></span></a></div>
	</div>
	<?php endif; ?>
</div></section>
