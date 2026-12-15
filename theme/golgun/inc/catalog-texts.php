<?php
/**
 * Words of the category tree (2026-12-07): slug => [ short line for the menus, text for the category's own page, the text it replaces ].
 * Written into the dashboard once; from then on they are edited in Products → Categories.
 */
defined( 'ABSPATH' ) || exit;

function gg_cat_texts() {
	return array(
		'makeup'               => array( 'پوشش پوست، رنگ چشم و لب، و ابزاری که لازم دارید.', 'هر چه برای یک آرایش کامل لازم دارید: پوشش پوست، رنگ چشم و لب، و ابزاری که کار را تمیز درمی‌آورد.', 'رنگ و پوشش برای صورت، چشم و لب، کنار ابزارهایی که دست را دقیق‌تر می‌کنند.' ),
		'face-makeup'          => array( 'پوستی یکدست، از پرایمر تا فیکس', 'از آماده‌کردن پوست تا ثابت نگه‌داشتن آرایش؛ هر محصول یک قدم از کار را انجام می‌دهد.', 'از پرایمر تا فیکس؛ لایه به لایه، برای پوستی یکدست.' ),
		'foundation'           => array( '', 'رنگ پوست را یکدست می‌کند و لکه‌ها را می‌پوشاند. رنگی را انتخاب کنید که روی خط فک دیده نشود.', '' ),
		'primer'               => array( '', 'پیش از کرم پودر زده می‌شود تا سطح پوست صاف‌تر شود و آرایش بیشتر دوام بیاورد.', '' ),
		'blush'                => array( '', 'کمی رنگ روی گونه، صورت را سرحال نشان می‌دهد. نوع پودری برای پوست چرب راحت‌تر است و نوع کرمی برای پوست خشک.', '' ),
		'concealer'            => array( '', 'تیرگی دور چشم و جای جوش را می‌پوشاند. برای زیر چشم، یک درجه روشن‌تر از کرم پودرتان انتخاب کنید.', '' ),
		'contour'              => array( '', 'با سایه‌ای ملایم زیر گونه، خط فک و کنار بینی به صورت فرم می‌دهد. رنگ مات و سرد طبیعی‌تر دیده می‌شود.', '' ),
		'highlighter'          => array( '', 'روی گونه، تیغه‌ی بینی و زیر ابرو کمی نور می‌نشاند. برای روز، مقدار خیلی کم هم کافی است.', '' ),
		'setting-spray-powder' => array( '', 'قدم آخر آرایش: پودر برق پوست را می‌گیرد و اسپری آرایش را سر جایش نگه می‌دارد.', '' ),
		'eye-makeup'           => array( 'از خط ساده‌ی روز تا چشم‌های پررنگ', 'نگاه را با خط، سایه و ریمل شکل بدهید؛ از آرایش ساده‌ی روز تا چشم‌های پررنگ مهمانی.', 'خط، حجم و سایه؛ از ملایمِ روز تا پررنگِ شب.' ),
		'eye-pencil'           => array( '', 'خط نرمی می‌کشد که راحت محو می‌شود؛ برای کنار مژه، داخل چشم یا آرایش دودی.', '' ),
		'eyeliner'             => array( '', 'خطی تیز و پررنگ برای لبه‌ی مژه‌ها. اگر تازه شروع کرده‌اید، نوع ماژیکی از نوع مویی راحت‌تر است.', '' ),
		'mascara'              => array( '', 'مژه‌ها را بلندتر، پرتر یا حالت‌دارتر نشان می‌دهد. موقع انتخاب، به شکل برس نگاه کنید.', '' ),
		'eyeshadow'            => array( '', 'رنگ مات برای گودی پلک و رنگ براق برای وسط آن. با همین دو رنگ هم می‌شود شروع کرد.', '' ),
		'brow-gel-soap'        => array( '', 'ژل ابرو را مرتب نگه می‌دارد. صابون آن را رو به بالا حالت می‌دهد تا پرتر دیده شود.', '' ),
		'lip-makeup'           => array( 'مات، براق یا فقط یک ته‌رنگ', 'مات یا براق، پررنگ یا فقط یک ته‌رنگ؛ رنگ لب را با حال آن روزتان انتخاب کنید.', 'از مات مخملی تا براق شفاف.' ),
		'lipstick'             => array( '', 'رنگ اصلی لب. نوع مات معمولاً ماندگارتر است و نوع کرمی روی لب خشک بهتر می‌نشیند.', '' ),
		'lip-liner'            => array( '', 'دور لب را مشخص می‌کند و جلوی پخش‌شدن رژ را می‌گیرد. هم‌رنگ رژ یا یک درجه تیره‌تر انتخاب کنید.', '' ),
		'lip-gloss'            => array( '', 'لب را براق و پرتر نشان می‌دهد. می‌توانید تنها یا روی رژ استفاده‌اش کنید.', '' ),
		'lip-tint'             => array( '', 'رنگی سبک که روی لب سنگینی نمی‌کند؛ برای روزهایی که آرایش کم می‌خواهید.', '' ),
		'makeup-tools'         => array( 'براش، اسفنج و وسایل دم‌دستی آرایش', 'ابزار خوب، لوازم آرایش را بهتر روی پوست می‌نشاند: براش، اسفنج، تراش، آینه و کیفی برای همه‌شان.', 'چیزهای کوچکی که نتیجه را عوض می‌کنند.' ),
		'brush-sets'           => array( '', 'چند براش برای پودر، کرم پودر، رژگونه و سایه. با شست‌وشوی مرتب، هم تمیزتر می‌مانند هم بیشتر عمر می‌کنند.', '' ),
		'sponges-blenders'     => array( '', 'کرم پودر و کانسیلر را یکدست پخش می‌کند. کمی نمدارش کنید تا محصول کمتری به خودش بگیرد.', '' ),
		'sharpeners'           => array( '', 'نوک مداد چشم و لب را تیز و تمیز نگه می‌دارد. دهانه‌اش را هم‌اندازه‌ی مدادتان بگیرید.', '' ),
		'makeup-bags'          => array( '', 'لوازم آرایش را در خانه، کیف یا سفر مرتب و یک‌جا نگه می‌دارد.', '' ),
		'mirrors'              => array( '', 'رومیزی برای خانه و جیبی برای بیرون؛ تا موقع کشیدن خط چشم، جزئیات را راحت ببینید.', '' ),
		'skincare'             => array( 'روتینی ساده برای پوست صورت و بدن.', 'تمیزکردن، آبرسانی و نرم نگه‌داشتن پوست؛ روتینی ساده برای صورت و بدن.', 'مراقبت روزانه‌ی صورت و بدن، قدم به قدم.' ),
		'face-care'            => array( 'پاک‌کننده، سرم، کرم و روغن صورت؛ هر کدام با فهرست کامل ترکیباتش.', 'پاک‌کننده، سرم، کرم و روغن صورت، با فهرست کامل ترکیبات. هر چه با پوستتان نمی‌سازد در فهرست پرهیز بنویسید تا محصول ناسازگار مشخص شود.', 'پاک‌سازی، آبرسانی و ترمیم؛ هر گام یک فرمول کوتاه.' ),
		'body-care'            => array( 'برای تمیز و نرم نگه‌داشتن پوست بدن، از حمام تا لوسیون بعد از آن.', 'برای تمیز و نرم نگه‌داشتن پوست بدن؛ از شوینده‌ی حمام تا لوسیون بعد از آن.', 'نرمی و آبرسانی برای پوست بدن.' ),
		'hygiene'              => array( 'وسایل بهداشتی که هر روز لازم دارید.', 'از شست‌وشوی دست و بدن تا بهداشت دهان و دندان؛ وسایلی که هر روز لازم دارید.', 'پاکیزگی روزانه، ملایم با پوست و آسان برای استفاده.' ),
		'hair'                 => array( 'برای شستن، تقویت و حالت‌دادن مو.', 'شامپو، ماسک و حالت‌دهنده‌ی مو. از جنس موی خودتان شروع کنید: چرب، خشک، رنگ‌شده یا فر.', 'شامپو، ماسک و مراقبت مو، برای موهایی که حالت می‌گیرند.' ),
		'fragrance-spray'      => array( 'عطر برای ماندگاری، اسپری برای تازگی.', 'عطر برای وقتی که می‌خواهید رایحه‌اش بماند، اسپری بدن برای تازگی در طول روز.', 'رایحه‌ای سبک برای هر روز.' ),
		'appliances'           => array( 'وسایل برقی برای مو و آرایش.', 'سشوار، اتو، فرکننده و دیگر وسایل برقی برای خشک‌کردن و حالت‌دادن مو.', 'سشوار، اتو و ابزار برقی برای حالت‌دادن به مو.' ),
	);
}

