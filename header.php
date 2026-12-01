<?php
/**
 * Header template (Dynamic Brand, Hotline, PDF URL via Customizer)
 *
 * @package reeme
 */

$brand_name  = reeme_opt( 'reeme_brand_name', 'CÔNG TY CỔ PHẦN DỊCH VỤ VÀ KỸ THUẬT CƠ ĐIỆN LẠNH R.E.E' );
$brand_short = reeme_opt( 'reeme_brand_short', 'R.E.E M&E' );
$hotline     = reeme_opt( 'reeme_hotline', '1900 3339' );
$email       = reeme_opt( 'reeme_email', 'ree@reeme.com.vn' );
$pdf_url     = reeme_opt( 'reeme_profile_pdf_url', '#' );
$tel_href    = 'tel:' . preg_replace( '/\s+/', '', $hotline );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header" class="site-header">
	<div class="header-edge-bar"></div>

	<div class="header-topbar" data-header-topbar>
		<div class="ree-wrap header-topbar__inner">
			<div class="header-topbar__left">
				<span class="ruler" style="font-size:10px;">Hồ sơ năng lực</span>
				<a href="<?php echo esc_url( home_url( '/ho-so-nang-luc/' ) ); ?>" class="pill-sm-outline">Xem nhanh</a>
				<a href="<?php echo esc_url( $pdf_url ); ?>" download class="pill-sm-red">Tải PDF</a>
			</div>
			<div class="header-topbar__right">
				<a href="<?php echo esc_url( $tel_href ); ?>">HOTLINE <strong><?php echo esc_html( $hotline ); ?></strong></a>
				<button type="button" class="btn-topbar-contact" data-open-contact>Liên hệ</button>
				<div class="lang-switch">
					<?php
					if ( function_exists( 'pll_the_languages' ) ) {
						pll_the_languages( array( 'show_flags' => 0, 'show_names' => 1 ) );
					} else {
						echo '<a href="' . esc_url( home_url( '/' ) ) . '"><strong>VN</strong></a> / <a href="#">EN</a>';
					}
					?>
				</div>
			</div>
		</div>
	</div>

	<div class="header-main" data-main-bar>
		<div class="header-gradient-veil" data-main-gradient></div>
		<div class="ree-wrap header-main__inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="site-brand__logo"><?php echo esc_html( mb_substr( $brand_short, 0, 4 ) ); ?></span>
				<?php endif; ?>
				<span class="site-brand__name"><?php echo esc_html( $brand_name ); ?></span>
			</a>

			<button type="button" id="menu-toggle" class="menu-pill" aria-expanded="false" aria-controls="site-drawer">
				<span>MENU</span>
				<span class="menu-pill__bars" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<div id="drawer-backdrop" class="drawer-backdrop" hidden></div>
<aside id="site-drawer" class="site-drawer" aria-hidden="true">
	<div class="site-drawer__head">
		<span class="ruler" style="color:var(--brand-red);">ĐIỀU HƯỚNG</span>
		<button type="button" id="menu-close" class="site-drawer__close" aria-label="Đóng menu">&times;</button>
	</div>

	<nav class="site-drawer__nav" aria-label="Menu chính">
		<a href="<?php echo esc_url( home_url( '/ve-chung-toi/' ) ); ?>"><span>01</span> Về chúng tôi</a>
		<a href="<?php echo esc_url( home_url( '/dich-vu/' ) ); ?>"><span>02</span> Dịch vụ</a>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'du-an' ) ); ?>"><span>03</span> Công trình</a>
		<a href="<?php echo esc_url( home_url( '/phat-trien-ben-vung/' ) ); ?>"><span>04</span> Phát triển bền vững</a>
		<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>"><span>05</span> Tin tức</a>
		<a href="<?php echo esc_url( home_url( '/tuyen-dung/' ) ); ?>"><span>06</span> Tuyển dụng</a>
	</nav>

	<div>
		<span class="ruler" style="color:rgba(255,255,255,0.6);">LIÊN HỆ NHANH</span>
		<p style="margin:0.5rem 0;"><strong><?php echo esc_html( $hotline ); ?></strong> · <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
		<button type="button" class="btn-red sheen" style="width:100%;margin-top:0.75rem;" data-open-contact>Liên hệ với chúng tôi</button>
	</div>
</aside>

<main id="primary" class="site-main">
