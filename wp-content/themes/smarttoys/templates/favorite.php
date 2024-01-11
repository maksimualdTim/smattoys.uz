<?php
/**
 * Template Name: Избранное
 *

 */
get_header();


$cart_items = WC()->cart->get_cart();

$favorite_products = WC()->session->get( 'favorites_ids' );
$favoriteItems = favorite_id_array();
if (!empty($favoriteItems))
    $favorite_products = wc_get_products([
        'include' => $favoriteItems,
    ]);
?>

<main class="main">
    <div class="container container--category">
        <h3 class="category__title">
            <span><?=pll__('Избранное')?></span>
        </h3>
        <div class="category__items">
            <?php
            if (!empty($favorite_products)):
            foreach ($favorite_products as $product):
                $categories = get_the_terms( $product->id, 'product_cat' );
                $imgUrl = wp_get_attachment_url($product->get_image_id());
                if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
                $post = get_posts([
                    'includes' => [$product->get_id()],
                    'lang' => pll_current_language() === 'uz' ? 'ru' : 'uz',
                    'post_type' => 'product'
                ])[0];
                ?>
                <div class="category__item">
                    <div class="card" data-product_title_ru="<?php if(pll_current_language() === 'ru') echo $product->get_name(); else echo $post->post_title;?>" data-product_title_uz="<?php if(pll_current_language() === 'uz') echo $product->get_name(); else echo $post->post_title;?>" data-product_price="<?=$product->get_price()?>" data-product_code="<?=$product->get_sku()?>" data-post_id="<?=$product->get_id()?>" data-post_img="<?=$imgUrl?>">
                        <div class="card__favorite <?php if (in_array($product->get_id(), $favoriteItems)) echo 'in-favorite';?>" data-post_id="<?=$product->get_id()?>">
                            <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart.svg" alt="">
                            <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart_filled.svg" alt="" class="filled_heart">
                        </div>
                        <a href="<?=$product->get_permalink()?>">
                            <div class="card__img">
                                <img src="<?=$imgUrl?>" alt="">
                            </div>
                            <div class="card__price">
                                <span style="font-size: 20px;"><?=number_format($product->get_price(), 0, '', ' ')?></span> <?=pll__('сум')?>
                            </div>
                            <div class="card__description">
                                <span><?=mb_strimwidth($product->name, 0, 46, '...');?></span>
                            </div>
                            <div class="card__category">
                                <span><?=$categories[0]->name?></span>
                            </div>
                        </a>
                        <div class="card__buttons">
                            <a href="#" class="card__callbtn">
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/phone-call-grey.svg" alt="">
                            </a>
                            <a href="#" class="card__cartbtn">
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/shopping-cart-white.svg">
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/check-circle.svg" class="shoppingcart_check" style="display: none">
                            </a>
                        </div>
                    </div>
                </div>
            <?php
            endforeach;
            else:
                echo '<p style="padding-left: 15px; margin-bottom: 35px; font-size: 16px;opacity: .4">'.pll__('Ваш список избранного пока пуст').'</p>';
            endif;
            ?>

        </div>
    </div>
</main>

<?php
get_footer();
?>
