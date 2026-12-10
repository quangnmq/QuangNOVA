<?php
/**
 * Template Name: Sản phẩm mới - Kết An Yên
 * Description: Trang giới thiệu các mẫu vòng tay mới.
 */

defined( 'ABSPATH' ) || exit;

$theme_uri = get_stylesheet_directory_uri();
$home_url  = home_url( '/' );
$products_url = get_permalink();
$cart_url = home_url( '/cart/' );

wp_enqueue_style(
	'ket-an-yen-bootstrap-icons',
	'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
	array(),
	'1.11.3'
);
wp_enqueue_style(
	'ket-an-yen-page',
	$theme_uri . '/ket-an-yen-assets/style.css',
	array( 'ket-an-yen-bootstrap-icons' ),
	'1.0.0'
);
wp_enqueue_script(
	'ket-an-yen-cart',
	$theme_uri . '/ket-an-yen-assets/cart.js',
	array(),
	'1.0.0',
	true
);

$products = array(
	array(
		'slug' => 'thach-anh-trang',
		'name' => 'Vòng tay Thạch Anh Trắng',
		'detail' => 'Thạch anh trắng tự nhiên / Trong sáng',
		'price' => '1.290.000₫',
		'image' => 'https://images.pexels.com/photos/9660452/pexels-photo-9660452.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Thạch Anh Trắng',
	),
	array(
		'slug' => 'thach-anh-hong',
		'name' => 'Vòng tay Thạch Anh Hồng',
		'detail' => 'Thạch anh hồng / Dịu dàng',
		'price' => '1.490.000₫',
		'image' => 'https://images.pexels.com/photos/11352700/pexels-photo-11352700.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Thạch Anh Hồng',
	),
	array(
		'slug' => 'thach-anh-tim',
		'name' => 'Vòng tay Thạch Anh Tím',
		'detail' => 'Amethyst tự nhiên / Sắc tím sâu',
		'price' => '1.690.000₫',
		'image' => 'https://images.pexels.com/photos/11126194/pexels-photo-11126194.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Thạch Anh Tím',
	),
	array(
		'slug' => 'ngoc-bich',
		'name' => 'Vòng tay Ngọc Bích',
		'detail' => 'Ngọc bích thiên nhiên / Xanh thanh nhã',
		'price' => '2.490.000₫',
		'image' => 'https://images.pexels.com/photos/10973403/pexels-photo-10973403.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Ngọc Bích',
	),
	array(
		'slug' => 'ma-nao-do',
		'name' => 'Vòng tay Mã Não Đỏ',
		'detail' => 'Mã não nguyên khối / Đỏ trầm ấm',
		'price' => '1.390.000₫',
		'image' => 'https://images.pexels.com/photos/6850295/pexels-photo-6850295.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Mã Não Đỏ',
	),
	array(
		'slug' => 'mat-ho',
		'name' => 'Vòng tay Mắt Hổ Vàng Nâu',
		'detail' => 'Mắt hổ tự nhiên / Vân ánh kim',
		'price' => '1.590.000₫',
		'image' => 'https://images.pexels.com/photos/11335154/pexels-photo-11335154.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Mắt Hổ Vàng Nâu',
	),
	array(
		'slug' => 'lapis-lazuli',
		'name' => 'Vòng tay Lapis Lazuli',
		'detail' => 'Lapis lazuli / Xanh lam điểm vàng',
		'price' => '2.190.000₫',
		'image' => 'https://images.pexels.com/photos/10835528/pexels-photo-10835528.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Lapis Lazuli',
	),
	array(
		'slug' => 'obsidian-den',
		'name' => 'Vòng tay Obsidian Đen',
		'detail' => 'Obsidian tự nhiên / Đen bóng',
		'price' => '1.290.000₫',
		'image' => 'https://images.pexels.com/photos/6850295/pexels-photo-6850295.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Obsidian Đen',
	),
	array(
		'slug' => 'aquamarine',
		'name' => 'Vòng tay Aquamarine',
		'detail' => 'Aquamarine / Xanh biển trong mát',
		'price' => '2.890.000₫',
		'image' => 'https://images.pexels.com/photos/11126194/pexels-photo-11126194.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Aquamarine',
	),
	array(
		'slug' => 'tourmaline-xanh',
		'name' => 'Vòng tay Tourmaline Xanh',
		'detail' => 'Tourmaline tự nhiên / Xanh lục tuyển chọn',
		'price' => '3.290.000₫',
		'image' => 'https://images.pexels.com/photos/10973403/pexels-photo-10973403.jpeg?auto=compress&cs=tinysrgb&w=900',
		'alt' => 'Vòng tay đá Tourmaline Xanh',
	),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Khám phá 10 mẫu vòng tay đá nguyên khối tuyển chọn từ Kết An Yên.">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ket-an-yen-new-arrivals' ); ?>>
<?php wp_body_open(); ?>
	<div class="announcement">
		<p>Miễn phí giao hàng cho đơn từ 800.000₫</p>
		<a href="#products">Mua ngay <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
	</div>
	<header class="site-header">
		<div class="header-start">
			<details class="site-menu">
				<summary aria-label="Mở menu điều hướng" title="Menu"><i class="bi bi-list" aria-hidden="true"></i></summary>
				<nav class="menu-dropdown" aria-label="Menu điều hướng">
					<a href="<?php echo esc_url( $home_url . '#new' ); ?>">Trang chủ</a>
					<a href="<?php echo esc_url( $products_url ); ?>">Sản phẩm mới</a>
					<a href="<?php echo esc_url( $home_url . '#categories' ); ?>">Danh mục</a>
					<a href="<?php echo esc_url( $home_url . '#collection' ); ?>">Bộ sưu tập</a>
				</nav>
			</details>
		</div>
		<a class="brand" href="<?php echo esc_url( $home_url ); ?>" aria-label="Kết An Yên - Trang chủ">
			<img src="<?php echo esc_url( $theme_uri . '/ket-an-yen-assets/images/logo.png' ); ?>" alt="Kết An Yên">
		</a>
		<nav class="main-nav" aria-label="Điều hướng chính">
			<a href="<?php echo esc_url( $home_url . '#new' ); ?>">Trang chủ</a>
			<a href="<?php echo esc_url( $products_url ); ?>" aria-current="page">Sản phẩm mới</a>
			<a href="<?php echo esc_url( $home_url . '#categories' ); ?>">Danh mục</a>
			<a href="<?php echo esc_url( $home_url . '#collection' ); ?>">Bộ sưu tập</a>
		</nav>
		<div class="header-actions">
			<a href="<?php echo esc_url( $cart_url ); ?>" aria-label="Giỏ hàng" title="Giỏ hàng" class="cart-link">
				<i class="bi bi-bag" aria-hidden="true"></i><span data-cart-count>0</span>
			</a>
		</div>
	</header>
	<main>
		<section class="product-section section-shell new-arrivals-page" id="products" aria-labelledby="product-title">
			<div class="section-heading product-heading">
				<div>
					<p class="eyebrow dark">Đá tự nhiên tuyển chọn</p>
					<h1 id="product-title">Vòng tay đá nguyên khối</h1>
				</div>
				<span class="text-link">10 thiết kế mới</span>
			</div>
			<p class="new-arrivals-intro">Mỗi chiếc vòng được tuyển từ đá tự nhiên nguyên khối, giữ lại sắc vân riêng của đá và hoàn thiện tỉ mỉ để đồng hành cùng bạn mỗi ngày.</p>
			<div class="product-grid">
				<?php foreach ( $products as $product ) : ?>
					<article class="product-card" id="<?php echo esc_attr( $product['slug'] ); ?>">
						<div class="product-image">
							<span class="badge">Mới</span>
							<button class="wishlist" type="button" aria-label="Yêu thích <?php echo esc_attr( $product['name'] ); ?>" title="Yêu thích">
								<i class="bi bi-heart" aria-hidden="true"></i>
							</button>
							<a class="product-link" href="#<?php echo esc_attr( $product['slug'] ); ?>" aria-label="Xem <?php echo esc_attr( $product['name'] ); ?>">
								<img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['alt'] ); ?>" loading="lazy">
							</a>
						</div>
						<div class="product-info">
							<div>
								<h3><a href="#<?php echo esc_attr( $product['slug'] ); ?>"><?php echo esc_html( $product['name'] ); ?></a></h3>
								<p><?php echo esc_html( $product['detail'] ); ?></p>
							</div>
							<span class="price"><?php echo esc_html( $product['price'] ); ?></span>
							<button class="add-to-cart" type="button" data-add-to-cart="<?php echo esc_attr( $product['slug'] ); ?>">
								Thêm vào giỏ <i class="bi bi-bag-plus" aria-hidden="true"></i>
							</button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	</main>
	<footer class="site-footer">
		<div class="footer-bottom">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Kết An Yên. Bảo lưu mọi quyền.</p>
			<div><a href="<?php echo esc_url( $home_url ); ?>">Trang chủ</a></div>
		</div>
	</footer>
	<script>
		document.querySelectorAll('.wishlist').forEach((button) => {
			button.addEventListener('click', () => {
				button.classList.toggle('is-favorite');
				button.querySelector('i').classList.toggle('bi-heart-fill');
			});
		});
		document.querySelectorAll('.menu-dropdown a').forEach((link) => {
			link.addEventListener('click', () => link.closest('.site-menu').removeAttribute('open'));
		});
		const header = document.querySelector('.site-header');
		const updateStickyHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
		updateStickyHeader();
		window.addEventListener('scroll', updateStickyHeader, { passive: true });
	</script>
	<?php wp_footer(); ?>
</body>
</html>
