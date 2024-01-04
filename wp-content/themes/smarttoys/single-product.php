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
            	<ul class="breadcrumbs">
            		<li class="breadcrumbs__item"><a href="<?=get_page_link(64)?>">Каталог</a></li>
            		<li class="breadcrumbs__item">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        	<path d="M7.70921 13.7565L7.17896 13.2263L11.1397 9.26553C11.2102 9.19428 11.2492 9.10053 11.2492 9.00003C11.2492 8.89953 11.2102 8.80578 11.1397 8.73453L7.17896 4.77378L7.70921 4.24353L11.67 8.20428C11.8822 8.41653 11.9992 8.69928 11.9992 9.00003C11.9992 9.30078 11.8822 9.58278 11.67 9.79578L7.70921 13.7565Z" fill="black"/>
                        </svg>
            		</li>
            		<li class="breadcrumbs__item"><a href="<?=get_term_link($term, 'product_cat')?>"><?=$term->name?></a></li>
            		<li class="breadcrumbs__item">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        	<path d="M7.70921 13.7565L7.17896 13.2263L11.1397 9.26553C11.2102 9.19428 11.2492 9.10053 11.2492 9.00003C11.2492 8.89953 11.2102 8.80578 11.1397 8.73453L7.17896 4.77378L7.70921 4.24353L11.67 8.20428C11.8822 8.41653 11.9992 8.69928 11.9992 9.00003C11.9992 9.30078 11.8822 9.58278 11.67 9.79578L7.70921 13.7565Z" fill="black"/>
                        </svg>
            		</li>
            		<li class="breadcrumbs__item"><?=$product->get_name()?></li>
            	</ul>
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
                            <button class="shoppingcart-btn" data-id="<?=$product->get_id()?>">
                                <span class="shoppingcart-btn-wrapper">
                                    <img src="<?=get_template_directory_uri()?>/assets/img/icons/cart.svg" alt="">
                                    <span><?=pll__('Добавить в корзину')?></span>
                                </span>
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/check.svg" alt="">
                            </button>
                            <button class="favorite-btn <?php if (in_array($product->get_id(), $favoriteItems)) echo 'in-favorite';?>" data-post_id="<?=$product->get_id()?>">
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart_blue.svg" alt="">
                                <img src="<?=get_template_directory_uri()?>/assets/img/icons/heart_filled.svg" alt="" class="filled_heart">
                                <span><?php if (in_array($product->get_id(), $favoriteItems)) echo pll__('В избранном'); else echo pll__('В избранное');?></span>
                            </button>
                        </div>
                        <div class="short_description">
                        	<h3 class="short_description__title">Краткая информация о товаре</h3>
                        	<div class="short_description__text">Игрушка способная полностью увлечь ребенка — радиоуправляемый перевертыш-трансформер с функцией дрифта Storm.</div>
                        </div>
                        <div class="share">
                        	<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_237_3770)">
                                <path d="M12.0831 9.16685C11.6106 9.16723 11.1452 9.2826 10.7272 9.50298C10.3092 9.72337 9.95105 10.0422 9.68374 10.4318L5.61561 8.59497C5.90456 7.89724 5.90568 7.11353 5.61874 6.41497L9.68124 4.56872C10.0774 5.14169 10.6658 5.5537 11.3397 5.73C12.0137 5.9063 12.7284 5.83522 13.3544 5.52966C13.9804 5.22409 14.4762 4.70428 14.7518 4.06451C15.0273 3.42474 15.0645 2.70739 14.8565 2.04258C14.6484 1.37777 14.209 0.809532 13.6179 0.440944C13.0269 0.0723553 12.3232 -0.0721706 11.6347 0.0335816C10.9462 0.139334 10.3184 0.48836 9.86514 1.01735C9.4119 1.54634 9.16328 2.22025 9.16436 2.91685C9.16701 3.08172 9.18374 3.24607 9.21436 3.4081L4.89561 5.3706C4.48083 4.98198 3.96156 4.72299 3.4016 4.62545C2.84164 4.5279 2.26538 4.59605 1.74362 4.82151C1.22186 5.04697 0.777317 5.41993 0.464611 5.89457C0.151905 6.36921 -0.0153457 6.92486 -0.0165945 7.49325C-0.0178434 8.06164 0.146964 8.61802 0.457581 9.09403C0.768198 9.57004 1.2111 9.94495 1.73186 10.1727C2.25263 10.4005 2.82858 10.4711 3.38896 10.376C3.94934 10.281 4.46975 10.0243 4.88624 9.63747L9.21624 11.5925C9.18616 11.7544 9.16965 11.9185 9.16686 12.0831C9.16674 12.6601 9.33772 13.2241 9.65819 13.7039C9.97865 14.1836 10.4342 14.5576 10.9672 14.7784C11.5002 14.9993 12.0868 15.0571 12.6526 14.9446C13.2185 14.8321 13.7383 14.5542 14.1463 14.1463C14.5543 13.7383 14.8321 13.2185 14.9446 12.6526C15.0571 12.0867 14.9993 11.5002 14.7785 10.9672C14.5576 10.4342 14.1837 9.97863 13.7039 9.65817C13.2241 9.33771 12.6601 9.16672 12.0831 9.16685ZM12.0831 1.24997C12.4128 1.24985 12.7352 1.3475 13.0093 1.53059C13.2835 1.71367 13.4973 1.97396 13.6236 2.27853C13.7498 2.5831 13.7829 2.91827 13.7187 3.24165C13.6544 3.56504 13.4957 3.86211 13.2626 4.09528C13.0295 4.32846 12.7325 4.48728 12.4092 4.55165C12.0858 4.61601 11.7506 4.58304 11.446 4.4569C11.1414 4.33075 10.881 4.11711 10.6978 3.84298C10.5146 3.56885 10.4169 3.24655 10.4169 2.91685C10.4172 2.47497 10.5928 2.05128 10.9052 1.73877C11.2176 1.42626 11.6412 1.25047 12.0831 1.24997ZM2.91686 9.16685C2.58716 9.16697 2.26483 9.06931 1.99063 8.88623C1.71643 8.70315 1.50268 8.44286 1.37643 8.13829C1.25017 7.83372 1.21707 7.49855 1.28132 7.17516C1.34556 6.85178 1.50427 6.55471 1.73736 6.32153C1.97045 6.08836 2.26746 5.92954 2.59082 5.86517C2.91418 5.8008 3.24936 5.83378 3.55398 5.95992C3.8586 6.08606 4.11896 6.29971 4.30215 6.57384C4.48534 6.84797 4.58311 7.17027 4.58311 7.49997C4.58262 7.94179 4.40693 8.36539 4.09457 8.67786C3.78221 8.99034 3.35869 9.16619 2.91686 9.16685ZM12.0831 13.75C11.7534 13.75 11.4312 13.6522 11.157 13.4691C10.8829 13.2859 10.6693 13.0256 10.5431 12.721C10.417 12.4164 10.384 12.0812 10.4483 11.7579C10.5126 11.4346 10.6713 11.1376 10.9045 10.9044C11.1376 10.6713 11.4346 10.5126 11.7579 10.4483C12.0813 10.3839 12.4164 10.4169 12.721 10.5431C13.0256 10.6693 13.2859 10.8829 13.4691 11.157C13.6522 11.4311 13.75 11.7534 13.75 12.0831C13.7497 12.5251 13.5739 12.9489 13.2614 13.2614C12.9489 13.5739 12.5251 13.7496 12.0831 13.75Z" fill="#4584CC"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_237_3770">
                                <rect width="15" height="15" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg> 
                        	Поделиться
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