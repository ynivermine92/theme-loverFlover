<?php
if (!defined('_S_VERSION')) {
  define('_S_VERSION', '1.0.0');
}

function fast_vid_setup()
{
  add_theme_support('title-tag');
  add_theme_support(
    'html5',
    array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
    )
  );
}
add_action('after_setup_theme', 'fast_vid_setup');







/* style */
function themeEnqueueScripts()
{
  wp_enqueue_style('fancybox-css', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css', array(), null);
  wp_enqueue_style('aos-css', 'https://unpkg.com/aos@2.3.1/dist/aos.css', array(), null);

  wp_enqueue_style('fast-vid-global-style', get_stylesheet_uri(), array(), _S_VERSION);
  wp_enqueue_style('fast-vid-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION);



  wp_enqueue_style('spinkit-css', 'https://cdnjs.cloudflare.com/ajax/libs/spinkit/1.2.5/spinkit.min.css', array(), null);




  wp_enqueue_script('fast-vid-script', get_template_directory_uri() . '/assets/js/scripts.js', array(), _S_VERSION, true);


  wp_enqueue_script('imask', 'https://unpkg.com/imask', array(), null, true);
  wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), null, true);

  wp_enqueue_script('fancybox-js', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'themeEnqueueScripts');




function registerNavMenu()
{
  register_nav_menus(
    array(
      'header_nav' => 'Header Navigation',
      'footer_nav' => 'Footer Navigation',
    )
  );
}
add_action('after_setup_theme', 'themeEnqueueScripts', 0);





/* nav menu class li */
add_filter('nav_menu_css_class', 'navLiClass', 10, 4);

function navLiClass($classes, $item, $args, $depth)
{
  if ($args->theme_location === 'header_nav') {
    $classes = ['menu__item'];
  }
  return $classes;
}



/* nav menu class link */
add_filter('nav_menu_link_attributes', 'navLinkClass', 10, 4);

function navLinkClass($atts, $item, $args, $depth)
{
  if ($args->theme_location === 'header_nav') {
    $atts['class'] = 'menu__item-link';
  }
  return $atts;
}




/* logo */
function registration_logo()
{
  add_theme_support('custom-logo', array(
    'height'      => 200,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
  ));
}
add_action('after_setup_theme', 'registration_logo');


/* page global admin register*/
add_action('init', function () {
  if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
      'page_title' => 'Global',
      'menu_title' => 'Global',
      'menu_slug'  => 'footer-settings',
      'capability' => 'edit_posts',
      'redirect'   => false
    ));
  }
});



function cart() {
    // Форсуємо ініціалізацію сесії та корзини
    if ( null === WC()->session ) {
        WC()->session = new WC_Session_Handler();
        WC()->session->init();
    }

    if ( null === WC()->cart ) {
        WC()->cart = new WC_Cart();
    }

    // Форсуємо оновлення кошика
    WC()->cart->get_cart(); 

    $items = WC()->cart->get_cart();

    ?>

    <div class="cart">
        <div class="cart__inner">
            <div class="cart__box">
                <h4 class="cart__title">Ваш кошик</h4>
                <div class="cart__clouse"><img src="<?= get_template_directory_uri(); ?>/assets/img/cart/clouse.png" alt="" /></div>
            </div>
            <div class="cart__box-wrapper">

                <?php if ( ! empty( $items ) ) : ?>
                    <ul class="cart__items">
                        <?php foreach ( $items as $cart_item_key => $cart_item ) :
                            $product = $cart_item['data'];
                            ?>
                            <li class="cart__item" data-product-id="<?= esc_attr( $product->get_id() ); ?>">
                                <div class="cart__box">
                                    <img class="cart__image"
                                        src="<?= esc_url( wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) ); ?>"
                                        alt="<?= esc_attr( $product->get_name() ); ?>" />
                                    <div class="cart__wrapper">
                                        <div class="cart__sub-title"><?= esc_html( $product->get_name() ); ?></div>
                                        <div class="counter" data-qty="<?= esc_attr( $cart_item['quantity'] ); ?>">
                                            <button class="counter__btn minus" type="button"></button>
                                            <input class="counter__input cart-counter__input" type="text" value="<?= esc_attr( $cart_item['quantity'] ); ?>" maxlength="3">
                                            <button class="counter__btn plus" type="button"></button>
                                        </div>
                                    </div>
                                    <div class="cart__wrapper-inner">
                                        <div class="cart__price">
                                            <?= wc_price( $cart_item['line_total'] ); ?>
                                        </div>
                                        <div class="cart__delete">Видалити</div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="cart__btn">
                        <div class="cart__price">
                            Загальна ціна: 
                            <span class="cart__price-currency"><?= wc_price( WC()->cart->get_cart_contents_total() ); ?></span>
                        </div>
                        <a class="cart__link" href="/checkout/">Оформити замовлення</a>
                    </div>

                <?php else : ?>
                    <p class="cart__empty">Поки що немає товару в магазині ...</p>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php
}





