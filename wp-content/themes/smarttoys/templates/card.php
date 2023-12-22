<?php
/* @var WC_Product $product*/
/* @var array $categories*/
/* @var string $imgUrl*/

$favoriteItems = favorite_id_array();
?>
<div class="hits__slider-item card"
	data-product_title_ru="<?php if(pll_current_language() === 'ru') echo $product->get_name(); else echo $post->post_title;?>"
	data-product_title_uz="<?php if(pll_current_language() === 'uz') echo $product->get_name(); else echo $post->post_title;?>"
	data-product_price="<?=$product->get_price()?>"
	data-product_code="<?=$product->get_sku()?>"
	data-post_id="<?=$product->get_id()?>" data-post_img="<?=$imgUrl?>">
	<a href="<?=$product->get_permalink()?>">
		<div class="card__img">
			<img src="<?=$imgUrl?>" alt="">
		</div>
		<div class="card__price">
			<span style="font-size: 20px;"><?=number_format($product->get_price(), 0, '', ' ')?></span> <?=pll__('сум')?>
                                </div>
		<div class="card__description">
			<span><?=mb_strimwidth($product->get_name(), 0, 46, '...');?></span>
		</div>
		<div class="card__category">
                                 	<?php foreach ($categories as $n => $category):?>
                                 		<span><?=$category->name?></span><br>
                                 		<?php

if ($n === 1) {
                                        echo '...';
                                        break;
                                    }
                                    ?>
                                 	<?php endforeach;?>
                                </div>
	</a>
	<div class="card__buttons">
		<a href="#" class="card__cartbtn"> <img
			src="<?=get_template_directory_uri()?>/assets/img/icons/cart.svg"> <img
			src="<?=get_template_directory_uri()?>/assets/img/icons/check-circle.svg"
			class="shoppingcart_check" style="display: none">
		</a> <a href="#" class="card__cartbtn"> <img
			src="<?=get_template_directory_uri()?>/assets/img/icons/heart_blue.svg"
			alt="btn" />
		</a>
	</div>
</div>