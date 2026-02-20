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

if (! comments_open()) {
	return;
}

?>
<div id="reviews" class="woocommerce-Reviews">
	<div id="comments">
		<h2 class="woocommerce-Reviews-title">
			<?php
			$count = $product->get_review_count();
			if ($count && wc_review_ratings_enabled()) {
				/* translators: 1: reviews count 2: product name */
				$reviews_title = sprintf(esc_html(_n('%1$s review for %2$s', '%1$s reviews for %2$s', $count, 'woocommerce')), esc_html($count), '<span>' . get_the_title() . '</span>');
				echo apply_filters('woocommerce_reviews_title', $reviews_title, $count, $product); // WPCS: XSS ok.
			} else {
				esc_html_e('Reviews', 'woocommerce');
			}
			?>
		</h2>

		<?php if (have_comments()) : ?>
			<ol class="commentlist">
				<?php wp_list_comments(apply_filters('woocommerce_product_review_list_args', array('callback' => 'woocommerce_comments'))); ?>
			</ol>

			<?php
			if (get_comment_pages_count() > 1 && get_option('page_comments')) :
				echo '<nav class="woocommerce-pagination">';
				paginate_comments_links(
					apply_filters(
						'woocommerce_comment_pagination_args',
						array(
							'prev_text' => is_rtl() ? '&rarr;' : '&larr;',
							'next_text' => is_rtl() ? '&larr;' : '&rarr;',
							'type'      => 'list',
						)
					)
				);
				echo '</nav>';
			endif;
			?>
		<?php else : ?>
			<p class="woocommerce-noreviews"><?php esc_html_e('There are no reviews yet.', 'woocommerce'); ?></p>
		<?php endif; ?>
	</div>

	<?php if (get_option('woocommerce_review_rating_verification_required') === 'no' || wc_customer_bought_product('', get_current_user_id(), $product->get_id())) : ?>
		<div id="review_form_wrapper">
			<div id="review_form">
				<?php
				$commenter    = wp_get_current_commenter();
				$comment_form = array(
					/* translators: %s is product title */
					'title_reply'         => have_comments() ? esc_html__('Add a review', 'woocommerce') : sprintf(esc_html__('Be the first to review &ldquo;%s&rdquo;', 'woocommerce'), get_the_title()),
					/* translators: %s is product title */
					'title_reply_to'      => esc_html__('Leave a Reply to %s', 'woocommerce'),
					'title_reply_before'  => '<span id="reply-title" class="comment-reply-title" role="heading" aria-level="3">',
					'title_reply_after'   => '</span>',
					'comment_notes_after' => '',
					'label_submit'        => esc_html__('Submit', 'woocommerce'),
					'logged_in_as'        => '',
					'comment_field'       => '',
				);

				$name_email_required = (bool) get_option('require_name_email', 1);
				$fields              = array(
					'author' => array(
						'label'        => __('Name', 'woocommerce'),
						'type'         => 'text',
						'value'        => $commenter['comment_author'],
						'required'     => $name_email_required,
						'autocomplete' => 'name',
					),
					'email'  => array(
						'label'        => __('Email', 'woocommerce'),
						'type'         => 'email',
						'value'        => $commenter['comment_author_email'],
						'required'     => $name_email_required,
						'autocomplete' => 'email',
					),
				);

				$comment_form['fields'] = array();

				foreach ($fields as $key => $field) {
					$field_html  = '<p class="comment-form-' . esc_attr($key) . '">';
					$field_html .= '<label for="' . esc_attr($key) . '">' . esc_html($field['label']);

					if ($field['required']) {
						$field_html .= '&nbsp;<span class="required">*</span>';
					}

					$field_html .= '</label><input id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" type="' . esc_attr($field['type']) . '" autocomplete="' . esc_attr($field['autocomplete']) . '" value="' . esc_attr($field['value']) . '" size="30" ' . ($field['required'] ? 'required' : '') . ' /></p>';

					$comment_form['fields'][$key] = $field_html;
				}

				$account_page_url = wc_get_page_permalink('myaccount');
				if ($account_page_url) {
					/* translators: %s opening and closing link tags respectively */
					$comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf(esc_html__('You must be %1$slogged in%2$s to post a review.', 'woocommerce'), '<a href="' . esc_url($account_page_url) . '">', '</a>') . '</p>';
				}

				if (wc_review_ratings_enabled()) {
					$comment_form['comment_field'] = '<div class="comment-form-rating"><label for="rating" id="comment-form-rating-label">' . esc_html__('Your rating', 'woocommerce') . (wc_review_ratings_required() ? '&nbsp;<span class="required">*</span>' : '') . '</label><select name="rating" id="rating" required>
						<option value="">' . esc_html__('Rate&hellip;', 'woocommerce') . '</option>
						<option value="5">' . esc_html__('Perfect', 'woocommerce') . '</option>
						<option value="4">' . esc_html__('Good', 'woocommerce') . '</option>
						<option value="3">' . esc_html__('Average', 'woocommerce') . '</option>
						<option value="2">' . esc_html__('Not that bad', 'woocommerce') . '</option>
						<option value="1">' . esc_html__('Very poor', 'woocommerce') . '</option>
					</select></div>';
				}

				$comment_form['comment_field'] .= '<p class="comment-form-comment"><label for="comment">' . esc_html__('Your review', 'woocommerce') . '&nbsp;<span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="8" required></textarea></p>';

				comment_form(apply_filters('woocommerce_product_review_comment_form_args', $comment_form));
				?>
			</div>
		</div>
	<?php else : ?>
		<p class="woocommerce-verification-required"><?php esc_html_e('Only logged in customers who have purchased this product may leave a review.', 'woocommerce'); ?></p>
	<?php endif; ?>

	<div class="clear"></div>
