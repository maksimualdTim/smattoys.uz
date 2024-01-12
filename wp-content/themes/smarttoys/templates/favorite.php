<?php
/**
 * Template Name: Избранное
 *

 */
get_header();


$cart_items = WC()->cart->get_cart();

$favorite_products = [];
$favoriteItems = WC()->session->get('favorites_ids');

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
                $categories = get_the_terms( $product->get_id(), 'product_cat' );
                
                $imgUrl = wp_get_attachment_url($product->get_image_id());
                if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
                ?>
                <div class="category__item">
					<?php require 'card.php';?>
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
