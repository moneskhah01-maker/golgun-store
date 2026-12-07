<?php
/** Product — design's product.html: gallery, size, qty, fit box, ingredient table. */
defined( 'ABSPATH' ) || exit;
while ( have_posts() ) : the_post();
	$product = wc_get_product( get_the_ID() );
	$id      = get_the_ID();
	$avoid   = gg_avoid_list();
	$ok      = gg_fits( $id, $avoid );
	$clash   = gg_clashes( $id, $avoid );
	$ings    = gg_ingredients( $id );
	$thumb   = get_the_post_thumbnail_url( $id, 'gg-wide' ) ?: gg_img( 'p-cream.jpg' );
	$gallery = $product->get_gallery_image_ids();
	$img2    = isset( $gallery[0] ) ? wp_get_attachment_image_url( $gallery[0], 'gg-card' ) : gg_img( 'face-paste.jpg' );
	$img3    = isset( $gallery[1] ) ? wp_get_attachment_image_url( $gallery[1], 'gg-card' ) : gg_img( 'stack.jpg' );
	$words   = preg_split( '/\s+/u', get_the_title() );
	$head    = count( $words ) > 2 ? $words[0] . ' <span class="it">' . $words[1] . '</span> ' . implode( ' ', array_slice( $words, 2 ) ) : $words[0] . ' <span class="it">' . ( $words[1] ?? '' ) . '</span>';
	$share   = 0;
	foreach ( $ings as $r ) {
		foreach ( $clash as $c ) {
			if ( false !== mb_strpos( mb_strtolower( $r['name'] . ' ' . $r['inci'] ), $c ) ) { $share += (float) $r['pct']; break; }
		}
	}
	$cat   = gg_product_cat( $id );
	$trail = $cat ? array_slice( gg_cat_trail( $cat, true ), 1 ) : array( array( 'فروشگاه', gg_url( 'shop' ) ) );
	?>
	<section class="pdp-sec"><div class="wrap">
		<?php gg_crumbs( array_merge( $trail, array( array( get_the_title(), null ) ) ) ); ?>
		<div class="pdp">
			<div class="gallery">
				<div class="main"><img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>"></div>
				<?php if ( $ings || isset( $gallery[0] ) ) : ?><div class="th"><img src="<?php echo esc_url( $img2 ); ?>" alt=""></div><?php endif; ?>
				<?php if ( $ings || isset( $gallery[1] ) ) : ?><div class="th"><img src="<?php echo esc_url( $img3 ); ?>" alt=""></div><?php endif; ?>
			</div>
			<div class="pdp-info">
				<p class="mono" style="margin:0;color:var(--ink-3)"><?php echo esc_html( implode( ' · ', array_filter( array( $cat ? $cat->name : '', (string) get_post_meta( $id, '_gg_size', true ) ) ) ) ); ?></p>
				<div class="pdp-top"><h1 class="h1"><?php echo wp_kses( $head, array( 'span' => array( 'class' => array() ) ) ); ?></h1>
					<span class="price"><?php echo esc_html( gg_money( $product->get_price() ) ); ?></span></div>
				<p class="lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
				<?php if ( $ings ) : ?><div class="<?php echo $ok ? 'fitbox ok' : 'fitbox no'; ?>">
					<?php if ( $ok ) : ?>
						<b><?php echo gg_icon( 'check' ); ?> مناسب فهرست شما</b><p>هیچ‌کدام از <?php echo esc_html( gg_fa_digits( count( $ings ) ) ); ?> ماده‌اش در فهرست پرهیز شما نیست.</p>
					<?php else : ?>
						<b>حاوی <?php echo esc_html( implode( ' و ', $clash ) ); ?></b><p>شما از <?php echo esc_html( implode('، ', $avoid ) ); ?> پرهیز می‌کنید. مواد مشخص‌شده روی هم <?php echo esc_html( gg_fa_digits( round( $share, 1 ) ) ); ?>٪ فرمول‌اند.</p>
						<a href="<?php echo esc_url( gg_url( 'shop' ) ); ?>" class="link"><span>فرمول‌های مناسب را ببینید</span></a>
					<?php endif; ?>
				</div><?php endif; ?>
				<?php if ( $product->is_type( 'simple' ) ) : ?>
				<form class="cart" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
					<?php if ( $ings ) : ?><div class="sizes" role="radiogroup" aria-label="اندازه">
						<label><input type="radio" name="gg_size" value="full" checked>سایز کامل<small>بطری شیشه‌ای، شارژ از بهار</small></label>
						<label><input type="radio" name="gg_size" value="mini" disabled>نمونه ۵ میلی‌لیتری · &#8294;€9&#8297;<small>حدود دو هفته استفاده</small></label>
					</div><?php endif; ?>
					<div class="buyrow">
						<div class="qty"><button type="button" data-d="-" aria-label="کمتر">−</button><input name="quantity" data-qty value="1" inputmode="numeric" aria-label="تعداد"><button type="button" data-d="+" aria-label="بیشتر">+</button></div>
						<button class="btn green" type="submit" name="add-to-cart" value="<?php echo esc_attr( $id ); ?>" data-add-main>افزودن به سبد<span class="ic"><?php echo gg_icon( 'plus' ); ?></span></button>
					</div>
				</form>
				<?php endif; ?>
				<p class="trustline mono"><span><?php echo gg_icon( 'truck' ); // phpcs:ignore ?>ارسال رایگان برای خرید از &#8294;€60&#8297;</span><span><?php echo gg_icon( 'back' ); // phpcs:ignore ?>۳۰ روز مهلت بازگشت، حتی باز شده</span></p>
				<?php if ( $ings ) : ?><div class="glance">
					<div><span>نحوه‌ی مصرف</span>صبح و شب، روی پوست تمیز؛ دو یا سه قطره یا مقدار یک نخود.</div>
					<div><span>ساخت</span>در گلخانه‌ی آزمایشگاهی ما، کمتر از دو روز پس از برداشت پرشده.</div>
					<div><span>ماندگاری</span>۱۲ ماه پس از باز کردن. بدون نگهدارنده‌ی شیمیایی.</div>
					<div><span>بسته‌بندی</span>شیشه و آلومینیوم، هر دو قابل بازیافت.</div>
				</div><?php endif; ?>
			</div>
		</div>
	</div></section>
	<?php if ( $ings ) : ?><section class="sec"><div class="wrap">
		<div class="ing-table">
			<div class="ing-top"><b>همه‌ی مواد، به ترتیب</b><span class="mono"><?php echo esc_html( gg_fa_digits( count( $ings ) ) ); ?> ماده · سهم از بطری</span></div>
			<?php foreach ( $ings as $r ) :
				$bad = false;
				foreach ( $clash as $c ) { if ( false !== mb_strpos( mb_strtolower( $r['name'] . ' ' . $r['inci'] ), $c ) ) { $bad = true; } }
				$pct = (float) $r['pct']; ?>
				<div class="ing-row<?php echo $bad ? ' bad' : ''; ?>"><div class="nm"><i></i><span><?php echo esc_html( $r['name'] ); ?><small><?php echo esc_html( $r['inci'] ); ?></small></span></div>
					<div class="role"><?php echo esc_html( $r['role'] ); ?></div>
					<div class="pct"><b><?php echo esc_html( gg_fa_digits( $pct ) ); ?>٪</b><i style="--p:<?php echo esc_attr( max( $pct, 1 ) ); ?>%"></i></div></div>
			<?php endforeach; ?>
		</div>
	</div></section><?php endif; ?>
	<section class="sec white coll"><div class="wrap">
		<div class="head"><div><p class="label mono">مناسب فهرست شما <i></i></p><h2 class="h2">در کنارش <span class="it">بگذارید</span></h2></div>
			<div class="side"><p class="lead">محصولات دیگری که هیچ‌کدام از فهرست پرهیز شما را ندارند، از سبک‌ترین تا غنی‌ترین.</p><a class="link" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>"><span>همه‌ی فرمول‌ها</span><span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a></div></div>
		<div class="grid4">
			<?php
			$rel = wc_get_products( array( 'status' => 'publish', 'limit' => 12, 'exclude' => array( $id ) ) );
			$rel = array_slice( array_values( array_filter( $rel, function ( $p ) use ( $avoid ) { return gg_fits( $p->get_id(), $avoid ); } ) ), 0, 4 );
			foreach ( $rel as $p ) { gg_product_card( $p ); } ?>
		</div>
	</div></section>
<?php endwhile;
