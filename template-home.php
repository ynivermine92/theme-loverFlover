<?php /*Template name: home*/ ?>

<?php
$footer = get_field('footer', 'option');
$global = get_field('global__group', 'option');
$main = get_fields($post_id);

?>


<body class="main__body main__home">

    <?php get_header(); ?>

    <!-- Main Page -->
    <main class="main-home">

        <?php cart() ?>

        <section class="home" style="background-image: url('<?= get_template_directory_uri(); ?>/assets/img/home/home.jpg');">



            <div class="home__wrapper">
                <div class="conanter">
                    <h1 data-aos="flip-up" data-aos-duration="2000" class="home__title title">
                        <?= esc_html($main['home']['home__title']) ?>
                    </h1>
                    <p data-aos="flip-up" data-aos-duration="2000" class="home__text">
                        <?= esc_html($main['home']['home__sub-title']) ?>
                    </p>
                    <div data-aos="flip-up" data-aos-duration="2000" class="home__box">
                        <a class="home__link" href="<?= esc_url(get_permalink(wc_get_page_id('shop'))); ?>"> <?= esc_html($main['home']['home__btn']['title']) ?></a>
                    </div>
                </div>
            </div>

            <div data-aos="fade-left" data-aos-duration="2000" class="sidebar">
                <div class="sidebar__wrapper">
                    <div class="sidebar__box">
                        <a class="sidebar__link" href="#"><?= esc_html($footer['footer__email']) ?></a>
                        <span class="sidebar__text">Доставка 24/7 за домовленістю з оператором
                        </span>
                    </div>
                    <div class="sidebar__box">
                        <p class="sidebar__link"><?= esc_html($footer['footer__street']) ?></p>
                        <span> <?= esc_html($global['global__group-schedule']) ?></span>
                    </div>
                    <div class="sidebar__cocial-wrapper">
                        <ul class="sidebar__cocial-items">
                            <li class="sidebar__cocial-item">
                                <a class="sidebar__cocial-link" href="#">
                                    <svg class="sidebar__cocial-svg">
                                        <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/sea.svg#sea"></use>
                                    </svg>
                                </a>
                            </li>
                            <li class="sidebar__cocial-item">
                                <a class="sidebar__cocial-link" href="#">
                                    <svg class="sidebar__cocial-svg">
                                        <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/web.svg#web"></use>
                                    </svg>
                                </a>
                            </li>
                            <li class="sidebar__cocial-item">
                                <a class="sidebar__cocial-link" href="#">
                                    <svg class="sidebar__cocial-svg">
                                        <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/tell.svg#tell"></use>
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="sidebar__inner">
                        <a class="sidebar__link" href="tel:+3805291136969">+380 (29) 113-69-69</a>
                        <div class="sidebar__inner-box">
                            <svg class="tell">
                                <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/phone.svg#phone"></use>
                            </svg>
                            <a class="sidebar__link" href="#"> замовити дзвінок </a>
                        </div>
                        <div class="sidebar__cart-box cart-user">
                            <a href="#">
                                <svg class="cart__svg">
                                    <use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sidebar/cart.svg#cart"></use>
                                </svg>
                            </a>
                            <div class="sidebar__cart-sum"><?php echo WC()->cart->get_cart_contents_count(); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="catalog">
            <div class="container">
                <div data-aos="fade-left" class="catalog__wrapper">

                    <?php
                    foreach ($main['katalog'] as $index => $section) {
                    ?>
                        <div class="catalog__box">

                            <? if ($index === 0) {
                            ?>
                                <h2 class="catalog__title title">
                                    <?= esc_html($section['katalog__title']) ?>
                                </h2>
                                <p class="catalog__text text">
                                    <?= esc_html($section['katalog__text']) ?>
                                </p>

                                <p class="catalog__text text">
                                    <?= esc_html($section['katalog__text-p']) ?>
                                </p>
                            <?
                            } else {
                            ?>
                                <h3 class="catalog__title title">
                                    <?= esc_html($section['katalog__title']) ?>
                                </h3>
                                <ul class="catalog__items">
                                    <?
                                    foreach ($section['katalog__items'] as $item) {
                                    ?><li class="catalog__item">
                                            <?= esc_html($item['katalog__item']) ?>
                                        </li> <?
                                            }
                                        }
                                                ?>
                                </ul>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </section>


        <section data-aos="fade-right" class="popular categories">
            <div class="container">
                <div class="popular__wrapper">
                    <h2 class="title title__l">
                        <span class="popular__top"><?= esc_html($main['popular']['popular__title-first']) ?></span>
                        <span class="popular__side"><?= esc_html($main['popular']['popular__title-last']) ?></span>
                    </h2>
                    <p class="popular__sub-title">Улюблені композиції наших клієнтів</p>
                </div>
            </div>

            <div class="popular__inner slider-popular">
                <div class="container">
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            <?php
                            // Получаем все категории
                            $categories = get_terms([
                                'taxonomy'   => 'product_cat',
                                'hide_empty' => true,
                            ]);

                            if (!empty($categories) && !is_wp_error($categories)) {
                                foreach ($categories as $category) {

                                    // Берём по 3 товара из каждой категории
                                    $args = [
                                        'post_type'      => 'product',
                                        'posts_per_page' => 8,
                                        'tax_query'      => [
                                            [
                                                'taxonomy' => 'product_cat',
                                                'field'    => 'slug',
                                                'terms'    => $category->slug,
                                            ],
                                        ],
                                    ];

                                    $loop = new WP_Query($args);

                                    if ($loop->have_posts()) :
                                        while ($loop->have_posts()) : $loop->the_post();
                                            global $product; ?>

                                            <div class="swiper-slide categories__item">
                                                <a class="categories__cart" href="<?php the_permalink(); ?>">
                                                    <?php echo get_the_post_thumbnail(get_the_ID(), 'custom_335', ['loading' => 'lazy']); ?>

                                                    <span class="categories__name"><?php the_title(); ?></span>
                                                    <span class="categories__price"><?php echo $product->get_price_html(); ?></span>
                                                </a>

                                                <a class="categories__link"
                                                    href="<?= esc_url(add_query_arg('add-to-cart', $product->get_id(), home_url())); ?>">
                                                    В КОШИК
                                                </a>
                                            </div>

                            <?php endwhile;
                                    endif;
                                    wp_reset_postdata();
                                }
                            }
                            ?>
                        </div>

                        <a class="swiper__link" href="/catalog/">
                            <?= esc_html($main['popular']['popular__link']['title'] ?? 'Каталог'); ?>
                            <svg class="swiper__link-arrow">
                                <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/popular/arrow.svg#arrow"></use>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="swiper-button-prev">
                    <img src="<?= get_template_directory_uri(); ?>/assets/img/popular/left.png" alt="">
                </div>
                <div class="swiper-button-next">
                    <img src="<?= get_template_directory_uri(); ?>/assets/img/popular/left.png" alt="">
                </div>
            </div>
        </section>


        <section data-aos="fade-right" class="order">
            <div class="order__flower">
                <img class="order__flower-image" src="<?= get_template_directory_uri(); ?>/assets/img/order/order.png" alt="#" />
            </div>
            <div class="container">
                <h2 class="title title__r">
                    <span>ЯК ЗРОБИТИ </span>
                    <span>ЗАМОВЛЕННЯ</span>
                </h2>
                <ul class="order__items">
                    <? foreach ($main['order']['order__box'] as $item) {
                    ?>
                        <li class="order__item">
                            <span class="order__sub"><?= esc_html($item['order__box-nuber']) ?></span>
                            <p class="order__text">
                                <?= esc_html($item['order__box-text']) ?>
                            </p>
                        </li>
                    <?
                    }
                    ?>
                    <li class="order__item">
                        <img class="order__image" src="<?= get_template_directory_uri(); ?>/assets/img/order/lover.png" alt="#" />
                    </li>
                </ul>
            </div>
        </section>

        <section data-aos="fade-left" class="special">
            <div class="container">
                <div class="special__wrapper">
                    <?

                    ?>
                    <h2 class="special__title title">
                        <span><?= esc_html($main['special']['special__title-first']) ?></span>
                        <div class="special__inner-box">
                            <span class="special__border"></span>
                            <span><?= esc_html($main['special']['special__title-last']) ?></span>
                        </div>
                    </h2>
                    <div data-da=".special__wrapper-box, 1130" class="special__box">
                        <a data-fancybox="special" href="<?= esc_url($main['special']['special__image-first']['url']); ?>">
                            <img
                                class="special__box-image"
                                src="<?= esc_url($main['special']['special__image-first']['url']); ?>"
                                loading="lazy"
                                alt="special-image" />
                        </a>
                    </div>
                </div>
                <div class="special__inner">
                    <div class="special__box special__box-wrapper">
                        <p class="special__box-text">
                            <?= esc_html($main['special']['special__text']) ?>
                        </p>
                        <ul class="special__itmes">

                            <?php foreach ($main['special']['special__items'] as $index => $item) {
                                if ($index !== count($main['special']['special__items']) - 1) {
                            ?>
                                    <li class="special__item">
                                        <p class="special__box-text">
                                            <?= esc_html($item['special__item']) ?>
                                        </p>
                                    </li>
                                <?
                                } else {
                                ?>
                                    <li class="special__item">
                                        <img
                                            class="special__arrow"
                                            src="<?= get_template_directory_uri(); ?>/assets/img/special/arrow.png"
                                            loading="lazy"
                                            alt="special-image" />
                                        <a class="special__link" href="<?= esc_url(get_permalink(wc_get_page_id('shop'))); ?>">
                                            КАТАЛОГ
                                        </a>
                                    </li>
                            <?
                                }
                            }
                            ?>
                        </ul>
                    </div>

                    <div class="special__wrapper-box">
                        <?php foreach ($main['special']['special__mages'] as $item) {
                        ?>
                            <div class="special__box">
                                <a data-fancybox="special" href="<?= esc_url($item['special__mage']['url']); ?>">
                                    <img
                                        class="special__box-image"
                                        src="<?= esc_url($item['special__mage']['url']); ?>"
                                        loading="lazy"
                                        alt="special-image" />
                                </a>
                            </div>
                        <?
                        }
                        ?>

                    </div>
                </div>
            </div>
        </section>

        <section data-aos="fade-right" class="questions">

            <div class="questions__inner">
                <div class="container">
                    <div class="questions__wrapper">
                        <h2 class="title title__l">
                            <span><?= esc_html($main['qustion']['qustion__title-first']); ?> </span>
                            <span><?= esc_html($main['qustion']['qustion__title-last']); ?> </span>
                        </h2>
                        <div class="questions__box">
                            <div class="questions__box-box">
                                <div class="questions__box-text">
                                    <?= esc_html($main['qustion']['qustion__text']); ?>
                                </div>
                            </div>

                            <form class="questions__form" method="POST">
                                <input name="fb_name"
                                    class="questions__input questions__input-name"
                                    placeholder="ім'я"
                                    type="text" required />
                                <input name="fb_phone"
                                    class="questions__input questions__input-tell phone__input"
                                    placeholder="+3 (977) 777-77-77"
                                    type="tel" required />
                                <textarea name="fb_comment"
                                    name="text"
                                    class="questions__textarea"
                                    placeholder="Ваш коментар"></textarea>
                                <button type="submit" name="fb_submit" class="questions__form-btn questions__form-link">відправити</button>
                            </form>

                            <div class="questions___model-wrapper">
                                <h2 class="questions___model-title">Дякую за запит! Ми зв’яжемося з вами протягом 15 хвилин.</h2>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/home/clock.png" alt="Годинник" />

                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="social">
            <div class="container">
                <div data-aos="zoom-in-right" class="social__wrapper">
                    <div class="social__inner">
                        <ul class="social__items">

                            <?
                            /*     echo '<pre>';
                            print_r($main['social']);
                            echo '</pre>'; */

                            ?>


                            <?php foreach ($main['social'] as $item) {
                            ?>
                                <li class="social__item">
                                    <a data-fancybox="social" href="<?= esc_url($item['qustion__image']['url']); ?>">
                                        <img
                                            class="special__box-image"
                                            src="<?= esc_url($item['qustion__image']['url']); ?>"
                                            loading="lazy"
                                            alt="social-image" />
                                    </a>
                                </li>
                            <?

                            }
                            ?>



                        </ul>
                    </div>
                    <div class="social__box">
                        <div class="social__box-wrapper">
                            <img src="<?= get_template_directory_uri(); ?>/assets//img/social/social-signature.png" alt="" />
                        </div>
                        <ul class="social__items">
                            <li class="social__item">
                                <a class="social__item-link" href="#">
                                    <svg class="social__item-svg sidebar__cocial-svg">
                                        <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/sea.svg#sea"></use>
                                    </svg>
                                </a>
                            </li>
                            <li class="social__item">
                                <a class="social__item-link" href="#">
                                    <svg class="social__item-svg sidebar__cocial-svg">
                                        <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/web.svg#web"></use>
                                    </svg>
                                </a>
                            </li>
                            <li class="social__item">
                                <a class="social__item-link" href="#">
                                    <svg class="social__item-svg sidebar__cocial-svg">
                                        <use xlink:href="<?= get_template_directory_uri(); ?>/assets/img/sidebar/tell.svg#tell"></use>
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php get_footer(); ?>


</body>