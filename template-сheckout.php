<?php /*Template name: сheckout*/ ?>



<?php cart();


$cart = WC()->cart;
$items = $cart->get_cart();  ?>

<body class="body-payment">
    <? get_header(); ?>
    <main>
        <?php cart(); ?>
        <section class="сheckout" style="background-image: url(<?= get_template_directory_uri(); ?>/assets/img/checkout/сheckout.png)">
            <div data-aos="fade-right" class="top">
                <div class="container">
                    <? bredcrumbs() ?>
                    <div class="top__wrapper">
                        <h2 class="title title__l"><span>Оформлення</span><span>Замовлення</span></h2>

                    </div>
                </div>
            </div>


            <div class="container">
                <div class="сheckout__wrapper-box">
                    <form class="form сheckout__form" action="/payment/">
                        <div class="сheckout__title">Оформлення замовлення</div>
                        <div class="form__sub-title">Контактні дані</div>
                        <ul class="сheckout__items сheckout__contact">
                            <li class="сheckout__item form__box">
                                <span class="form__input-name">Ваше ім'я*</span>
                                <input
                                    class="form__input input__name"
                                    type="text"
                                    placeholder="Введіть Ваше ім'я" required />
                            </li>
                            <li class="сheckout__item form__box">
                                <span class="form__input-name">Ваш телефон*</span>
                                <input
                                    class="form__input phone__tell"
                                    type="tel"
                                    placeholder="+38" required />






                            </li>
                            <li class="сheckout__item form__box">
                                <span class="form__input-name">Ваш e-mail*</span>
                                <input
                                    class="form__input input__mail"
                                    type="email"
                                    placeholder="Введіть вашу пошту" required />
                            </li>


                            <li class="сheckout__item form__box">
                                <span class="form__input-name">Коментар до замовлення</span>
                                <input
                                    class="form__input input__user-name"
                                    type="text"
                                    placeholder="Примітки до вашого замовлення, особливі побажання для відділу доставки." />
                            </li>
                        </ul>
                        <div class="form__sub-title">Доставка</div>
                        <ul class="сheckout__items сheckout__delivery">
                            <li class="сheckout__item сheckout__del">
                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="delivery"
                                        value="pickup" required />

                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">Самовивіз</span>
                                </label>

                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="delivery"
                                        value="delivery" required />
                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">Доставка кур'єром</span>
                                </label>
                            </li>

                            <li class="checkout__item form__box">
                                <span class="form__input-name">Місто*</span>
                                <input
                                    class="form__input input__city"
                                    type="text"
                                    placeholder="Введіть місто"
                                    required
                                    id="city-input"
                                    value="Київ"
                                    autocomplete="off" />
                                <ul id="city-suggestions" class="suggestions-list"></ul>
                            </li>


                            <li class="сheckout__item form__box item__pickup">
                                <span class="form__input-name">Вулиця*</span>
                                <input
                                    class="form__input input__street"
                                    type="text"
                                    placeholder="Введіть вулицю" required />
                            </li>

                            <li class="сheckout__item form__box сheckout__item-boxs item__pickup">
                                <div class="сheckout__item-box">
                                    <span class="form__input-name">Корп/стр*</span>
                                    <input
                                        class="form__input input__mail"
                                        type="text"
                                        placeholder="Корп/стр" required />
                                </div>
                                <div class="сheckout__item-box">
                                    <span class="form__input-name">Будинок*</span>
                                    <input
                                        class="form__input input__mail"
                                        type="text"
                                        placeholder="Будинок" required />
                                </div>
                                <div class="сheckout__item-box">
                                    <span class="form__input-name">Кв/офіс*</span>
                                    <input
                                        class="form__input input__mail"
                                        type="text"
                                        placeholder="Кв/офіс" required />
                                </div>
                            </li>
                            <li class="сheckout__item form__box">
                                <div class="сheckout__item-box">
                                    <div class="form__input-name">Час доставки*</div>
                                    <span class="form__input-data">ГОДИНА / ХВИЛИНА / ЧИСЛО</span>
                                    <input
                                        class="form__input input__time"
                                        required
                                        placeholder="__/__/__" />
                                </div>
                            </li>
                        </ul>
                        <div class="form__sub-title">Оплата</div>
                        <ul class="сheckout__items сheckout__payment">
                            <li class="сheckout__item">
                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="payment"
                                        value="card" required />
                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">Банківська картка</span>
                                </label>

                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="payment"
                                        value="cash" required />
                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">Готівка</span>
                                </label>

                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="payment"
                                        value="applepay" required />
                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">Apple Pay</span>
                                </label>

                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="payment"
                                        value="googlepay" required />
                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">Google Pay</span>
                                </label>

                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="payment"
                                        value="crypto" required />
                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">Криптовалюта</span>
                                </label>

                                <label>
                                    <input
                                        class="form__input-radio"
                                        type="radio"
                                        name="payment"
                                        value="bank" required />
                                    <span class="form__radio-custom"></span>
                                    <span class="form__name-radio">З розрахункового рахунку</span>
                                </label>
                            </li>
                        </ul>
                        <div class="form__sub-title">Промокод</div>
                        <ul class="сheckout__items сheckout__promo">
                            <li class="сheckout__item">
                                <div class="сheckout__wrapper">
                                    <input
                                        class="input__name сheckout__item-promo"
                                        type="text"
                                        placeholder="Промокод" />
                                    <button class="сheckout__btn">Застосувати</button>
                                </div>
                                <div class="сheckout__inner">
                                    <div class="сheckout__total">
                                        <span>Загальна сума замовлення</span>


                                        <div class="сheckout__content-box">

                                            <span class="сheckout__total-price cart__price-currency"><?php echo WC()->cart->get_cart_contents_total(); ?></span>
                                            <span class="сheckout__total-sum">₴</span>
                                        </div>

                                    </div>

                                    <div class="сheckout__total-discount">
                                        <span>Знижка = </span>
                                        <span class="сheckout__discount">0</span>
                                    </div>
                                    <div class="сheckout__total-delivery">
                                        <span> Доставка = </span>
                                        <span class="сheckout__delivery">0</span>
                                    </div>
                                    <div class="сheckout__inner-box">
                                        <button class="сheckout__paymentbtn">До оплати</button>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </form>

                    <div class="basket">
                        <div class="basket__title">Ваше замовлення:</div>
                        <ul class="basket__items ">
                            <?php foreach ($items as $cart_item_key => $cart_item) :
                                $product = $cart_item['data'];
                            ?>
                                <li class="basket__item cart__item" data-product-id="<?= esc_attr($product->get_id()); ?>">
                                    <div class="basket__box">
                                        <img
                                            class="basket__image"
                                            src="<?= wp_get_attachment_image_url($product->get_image_id(), 'thumbnail'); ?>"
                                            alt="<?= esc_attr($product->get_name()); ?>" />

                                        <div class="basket__wrapper">
                                            <div class="basket__sub-title"><?= esc_html($product->get_name()); ?></div>
                                            <div class="counter" data-qty="<?= esc_html($quantity); ?>">
                                                <button class="counter__btn minus" type="button"></button>
                                                <input class="counter__input cart-counter__input" value="<?= esc_html($cart_item['quantity']); ?>" maxlength="3">
                                                <button class="counter__btn plus" type="button"></button>
                                            </div>
                                        </div>

                                        <div class="basket__wrapper-inner">
                                            <!-- Сумма за товар без валюты -->
                                            <div class="basket__content-inner">
                                                <div class="basket__prace__wrapper">
                                                    <div class="basket__prace"> <?php
                                                                                $quantity = $cart_item['quantity'];
                                                                                $price = $product->get_sale_price() ? $product->get_sale_price() : $product->get_price();
                                                                                $total = $quantity * $price;
                                                                                echo wc_price($total);
                                                                                ?></div>
                                                    <span class="basket__currency">₴</span>
                                                </div>
                                                <div class="basket__delete cart__delete">Видалити</div>
                                            </div>
                                        </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="basket__price">
                            <p>Попередній підсумок:</p>
                            <span class="cart__price-currency"><?php echo WC()->cart->get_cart_contents_total(); ?></span>
                            <span class="cart__price-total">₴</span>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php get_footer(); ?>
</body>