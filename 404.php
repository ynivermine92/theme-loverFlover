<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package loverFlower
 */

get_header();
?>

<main id="primary" class="site-main">

	<main>
		<div class="cart">
			<div class="cart__inner">
				<div class="cart__box">
					<h4 class="cart__title">Ваша корзина</h4>
					<div class="cart__clouse"><img src="/img/cart/clouse.png" alt="" /></div>
				</div>
				<div class="cart__box-wrapper">
					<ul class="cart__items">
						<li class="cart__item">
							<div class="cart__box">
								<img class="cart__image" src="img/categories/1.jpg" alt="" />

								<div class="cart__wrapper">
									<div class="cart__sub-title">рубиновые искры</div>
									<div class="counter">
										<button
											class="counter__btn minus disabled"
											type="button"></button>
										<input
											class="counter__input"
											type="text"
											value="1"
											maxlength="3" />
										<button class="counter__btn plus" type="button"></button>
									</div>
								</div>

								<div class="cart__wrapper-inner">
									<div class="cart__prace">160.22</div>
									<div class="cart__delete">Удалить</div>
								</div>
							</div>
						</li>
						<li class="cart__item">
							<div class="cart__box">
								<img class="cart__image" src="img/categories/1.jpg" alt="" />

								<div class="cart__wrapper">
									<div class="cart__sub-title">рубиновые искры</div>
									<div class="counter">
										<button
											class="counter__btn minus disabled"
											type="button"></button>
										<input
											class="counter__input"
											type="text"
											value="1"
											maxlength="3" />
										<button class="counter__btn plus" type="button"></button>
									</div>
								</div>

								<div class="cart__wrapper-inner">
									<div class="cart__prace">160.22</div>
									<div class="cart__delete">Удалить</div>
								</div>
							</div>
						</li>
					</ul>

					<div class="cart__btn">
						<a class="cart__link" href="checkout.html">Оформить заказ</a>
					</div>
				</div>
			</div>
		</div>

		<section data-aos="fade-left" data-aos-duration="2000" class="error-404">
			<div class="container">
				<div class="error-404__box">
					<p class="error-404__text">ПОМИЛКА 404</p>
					<p class="error-404__text">УПС... ТАКОЇ СТОРІНКИ НЕМАЄ</p>
					<a class="error-404__link payment__link" href="/">НА ГОЛОВНУ</a>
				</div>
			</div>
		</section>
	</main>

</main><!-- #main -->

<?php
get_footer();