function bredcrumbs()
{
?>
  <div data-aos="fade-right" class="top">
    <div class="container">
      <div class="bredcrumbs">
        <ul class="bredcrumbs__list">

          <li class="bredcrumbs__item">
            <a class="bredcrumbs__link" href="<?php echo esc_url(home_url()); ?>">Головна</a>
          </li>
          <li class="bredcrumbs__item">
            <span class="bredcrumbs__separator">/</span>
          </li>

          <?php

          if (function_exists('is_product') && is_product()) {
            global $post;
            $product = wc_get_product($post->ID);

            if ($product) {
              $terms = wp_get_post_terms($product->get_id(), 'product_cat');

              if (! empty($terms) && ! is_wp_error($terms)) {
                $last_term = end($terms);
                echo '<li class="bredcrumbs__item">';
                echo '<a class="bredcrumbs__link" href="' . esc_url(get_term_link($last_term)) . '">' . esc_html($last_term->name) . '</a>';
                echo '</li>';
                echo '<li class="bredcrumbs__item"><span class="bredcrumbs__separator">/</span></li>';
              }

              echo '<li class="bredcrumbs__item">';
              echo '<span class="bredcrumbs__current">' . esc_html(get_the_title()) . '</span>';
              echo '</li>';
            }
          } elseif (function_exists('is_woocommerce') && is_woocommerce()) {
            $title = woocommerce_page_title(false);
            echo '<li class="bredcrumbs__item"><span class="bredcrumbs__current">' . esc_html($title) . '</span></li>';
          } else {
            echo '<li class="bredcrumbs__item"><span class="bredcrumbs__current">' . esc_html(get_the_title()) . '</span></li>';
          }
          ?>
        </ul>
      </div>
    </div>
  </div>
<?
}





function title()
{
  if (function_exists('is_woocommerce') && is_woocommerce()) {
    echo woocommerce_page_title(false);
  } else {
    the_title();
  }
}



// 1️⃣  "feedback"
add_action('init', function () {
  $labels = [
    'name'          => 'Заявки',
    'singular_name' => 'Заявка',
    'menu_name'     => 'Заявки',
  ];

  $args = [
    'labels'        => $labels,
    'public'        => false,
    'show_ui'       => true,
    'capability_type' => 'post',
    'supports'      => ['title', 'editor'],
    'menu_icon'     => 'dashicons-email-alt',
  ];

  register_post_type('feedback', $args);
});




