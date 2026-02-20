<?php /*Template name: е*/ ?>

<? $main = get_fields($post_id); ?>




<body class="body__delivery">
    <?php get_header(); ?>
    <main>
        <?php cart() ?>
        <section data-aos="fade-left" data-aos-duration="2000" class="delivery">



            <div data-aos="fade-right" class="top">
                <div class="container">
                    <? bredcrumbs() ?>
                    <div class="top__wrapper">
                        <h1 class="title title__l"><span><?= esc_html($main['delivery__first-title']) ?></span><span><?= esc_html($main['delivery__last-title']) ?></span>
                        </h1>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="delivery__sub-title"><?= esc_html($main['delivery__sub-title']) ?></div>
                <p class="delivery__text delivery__p delivery__text-p">
                    <?= esc_html($main['delivery__text']) ?>
                    <span> <?= esc_html($main['delivery__client']) ?></span>
                </p>

                <div class="delivery__sub-title experience__sub-title">
                    <?= esc_html($main['delivery__itmes-title']) ?>
                </div>
                <ul class="delivery__items experience__items">
                    <? foreach ($main['delivery__items'] as $item) {
                    ?>

                        <li class="experience__item">
                            <p class="experience__item-text">
                                <?= esc_html($item['delivery__item']) ?>
                            </p>
                        </li>
                    <?
                    }  ?>
                </ul>

                <div class="delivery__wrapper delivery__cost">
                    <div class="delivery__sub-title"><?= esc_html($main['delivery__wrapper-title']) ?></div>
                    <? foreach ($main['delivery__wrapper'] as $item) {
                    ?>
                        <div class="delivery__box">
                            <div class="delivery__name"><?= esc_html($item['delivery__wrapper-name']) ?></div>
                            <p class="delivery__text">
                                <?= esc_html($item['delivery__wrapper-prace']) ?>
                                <span> <?= esc_html($item['delivery__wrapper-sum']) ?></span>
                            </p>
                        </div>
                    <?
                    } ?>


                </div>
                <div class="delivery__wrapper delivery__condition">

                    <div class="delivery__sub-title"><?= esc_html($main['delivery__conditions-title']) ?></div>
                    <? foreach ($main['delivery__conditions'] as $item) {
                    ?>
                        <div class="delivery__box">
                            <p class="delivery__text">
                                <?= esc_html($item['delivery__conditions-text']) ?>
                                <span> <?= esc_html($item['delivery__conditions-subtext']) ?></span>
                            </p>
                        </div>
                    <?
                    } ?>




                </div>

                <div class="delivery__wrapper delivery__additionally">
                    <div class="delivery__inner">
                        <div class="delivery__sub-title"><?= esc_html($main['delivery__additionally-title']) ?></div>

                        <p class="delivery__text">
                            <?= esc_html($main['delivery__additionally-text']) ?>
                        </p>
                        <p class="delivery__text">
                            <?= esc_html($main['delivery__additionally-time']) ?>
                        </p>
                        <p class="delivery__text">
                            <?= esc_html($main['delivery__additionally-delivery']) ?>
                        </p>
                        <div class="delivery__box">
                            <p class="delivery__text">
                                <?= esc_html($main['delivery__additionally-viave']) ?>
                            </p>
                        </div>
                        <div class="delivery__box">
                            <p class="delivery__text">
                                <?= esc_html($main['delivery__additionally-repit']) ?>
                            </p>
                        </div>
                        <div class="delivery__box">
                            <p class="delivery__text">
                                <?= esc_html($main['delivery__additionally-cansle']) ?>
                            </p>
                        </div>
                        <div class="delivery__wrapper-box">
                            <p class="delivery__text">
                                <?= esc_html($main['delivery__additionally-torder']) ?>
                            </p>

                            <a class="delivery__link" href="<?= esc_url($main['delivery__additionally-tell']['url']) ?>">
                                <?= esc_html($main['delivery__additionally-tell']['title']) ?>
                            </a>

                        </div>

                        <div class="delivery__return">
                            <div class="delivery__sub-title"> <?= esc_html($main['delivery__return-title']) ?></div>
                            <? foreach ($main['delivery__return'] as $item) {
                            ?>
                                <p class="delivery__text">
                                    <?= esc_html($item['delivery__return-text']) ?>
                                </p>
                            <?
                            } ?>


                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
</body>

<?php get_footer(); ?>