<?php

/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;


?>




<?
/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action('woocommerce_before_single_product');
if (post_password_required()) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div class="slider-product__wrapper">

	<div class="slider">
		<div id="product-<?php the_ID(); ?>" <?php wc_product_class('slider__flex', $product); ?>>

			<?php
			/**
			 * Hook: woocommerce_before_single_product_summary.
			 *
			 * @hooked woocommerce_show_product_sale_flash - 10
			 * @hooked woocommerce_show_product_images - 20
			 */

			do_action('woocommerce_before_single_product_summary'); ?>



			<div class="slider-product__inner">
				<?php
				/**
				 * Hook: woocommerce_single_product_summary.
				 *
				 * @hooked productTitle - 5
				 * @hooked woocommerce_template_single_rating - 10  delete
				 * @hooked priceNew - 10
				 * @hooked woocommerce_template_single_excerpt - 20
				 * @hooked productSelectBtnCastom - 30
				 * @hooked woocommerce_single_product_summary - 40  delete
				 * @hooked woocommerce_template_single_sharing - 50 
				 * @hooked WC_Structured_Data::generate_product_data() - 60
				 */
				remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
				remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);

				add_action('woocommerce_single_product_summary', 'productTitle', 5); ?>

				<a class="produdct__back-next" href="<?= esc_url(get_permalink(wc_get_page_id('shop'))); ?>"><span class="produdct__back">
						<</span> <span>НАЗАД</span></a>
				<?
				function productTitle()
				{
					global $product;
					echo '<h3 class="slider-product__title title">' . get_the_title() . '</h3>';
				}


				remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);



				add_action('woocommerce_single_product_summary', 'priceNew', 10);
				function priceNew()
				{
					global $product;

				?>
					<div class="slider-product__box">
						<?php
						$sale_price = $product->get_sale_price();
						$regular_price = $product->get_regular_price();

						if ($sale_price && $sale_price != $regular_price) { ?>
							<div class="slider-product__new-prace">
								<?= wc_price($sale_price); ?>
							</div>
							<div class="slider-product__prace slider-product__prace--old">
								<?= wc_price($regular_price); ?>
							</div>
						<?php } else { ?>
							<div class="slider-product__new-prace">
								<?= wc_price($regular_price); ?>
							</div>
						<?php } ?>
					</div>

				<?
				}



				add_action('woocommerce_single_product_summary', 'produtContent', 15);
				function produtContent()
				{
					global $post;
				?>
					<div class="slider-product__description">
						<?= wp_kses_post($post->post_content); ?>
					</div>

				<?php
				}


				remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
				add_action('woocommerce_single_product_summary', 'productSelectBtnCastom', 30);


				function productSelectBtnCastom()
				{
					global $product; ?>
					<form class="cart slider-product__select" action="<?= esc_url($product->add_to_cart_url()); ?>" method="post" enctype="multipart/form-data">


						<button type="submit" name="add-to-cart" value="<?= esc_attr($product->get_id()); ?>" class="slider-product__btn">
							В КОШИК
						</button>


						<div class="counter">
							<button class="counter__btn minus" type="button">-</button>
							<input class="counter__input" name="quantity" value="1" min="1" maxlength="3">
							<button class="counter__btn plus" type="button">+</button>
						</div>

					</form>
				<?
				}


				remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);



				do_action('woocommerce_single_product_summary');
				?>
			</div>
		</div>
	</div>
	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */


	remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);



	?>




	<div class="experience__wrapper">
		<div class="experience__sub-title">Додатково до замовлення:</div>
		<ul class="experience__items">
			<li class="experience__item">
				<span class="experience__item-sub-title" style="min-height: 42px;">Добрива для зрізаних квітів</span>
				<p class="experience__item-text">
					При вказівці про це у побажаннях до букета, ми додамо пакетик
					добрива для вас
				</p>
			</li>
			<li class="experience__item">
				<span class="experience__item-sub-title" style="min-height: 42px;">підпишемо листівку</span>
				<p class="experience__item-text">
					У побажаннях до букету вкажіть текст, який бажаєте розмістити та
					виберіть на сайті саму листівку
				</p>
			</li>
			<li class="experience__item">
				<span class="experience__item-sub-title" style="min-height: 42px;">Фото букета перед відправкою</span>
				<p class="experience__item-text">
					У примітці до замовлення вкажіть про це і ми надішлемо фото готового
					букету перед доставкою. У святкові дні у зв'язку з великою
					завантаженістю такої можливості немає
				</p>
			</li>
			<li class="experience__item">
				<span class="experience__item-sub-title" style="min-height: 42px;">Букет-сюрприз</span>
				<p class="experience__item-text">
					Якщо хочете, щоб одержувач не знав, що йому вручать і від кого, то
					вкажіть про це у примітці до замовлення
				</p>
			</li>
		</ul>





		<? do_action('woocommerce_after_single_product_summary');
		?>
	</div>

	<? related() ?>
</div>
</div>

<?php do_action('woocommerce_after_single_product'); ?>