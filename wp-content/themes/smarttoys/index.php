
<?php get_header();
$args = array(
    'taxonomy' => 'product_cat', // указываем таксономию товаров
    'hide_empty' => false, // показываем пустые категории
);
$terms = get_terms( $args ); // получаем список категорий

$products = wc_get_products([
    'post_type' => 'product',
    'posts_per_page' => -1,
    'meta_query' => [
        'relation' => 'OR',
        array(
            'key'       => 'best_offer',
            'value'     => true,
            'compare'   => 'LIKE'
        ),
        array(
            'key'       => 'hits',
            'value'     => true,
            'compare'   => 'LIKE'
        )
    ]
]);

$sales = get_posts([
    'post_type' => 'sales',
    'post_status' => 'publish',
    'numberposts' => -1
    // 'order'    => 'ASC'
]);

$slides = get_posts([
    'post_type' => 'main_slider',
    'post_status' => 'publish',
    'numberposts' => -1
    // 'order'    => 'ASC'
]);


$favoriteItems = favorite_id_array();

?>
<style>
    .main__slider-block .slick-dots {
        display: <?php if ($slides->found_posts > 1) echo 'block'; else echo 'none';?>;
    }
</style>
<main class="main">
    <div class="container">
        <!--  Slider start -->
        <section class="slider <?php if (!empty($sales)) echo 'with-sales';?>">
            <div class="main__slider-block">
                <?php
                    foreach ($slides as $slide):
                    $slides_terms = wp_get_post_terms($slide, 'product_cat');
                ?>
                <div class="main__slider-item"
                     style="background: url('<?=get_the_post_thumbnail_url($slide)?>');">
                    <a href="<?=esc_url( get_term_link($slides_terms[0]) )?>"></a>
                </div>
                <?php endforeach;?>
            </div>
            <div class="main__sales">
                <?php
                if (!empty($sales)):
                    foreach ($sales as $i => $sale):
                        if ($i >= 2) break;
                        ?>
                        <div class="sales__element" style="background-image: url('<?= wp_get_attachment_image_url(get_post_thumbnail_id($sale), 'full');?>');">
                            <a href="<?php if(get_field('sales_link', $sale->ID)) echo get_field('sales_link', $sale->ID); else echo get_post_permalink($sale->ID);?>">
                                <div class="sales__title">
                                    <span><?=$sale->post_title?></span>
                                </div>
                                <div class="sales__description">
                                    <span><?=$sale->post_excerpt?></span>
                                </div>
                            </a>
                        </div>
                    <?php
                    endforeach;
                endif;
                ?>
            </div>
        </section>
        <!--  Slider end -->

        <!--  Categories start -->

        <section class="categories">
            <a name="popular-categories"></a>
            <h3 class="title categories__title"><?=pll__('Популярные категории')?></h3>
            <div class="categories__items">
                <?php
                if ( $terms && ! is_wp_error( $terms )) : // если категории найдены
                    foreach ( $terms as $term ) : // перебираем категории
                        $term_link = get_term_link( $term ); // получаем URL категории
                        $term_thumb_url = get_term_meta( $term->term_id, 'thumbnail_id', true ); // получаем ID изображения миниатюры
                        if(get_field( 'popular-category', $term->taxonomy . '_' . $term->term_id )):
                            ?>
                            <div class="categories__item"
                                 style="background-image: url('<?php if ( $term_thumb_url ) {echo wp_get_attachment_url( $term_thumb_url, 'full' );}?>');">
                                <a href="<?=esc_url( $term_link )?>">
                                    <span class="categories__item-description">
                                        <span class="categories__item-label"><?=pll__('Категория')?></span>
                                        <span class="categories__item-title">
                                            <?=esc_html( $term->name )?>
                                        </span>
                                    </span>
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/arrow-category.svg">
                                </a>
                            </div>
                        <?php
                        endif;
                    endforeach;
                endif;
                ?>
            </div>
        </section>
        <!--  Categories end -->
        <!--  Hits start  -->
        <section class="hits">
            <a name="hits" id="hits"></a>
            <h3 class="title hits__title"><?= pll__('Хиты продаж')?></h3>
            <div class="hist__slider">
                <?php
                foreach ($products as $product):
                    if (get_field('hits', $product->id)):
                        $categories = get_the_terms( $product->id, 'product_cat' );
                        $imgUrl = wp_get_attachment_url($product->get_image_id());
                        if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
                        $post = get_posts([
                            'includes' => [$product->id],
                            'lang' => pll_current_language() === 'uz' ? 'ru' : 'uz',
                            'post_type' => 'product'
                        ])[0];
                        ?>
                        <div class="hits__slider-item card" data-product_title_ru="<?php if(pll_current_language() === 'ru') echo $product->get_name(); else echo $post->post_title;?>" data-product_title_uz="<?php if(pll_current_language() === 'uz') echo $product->get_name(); else echo $post->post_title;?>" data-product_price="<?=$product->get_price()?>" data-product_code="<?=$product->get_sku()?>" data-post_id="<?=$product->get_id()?>" data-post_img="<?=$imgUrl?>">
                            <div class="card__favorite <?php if (in_array($product->get_id(), $favoriteItems)) echo 'in-favorite';?>">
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
                                    <span><?=mb_strimwidth($product->get_name(), 0, 46, '...');?></span>
                                </div>
                                <div class="card__category">
                                    <span><?=$categories[0]->name?></span>
                                </div>
                            </a>
                            <div class="card__buttons">
                                <a href="tel:<?=str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone'))?>" class="card__callbtn">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/phone-call-grey.svg" alt="">
                                </a>
                                <a href="#" class="card__cartbtn">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/shopping-cart-white.svg">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/check-circle.svg" class="shoppingcart_check" style="display: none">
                                </a>
                            </div>
                        </div>
                    <?php
                    endif;
                endforeach;
                ?>
            </div>
        </section>
        <!--  Hits end  -->

        <!--  Offers start -->
        <section class="offers">
            <a name="offers" id="offers"></a>
            <h3 class="title offers__title"><?=pll__('Лучшие предложения')?></h3>
            <div class="offers__slider">
                <?php
                foreach ($products as $product):
                    if (get_field('best_offer', $product->id)):
                        $categories = get_the_terms( $product->id, 'product_cat' );
                        $imgUrl = wp_get_attachment_url($product->get_image_id());
                        if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
                        $post = get_posts([
                            'includes' => [$product->id],
                            'lang' => pll_current_language() === 'uz' ? 'ru' : 'uz',
                            'post_type' => 'product'
                        ])[0];
                        ?>
                        <div class="hits__slider-item card" data-product_title_ru="<?php if(pll_current_language() === 'ru') echo $product->get_name(); else echo $post->post_title;?>" data-product_title_uz="<?php if(pll_current_language() === 'uz') echo $product->get_name(); else echo $post->post_title;?>" data-product_price="<?=$product->get_price()?>" data-product_code="<?=$product->get_sku()?>" data-post_id="<?=$product->get_id()?>" data-post_img="<?=$imgUrl?>">
                            <div class="card__favorite <?php if (in_array($product->get_id(), $favoriteItems)) echo 'in-favorite';?>">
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
                                <a href="tel:<?=str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone'))?>" class="card__callbtn">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/phone-call-grey.svg" alt="">
                                </a>
                                <a href="#" class="card__cartbtn">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/shopping-cart-white.svg">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/check-circle.svg" class="shoppingcart_check" style="display: none">
                                </a>
                            </div>
                        </div>
                    <?php
                    endif;
                endforeach;
                ?>
            </div>
        </section>
        <!--  Offers end -->

        <!--  Clients start -->
        <section class="clients">
            <h3 class="title clients__title"><?=pll__('Наши клиенты')?></h3>
            <div class="clients__row">
                <?php
                $posts = get_posts([
                    'post_type' => 'our_clients',
                    'post_status' => 'publish',
                    'numberposts' => -1,
                    'order'    => 'ASC'
                ]);
                foreach ($posts as $post):
                    $url = get_the_post_thumbnail_url($post->ID);
                    ?>
                    <img src="<?=$url?>" alt="logo.png">
                <?php endforeach;?>
                <?php
                foreach ($posts as $post):
                    $url = get_the_post_thumbnail_url($post->ID);
                    ?>
                    <img src="<?=$url?>" alt="logo.png" class="clients__tablet">
                <?php endforeach;?>
            </div>
        </section>
        <!--  Clients end -->

        <!--  About start -->
        <section class="about">
            <a name="about" id="about"></a>
            <?php
            $about_result = get_posts([
                'post_status' => 'publish',

                'include' => [1]
            ]);
            if ($about_result) :
                $about = $about_result[0];
                ?>
                <h3 class="title about__title"><?=$about->post_title?></h3>
                <div class="about__row">
                    <div class="about__card">
                        <div class="about__card-img">
                            <img src="<?=get_template_directory_uri()?>/assets/img/icons/percentage.svg" alt="">
                        </div>
                        <div class="about__card-description">
                            <span><?=pll__('Скидка до 20% для оптовых клиентов')?></span>
                        </div>
                    </div>
                    <div class="about__card">
                        <div class="about__card-img">
                            <img src="<?=get_template_directory_uri()?>/assets/img/icons/diploma.svg" alt="">
                        </div>
                        <div class="about__card-description">
                            <span><?=pll__('Сертифицированная продукция')?></span>
                        </div>
                    </div>
                    <div class="about__card">
                        <div class="about__card-img">
                            <img src="<?=get_template_directory_uri()?>/assets/img/icons/truck-side.svg" alt="">
                        </div>
                        <div class="about__card-description about__card-description2">
                            <span><?=pll__('Доставка по всей территории Республике Узбекистан')?></span>
                        </div>
                    </div>
                </div>
                <div class="about__text">
                    <?=get_post_field('post_content', $about->ID);?>
                </div>
            <?php endif;?>
        </section>
        <!--  About end -->
    </div>
</main>
<?php get_footer()?>