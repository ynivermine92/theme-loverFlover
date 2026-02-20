<?php /*Template name: faq*/ ?>

<? $main = get_fields($post_id); ?>


<?php get_header(); ?>

<body class="body-faq">

    <main class="main__faq">
        <?php cart() ?>
        <section data-aos="fade-left" data-aos-duration="2000" class="faq">
            <div data-aos="fade-right" class="top">
                <div class="container">
                    <? bredcrumbs() ?>
                    <div class="top__wrapper">

                        <h1 class="title title__l">
                            <span></span>
                            <span><?php the_title(); ?></span>
                        </h1>

                    </div>
                </div>
            </div>

            <div class="container">
                <!-- Accordion -->
                <div id="accordion1" class="accordion">
                    <? foreach ($main['foq__for'] as $item) {
                    ?>

                        <div class="accordion__item">
                            <div class="accordion__item-trigger">
                                <div class="trigger__text">
                                    <?= esc_html($item['foq__sub-title']) ?>
                                </div>
                                <div class="trigger__img">
                                    <span class="trigger__line-1"></span>
                                    <span class="trigger__line-2"></span>
                                </div>
                            </div>
                            <div class="accordion__item-content">
                                <div class="content__text">
                                    <?= esc_html($item['foq__text']) ?>
                                </div>
                            </div>
                        </div>
                    <?
                    }  ?>

                </div>
        </section>
    </main>
</body>

<?php get_footer(); ?>