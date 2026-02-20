<?php /*Template name: contact*/ ?>

<? $main = get_fields($post_id); ?>



<?php
/* Template name: contact */

$main = get_fields(get_the_ID());
?>

<body class="body-contact">
    <? get_header(); ?>
    <main>
        <?php cart(); ?>

        <section data-aos="fade-left" data-aos-duration="2000" class="contact">

            <div data-aos="fade-right" class="top">
                <div class="container">
                    <?php bredcrumbs(); ?>
                    <div class="top__wrapper">
                        <h1 class="title title__l">
                            <span></span>
                            <span><?php the_title(); ?></span>
                        </h1>
                    </div>
                </div>
            </div>

            <div class="container">
                <ul class="experience__items">
                    <?php foreach ($main['contact'] as $item) { ?>
                        <li class="experience__item">
                            <span class="experience__item-sub-title" style="min-height: 42px">
                                <?= esc_html($item['contact__sub-title']) ?>
                            </span>

                            <?php if ($item['contact__text']) { ?>
                                <p class="experience__item-text">
                                    <?= esc_html($item['contact__text']) ?>
                                </p>
                            <?php } ?>

                            <?php if (!empty($item['contact__link']['url'])) { ?>
                                <a class="contact__link" href="<?= esc_url($item['contact__link']['url']) ?>">
                                    <?= esc_html($item['contact__link']['title']) ?>
                                </a>
                            <?php } ?>

                            <p class="experience__item-text"><?= esc_html($item['contact__p']) ?></p>
                        </li>
                    <?php } ?>
                </ul>


                <div class="contact__map">
                    <div class="contact__map-title">відправити</div>
                    <iframe
                        width="100%"
                        height="450"
                        style="border: 0"
                        loading="lazy"
                        allowfullscreen
                        src="https://www.google.com/maps?q=вулиця+Київ,+Київ&output=embed&z=11&hl=uk">
                    </iframe>
                </div>
            </div>
        </section>
    </main>
    <?php get_footer(); ?>
</body>