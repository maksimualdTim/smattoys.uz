<?php
/* @var WC_Product $product*/
/* @var array $categories*/
/* @var string $imgUrl*/

?>
<div class="hits__slider-item card">
	<a href="<?=$product->get_permalink()?>">
		<div class="card__img">
			<img src="<?=$imgUrl?>" alt="">
		</div>
		<div class="card__price">
			<span style="font-size: 20px;"><?=number_format($product->get_price(), 0, '', ' ')?></span> <?=pll__('сум')?>
                                </div>
		<div class="card__description">
			<span><?=mb_strimwidth($product->get_name(), 0, 40, '...');?></span>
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
		<a href="#" class="card__cartbtn add_to__card" data-id="<?=$product->get_id()?>"> <img
			src="<?=get_template_directory_uri()?>/assets/img/icons/cart.svg"> <img
			src="<?=get_template_directory_uri()?>/assets/img/icons/check.svg"
			class="shoppingcart_check" style="display: none">
		</a>
            <?php
            // Check if the product is in the favorites
            $isFavorite = in_array($product->get_id(), WC()->session->get('favorites_ids') ?? []);

            // Set the image source based on the condition
            $addClass = $isFavorite ? 'in-favorite' : '' ;
            ?>
        <a href="#" class="card__cartbtn add_to__favorite <?=$addClass?>" data-id="<?=$product->get_id()?>">

            <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart_blue.svg" alt="btn" />
            <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart_white.svg" alt="btn" />
        </a>
	</div>
</div>