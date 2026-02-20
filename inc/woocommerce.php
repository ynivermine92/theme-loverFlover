<?php




if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {

 
    function modis_add_woocommerce_support()
    {
        add_theme_support('woocommerce');
    }
    add_action('after_setup_theme', 'modis_add_woocommerce_support');




    add_action('wp_ajax_filter_products', 'filter_products_callback');
    add_action('wp_ajax_nopriv_filter_products', 'filter_products_callback');

    function filter_products_callback()
    {
        $orderby = isset($_POST['orderby']) ? sanitize_text_field($_POST['orderby']) : 'menu_order';

        $args = [
            'post_type' => 'product',
            'posts_per_page' => -1,
            'orderby' => $orderby,
        ];

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                wc_get_template_part('content', 'product');
            }
        } else {
            echo '<p>Товары не найдены.</p>';
        }

        wp_die();
    }








    remove_action('woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10);
    remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5);


    add_action('woocommerce_before_shop_loop_item', function () {
        echo '<a href="' . get_the_permalink() . '" class="categories__cart">';
    }, 10);

    add_action('woocommerce_after_shop_loop_item', function () {
        echo '</a>';
    }, 5);






    remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);


    add_action('woocommerce_shop_loop_item_title', function () {
        echo '<h2 class="categories__name">' . get_the_title() . '</h2>';
    }, 10);







    remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);

    add_action('woocommerce_after_shop_loop_item', function () {
        echo '<a href="' . get_the_permalink() . '" class="categories__link">В КОШИК</a>';
    }, 10);




    add_filter('woocommerce_sale_flash', function ($html, $post, $product) {
        return '<span class="onsale"> АКЦІЯ </span>';
    }, 10, 3);
}

remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);






add_filter('wc_add_to_cart_message_html', function ($message) {
    return str_replace('Вы отложили', 'Ви додали', $message);
});








function enqueue_ajax_cart_script()
{
    wp_enqueue_script('ajax-cart', get_stylesheet_directory_uri() . '/js/scripts.js', array(), '1.0', true);
    wp_localize_script('ajax-cart', 'my_ajax_obj', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
      'nonce'   => wp_create_nonce('my_ajax_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_cart_script');










function ajaxCart()
{
  check_ajax_referer('my_ajax_nonce', 'nonce');

    $product_id = intval($_POST['product_id']);
    $quantity   = intval($_POST['quantity']);
    $type       = sanitize_text_field($_POST['type']); 

    if ($product_id <= 0) {
        wp_send_json_error('Ошибка обработки товара');
    }

    if ($type === 'add') {

        WC()->cart->add_to_cart($product_id, max(1, $quantity));
    } else {


        if ($type === 'remove') {
            foreach (WC()->cart->get_cart() as $key => $item) {
                if ($item['product_id'] == $product_id) {
                    WC()->cart->remove_cart_item($key);
                    break;
                }
            }
        }


        if ($type === 'addSelect') {
            $found = false;
            foreach (WC()->cart->get_cart() as $key => $item) {
                if ($item['product_id'] == $product_id) {
                    WC()->cart->set_quantity($key, $item['quantity'] + max(1, $quantity));
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                WC()->cart->add_to_cart($product_id, max(1, $quantity));
            }
        }


        if ($type === 'removeSelect') {
            foreach (WC()->cart->get_cart() as $key => $item) {
                if ($item['product_id'] == $product_id) {
                    $new_qty = max(1, $item['quantity'] - $quantity);
                    WC()->cart->set_quantity($key, $new_qty);
                    break;
                }
            }
        }


        if ($type === 'allSelect') {
            $found = false;

            foreach (WC()->cart->get_cart() as $key => $item) {
                if ($item['product_id'] == $product_id) {

                    WC()->cart->set_quantity($key, max(1, $quantity));
                    $found = true;
                    break;
                }
            }
        }
    }



    $cart_items = [];
    foreach (WC()->cart->get_cart() as $cart_item) {
        $product = $cart_item['data'];

        $cart_items[] = [
            'id'    => $product->get_id(),
            'name'  => $product->get_name(),
            'qty'   => $cart_item['quantity'],
            'price' => wc_price($product->get_price()),
            'total' => wc_price($product->get_price() * $cart_item['quantity']),
            'image' => wp_get_attachment_image_url($product->get_image_id(), 'thumbnail'),
        ];
    }

    wp_send_json_success([
        'cart_items' => $cart_items,
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'cart_total' => WC()->cart->total,
    ]);
}



add_action('wp_ajax_ajaxCart', 'ajaxCart');
add_action('wp_ajax_nopriv_ajaxCart', 'ajaxCart');