</div>












<!-- Tabs -->
<div class="tabs">
	<div class="tabs__header">
		<div class="tabs__header-item active">доставка та оплата</div>
		<div class="tabs__header-item">
			відгуки <span class="tabs__header-count">0</span>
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
					ГОТІЧНИМИ АБО БАНКІВСЬКОЮ КАРТОЮ ПРИ САМОВИВОЗІ
				</li>
				<li class="tab-item">КНАЛИЧНИМИ ПРИ ДОСТАВКУ КУР'ЄРОМ</li>
				<li class="tab-item">КРИПТОВАЛЮТИЙ ОНЛАЙН</li>
			</ul>
			<ul class="tab-items">
				<li class="tab-item__title">вартість доставки:</li>
				<li class="tab-item tab-item-wrapper">
					<p class="tab-item__text">Безкоштовно -</p>
					<p class="tab-item__text">при замовленні на суму</p>
					<span>від 100 грн</span>
				</li>
				<li class="tab-item tab-item-wrapper">
					<p class="tab-item__text">50 грн -</p>
					<p class="tab-item__text">при замовленні на суму</p>
					<span>менше 800 грн</span>
				</li>
				<li class="tab-item">
					<p class="tab-item__text">
						Можливість, терміни та вартість доставки за межі МКАД,
						доставки в нічний час, свята
					</p>
					<span>обмовляються з менеджером</span>
				</li>
				<li class="tab-item">
					<p class="tab-item__text">
						Також ви можете забрати ваше замовлення самостійно за адресою:
					</p>
					<span>
						м. Мінськ, вул. Тимірязєва д. 67, кімн. 112 щоденно з 10.00 до
						21.00</span>
				</li>
			</ul>
			<ul class="tab-items">
				<li class="tab-item__title">Умови доставки:</li>
				<li class="tab-item">
					ГОТІЧНИМИ АБО БАНКІВСЬКОЮ КАРТОЮ ПРИ САМОВИВОЗІ
				</li>
				<li class="tab-item">Готівкою при доставці кур'єром</li>
				<li class="tab-item">КРИПТОВАЛЮТИЙ ОНЛАЙН</li>
			</ul>
			<ul class="tab-items">
				<li class="tab-item__title">
					БАНКІВСЬКОЮ КАРТОЮ ПРИ ОФОРМЛЕННІ ЗАМОВЛЕННЯ ЧЕРЕЗ САЙТ
				</li>
				<li class="tab-item">
					<p class="tab-item__text">
						Доставка здійснюється по місту Мінську в межах МКАД
						<span>будь-якого дня з 09.00 до 22.00.</span>
						<br />
						Доставка у нічний час здійснюється за домовленістю з
						оператором
					</p>
				</li>
			</ul>
		</div>



		<!-- fff -->
		<div class="tabs__content-item">

			<div class="comments">
				<ul class="comments__items">
					<?php
					$comments = get_comments(array(
						'post_id' => get_the_ID(),
						'status'  => 'approve',
					));

					if ($comments) :
						foreach ($comments as $comment) :
							$rating = get_comment_meta($comment->comment_ID, 'rating', true); // получаем рейтинг
					?>
							<li class="comments__item">
								<div class="comments__item-user">
									<div class="comments__item-title">“</div>

									<!-- текст комментария -->
									<p class="comments__item-text">
										<?php echo esc_html($comment->comment_content); ?>
									</p>

									<!-- рейтинг -->
									<?php if ($rating) : ?>
										<div class="comments__item-rating">
											<?php for ($i = 1; $i <= 5; $i++) : ?>
												<svg class="rating__star <?php echo ($i <= $rating) ? 'active' : ''; ?>" viewBox="0 0 24 24" fill="<?php echo ($i <= $rating) ? '#FFD700' : 'none'; ?>" stroke="#FFD700" xmlns="http://www.w3.org/2000/svg">
													<path d="M12.85 10.44L11 6.06L9.13 10.44L4.39 10.86L7.99 13.98L6.92 18.62L11 16.17L15.08 18.62L14.01 13.98L17.6 10.85L12.85 10.44ZM16.59 20.69L11 17.33L5.41 20.69L6.88 14.34L1.95 10.06L8.45 9.5L11 3.5L13.54 9.49L20.04 10.06L15.12 14.34L16.59 20.69Z" />
												</svg>
											<?php endfor; ?>
										</div>
									<?php endif; ?>

									<!-- имя и дата -->
									<div class="comments__wrpper">
										<span class="comments__item-name">
											<?php echo esc_html($comment->comment_author); ?>
										</span>
										<span class="comments__item-data">
											<?php echo get_comment_date('d/m/Y', $comment); ?>
										</span>
									</div>
								</div>
							</li>
						<?php endforeach; ?>
						<li class="comments__item">Поки немає відгуків.</li>
					<?php endif; ?>
				</ul>
			</div>

			<form method="post" class="form" id="commentform" action="<?php echo site_url('/wp-comments-post.php'); ?>">
				<input type="hidden" name="comment_post_ID" value="<?php echo get_the_ID(); ?>">
				<input type="hidden" name="comment_parent" value="0">

				<div class="form__title">Залишіть свій відгук:</div>
				<p class="form__text">Ваша адреса email не буде опублікована. Обов'язкові поля позначені *</p>
				<div class="rating" data-rate-total="0">
					<?php for ($i = 1; $i <= 5; $i++) : ?>
						<svg class="rating__star" data-rate="<?php echo $i; ?>" viewBox="0 0 24 24">
							<path d="M12.85 10.44L11 6.06L9.13 10.44L4.39 10.86L7.99 13.98L6.92 18.62L11 16.17L15.08 18.62L14.01 13.98L17.6 10.85L12.85 10.44Z" />
						</svg>
					<?php endfor; ?>

				</div>






				<?php if (is_user_logged_in()) : ?>
					<textarea class="form__textarea" name="comment" placeholder="Введіть коментар" required></textarea>
					<button type="submit" class="form__btn">Відправити</button>

				<?php else : ?>
					<span class="form__input-name">Ім'я*</span>
					<input class="form__name" type="text" name="author" placeholder="Введіть ваше ім'я" required>

					<span class="form__input-name">E-mail*</span>
					<input class="form__email" type="email" name="email" placeholder="Введіть вашу пошту" required>

					<textarea class="form__textarea" name="comment" placeholder="Введіть коментар" required></textarea>
					<button type="submit" class="form__btn">Відправити</button>
				<?php endif; ?>
			</form>

		</div>
		<!-- fff -->











	</div>



	<?
	function related()
	{
		global $product;
		$related_ids = wc_get_related_products($product->get_id(), 4); ?>




		<section data-aos="fade-left" data-aos-duration="2000" class="related">
			<div class="container">
				<div class="related__wrapper">
					<h2 class="related__title">Вам може сподобатися:</h2>
				</div>
			</div>

			<div class="popular__inner slider-popular">
				<!-- Slider main container -->

				<div class="container">

					<div class="relatedSwiper">
						<!-- Additional required wrapper -->
						<div class="swiper-wrapper">
							<!-- Slides -->

							<? foreach ($related_ids as $item) {
								$related_product = wc_get_product($item);
							?>
								<div class="swiper-slide  slide__item ">

									<a href="<?= esc_url($related_product->get_permalink()); ?>">
										<img
											class="special__box-image"
											src="<?= wp_get_attachment_url($related_product->get_image_id()); ?>"
											loading="lazy"
											alt="<?= esc_attr($related_product->get_name()); ?>" />
									</a>

									<p class="swiper__text"><?= $related_product->name ?></p>

									<?php if ($related_product->is_on_sale()) : ?>
										<span class="categories__sale"><span>SALE</span></span>
										<div class="categories__info">
											<span class="categories__info-newprace"><?= wc_price($related_product->get_sale_price()); ?></span>
											<div class="categories__info-prace">
												<?= wc_price($related_product->get_regular_price()); ?>
											</div>
										</div>
									<?php else : ?>
										<div class="categories__info">
											<span class="swiper__price"><?= wc_price($related_product->get_price()); ?></span>
										</div>
									<?php endif; ?>
									<a class="swiper__cart" href="<?= esc_url($related_product->add_to_cart_url()); ?>"
										data-quantity="1"
										class="button add_to_cart_button ajax_add_to_cart"
										data-product_id="<?= $related_product->get_id(); ?>"
										rel="nofollow">
										у кошик
									</a>

								</div>
							<? } ?>
						</div>
					</div>
				</div>

				<div class="swiper-button-prev">
					<img src="<?= get_template_directory_uri(); ?>/assets/img/popular/left.png" alt="" />
				</div>
				<div class="swiper-button-next">
					<img src="<?= get_template_directory_uri(); ?>/assets/img/popular/left.png" alt="" />
				</div>
			</div>
		</section>
	<?	}

	do_action('woocommerce_after_single_product_summary');
	?>
</div>