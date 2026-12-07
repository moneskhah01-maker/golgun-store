<?php
/**
 * Site header — the design's .hdr. Links come from Appearance → Menus, categories from WooCommerce (inc/catalog.php).
 */
defined( 'ABSPATH' ) || exit;
$gg_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$gg_mega  = false;
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">رفتن به محتوا</a>
<header class="hdr" id="site-header">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="گلگون — صفحه‌ی اصلی">گلگون</a>
		<nav class="nav" aria-label="منوی اصلی">
			<?php
			foreach ( gg_menu( 'primary' ) as $gg_m ) :
				$gg_attr = ( $gg_m['current'] ? ' aria-current="page"' : '' ) . ( $gg_m['target'] ? ' target="_blank" rel="noopener"' : '' );
				if ( $gg_m['mega'] && ! $gg_mega && gg_cat_children( 0, true ) ) :
					$gg_mega = true;
					?>
					<span class="nav-i<?php echo $gg_m['current'] ? ' cur' : ''; ?>" data-mega-trigger><a href="<?php echo esc_url( $gg_m['url'] ); ?>"<?php echo $gg_attr; // phpcs:ignore ?>><?php echo esc_html( $gg_m['title'] ); ?></a><button type="button" class="nav-x" aria-expanded="false" aria-controls="mega" aria-label="باز کردن فهرست <?php echo esc_attr( $gg_m['title'] ); ?>"><?php echo gg_icon( 'down' ); // phpcs:ignore ?></button></span>
				<?php elseif ( $gg_m['children'] ) : ?>
					<span class="nav-i nav-drop"><a href="<?php echo esc_url( $gg_m['url'] ); ?>"<?php echo $gg_attr; // phpcs:ignore ?>><?php echo esc_html( $gg_m['title'] ); ?><?php echo gg_icon( 'down' ); // phpcs:ignore ?></a><span class="drop"><?php foreach ( $gg_m['children'] as $gg_s ) : ?><a href="<?php echo esc_url( $gg_s['url'] ); ?>"><?php echo esc_html( $gg_s['title'] ); ?></a><?php endforeach; ?></span></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $gg_m['url'] ); ?>"<?php echo $gg_attr; // phpcs:ignore ?>><?php echo esc_html( $gg_m['title'] ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
		<div class="util">
			<a class="avoid" href="<?php echo esc_url( gg_url( 'shop' ) . '#filters' ); ?>"><span>فهرست پرهیز</span><b data-avoid-count><?php echo esc_html( gg_fa_digits( count( gg_avoid_list() ) ) ); ?></b></a>
			<a class="icon-btn" href="<?php echo esc_url( gg_url( 'account' ) ); ?>" aria-label="حساب کاربری"><?php echo gg_icon( 'user' ); ?></a>
			<a class="bag" href="<?php echo esc_url( gg_url( 'cart' ) ); ?>" data-bag>سبد <span data-bag-count><?php echo esc_html( gg_fa_digits( $gg_count ) ); ?></span></a>
			<button class="icon-btn menu-btn" type="button" aria-label="منو" aria-expanded="false" aria-controls="drawer"><?php echo gg_icon( 'menu' ); ?></button>
		</div>
	</div>
	<?php if ( $gg_mega ) { get_template_part( 'parts/mega' ); } ?>
</header>
<?php get_template_part( 'parts/drawer' ); ?>
<main id="main">
