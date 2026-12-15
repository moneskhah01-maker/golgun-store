<?php
/**
 * Product details under the gallery: the product's own text, its specification table,
 * the shade guide and its questions. Every block appears only when the product has it.
 */
defined( 'ABSPATH' ) || exit;
$product = wc_get_product( get_the_ID() );
if ( ! $product ) {
	return;
}
$id     = $product->get_id();
$body   = trim( (string) get_post_field( 'post_content', $id ) );
$short  = trim( wp_strip_all_tags( $product->get_short_description() ) );
$body   = $body && wp_strip_all_tags( $body ) !== $short ? $body : '';
$specs  = gg_product_specs( $product );
$opts   = gg_product_options( $product );
$guide  = $opts ? array_values( array_filter( $opts['items'], function ( $i ) { return '' !== $i['name'] || '' !== $i['note']; } ) ) : array();
$tip    = trim( (string) get_post_meta( $id, '_gg_shade_tip', true ) );
$faq    = array_values( array_filter( gg_meta_rows( $id, '_gg_faq' ), function ( $r ) { return isset( $r[0], $r[1] ); } ) );
if ( ! $body && ! $specs && ! $guide && ! $faq ) {
	return;
}
?>
<section class="sec pd-sec" aria-labelledby="pd-h"><div class="wrap">
	<div class="head"><div><p class="label mono">جزئیات محصول <i></i></p><h2 class="h2" id="pd-h">معرفی و <span class="it">مشخصات</span></h2></div>
		<?php if ( $faq || $guide ) : ?><div class="side"><nav class="pd-jump mono" aria-label="بخش‌های این صفحه">
			<?php if ( $guide ) : ?><a href="#pd-shades">راهنمای رنگ‌ها</a><?php endif; ?>
			<?php if ( $faq ) : ?><a href="#pd-faq">پرسش‌های پرتکرار</a><?php endif; ?>
		</nav></div><?php endif; ?></div>

	<?php if ( $body || $specs ) : ?>
	<div class="pd-grid<?php echo $body && $specs ? '' : ' one'; ?>">
		<?php if ( $body ) : ?><div class="pd-copy prose"><?php echo apply_filters( 'the_content', $body ); // phpcs:ignore -- the product's own text ?></div><?php endif; ?>
		<?php if ( $specs ) : ?><aside class="pd-specs" aria-label="مشخصات محصول">
			<div class="ing-top"><b>مشخصات</b><span class="mono"><?php echo esc_html( gg_fa_digits( count( $specs ) ) ); ?> مورد</span></div>
			<dl>
				<?php foreach ( $specs as $r ) : ?><div><dt><?php echo esc_html( $r[0] ); ?></dt><dd><?php echo esc_html( gg_fa_digits( $r[1] ) ); ?></dd></div><?php endforeach; ?>
			</dl>
		</aside><?php endif; ?>
	</div>
	<?php endif; ?>

	<?php if ( $guide ) : ?>
	<div class="pd-block" id="pd-shades">
		<div class="ing-top"><b>راهنمای <span class="it">رنگ‌ها</span></b><span class="mono"><?php echo esc_html( gg_fa_digits( count( $guide ) ) ); ?> رنگ</span></div>
		<ul class="pd-shade-grid">
			<?php foreach ( $guide as $i ) : ?>
			<li class="<?php echo $i['buy'] ? '' : 'out'; ?>">
				<span class="dot"<?php echo $i['hex'] ? ' style="--c:' . esc_attr( $i['hex'] ) . '"' : ''; ?>></span>
				<div><b><?php echo esc_html( gg_fa_digits( $i['label'] ) ); ?><?php if ( $i['name'] ) : ?> <small><?php echo esc_html( $i['name'] ); ?></small><?php endif; ?></b>
					<?php if ( $i['note'] ) : ?><p><?php echo esc_html( $i['note'] ); ?></p><?php endif; ?>
					<?php if ( ! $i['buy'] ) : ?><p class="mono">ناموجود</p><?php endif; ?></div>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $tip ) : ?><p class="pd-tip"><?php echo gg_icon( 'info' ); // phpcs:ignore ?><span><?php echo esc_html( $tip ); ?></span></p><?php endif; ?>
	</div>
	<?php endif; ?>

	<?php if ( $faq ) : ?>
	<div class="pd-block pd-faq" id="pd-faq">
		<div class="ing-top"><b>پرسش‌های <span class="it">پرتکرار</span></b><span class="mono"><?php echo esc_html( gg_fa_digits( count( $faq ) ) ); ?> پرسش</span></div>
		<?php foreach ( $faq as $k => $r ) : ?>
		<details class="qa"<?php echo 0 === $k ? ' open' : ''; ?>><summary><?php echo esc_html( $r[0] ); ?></summary><div class="ans"><p><?php echo esc_html( $r[1] ); ?></p></div></details>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div></section>
