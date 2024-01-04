<?php get_header();?>
<?php
$s=mb_strtolower(get_search_query());

$paged= (get_query_var('paged' )) ? get_query_var('paged'):1;
$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'paged' => $paged,
    'posts_per_page' => 15,
    's' => $s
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
                <span style=""><?=pll__('Поиск')?> •  </span><?=$s?>
            </h3>
            <div class="category__items">
                <?php
                $loop = new WP_Query( $args );
                if ( $loop->have_posts() ):
                    while ( $loop->have_posts() ) : $loop->the_post();
                        $product = wc_get_product(get_the_ID());
                        $terms = get_the_terms( $product->get_id(), 'product_cat' );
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
                                        <span><?=mb_strimwidth($product->get_name(), 0, 46, '...');?></span>
                                    </div>
                                    <div class="card__category">
                                        <span><?=$terms[0]->name?></span>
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
                        </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else:
                    ?>
                <div class="search_notfound">
                	<div class="search_notfound__img">
                        <svg width="123" height="123" viewBox="0 0 123 123" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <g clip-path="url(#clip0_538_372)">
                            <path d="M61.5 123C27.5879 123 0 95.4121 0 61.5C0 27.5879 27.5879 0 61.5 0C95.4121 0 123 27.5879 123 61.5C123 95.4121 95.4121 123 61.5 123ZM61.5 5.125C30.4169 5.125 5.125 30.4169 5.125 61.5C5.125 92.5831 30.4169 117.875 61.5 117.875C92.5831 117.875 117.875 92.5831 117.875 61.5C117.875 30.4169 92.5831 5.125 61.5 5.125ZM38.4375 97.375C31.3752 97.375 25.625 91.6299 25.625 84.5625C25.625 78.2024 30.586 70.0229 33.9173 66.0766C34.9935 64.8005 36.5669 64.0676 38.2274 64.0625H38.2376C39.893 64.0625 41.4561 64.7851 42.5375 66.051C45.7714 69.8281 51.2449 77.982 51.2449 84.5625C51.2449 91.6299 45.4997 97.375 38.4375 97.375ZM37.8327 69.3771C34.891 72.8621 30.75 79.8783 30.75 84.5625C30.75 88.8009 34.1991 92.25 38.4375 92.25C42.6759 92.25 46.125 88.8009 46.125 84.5625C46.125 79.8321 41.6509 72.8929 38.6476 69.3771H37.8327ZM91.6811 86.1717C92.5677 85.075 92.4037 83.4657 91.307 82.574C90.7637 82.1281 77.7873 71.75 61.5051 71.75C60.5775 71.75 59.6653 71.7807 58.7581 71.8474C57.3488 71.9499 56.2827 73.1748 56.3853 74.5841C56.4826 75.9935 57.6716 77.0492 59.122 76.9621C59.9061 76.9058 60.7005 76.875 61.5 76.875C75.9269 76.875 87.9553 86.4587 88.0783 86.5561C88.5549 86.9354 89.1186 87.125 89.6824 87.125C90.4306 87.125 91.1686 86.8021 91.6811 86.1717Z" fill="#D4E6FA"/>
                            <path d="M41 56.375C43.8305 56.375 46.125 54.0805 46.125 51.25C46.125 48.4195 43.8305 46.125 41 46.125C38.1695 46.125 35.875 48.4195 35.875 51.25C35.875 54.0805 38.1695 56.375 41 56.375Z" fill="#D4E6FA"/>
                            <path d="M82 56.375C84.8305 56.375 87.125 54.0805 87.125 51.25C87.125 48.4195 84.8305 46.125 82 46.125C79.1695 46.125 76.875 48.4195 76.875 51.25C76.875 54.0805 79.1695 56.375 82 56.375Z" fill="#D4E6FA"/>
                          </g>
                          <defs>
                            <clipPath id="clip0_538_372">
                              <rect width="123" height="123" fill="white"/>
                            </clipPath>
                          </defs>
                        </svg>
                	</div>
                	<div class="search_notfound__title">
                		Ничего не найдено
                	</div>
                	<div class="search_notfound__text">
                            К сожалению, по вашему запросу ничего не найдено. 
                            Проверьте правильность ввода или попробуйте изменить запрос.
                	</div>
                	<div class="search_notfound__btn">
                		<a href="<?=home_url()?>">Вернуться на главную</a>
                	</div>
                </div>
                <?php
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
        </div>
    </main>
    
    <style>
        .search_notfound {
            width: 600px;
            margin: 0 auto;
        }
        .search_notfound__img > svg {
            position: relative;
            left: 50%;
            transform: translateX(-50%);
        }
        .search_notfound__title {
            color: #414141;
            font-size: 18px;
            text-align: center;
            font-style: normal;
            font-weight: 600;
            line-height: 26px; /* 144.444% */
            margin-top: 27px;
        }
        .search_notfound__text {
            color: #414141;
            text-align: center;
            font-family: Inter;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: 26px; /* 162.5% */ 
            margin-top: 25px;
            margin-bottom: 39px;
        }
        .search_notfound__btn {
            color: #4584CC;
            text-align: center;
            font-family: Inter;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 100px;
            padding: 16px 0;
            display: block;
            width: 250px;
            margin: 0 auto;
            max-height: 50px;
            background: #F2F8FF; 
        }
        .search_notfound__btn > a {
            display: block;
            height: 100%;
            width: 100%;
        }
    </style>
    
<?php get_footer();?>