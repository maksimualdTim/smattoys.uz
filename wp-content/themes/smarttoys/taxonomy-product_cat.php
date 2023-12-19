<?php get_header(); ?>
<?php
global $wp_query;
$cat = $wp_query->get_queried_object();
$paged = (get_query_var('page')) ? get_query_var('page') : 1;
$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'paged' => $paged,
    'posts_per_page' => 10,
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'id',
            'terms' => $cat->term_id,
        ),
    ),
);

$favorite_products = [];
$favoriteItems = favorite_id_array();
if (!empty($favoriteItems))
    $favorite_products = wc_get_products([
        'include' => $favoriteItems,
    ]);
?>

    <main class="main">
        <div class="container container--category">
            <h3 class="category__title">
                <span style=""><?=pll__('Каталог')?> •  </span><?= $cat->name ?>
            </h3>
            <div class="category__items">
                <?php
                $loop = new WP_Query($args);
                if ($loop->have_posts()):
                    while ($loop->have_posts()) : $loop->the_post();
                        $product = wc_get_product(get_the_ID());
                        $imgUrl = wp_get_attachment_url($product->get_image_id());
                        if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
                        $post = get_posts([
                            'includes' => [$product->get_id()],
                            'lang' => pll_current_language() === 'uz' ? 'ru' : 'uz',
                            'post_type' => 'product'
                        ])[0];
                        ?>
                        <div class="category__item">
                            <div class="card" data-product_title_ru="<?php if(pll_current_language() === 'ru') echo $product->get_name(); else echo $post->post_title;?>" data-product_title_uz="<?php if(pll_current_language() === 'uz') echo $product->get_name(); else echo $post->post_title;?>"
                                 data-product_price="<?= $product->get_price() ?>"
                                 data-product_code="<?= $product->get_sku() ?>" data-post_id="<?= $product->get_id() ?>"
                                 data-post_img="<?= $imgUrl ?>">
                                <div class="card__favorite <?php if (in_array($product->get_id(), $favoriteItems)) echo 'in-favorite'; ?>"
                                     data-post_id="<?= $product->get_id() ?>">
                                    <img src="<?= get_template_directory_uri() ?>/assets/img/icons/heart.svg" alt="">
                                    <img src="<?= get_template_directory_uri() ?>/assets/img/icons/heart_filled.svg"
                                         alt="" class="filled_heart">
                                </div>
                                <a href="<?= $product->get_permalink() ?>">
                                    <div class="card__img">
                                        <img src="<?= $imgUrl ?>" alt="">
                                    </div>
                                    <div class="card__price">
                                        <span style="font-size: 20px;"><?= number_format($product->get_price(), 0, '', ' ') ?></span>
                                        <?=pll__('сум')?>
                                    </div>
                                    <div class="card__description">
                                        <span><?= mb_strimwidth($product->get_name(), 0, 46, '...'); ?></span>
                                    </div>
                                    <div class="card__category">
                                        <span><?= $cat->name ?></span>
                                    </div>
                                </a>
                                <div class="card__buttons">
                                    <a href="tel:<?= str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone')) ?>"
                                       class="card__callbtn">
                                        <img src="<?= get_template_directory_uri() ?>/assets/img/icons/phone-call-grey.svg"
                                             alt="">
                                    </a>
                                    <a href="#" class="card__cartbtn">
                                        <img src="<?= get_template_directory_uri() ?>/assets/img/icons/shopping-cart-white.svg">
                                        <img src="<?= get_template_directory_uri() ?>/assets/img/icons/check-circle.svg"
                                             class="shoppingcart_check" style="display: none">
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php
                    endwhile;
                endif;
                ?>
            </div>
            <?php
            $request_url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            ?>
            <div class="pagination">
                <?=paginate_links([
                    'base'         => $request_url . '?page=%#%',
                    'format'       => '',
                    'current' => $paged,
                    'total' => $loop->max_num_pages,
                    'mid_size' => 1,
                    'end_size' => 1,
                    'prev_next' => false,
                    'type' => 'list'
                ])?>
            </div>
            <?php wp_reset_postdata(); ?>
        </div>
    </main>
<?php get_footer(); ?>