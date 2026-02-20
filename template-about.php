<?php /*Template name: about*/ ?>

<? $main = get_fields($post_id); ?>


<?php get_header(); ?>

<body class="body-about">

    <main>
        <?php cart() ?>


        <section data-aos="fade-left" data-aos-duration="2000" class="about">
            <div data-aos="fade-right" class="top">
                <div class="container">
                    <? bredcrumbs() ?>
                    <div class="top__wrapper">

                        <h1 class="title title__l"><span></span><span><?= the_title() ?>
                            </span>
                        </h1>

                    </div>
                </div>
            </div>

            <div class="container">
                <div class="about__wrapper">
                    <div class="about__box">
                        <h2 class="about__title title"><?= esc_html($main['about__titlle-first']) ?> <br /><?= esc_html($main['about__title-last']) ?> </h2>
                        <div class="about__box-wrapper">
                            <h4 class="about__sub-title">
                                <?= esc_html($main['about__text']) ?>
                            </h4>
                            <p class="about__text">
                                <?= esc_html($main['about__p']) ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="about__wrapper about__guarant">
                    <h2 class="about__title title"><?= esc_html($main['about__main-title']) ?></h2>
                    <p class="about__text">
                        <?= esc_html($main['about__guarent-text']) ?>
                    </p>
                </div>

                <div class="about__wrapper">
                    <h2 class="about__title title about__wchoice">
                        <?= esc_html($main['about__guarent-textfirst']) ?> <br />
                        <?= esc_html($main['about__guarent-titlesecond']) ?><br />
                        <?= esc_html($main['about__guarent-textlast']) ?>
                    </h2>
                    <ul class="about__items">

                        <? foreach ($main['abaut__wholice-for'] as $item) {
                        ?>

                            <li class="about__item">
                                <p class="about__text">
                                  <?= esc_html($item['abaut__wholice-text']) ?>
                                </p>
                            </li>
                        <?
                        }  ?>
                    </ul>
                </div>

                <div class="about__wrapper">
                    <h2 class="about__title title">
                        <?= esc_html($main['abaut__advertising-title']) ?>
                    </h2>
                    <p class="about__text">
                        <?= esc_html($main['abaut__advertising-text']) ?>
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>

<?php get_footer(); ?>