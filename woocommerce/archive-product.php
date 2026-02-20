<?php

/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined('ABSPATH') || exit;

get_header('shop');

?>


<?
/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */

?>
<main>
	<div data-aos="fade-right" class="top">
		<div class="container">
			<?
			remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
			remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 20);

			bredcrumbs();
			?>
			<div class="top__wrapper">

				<h1 class="title title__l">
					<span><? title() ?></span>
					<span>
						Букетів
					</span>
				</h1>


			</div>
		</div>
	</div>

	<?

	/**
	 * Hook: woocommerce_shop_loop_header.
	 *
	 * @since 8.6.0
	 *
	 * @hooked woocommerce_product_taxonomy_archive_header - 10
	 */


	





	remove_action('woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10);

	if (woocommerce_product_loop()) {

		/**
		 * Hook: woocommerce_before_shop_loop.
		 *
		 * @hooked woocommerce_output_all_notices - 10
		 * @hooked woocommerce_result_count - 20
		 * @hooked woocommerce_catalog_ordering - 30
		 */

		remove_action('woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 10);




		remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
		do_action('woocommerce_before_shop_loop');


	?>
		<section class="categories">
			<?php cart() ?>
			

			<div class="container">

				

					<? echo do_shortcode('[woo_ajax_filter]'); ?>
						




				<?



				/**
				 * Hook: woocommerce_after_shop_loop.
				 *
				 * @hooked woocommerce_pagination - 10
				 */
				// Убираем пагинацию после цикла товаров
				remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
			} else {
				/**
				 * Hook: woocommerce_no_products_found.
				 *
				 * @hooked wc_no_products_found - 10
				 */
				do_action('woocommerce_no_products_found');
			}
				?>


				<?
				/**
				 * Hook: woocommerce_after_main_content.
				 *
				 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
				 */
				do_action('woocommerce_after_main_content');

				/**
				 * Hook: woocommerce_sidebar.
				 *
				 * @hooked woocommerce_get_sidebar - 10
				 */
				remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
				do_action('woocommerce_sidebar');
				?>


			
				<div class="categories__filter-box">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/img/shop/fillter.png" alt="filter" />

				</div>
		</section>
</main>
<?
get_footer('shop');
