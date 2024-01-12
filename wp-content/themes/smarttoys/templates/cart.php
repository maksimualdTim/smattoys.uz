<?php
/**
 * Template Name: Корзина
 *
 */
get_header();
?>
<main class="main">
	<div class="container">
        <h3 class="category__title">
            <span><?=pll__('Корзина с товарами')?></span>
        </h3>
        <?php
            if (WC()->cart->is_empty()):
        ?>
        <div class="empty_cart">
        	<div class="empty_cart__image">
        		<img src="<?=get_template_directory_uri()?>/assets/img/empty_cart.png" alt="empty cart" />
        	</div>
        	<div class="empty_cart__text">В корзине пока ничего нет</div>
        	<div class="empty_cart__btn">
        		<a href="<?=get_page_link(64)?>">Перейти к покупкам</a>
        	</div>
        </div>
        <?php else: ?>
        <div class="cart">
        	<div class="cart_items">
        		<?php
        		  $total = 0;
        		  $cart_items = WC()->cart->get_cart();
                    
                    foreach ($cart_items as $cart_item):
                    $product = wc_get_product($cart_item['product_id']);
                    $total += $product->get_price() * $cart_item['quantity'];
        		?>
            		<div class="cart_item" data-key="<?=$cart_item['key']?>">
                		<div class="cart_item__left">
                            <div class="cart_item__mobile__container">
                                <div class="cart_img" style="background-image: url('<?=wp_get_attachment_url($product->get_image_id())?>');"></div>
                                <div class="cart_count">
                                    <div class="number" data-step="1" data-min="0" data-max="1000000">
                                        <input class="number-text" type="text" name="count" value="<?=$cart_item['quantity']?>">
                                        <!--                            <span class="number-unit">шт</span>-->
                                        <div class="number-controls">
                                            <a href="#" class="number-plus">+</a>
                                            <a href="#" class="number-minus">−</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="cart_price"><?=number_format($product->get_price(), 0, '', '.')?><span> <?=pll__('сум')?></span></div>
                             </div>

                			<div class="cart_info">
                				<div class="product__name"><?=$product->get_name()?></div>
                				<div class="product__instock">
                					В наличии
                				</div>
                			</div>
                		</div>

                		<div class="cart_item__right">
                			<div class="cart_count">
                                <div class="number" data-step="1" data-min="0" data-max="1000000">
                                    <input class="number-text" type="text" name="count" value="<?=$cart_item['quantity']?>">
                                    <!--                            <span class="number-unit">шт</span>-->
                                    <div class="number-controls">
                                        <a href="#" class="number-plus">+</a>
                                        <a href="#" class="number-minus">−</a>
                                    </div>
                                </div>
                			</div>
                			<div class="cart_price"><?=number_format($product->get_price(), 0, '', '.')?><span> <?=pll__('сум')?></span></div>
                		</div>
            		</div>
        		<?php endforeach;?>
        	</div>
        	<div class="cart_payments">
        		<div class="cart_payments__title">
        			Общая сумма заказа
        		</div>
        		<div class="cart_payments__total">
        			<span><?=$total?></span> <span>сум</span>
        		</div>
        		<div class="cart_payments__text">
        			Способы оплаты:
        		</div>
        		<div class="cart_payments__methods">
        			<div class="cart_payments__method">Наличные</div>
        			<div class="cart_payments__method">
        				<img src="<?=get_template_directory_uri()?>/assets/img/payme.svg" alt="payme"/>
        			</div>
        			<div class="cart_payments__method">
        				<img src="<?=get_template_directory_uri()?>/assets/img/uzum.png" alt="uzum"/>
        			</div>
        		</div>
        		<div class="place_order">
        			<a href="<?=wc_get_checkout_url()?>">Оформить заказ</a>
        		</div>
        	</div>
        </div>
        <?php endif;?>
	</div>
</main>
<style>
    .empty_cart {
        width: 261px;
        margin: 0 auto;
        padding-bottom: 200px;
    }
    .empty_cart__image {}
    .empty_cart__text {
        color: #414141;
        text-align: center;
        font-family: Inter;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: 26px; /* 144.444% */ 
    }
    .empty_cart__btn {
        color: #4584CC;
        text-align: center;
        font-family: Inter;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        border-radius: 100px;
        background-color: #F2F8FF; 
        padding: 16px 0;
        margin-top: 39px;
    }
    
</style>
<?php
get_footer();