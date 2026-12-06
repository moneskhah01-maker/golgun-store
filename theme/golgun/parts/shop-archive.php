<?php
/** Shop — design's shop.html: category chips, avoid-list filters, sortable grid. */
defined( 'ABSPATH' ) || exit;
$cats  = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) );
$cur   = is_product_category() ? get_queried_object()->slug : '';
$all   = wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$avoid = gg_avoid_list();
$fit_n = count( array_filter( $all, function ( $p ) use ( $avoid ) { return gg_fits( $p->get_id(), $avoid ); } ) );
?>
<section class="page-head"><div class="wrap">
	<?php gg_crumbs( array( array( 'خانه', home_url( '/' ) ), array( 'فروشگاه', null ) ) ); ?>
	<div class="head">
		<h1 class="h1">همه‌ی فرمول‌ها، <span class="it">فیلترشده</span> برای شما.</h1>
		<div class="side"><p class="lead">فرمول‌هایی با ده ماده یا کمتر. هر محصولی که ماده‌ای از فهرست پرهیز شما دارد، پیش از باز کردن مشخص است.</p></div>
	</div>
</div></section>
<section class="shop-body"><div class="wrap">
	<div class="shop-tools">
		<div class="cat-chips" id="cats" role="group" aria-label="دسته">
			<a class="<?php echo '' === $cur ? 'on' : ''; ?>" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>" aria-pressed="<?php echo '' === $cur ? 'true' : 'false'; ?>">همه <small><?php echo esc_html( gg_fa_digits( count( $all ) ) ); ?></small></a>
			<?php foreach ( $cats as $c ) : ?>
				<a href="<?php echo esc_url( get_term_link( $c ) ); ?>" aria-pressed="<?php echo $cur === $c->slug ? 'true' : 'false'; ?>"><?php echo esc_html( $c->name ); ?> <small><?php echo esc_html( gg_fa_digits( $c->count ) ); ?></small></a>
			<?php endforeach; ?>
		</div>
		<div class="sortbox"><label class="input"><span>مرتب‌سازی</span>
			<select id="sort">
				<option value="fit">مناسب‌ها اول</option>
				<option value="low">قیمت، کم به زیاد</option>
				<option value="high">قیمت، زیاد به کم</option>
				<option value="short">کوتاه‌ترین فرمول</option>
			</select></label></div>
	</div>
	<div class="shop-layout">
		<aside class="filters" id="filters" aria-label="فیلترها">
			<div class="fblock"><h4>فهرست پرهیز شما</h4><div id="avoid-manage" data-avoid-chips></div></div>
			<div class="fblock"><label class="switch">پنهان کردن موارد ناسازگار <input type="checkbox" id="hide"></label></div>
			<div class="fblock"><h4>دغدغه‌ی پوستی</h4>
				<div class="pill-toggle">
					<?php foreach ( gg_concern_labels() as $k => $label ) : ?>
						<button type="button" data-concern="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
				</div></div>
			<div class="fblock"><h4>در هر بطری</h4><ul class="mini-list"><li>ده ماده یا کمتر</li><li>درصد هر ماده روی برچسب</li><li>ارسال رایگان از €60</li><li>بازگشت ۳۰ روزه، حتی باز شده</li></ul></div>
		</aside>
		<div>
			<p class="count-line mono" id="count"><?php echo esc_html( gg_fa_digits( count( $all ) ) ); ?> فرمول · <?php echo esc_html( gg_fa_digits( $fit_n ) ); ?> مناسب فهرست شما</p>
			<div class="grid3" id="grid">
				<?php foreach ( $all as $p ) { gg_product_card( $p ); } ?>
			</div>
		</div>
	</div>
	<div class="shop-banner set-panel blush-diag">
		<div><p class="label mono">هنوز مطمئن نیستید <i></i></p><h2 class="h2">با سه <span class="it">نمونه</span> شروع کنید، نه با سایز کامل.</h2></div>
		<div class="banner-side"><p class="lead">سه بطری ۵ میلی‌لیتری مطابق فهرست پرهیز شما. دو هفته برای شناخت کافی است.</p>
			<a class="btn green" href="<?php echo esc_url( gg_product_url( 'discovery-set' ) ); ?>">ست آشنایی · €19<span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a></div>
	</div>
</div></section>
