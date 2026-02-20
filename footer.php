<!-- Footer -->

<?php
$footer = get_field('footer', 'option');
$global = get_field('global__group', 'option');
?>




<footer class="footer">
	<div class="container">
		<div class="footer__wrapper">
			<ul class="footer__items">
				<li class="footer__item logo-first">
					<img src="<?= esc_url($footer['footer__logo']['url']); ?>" alt="<?= esc_attr($footer['footer__logo']['alt']); ?>">
				</li>

				<li class="footer__item">
					<div class="footer__sub-title">адреса</div>
				</li>

				<li class="footer__item">
					<p class="footer__item-text">
						<?= esc_html($footer['footer__address']); ?>
					</p>
				</li>


			</ul>
			<ul class="footer__items footer__nav">
				<li class="footer__item">
					<div class="footer__sub-title">Каталог</div>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Популярне</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Сухоцвіти</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Букети троянд</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Композиції із квітів</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Індивідуальний букет</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Букет на свято</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Упакування подарунків</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Кулі</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Листівки</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Конверти</a>
				</li>
			</ul>
			<ul class="footer__items footer__nav">
				<li class="footer__item">
					<div class="footer__sub-title">Букет</div>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для дівчини</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для чоловіка</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для дружини</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для мами</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для колеги</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для начальника</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для доньки</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для дітей</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="#">Для жінки</a>
				</li>
			</ul>

			<ul class="footer__items footer__items-details">

				<li class="footer__item footer__item-etails">
					<div class="footer__sub-title">Букет</div>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="/delivery/">Доставка та оплата </a>
				</li>

				<li class="footer__item">
					<a class="footer__item-link" href="/about/">Про нас</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="/faq/">FAQ</a>
				</li>
				<li class="footer__item">
					<a class="footer__item-link" href="/contact/">Контакти</a>
				</li>
			</ul>

			<ul class="footer__items">
				<li class="footer__item">
					<a
						class="footer__sub-title footer__mail"
						href="mailto:zakaz@loverflower.by"><?= esc_html($footer['footer__email']); ?></a>
					<p class="footer__item-text">
						Доставка 24/7 за домовленістю з оператором
					</p>
				</li>
				<li class="footer__item">
					<div class="footer__sub-title"><?= esc_html($footer['footer__street']); ?></div>
					<span><?= esc_html($global['global__group-schedule']); ?></span>
					<span class="footer__item-botom">без вихідних</span>
				</li>
				<li class="footer__item">
					<a class="footer__tell footer__item-link" href="tel:+3805291136969">+380 (29) 113-69-69
					</a>

					<span>прийом дзвінків цілодобово</span>
				</li>
				<li class="footer__item">
					<ul class="footer__item-social">
						<a class="footer__item-link" href="#">
							<svg class="footer__item-svg sidebar__cocial-svg">
								<use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/sea.svg#sea"></use>
							</svg>
						</a>
						<a class="footer__item-link" href="#">
							<svg class="footer__item-svg sidebar__cocial-svg">
								<use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/web.svg#web"></use>
							</svg>
						</a>
						<a class="footer__item-link" href="#">
							<svg class="footer__item-svg sidebar__cocial-svg">
								<use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/tell.svg#tell"></use>
							</svg>
						</a>
					</ul>
				</li>
			</ul>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>

</body>

</html>