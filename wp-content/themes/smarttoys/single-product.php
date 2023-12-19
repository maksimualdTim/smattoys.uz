<?php while ( have_posts() ) : ?>
    <?php the_post();
    global $product;
    $term = get_the_terms( $product->ID, 'product_cat' )[0];
    $attachment_ids = $product->get_gallery_image_ids();

    $favoriteItems = favorite_id_array();
    $imgUrl = wp_get_attachment_url($product->get_image_id());
    if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
    $post = get_posts([
        'includes' => [$product->get_id()],
        'lang' => pll_current_language() === 'uz' ? 'ru' : 'uz',
        'post_type' => 'product'
    ])[0];
    ?>
    <?php get_header();?>

    <script>
        const product = {
            id: <?=$product->get_id()?>,
            title_ru: '<?php if(pll_current_language() === 'ru') echo $product->get_name(); else echo $post->post_title;?>',
            title_uz: '<?php if(pll_current_language() === 'uz') echo $product->get_name(); else echo $post->post_title;?>',
            code: '<?=$product->get_sku()?>',
            price: '<?=$product->get_price()?>',
            img: '<?=$imgUrl?>'
        }
    </script>
    <main class="main">
        <section class="product__detail-top">
            <div class="container">
                <h3 class="category__title" style="padding-left: 0">
                    <span style="">Каталог •  </span><?=$term->name?>
                </h3>
                <div class="product__top-inner">
                    <div class="product__slider-wrapper">
                        <div class="product__slider">
                            <div class="product__slider-item"><img src="<?=$imgUrl?>" alt=""></div>
                            <?php
                                foreach ($attachment_ids as $attachment_id):
                                    ?>
                                <div class="product__slider-item"><img src="<?=wp_get_attachment_url($attachment_id)?>" alt=""></div>
                            <?php
                                endforeach;
                            ?>
                        </div>
                        <div class="product__slider-nav">
                            <div class="product__slider-item"><img src="<?=$imgUrl?>" alt=""></div>
                            <?php
                            foreach ($attachment_ids as $attachment_id):
                                ?>
                                <div class="product__slider-item"><img src="<?=wp_get_attachment_url($attachment_id)?>" alt=""></div>
                            <?php
                            endforeach;
                            ?>
                        </div>
                    </div>
                    <div class="product__actions">
                        <div class="product__title">
                            <h3><?= $product->get_name()?></h3>
                        </div>
                        <div class="product__subtitle">
                            <div class="product__subtitle-category">
                                <span><?=$term->name?></span>
                            </div>
                            <div class="product__subtitle-code">
                                <span><?=pll__('Артикул')?>: <?=$product->get_sku()?></span>
                            </div>
                        </div>
                        <div class="product__price">
                            <div class="product__value">
                                <?=number_format($product->get_price(), 0, '', ' ')?><span><?=pll__('сум')?></span>
                            </div>
                            <div class="product__stock <?php if(!$product->is_in_stock()) echo 'product__stock--out'?>">
                                • <?php if(!$product->is_in_stock()) echo pll__('Нет в наличии'); else echo pll__('В наличии');?>
                            </div>
                        </div>
                        <div class="product__buttons">
                            <div class="number" data-step="1" data-min="1" data-max="1000000">
                                <input class="number-text" type="text" name="count" value="1">
                                <!--                            <span class="number-unit">шт</span>-->
                                <div class="number-controls">
                                    <a href="#" class="number-plus">+</a>
                                    <a href="#" class="number-minus">−</a>
                                </div>
                            </div>
                            <button class="shoppingcart-btn">
                                <span class="shoppingcart-btn-wrapper">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/shopping-cart-white.svg" alt="">
                                    <span><?=pll__('В корзину')?></span>
                                </span>
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/check.svg" alt="">
                            </button>
                            <button class="favorite-btn <?php if (in_array($product->get_id(), $favoriteItems)) echo 'in-favorite';?>" data-post_id="<?=$product->get_id()?>">
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart.svg" alt="">
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart_filled.svg" alt="" class="filled_heart">
                                <span><?php if (in_array($product->get_id(), $favoriteItems)) echo pll__('В избранном'); else echo pll__('В избранное');?></span>
                            </button>
                        </div>
                        <div class="product__contacts">
                            <div class="product__contacts-text"><?=pll__('Звоните нам по номеру:')?></div>
                            <div class="product__contacts-phone">
                                <a href="tel:<?=str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone'))?>"><?=get_theme_mod('phone')?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="product__detail-info">
            <div class="container">
                <div class="product__detail-info-inner">
                    <div class="tabs">
                        <input type="radio" name="tab-btn" id="tab-btn-1" value="" checked>
                        <label for="tab-btn-1"><?=pll__('Описание')?></label>
                        <input type="radio" name="tab-btn" id="tab-btn-2" value="">
                        <label for="tab-btn-2"><?=pll__('Характеристики')?></label>

                        <div id="content-1">
                            <?=wpautop($product->get_description())?>
                        </div>
                        <div id="content-2">
                            <div class="product__specifications">
                                <?php
                                foreach ($product->get_attributes() as $attribute):
                                        if ($attribute->get_visible()) :
                                    ?>
                                        <?php foreach ($attribute->get_options() as $item):?>
                                        <div class="product__specification-item">
                                            <div class="specification__name"><?= $attribute->get_name()?></div>
                                            <div class="specification__dash"></div>
                                            <div class="specification__index"><?=$item?></div>
                                        </div>
                                <?php
                                        endforeach;
                                    endif;
                                endforeach;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
        $product_args = array(
            'post_status' => 'publish',
            'limit' => -1,
            'category' => $term->slug,
            'exclude' => [$product->get_id()],
            'lang' => pll_current_language()
            //more options according to wc_get_products() docs
        );
        $similar_products = wc_get_products($product_args);
        ?>
        <section class="product__recommendation" <?php if(empty($similar_products)) echo 'style="display: none;"';?>>
            <div class="container">
                <div class="product__recommendation-inner">
                    <h3 class="title hits__title"><?=pll__('Похожие товары')?></h3>
                    <div class="hist__slider">
                        <?php
                        foreach ($similar_products as $similar_product):
                            if ($similar_product->get_id() !== $product->get_id()):
                                $imgUrl = wp_get_attachment_url($similar_product->get_image_id());
                                if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
                                $post = get_posts([
                                    'includes' => [$similar_product->get_id()],
                                    'lang' => pll_current_language() === 'uz' ? 'ru' : 'uz',
                                    'post_type' => 'product'
                                ])[0];
                                ?>
                                <div class="hits__slider-item card" data-product_title_ru="<?php if(pll_current_language() === 'ru') echo $similar_product->get_name(); else echo $post->post_title;?>" data-product_title_uz="<?php if(pll_current_language() === 'uz') echo $similar_product->get_name(); else echo $post->post_title;?>" data-product_price="<?=$similar_product->get_price()?>" data-product_code="<?=$similar_product->get_sku()?>" data-post_id="<?=$similar_product->get_id()?>" data-post_img="<?=$imgUrl?>">
                                    <div class="card__favorite <?php if (in_array($similar_product->get_id(), $favoriteItems)) echo 'in-favorite';?>">
                                        <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart.svg" alt="">
                                        <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart_filled.svg" alt="" class="filled_heart">
                                    </div>
                                    <a href="<?=$similar_product->get_permalink()?>">
                                        <div class="card__img">
                                            <img src="<?=$imgUrl?>" alt="">
                                        </div>
                                        <div class="card__price">
                                            <span style="font-size: 20px;"><?=number_format($similar_product->get_price(), 0, '', ' ')?></span> <?=pll__('сум')?>
                                        </div>
                                        <div class="card__description">
                                            <span><?=mb_strimwidth($similar_product->name, 0, 46, '...');?></span>
                                        </div>
                                        <div class="card__category">
                                            <span><?=$term->name?></span>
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
                </div>
            </div>
        </section>
    </main>
<?php endwhile; // end of the loop. ?>

<?php get_footer();?>