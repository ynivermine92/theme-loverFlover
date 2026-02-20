<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<?php
$body_classes = join(' ', get_body_class());
$body_style = '';


if (is_post_type_archive('product')) {
	$body_classes .= ' shop';
	$body_style = 'style="background-image: url(' . get_stylesheet_directory_uri() . '/assets/img/shop/catalog-top.png);"';
}


?>

<body class="<?php echo esc_attr($body_classes); ?>" <?php echo $body_style; ?>>


	<?php global $geniuscourses_options; ?>
	<header class="home-header">
		<!-- Navbar -->
		<div class="header" data-aos-duration="2000" data-aos="fade-down">
			<div class="container">
				<div class="navbar">
					<!--logo -->
					<div class="logo">
						<?php
						if (function_exists('the_custom_logo')) {
							the_custom_logo();
						}
						?>
						<button class="burger">
							<span></span>
						</button>
					</div>


					<nav>
						<ul class="menu">
							<li class="menu__item menu__search menu__search-mob">
								<svg class="menu__search-svg">
									<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/header/searsh.svg#searsh"></use>
								</svg>
								<span class="menu__search-text">Пошук</span>
							</li>
							<?php
							wp_nav_menu([
								'theme_location' => 'header_nav',
								'container'      => false,
								'items_wrap'     => '%3$s',
							]);
							?>

							<li class="menu__item menu__search menu__search-desktop">
								<svg class="menu__search-svg">
									<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/header/searsh.svg#searsh"></use>
								</svg>
								<span class="menu__search-text">Пошук</span>
							</li>

							<li class="menu__item menu__item-mob">
								<div class="sidebar__box">
									<a class="sidebar__link" href="#">zakaz@gmail.com</a>
									<span class="sidebar__text">Доставка 24/7 за домовленістю з оператором</span>
								</div>
							</li>

							<li class="menu__item menu__item-mob">
								<div class="sidebar__box">
									<p class="sidebar__link">вул. Шевченка 67</p>
									<span>10:00 до 21:00</span>
									<span>без вихідних</span>
								</div>
							</li>

							<li class="menu__item menu__item-mob">
								<div class="menu__iten-wrapper">
									<p>Політика конфіденційності</p>
									<p>Обробка персональних даних</p>
								</div>
							</li>

							<li class="menu__item menu__item-mob">
								<a class="sidebar__link" href="tel:+375291136969">+375 (29) 113-69-69</a>
							</li>

							<li class="menu__item menu__item-mob">
								<ul class="sidebar__cocial-items">
									<li class="sidebar__cocial-item">
										<a class="sidebar__cocial-link" href="checkout.html">
											<svg class="sidebar__cocial-svg">
												<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sidebar/sea.svg#sea"></use>
											</svg>
										</a>
									</li>
									<li class="sidebar__cocial-item">
										<a class="sidebar__cocial-link" href="#">
											<svg class="sidebar__cocial-svg">
												<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sidebar/web.svg#web"></use>
											</svg>
										</a>
									</li>
									<li class="sidebar__cocial-item">
										<a class="sidebar__cocial-link" href="#">
											<svg class="sidebar__cocial-svg">
												<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sidebar/tell.svg#tell"></use>
											</svg>
										</a>
									</li>
								</ul>
							</li>
						</ul>
					</nav>

					<ul class="header__user-items">
						<li class="header__user-item">
							<a class="sidebar__link" href="tel:+3805291136969">+380 (29) 113-69-69</a>
						</li>
						<li class="header__user-item header__user-cart cart-user">
							<a class="header__user-item-link" href="<?php echo wc_get_cart_url(); ?>">
								<svg class="cart__svg">
									<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sidebar/cart.svg#cart"></use>
								</svg>
								<div id="cart-count" class="sidebar__cart-sum"><?php echo WC()->cart->get_cart_contents_count(); ?></div>
							</a>
						</li>

					</ul>







				</div>
			</div>
		</div>

		<div class="search">
			<div class="conanter">
				<div class="search__wrarpper">
					<form class="search__form" action="/searsh/" method="get" id="header-search-form">
						<input class="search__input" type="text" name="q" placeholder="Пошук товарів" />
						<button class="search__btn" type="submit">
							<svg class="menu__search-svg">
								<use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/header/searsh.svg#searsh"></use>
							</svg>
						</button>
					</form>

					<div class="search__btn-clouse">X</div>
				</div>
			</div>
		</div>
	</header>