/** Line shown in the menus: the category's own short line, else its description. */
function gg_cat_short( $term ) {
	$s = trim( (string) get_term_meta( $term->term_id, '_gg_short', true ) );
	return $s ? $s : wp_strip_all_tags( $term->description );
}

/** Fill in the texts; a description the owner has edited is left alone. */
function gg_cat_texts_apply() {
	foreach ( gg_cat_texts() as $slug => $x ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $t ) {
			continue;
		}
		$now = trim( $t->description );
		if ( '' === $now || $now === $x[2] ) {
			wp_update_term( $t->term_id, 'product_cat', array( 'description' => $x[1] ) );
		}
		if ( $x[0] && ! metadata_exists( 'term', $t->term_id, '_gg_short' ) ) {
			update_term_meta( $t->term_id, '_gg_short', $x[0] );
		}
	}
}

add_action( 'admin_init', function () {
	if ( ! gg_owner_setup() ) {
		return;
	}
	$v = (int) get_option( 'gg_catalog_ver' );
	if ( ! wp_doing_ajax() && 1 <= $v && 4 > $v && current_user_can( 'manage_woocommerce' ) && taxonomy_exists( 'product_cat' ) ) {
		gg_cat_texts_apply();
		if ( 3 === $v ) {
			update_option( 'gg_catalog_ver', 4 );
		}
	}
}, 17 );

