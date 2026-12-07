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
			<?php
			$gg_imgs = array( array( $thumb, get_the_title() ) );
			if ( $ings || isset( $gallery[0] ) ) { $gg_imgs[] = array( $img2, '' ); }
			if ( $ings || isset( $gallery[1] ) ) { $gg_imgs[] = array( $img3, '' ); }
			foreach ( array_slice( $gallery, 2, 5 ) as $gg_gid ) { $gg_imgs[] = array( wp_get_attachment_image_url( $gg_gid, 'gg-card' ), '' ); }
			$gg_off = gg_discount( $product );
			?>
			<div class="gallery" data-gallery>
				<div class="g-main">
					<button type="button" class="g-view" data-main aria-label="بزرگ‌نمایی تصویر محصول"><img src="<?php echo esc_url( $gg_imgs[0][0] ); ?>" data-full="<?php echo esc_url( gg_full_image( $gg_imgs[0][0] ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>"></button>
					<?php if ( $gg_off ) : ?><span class="g-badge"><?php echo esc_html( gg_fa_digits( $gg_off ) ); ?>٪</span><?php endif; ?>
					<div class="g-acts">
						<button type="button" data-fav="<?php echo esc_attr( $id ); ?>" aria-pressed="false" aria-label="افزودن به علاقه‌مندی‌ها"><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 13.600S2.200 10.300 2.200 6.300A3 3 0 0 1 8 5a3 3 0 0 1 5.800 1.300C13.800 10.300 8 13.600 8 13.600z"/></svg></button>
						<button type="button" data-share="<?php echo esc_url( get_permalink() ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" aria-label="اشتراک‌گذاری محصول"><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><circle cx="4" cy="8" r="1.800"/><circle cx="12" cy="4" r="1.800"/><circle cx="12" cy="12" r="1.800"/><path d="m5.600 7.100 4.800-2.300M5.600 8.900l4.800 2.300"/></svg></button>
						<button type="button" data-open aria-label="بزرگ‌نمایی و زوم تصویر"><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><circle cx="7" cy="7" r="4.500"/><path d="m10.500 10.500 3 3M7 5v4M5 7h4"/></svg></button>
					</div>
					<div class="g-cap"><span class="g-pill" data-open><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><circle cx="7" cy="7" r="4.500"/><path d="m10.500 10.500 3 3M7 5v4M5 7h4"/></svg>بزرگ‌نمایی و زوم تصویر</span><b>نمای محصول و بسته‌بندی</b><p>ارسال به سراسر ایران، با <?php echo esc_html( gg_fa_digits( 30 ) ); ?> روز مهلت بازگشت کالا</p></div>
				</div>
				<?php if ( count( $gg_imgs ) > 1 ) : ?>
				<div class="g-thumbs" role="list">
					<?php foreach ( $gg_imgs as $gg_k => $gg_im ) : ?>
					<button type="button" class="g-th" role="listitem" data-zoom aria-label="تصویر <?php echo esc_attr( gg_fa_digits( $gg_k + 1 ) ); ?>"<?php echo 0 === $gg_k ? ' aria-current="true"' : ''; ?>><img src="<?php echo esc_url( $gg_im[0] ); ?>" data-full="<?php echo esc_url( gg_full_image( $gg_im[0] ) ); ?>" alt="" loading="lazy"></button>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
			<div class="pdp-info">
				<p class="mono" style="margin:0;color:var(--ink-3)"><?php echo esc_html( implode( ' · ', array_filter( array( $cat ? $cat->name : '', (string) get_post_meta( $id, '_gg_size', true ) ) ) ) ); ?></p>
				<div class="pdp-top"><h1 class="h1"><?php echo wp_kses( $head, array( 'span' => array( 'class' => array() ) ) ); ?></h1>
					<span class="price"><?php echo gg_price( $product ); // phpcs:ignore ?></span></div>
				<p class="lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
				<?php if ( $ings && $avoid ) : ?><div class="<?php echo $ok ? 'fitbox ok' : 'fitbox no'; ?>">
					<?php if ( $ok ) : ?>
						<b><?php echo gg_icon( 'check' ); ?> مناسب پوست شما</b><p>هیچ‌کدام از حساسیت‌های ثبت‌شده‌ی شما در ترکیبات این محصول نیست.</p>
					<?php else : ?>
						<b>حاوی <?php echo esc_html( implode( ' و ', $clash ) ); ?></b><p>شما این ترکیب را جزو حساسیت‌هایتان ثبت کرده‌اید؛ پیش از خرید به آن توجه کنید.</p>
						<a href="<?php echo esc_url( gg_url( 'shop' ) ); ?>" class="link"><span>مشاهده محصولات مناسب</span></a>
					<?php endif; ?>
				</div><?php endif; ?>
				<?php if ( $product->is_type( 'simple' ) ) : ?>
				<form class="cart" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
					<div class="buyrow">
						<div class="qty"><button type="button" data-d="-" aria-label="کمتر">−</button><input name="quantity" data-qty value="1" inputmode="numeric" aria-label="تعداد"><button type="button" data-d="+" aria-label="بیشتر">+</button></div>
						<button class="btn green" type="submit" name="add-to-cart" value="<?php echo esc_attr( $id ); ?>" data-add-main>افزودن به سبد خرید<span class="ic"><?php echo gg_icon( 'plus' ); ?></span></button>
					</div>
				</form>
				<?php endif; ?>
				<p class="trustline mono"><span><?php echo gg_icon( 'truck' ); // phpcs:ignore ?>ارسال رایگان برای خرید از <?php echo gg_amount( 60 ); // phpcs:ignore ?></span><span><?php echo gg_icon( 'back' ); // phpcs:ignore ?>۳۰ روز مهلت بازگشت، حتی باز شده</span></p>
				<?php if ( $ings ) : ?><div class="glance">
					<div><span>روش مصرف</span>صبح و شب، روی پوست تمیز؛ مقدار کمی را آرام روی صورت پخش کنید.</div>
					<div><span>نگهداری</span>در جای خنک و دور از نور مستقیم خورشید.</div>
					<div><span>ماندگاری</span>۱۲ ماه بعد از بازکردن.</div>
					<div><span>بسته‌بندی</span>شیشه و آلومینیوم، هر دو قابل بازیافت.</div>
				</div><?php endif; ?>
			</div>
		</div>
	</div></section>
	<?php if ( $ings ) : ?><section class="sec"><div class="wrap">
		<div class="ing-table">
			<div class="ing-top"><b>ترکیبات محصول</b><span class="mono"><?php echo esc_html( gg_fa_digits( count( $ings ) ) ); ?> ترکیب، به ترتیب مقدار</span></div>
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
		<div class="head"><div><p class="label mono">پیشنهاد گلگون <i></i></p><h2 class="h2">محصولات <span class="it">مرتبط</span></h2></div>
			<div class="side"><p class="lead">محصولات دیگری که ممکن است بپسندید.</p><a class="link" href="<?php echo esc_url( gg_url( 'shop' ) ); ?>"><span>مشاهده همه محصولات</span><span class="ic"><?php echo gg_icon( 'arrow' ); ?></span></a></div></div>
		<div class="grid4">
			<?php
			$rel = wc_get_products( array( 'status' => 'publish', 'limit' => 12, 'exclude' => array( $id ) ) );
			$rel = array_slice( array_values( array_filter( $rel, function ( $p ) use ( $avoid ) { return gg_fits( $p->get_id(), $avoid ); } ) ), 0, 4 );
			foreach ( $rel as $p ) { gg_product_card( $p ); } ?>
		</div>
	</div></section>
<?php endwhile;
