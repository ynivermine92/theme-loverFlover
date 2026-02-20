<?php

/**
 * Display single product reviews (comments)
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product-reviews.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

defined('ABSPATH') || exit;

global $product;

if (!comments_open()) {
	return;
}



// Сохраняем рейтинг при добавлении комментария
add_action('comment_post', function ($comment_id) {
	if (isset($_POST['rating'])) {
		add_comment_meta($comment_id, 'rating', intval($_POST['rating']), true);
	}
});


?>

<div class="comment__wrapper">

	<div class="tabs">
		<div class="tabs__header">
			<div class="tabs__header-item active">доставка та оплата</div>
			<div class="tabs__header-item">
				відгуки <span class="tabs__header-count"><?= $product->get_review_count(); ?></span>
			</div>
		</div>
		<div class="tabs__content">
			<div class="tabs__content-item">
				<ul class="tab-items">
					<li class="tab-item__title">Способи оплати:</li>
					<li class="tab-item">
						БАНКІВСЬКОЮ КАРТОЮ ПРИ ОФОРМЛЕННІ ЗАМОВЛЕННЯ ЧЕРЕЗ САЙТ
					</li>
					<li class="tab-item">
						ГОТІВКОЮ АБО БАНКІВСЬКОЮ КАРТОЮ ПРИ САМОВИВОЗІ
					</li>
					<li class="tab-item">ГОТІВКОЮ ПРИ ДОСТАВЦІ КУР'ЄРОМ</li>
					<li class="tab-item">КРИПТОВАЛЮТОЮ ОНЛАЙН</li>
				</ul>
				<ul class="tab-items">
					<li class="tab-item__title">вартість доставки:</li>
					<li class="tab-item tab-item-wrapper">
						<p class="tab-item__text">Безкоштовно -</p>
						<p class="tab-item__text">при замовленні на суму</p>
						<span>від 1000 грн</span>
					</li>
					<li class="tab-item tab-item-wrapper">
						<p class="tab-item__text">50 грн -</p>
						<p class="tab-item__text">при замовленні на суму</p>
						<span>менше 800 грн</span>
					</li>
					<li class="tab-item">
						<p class="tab-item__text">
							Можливість, терміни та вартість доставки за межі міста,
							доставки в нічний час, свята
						</p>
						<span>обговорюються з менеджером</span>
					</li>
					<li class="tab-item">
						<p class="tab-item__text">
							Також ви можете забрати ваше замовлення самостійно за адресою:
						</p>
						<span>
							ТОВ "Ловефлове" Україна, м. Київ, вул. Кивсюка, буд. 67, оф. 112 щоденно з 10.00 до
							21.00</span>
					</li>
				</ul>
				<ul class="tab-items">
					<li class="tab-item__title">Умови доставки:</li>
					<li class="tab-item">
						ГОТІВКОЮ АБО БАНКІВСЬКОЮ КАРТОЮ ПРИ САМОВИВОЗІ
					</li>
					<li class="tab-item">Готівкою при доставці кур'єром</li>
					<li class="tab-item">КРИПТОВАЛЮТОЮ ОНЛАЙН</li>
				</ul>
				<ul class="tab-items">
					<li class="tab-item__title">
						БАНКІВСЬКОЮ КАРТОЮ ПРИ ОФОРМЛЕННІ ЗАМОВЛЕННЯ ЧЕРЕЗ САЙТ
					</li>
					<li class="tab-item">
						<p class="tab-item__text">
							Доставка здійснюється по місту Київ
							<span>будь-якого дня з 10.00 до 22.00.</span>
							<br />
							Доставка у нічний час здійснюється за домовленістю з
							оператором
						</p>
					</li>
				</ul>
			</div>



			<div class="tabs__content-item">
				<div class="сomments">


					<?php if (have_comments()) { ?>
						<ul class="comments__items">
							<?php
							wp_list_comments(array(
								'style'       => 'ul',
								'short_ping'  => true,
								'avatar_size' => 50,
								'callback'    => function ($comment, $args, $depth) {
									$GLOBALS['comment'] = $comment;
							?>
								<li class="comments__item" <?php comment_class('comments__item'); ?> id="comment-<?php comment_ID(); ?>">
									<div class="comments__item-user">
										<div class="сomments__item-title">“</div>
										<p class="сomments__item-text">
											<?php echo get_comment_text(get_comment_ID()); ?>
										</p>




										<div class="form__rating">
											<div class="rating" data-rate-total="<?php echo intval($rating); ?>">
												<?php
												$rating = intval(get_comment_meta($comment->comment_ID, 'rating', true));
												for ($i = 5; $i >= 1; $i--) :
													// добавляем класс active если i <= rating
													$active_class = ($i <= $rating) ? ' active' : '';
												?>
													<svg class="rating__star rating__coment-star<?php echo $active_class; ?>" data-rate="<?php echo $i; ?>" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M12.85 10.44L11 6.06L9.13 10.44L4.39 10.86L7.99 13.98L6.92 18.62L11 16.17L15.08 18.62L14.01 13.98L17.6 10.85L12.85 10.44ZM16.59 20.69L11 17.33L5.41 20.69L6.88 14.34L1.95 10.06L8.45 9.5L11 3.5L13.54 9.49L20.04 10.06L15.12 14.34L16.59 20.69Z"></path>
													</svg>
												<?php endfor; ?>
											</div>
										</div>

										<div class="сomments__wrpper">
											<span class="сomments__item-name"><?php comment_author(); ?></span>
											<span class="сomments__item-data"><?php comment_date(); ?></span>

										</div>



									</div>
								</li>
							<?php
								},
							));
							?>
						</ul>
					<?php } ?>

					<form method="post" class="comment-form form" id="commentform" action="<?php echo site_url('/wp-comments-post.php'); ?>">


						<div class="form__title">
							Залишіть свій відгук:
						</div>
						<p class="form__text">
							Ваша адреса email не буде опубліковано. 
						</p>
						<span class="form__input-name">Ваша оцінка:</span>

						<div class="rating">
							<?php for ($i = 5; $i >= 1; $i--) : ?>
								<svg class="rating__star" data-rate="<?php echo $i; ?>" viewBox="0 0 24 24">
									<path d="M12.85 10.44L11 6.06L9.13 10.44L4.39 10.86L7.99 13.98L6.92 18.62L11 16.17L15.08 18.62L14.01 13.98L17.6 10.85L12.85 10.44ZM16.59 20.69L11 17.33L5.41 20.69L6.88 14.34L1.95 10.06L8.45 9.5L11 3.5L13.54 9.49L20.04 10.06L15.12 14.34L16.59 20.69Z" />
								</svg>
							<?php endfor; ?>
						</div>

						<input class="resut__rating" type="hidden" name="rating" value="0" />



						<?php if (is_user_logged_in()) :
							$current_user = wp_get_current_user(); ?>
							<input class="form__name" type="hidden" name="author" value="<?php echo esc_attr($current_user->display_name); ?>" />
							<input class="form__email" type="hidden" name="email" value="<?php echo esc_attr($current_user->user_email); ?>" />
							<p class="logged__user">Ви зайшли як <span>"<?php echo esc_html($current_user->display_name); ?>"</span></p>
						<?php else : ?>
							<input class="form__name" type="text" name="author" placeholder="Your name" required>
							<input class="form__email" type="email" name="email" placeholder="E-mail address" required>
						<?php endif; ?>


						<textarea class="form__textarea" name="comment" placeholder="Введіть коментар" required></textarea>

						<input type="hidden" name="comment_post_ID" value="<?php echo get_the_ID(); ?>" />
						<input type="hidden" name="comment_parent" value="0" />

						<button type="submit" class="form__btn">Відпривити</button>

					</form>




				</div>
			</div>



		</div>
	</div>