function send_feedback()
{
  check_ajax_referer('feedback_nonce', 'nonce'); // защита

  $name    = sanitize_text_field($_POST['fb_name'] ?? '');
  $phone   = sanitize_text_field($_POST['fb_phone'] ?? '');
  $comment = sanitize_textarea_field($_POST['fb_comment'] ?? '');

  if (!$name || !$phone || !$comment) {
    wp_send_json_error('Заполните все поля');
  }

  // -----------------------
  $post_id = wp_insert_post([
    'post_type'    => 'feedback',
    'post_title'   => $name,
    'post_content' => "Телефон: $phone\nСообщение: $comment",
    'post_status'  => 'publish',
  ]);

  if (!$post_id) {
    wp_send_json_error('Ошибка при добавлении в БД');
  }



  // ----------------- Telegram -----------------
  if (defined('BOT_TOKEN') && BOT_TOKEN !== '') {
    $chatId = '726820216'; // ← ваш chat_id (не токен!)

    $text = "Новая заявка с сайта:\n";
    $text .= "Имя: $name\n";
    $text .= "Телефон: $phone\n";
    $text .= "Сообщение:\n$comment";

    $url = "https://api.telegram.org/bot" . BOT_TOKEN . "/sendMessage?chat_id=$chatId&text=" . urlencode($text);

    $response = wp_remote_get($url);

    if (is_wp_error($response)) {
      error_log('Ошибка Telegram: ' . $response->get_error_message());
    }
  } else {
    error_log('Telegram бот токен не найден');
  }




  // 4️⃣ Gmail  SMTP
  $to      = 'vavinatoll@gmail.com';
  $subject = 'Новое сообщение с сайта';
  $body    = "Имя: $name\nТелефон: $phone\nСообщение:\n$comment";
  $headers = ['Content-Type: text/plain; charset=UTF-8'];

  $sent = wp_mail($to, $subject, $body, $headers);

  if ($sent) {
    wp_send_json_success('Сообщение успешно отправлено!');
  } else {
    wp_send_json_error('Письмо не отправлено, проверьте SMTP настройки.');
  }
}


add_action('wp_ajax_send_feedback', 'send_feedback');
add_action('wp_ajax_nopriv_send_feedback', 'send_feedback');


add_action('wp_enqueue_scripts', function () {
  wp_localize_script('fast-vid-script', 'feedback_ajax_obj', [
    'ajax_url' => admin_url('admin-ajax.php'),
    'nonce'    => wp_create_nonce('feedback_nonce')
  ]);
});



// 7️⃣ SMTP для Gmail
add_action('phpmailer_init', function ($phpmailer) {
  $phpmailer->isSMTP();
  $phpmailer->Host       = 'smtp.gmail.com';
  $phpmailer->SMTPAuth   = true;
  $phpmailer->Port       = 465;
  $phpmailer->Username   = GMAIL_USERNAME;
  $phpmailer->Password   = GMAIL_APP_PASSWORD;
  $phpmailer->SMTPSecure = 'ssl';
  $phpmailer->From       = GMAIL_USERNAME;
  $phpmailer->FromName   = 'Сайт loverflower';
});


add_action('wp_mail_failed', function ($wp_error) {
  error_log(print_r($wp_error, true));
});





// connection woocommerce
require get_template_directory() . '/inc/woocommerce.php';


//breadcrumb
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0);



// Отключаем стандартные бейджи Sale
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);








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
                    src="<?= esc_url(wp_get_attachment_image_url($related_product->get_image_id(), 'custom_335')); ?>"
                    loading="lazy"
                    alt="<?= esc_attr($related_product->get_name()); ?>" />
                </a>

                <p class="swiper__text"><?= esc_html($related_product->get_name()); ?></p>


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
<?  }










add_action('wp_ajax_custom_product_search', 'custom_product_search');
add_action('wp_ajax_nopriv_custom_product_search', 'custom_product_search');

function custom_product_search()
{
  $query = isset($_POST['query']) ? sanitize_text_field($_POST['query']) : '';

  if (!$query) {
    echo '<li class="categories__item">Пошуковий запит пустий</li>';
    wp_die();
  }

  $args = [
    'post_type' => 'product',
    's' => $query,
    'posts_per_page' => 10,
  ];

  $search = new WP_Query($args);

  if ($search->have_posts()) {
    while ($search->have_posts()) {
      $search->the_post();
      echo '<li class="categories__item">';
      echo '<a href="' . get_permalink() . '">' . get_the_title() . '</a>';
      echo '</li>';
    }
  } else {
    echo '<li class="categories__item">Товари не знайдено</li>';
  }

  wp_reset_postdata();
  wp_die();
}



add_image_size('custom_335', 255, 335, true);










add_action('init', function() {
    $cookie_name = 'wordpress_logged_in_' . COOKIEHASH;

    if (!isset($_COOKIE[$cookie_name]) && is_user_logged_in()) {
        // Полный выход пользователя
        wp_destroy_current_session();
        wp_clear_auth_cookie();
        wp_set_current_user(0);
    }
});



