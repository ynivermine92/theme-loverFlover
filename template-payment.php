<?php /*Template name: payment*/ ?>



<?php cart();


$cart = WC()->cart;
$items = $cart->get_cart();  ?>

<body class="body-payment">
    <? get_header(); ?>
    <main>

        <section data-aos="fade-left" data-aos-duration="2000" class="payment">
            <section data-aos="fade-right" class="top">
                <div class="container">
                    <div class="top__wrapper">
                        <h2 class="title title__r">
                            <span>Оплата пройшла </span><span>успішно!</span>
                        </h2>
                        <div class="top__box"></div>
                    </div>
                </div>
            </section>

            <div class="container">
                <div class="payment__wrapper">
                    <p class="payment__text payment__number">
                        Ваш номер замовлення – 395808599
                    </p>

                    <p class="payment__text">
                        Дякую за замовлення! <br />
                        Ви отримаєте повідомлення про статус вашого замовлення
                    </p>

                    <a class="payment__link" href="/">на головну</a>
                </div>
            </div>
        </section>
    </main>
    <?php get_footer(); ?>
</body>