/* dashboard: the short line is a field on the category form */
function gg_cat_short_field( $term ) {
	$edit = $term instanceof WP_Term;
	$v    = $edit ? (string) get_term_meta( $term->term_id, '_gg_short', true ) : '';
	$in   = '<input type="hidden" name="gg_short_present" value="1"><input type="text" name="gg_short" id="gg_short" maxlength="90" value="' . esc_attr( $v ) . '"><p class="description">یک جمله‌ی کوتاه که در منوی دسته‌ها زیر نام این دسته می‌آید. اگر خالی باشد، «توضیح» نشان داده می‌شود.</p>';
	echo $edit ? '<tr class="form-field"><th scope="row"><label for="gg_short">توضیح کوتاه منو</label></th><td>' . $in . '</td></tr>' : '<div class="form-field"><label for="gg_short">توضیح کوتاه منو</label>' . $in . '</div>'; // phpcs:ignore
}
add_action( 'product_cat_add_form_fields', 'gg_cat_short_field', 25 );
add_action( 'product_cat_edit_form_fields', 'gg_cat_short_field', 25 );

function gg_cat_short_save( $id ) {
	// Only from the category form itself; WordPress has already checked its nonce there.
	if ( isset( $_POST['gg_short_present'] ) && current_user_can( 'manage_product_terms' ) ) {
		update_term_meta( $id, '_gg_short', sanitize_text_field( wp_unslash( $_POST['gg_short'] ?? '' ) ) );
	}
}
add_action( 'created_product_cat', 'gg_cat_short_save' );
add_action( 'edited_product_cat', 'gg_cat_short_save' );
