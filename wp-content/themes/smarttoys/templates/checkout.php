<?php
/*
 Template Name: Оплата
 */
get_header();
?>
<main class="main">
    <div class="container">
        <div class="checkout_page">
            <h1> Оформление заказа</h1>
    
            <form class="chackout_page__data">
    
                <div class="checkout_left checkout_column">
                    <h3>Детали оплаты</h3>
                    <div class="checkout_name">
                        <input required type="text" id="firstName" name="firstName" placeholder="Ваше имя">
                        <input required type="text" id="lastName" name="lastName" placeholder="Ваша фамилия">
                    </div>
                    <div>
                        <label for="phoneNumber">Номер телефона:</label>
                        <input required type="text" id="phoneNumber" name="phoneNumber" class="tel" placeholder="Введите номер телефона">
                        
                        <label for="phoneNumber">Номер телефона:</label>
                        <input type="email" id="email" name="email" placeholder="Введите email">
                        
                        <label for="address">Адрес:</label>
                        <input type="text" id="address" name="address" placeholder="Номер дома и название улицы">
    
                        <label for="address">Город:</label>
                        <input type="text" id="address" name="address" placeholder="город Ташкент">
    
                        <label for="address">Область / район:</label>
                        <input type="text" id="address" name="address" placeholder="Чиланзарский р-н">
    
                        <label for="orderNote">Примечание к заказу:</label>
                        <textarea id="orderNote" name="orderNote" placeholder="Введите примечание к заказу"></textarea>
    
                        
                    </div>
                </div>
    
                <div class="checkout_right checkout_column">
                    <h2>Ваш заказ</h2>
    
                    <div class="checkout_order">
                        <div class="checkout_order__column">
                            <p>Товар</p>
                            <p>Стоимость</p>
                        </div>
    					<?php
    					$total = 0;
    					$cart_items = WC()->cart->get_cart();
    					foreach ($cart_items as $cart_item) {
    					    $product = wc_get_product($cart_item['product_id']);
    					    $total += $product->get_price() * $cart_item['quantity'];
    					    
					    ?>
                        <div class="checkout_product">
                            <p><?=$product->get_name() . ' x ' . $cart_item['quantity']?></p>
                            <p><?=$product->get_price() * $cart_item['quantity']?></p>
                        </div>
					    <?php
    					}
    					?>
                    </div>
                    <div class="checkout_order__price">
                        <p>Общая сумма</p>
                        <div class="checkout_price">
                            <p><?=$total?></p>
                        </div>
                    </div>
                    <div class="checkout_payment">
                        <p class="checkout_payment_title">Метод оплаты</p>
                        <?php
                            $payment_gateways = WC()->payment_gateways->payment_gateways();
                            foreach ($payment_gateways as $gateway_id => $gateway) {
                                if(!$gateway->is_available())
                                    continue;
                            ?>
                                <label>
                                    <input checked type="radio" name="option" value="<?=$gateway_id?>">
                                    <div class="payment_desc">
                                    <p><?=$gateway->get_title()?></p>
                                    <img src="<?=$gateway->icon?>" alt="">
                                    </div>
                                </label>
                            <?php
                            }
                        ?>
                    </div>
    
                    <div class="order_subtitle">
                        Ваши личные данные будут использоваться для обработки ваших заказов, упрощения вашей работы с сайтом и для других целей, описанных в нашей <a style="color: var(--blue-accent-color);" href="<?=get_page_link(3)?>" target="_blank">политика конфиденциальности</a>.
                    </div>
    
                    <button class="order_submission">Подтвердить</button>
                </div>
                
            </form>
    
        </div>
    </div>
</main>
<?php
get_footer('catalog');
?>