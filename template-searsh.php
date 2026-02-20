<?php /* Template Name: searsh */ ?>




<?php get_header(); ?>



<? $query = isset($_GET['q']) ? sanitize_text_field($_GET['q']) : '';



$args = [
    'post_type' => 'product',
    'posts_per_page' => -1,
    's' => $query,
];

$products = new WP_Query($args);

?>


<body class="body-searsh">

    <main class="main__searsh">
        <?php cart() ?>
        <section data-aos="fade-left" data-aos-duration="2000" class="sersh__shop">
            <div data-aos="fade-right" class="top">
                <div class="container">
                    <? bredcrumbs() ?>
                </div>


            </div>

            <div class="container">
                <div class="sersh__product"> <span class="sersh__product-sersh">Результати пошуку:</span><span class="sersh__product-content"><?= esc_html($_GET['q']) ?></span>
                </div>


                <div class="categories__content">
                    <ul class="categories__items searsh__items">
                        <?php if ($products->have_posts()): ?>
                            <?php while ($products->have_posts()): $products->the_post();
                                global $product; ?>
                                <li class="categories__item">
                                    
                                    <a href="<?php the_permalink(); ?>">
                                        <?php
                                        // Выводим миниатюру товара с кастомным размером
                                        echo get_the_post_thumbnail(get_the_ID(), 'custom_315', ['class' => 'product-image']);
                                        ?>
                                        <h3 class="categories__name"><?php the_title(); ?></h3>
                                        <div class="price"><?php echo $product->get_price_html(); ?></div>
                                    </a>

                                </li>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php else: ?>
                            <li class="categories__item">
                                <p class="sersh__content-text">По данному запросу ничего не найдено.<br>
                                    Попробуйте еще раз или перейдите в каталог</p>
                                <a class="sersh__link home__link" href="/catalog/">В каталог</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
        </section>
    </main>
</body>

<?php get_footer(); ?>