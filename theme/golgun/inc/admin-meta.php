<?php
/**
 * Product editor: ingredients table, flagged compounds, concerns and badge.
 * Ingredients are entered one per line as: Persian name | INCI name | role | percent
 */
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'gg-formula', 'فرمول و مواد تشکیل‌دهنده', 'gg_formula_box', 'product', 'normal', 'high' );
} );

function gg_formula_box( $post ) {
	wp_nonce_field( 'gg_formula', 'gg_formula_nonce' );
	$rows = gg_ingredients( $post->ID );
	$text = implode( "\n", array_map( function ( $r ) {
		return implode( ' | ', array( $r['name'], $r['inci'], $r['role'], $r['pct'] ) );
	}, $rows ) );
	$contains = implode( ', ', gg_contains( $post->ID ) );
	$concerns = gg_concerns( $post->ID );
	$badge    = get_post_meta( $post->ID, '_gg_badge', true );
	?>
	<p><label><strong>مواد (هر خط یک ماده):</strong><br>
	<textarea name="gg_ingredients" rows="10" style="width:100%;direction:ltr" placeholder="نام فارسی | INCI | نقش | درصد"><?php echo esc_textarea( $text ); ?></textarea></label></p>
	<p><small>مثال: <code>آب آلوئه‌ورا | Aloe Barbadensis Leaf Juice | آبرسانی سبک | 38</code></small></p>
	<p><label><strong>ترکیبات پرهیزی همراه (با کاما):</strong><br>
	<input type="text" name="gg_contains" value="<?php echo esc_attr( $contains ); ?>" style="width:100%;direction:ltr" placeholder="lavender, linalool, essential oils"></label></p>
	<p><strong>دغدغه‌های پوستی:</strong><br>
	<?php foreach ( gg_concern_labels() as $key => $label ) : ?>
		<label style="margin-inline-end:14px"><input type="checkbox" name="gg_concerns[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $concerns, true ) ); ?>> <?php echo esc_html( $label ); ?></label>
	<?php endforeach; ?></p>
	<p><label><strong>برچسب:</strong>
	<select name="gg_badge">
		<option value="">بدون برچسب</option>
		<option value="bestseller" <?php selected( $badge, 'bestseller' ); ?>>پرفروش</option>
		<option value="new" <?php selected( $badge, 'new' ); ?>>جدید</option>
		<option value="start" <?php selected( $badge, 'start' ); ?>>برای شروع</option>
	</select></label></p>
	<?php
}

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! is_string( $_POST['gg_formula_nonce'] ?? null ) || ! wp_verify_nonce( $_POST['gg_formula_nonce'], 'gg_formula' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$rows = array();
	foreach ( array( 'gg_ingredients', 'gg_contains', 'gg_badge', 'gg_size' ) as $field ) {
		if ( isset( $_POST[ $field ] ) && ! is_string( $_POST[ $field ] ) ) {
			return;
		}
	}
	foreach ( preg_split( '/\R/', wp_unslash( $_POST['gg_ingredients'] ?? '' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) < 4 || '' === $parts[0] ) {
			continue;
		}
		$rows[] = array(
			'name' => sanitize_text_field( $parts[0] ),
			'inci' => sanitize_text_field( $parts[1] ),
			'role' => sanitize_text_field( $parts[2] ),
			'pct'  => (float) str_replace( '%', '', $parts[3] ),
		);
	}
	update_post_meta( $post_id, '_gg_ingredients', $rows );

	$contains = array_filter( array_map( 'trim', explode( ',', wp_unslash( $_POST['gg_contains'] ?? '' ) ) ) );
	update_post_meta( $post_id, '_gg_contains', array_map( 'sanitize_text_field', $contains ) );

	$concerns = array_intersect( array_map( 'sanitize_key', (array) ( $_POST['gg_concerns'] ?? array() ) ), array_keys( gg_concern_labels() ) );
	update_post_meta( $post_id, '_gg_concerns', array_values( $concerns ) );

	$badge = sanitize_key( $_POST['gg_badge'] ?? '' );
	update_post_meta( $post_id, '_gg_badge', in_array( $badge, array( 'bestseller', 'new', 'start' ), true ) ? $badge : '' );
} );
