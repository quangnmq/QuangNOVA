<?php
/**
 * Front page template for the Kết An Yên storefront.
 */

defined( 'ABSPATH' ) || exit;

$theme_uri = get_stylesheet_directory_uri();
$home_url  = home_url( '/' );
$cart_url  = home_url( '/cart/' );
$new_products_page = get_page_by_path( 'san-pham-moi' );
$products_url = $new_products_page ? get_permalink( $new_products_page ) : home_url( '/san-pham-moi/' );

wp_enqueue_style(
	'ket-an-yen-fonts',
	'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap',
	array(),
	null
);
wp_enqueue_style(
	'ket-an-yen-bootstrap-icons',
	'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
	array(),
	'1.11.3'
);
wp_enqueue_style(
	'ket-an-yen-page',
	$theme_uri . '/ket-an-yen-assets/style.css',
	array( 'ket-an-yen-fonts', 'ket-an-yen-bootstrap-icons' ),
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
		'id' => 'moonlight',
		'name' => 'Vòng tay Nguyệt Quang',
		'detail' => 'Đá tự nhiên / Handmade',
		'price' => '690.000₫',
		'image' => 'https://images.unsplash.com/photo-1744189178734-0f8dee037c59?auto=format&fit=crop&w=900&q=85',
		'alt' => 'Vòng tay Nguyệt Quang kết từ hạt sáng màu',
		'badge' => 'Mới',
		'badge_class' => '',
	),
	array(
		'id' => 'silver-line',
		'name' => 'Vòng tay Silver Line',
		'detail' => 'Bạc 925 / 2 kích thước',
		'price' => '1.190.000₫',
		'image' => 'https://images.unsplash.com/photo-1581522723372-e1a239e7ed2d?auto=format&fit=crop&w=900&q=85',
		'alt' => 'Vòng tay Silver Line bằng bạc trên nền sáng',
		'badge' => '',
		'badge_class' => '',
	),
	array(
		'id' => 'lucky-clover',
		'name' => 'Vòng tay Lucky Clover',
		'detail' => 'Charm men đen / Mạ vàng 18K',
		'price' => '1.490.000₫',
		'image' => 'https://images.unsplash.com/photo-1770907759900-04bffc7aaec9?auto=format&fit=crop&w=900&q=85',
		'alt' => 'Vòng tay Lucky Clover với charm cỏ bốn lá đen',
		'badge' => 'Bán chạy',
		'badge_class' => 'badge-dark',
	),
	array(
		'id' => 'dragon-scale',
		'name' => 'Vòng tay Dragon Scale',
		'detail' => 'Bạc cổ / Unisex',
		'price' => '1.890.000₫',
		'image' => 'https://images.unsplash.com/photo-1681091639096-a7b2eb1d4990?auto=format&fit=crop&w=900&q=85',
		'alt' => 'Vòng tay Dragon Scale chạm khắc tinh xảo',
		'badge' => '',
		'badge_class' => '',
	),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Kết An Yên - Vòng tay thủ công cho những dấu ấn riêng.">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ket-an-yen-home' ); ?>>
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
					<a href="<?php echo esc_url( $products_url ); ?>">Sản phẩm mới</a>
					<a href="<?php echo esc_url( $home_url . '#categories' ); ?>">Danh mục</a>
					<a href="<?php echo esc_url( $home_url . '#products' ); ?>">Sản phẩm nổi bật</a>
					<a href="<?php echo esc_url( $home_url . '#collection' ); ?>">Bộ sưu tập</a>
					<a href="<?php echo esc_url( $home_url . '#newsletter' ); ?>">Đăng ký nhận tin</a>
				</nav>
			</details>
		</div>
		<a class="brand" href="<?php echo esc_url( $home_url ); ?>" aria-label="Kết An Yên - Trang chủ">
			<img src="<?php echo esc_url( $theme_uri . '/ket-an-yen-assets/images/logo.png' ); ?>" alt="Kết An Yên">
		</a>
		<nav class="main-nav" aria-label="Điều hướng chính">
			<a href="<?php echo esc_url( $products_url ); ?>">Sản phẩm mới</a>
			<a href="<?php echo esc_url( $home_url . '#products' ); ?>">Vòng tay vàng</a>
			<a href="<?php echo esc_url( $home_url . '#products' ); ?>">Vòng tay bạc</a>
			<a href="<?php echo esc_url( $home_url . '#collection' ); ?>">Bộ sưu tập</a>
		</nav>
		<div class="header-actions">
			<a href="<?php echo esc_url( $home_url . '#search' ); ?>" aria-label="Tìm kiếm" title="Tìm kiếm"><i class="bi bi-search" aria-hidden="true"></i></a>
			<a href="<?php echo esc_url( $home_url . '#account' ); ?>" aria-label="Tài khoản" title="Tài khoản"><i class="bi bi-person" aria-hidden="true"></i></a>
			<a href="<?php echo esc_url( $cart_url ); ?>" aria-label="Giỏ hàng" title="Giỏ hàng" class="cart-link">
				<i class="bi bi-bag" aria-hidden="true"></i><span data-cart-count>0</span>
			</a>
		</div>
	</header>

	<main>
		<section class="hero" id="new" aria-labelledby="hero-title">
			<img src="<?php echo esc_url( $theme_uri . '/ket-an-yen-assets/images/hero-jewelry.png' ); ?>" alt="Vòng tay vàng trên cổ tay người mẫu">
			<div class="hero-overlay"></div>
			<div class="hero-content">
				<p class="eyebrow">New collection · <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
				<h1 id="hero-title">Kết An Yên<br>Vòng tay phong thủy</h1>
				<p>Vòng tay được hoàn thiện thủ công, để mỗi ngày đều mang một dấu ấn của riêng bạn.</p>
				<a class="button button-light" href="#products">Khám phá bộ sưu tập <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
			</div>
			<a class="scroll-cue" href="#categories" aria-label="Xem danh mục">
				<span>Khám phá</span><i class="bi bi-arrow-down" aria-hidden="true"></i>
			</a>
		</section>

		<section class="category-section section-shell" id="categories" aria-labelledby="category-title">
			<div class="section-heading">
				<div>
					<p class="eyebrow dark">Shop by category</p>
					<h2 id="category-title">Chọn chất liệu của bạn</h2>
				</div>
				<a class="text-link" href="#products">Xem tất cả <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
			</div>
			<div class="category-grid">
				<a class="category-card category-card-large" href="#products">
					<img src="<?php echo esc_url( $theme_uri . '/ket-an-yen-assets/images/quang-product.jpg' ); ?>" alt="Vòng tay vàng thanh lịch trên cổ tay">
					<span class="category-label">Vàng <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
				</a>
				<a class="category-card" href="#products">
					<img src="https://images.unsplash.com/photo-1595017211936-e9c28707b186?auto=format&fit=crop&w=1000&q=85" alt="Vòng tay bạc trên nền tối" loading="lazy">
					<span class="category-label">Bạc 925 <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
				</a>
				<a class="category-card" href="#products">
					<img src="https://images.unsplash.com/photo-1766560360636-69204af3c947?auto=format&fit=crop&w=1000&q=85" alt="Những chiếc vòng tay hạt nhiều màu thủ công" loading="lazy">
					<span class="category-label">Đá &amp; hạt <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
				</a>
			</div>
		</section>

		<section class="product-section section-shell" id="products" aria-labelledby="product-title">
			<div class="section-heading product-heading">
				<div>
					<p class="eyebrow dark">Curated for you</p>
					<h2 id="product-title">Sản phẩm nổi bật</h2>
				</div>
				<div class="product-filters" aria-label="Lọc sản phẩm">
					<a class="active" href="#products">Tất cả</a>
					<a href="#products">Bán chạy</a>
					<a href="#products">Mới nhất</a>
				</div>
			</div>
			<div class="product-grid">
				<?php foreach ( $products as $index => $product ) : ?>
					<article class="product-card" id="product-<?php echo esc_attr( $index + 1 ); ?>">
						<div class="product-image">
							<?php if ( $product['badge'] ) : ?>
								<span class="badge <?php echo esc_attr( $product['badge_class'] ); ?>"><?php echo esc_html( $product['badge'] ); ?></span>
							<?php endif; ?>
							<button class="wishlist" type="button" aria-label="Thêm <?php echo esc_attr( $product['name'] ); ?> vào yêu thích" title="Yêu thích"><i class="bi bi-heart" aria-hidden="true"></i></button>
							<a class="product-link" href="#product-<?php echo esc_attr( $index + 1 ); ?>" aria-label="Xem <?php echo esc_attr( $product['name'] ); ?>">
								<img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['alt'] ); ?>" loading="lazy">
							</a>
						</div>
						<div class="product-info">
							<div>
								<h3><a href="#product-<?php echo esc_attr( $index + 1 ); ?>"><?php echo esc_html( $product['name'] ); ?></a></h3>
								<p><?php echo esc_html( $product['detail'] ); ?></p>
							</div>
							<span class="price"><?php echo esc_html( $product['price'] ); ?></span>
							<button class="add-to-cart" type="button" data-add-to-cart="<?php echo esc_attr( $product['id'] ); ?>">Thêm vào giỏ <i class="bi bi-bag-plus" aria-hidden="true"></i></button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="editorial" id="collection" aria-labelledby="editorial-title">
			<div class="editorial-image">
				<img src="https://images.unsplash.com/photo-1659468550884-a46da27eff8a?auto=format&fit=crop&w=1400&q=85" alt="Vòng tay tinh giản trên cổ tay người mẫu trong bộ sưu tập Dấu Ấn" loading="lazy">
			</div>
			<div class="editorial-content">
				<p class="eyebrow dark">The journal · Vol. 04</p>
				<h2 id="editorial-title">Mỗi vòng tay,<br>một dấu ấn.</h2>
				<p>Từ đường nét tối giản đến từng viên đá được chọn bằng tay, mỗi thiết kế Kết An Yên được tạo ra để lưu giữ một câu chuyện riêng.</p>
				<a class="button button-dark" href="#journal">Xem câu chuyện <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
			</div>
		</section>

		<section class="benefits section-shell" aria-label="Quyền lợi mua sắm">
			<div class="benefit-item"><i class="bi bi-box-seam" aria-hidden="true"></i><div><h3>Giao hàng miễn phí</h3><p>Cho đơn hàng từ 800.000₫</p></div></div>
			<div class="benefit-item"><i class="bi bi-arrow-repeat" aria-hidden="true"></i><div><h3>Đổi size 14 ngày</h3><p>Miễn phí điều chỉnh một lần</p></div></div>
			<div class="benefit-item"><i class="bi bi-shield-check" aria-hidden="true"></i><div><h3>Bảo hành 12 tháng</h3><p>Làm sạch và đánh bóng miễn phí</p></div></div>
		</section>

		<section class="newsletter" id="newsletter" aria-labelledby="newsletter-title">
			<p class="eyebrow">NOVA Notes</p>
			<h2 id="newsletter-title">Một chút lấp lánh, gửi riêng cho bạn.</h2>
			<p>Đăng ký để nhận tin về thiết kế mới và ưu đãi sớm nhất.</p>
			<form class="newsletter-form" action="<?php echo esc_url( $home_url ); ?>" method="post">
				<label class="sr-only" for="email">Email của bạn</label>
				<input id="email" name="email" type="email" placeholder="Email của bạn" required>
				<button type="submit" aria-label="Đăng ký nhận tin" title="Đăng ký"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
			</form>
		</section>
	</main>

	<footer class="site-footer">
		<div class="footer-main">
			<div class="footer-brand">
				<a class="brand brand-footer" href="<?php echo esc_url( $home_url ); ?>">NŌVA</a>
				<p>Meaningful bracelets,<br>made by hand.</p>
			</div>
			<div class="footer-column"><h2>Mua sắm</h2><a href="<?php echo esc_url( $products_url ); ?>">Hàng mới</a><a href="#products">Vòng tay vàng</a><a href="#products">Vòng tay bạc</a><a href="#products">Vòng tay đá</a></div>
			<div class="footer-column"><h2>Hỗ trợ</h2><a href="#help">Liên hệ</a><a href="#help">Giao hàng &amp; đổi trả</a><a href="#help">Hướng dẫn đo cổ tay</a><a href="#help">Câu hỏi thường gặp</a></div>
			<div class="footer-column"><h2>Kết nối</h2><a href="#instagram">Instagram</a><a href="#facebook">Facebook</a><a href="#pinterest">Pinterest</a></div>
		</div>
		<div class="footer-extra">
			<section class="footer-column" id="contact"><h2>Liên hệ</h2><p>Điện thoại: [Cập nhật số điện thoại]</p><p>Email: [Cập nhật địa chỉ email]</p><p>Thứ Hai–Thứ Bảy, 09:00–18:00</p></section>
			<section class="footer-column"><h2>Đối tác</h2><span>Xưởng trang sức và nghệ nhân</span><span>Nhà cung cấp đá quý và vật liệu</span><span>Đối tác giao nhận</span><span>Sự kiện và quà tặng doanh nghiệp</span></section>
		</div>
		<div class="footer-bottom">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Kết An Yên. Bảo lưu mọi quyền.</p>
			<div><a href="#privacy">Quyền riêng tư</a><a href="#terms">Điều khoản</a></div>
		</div>
	</footer>
	<nav class="social-float" aria-label="Liên hệ nhanh">
		<a class="social-float-link messenger" href="https://m.me/your-page-name" target="_blank" rel="noopener noreferrer" aria-label="Nhắn tin qua Messenger" title="Messenger"><i class="bi bi-messenger" aria-hidden="true"></i><span>Messenger</span></a>
		<a class="social-float-link zalo" href="https://zalo.me/your-phone-number" target="_blank" rel="noopener noreferrer" aria-label="Liên hệ qua Zalo" title="Zalo"><strong class="zalo-mark" aria-hidden="true">Zalo</strong><span>Zalo</span></a>
	</nav>
	<script>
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
