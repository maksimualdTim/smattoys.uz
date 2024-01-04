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
        <div class="empty_cart">
        	<div class="empty_cart__image">
        		<img src="<?=get_template_directory_uri()?>/assets/img/empty_cart.png" alt="empty cart" />
        	</div>
        	<div class="empty_cart__text">В корзине пока ничего нет</div>
        	<div class="empty_cart__btn">
        		<a href="">Перейти к покупкам</a>
        	</div>
        </div>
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