<?php wp_head();?>
<!DOCTYPE html>
<html lang="<?=pll_current_language()?>">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="<?=get_template_directory_uri()?>/favicon.ico"/>
    <title><?=get_bloginfo('name')?></title>
</head>
<body>
<!-- Preloader start-->
<div id="preload" class="preload">
    <div class="sk-folding-cube">
        <div class="sk-cube1 sk-cube"></div>
        <div class="sk-cube2 sk-cube"></div>
        <div class="sk-cube4 sk-cube"></div>
        <div class="sk-cube3 sk-cube"></div>
    </div> </div>
<!-- Preloader end-->

<!-- Header start-->
<?php
$args = array(
    'taxonomy' => 'product_cat', // указываем таксономию товаров
    'hide_empty' => true, // показываем пустые категории,
);
$terms = get_terms( $args ); // получаем список категорий
global $product;
$favoriteItems = favorite_id_array();
$fav_page = get_posts([
    'post_status' => 'publish',
    'post_type' => 'page',
    'include' => [78]
])[0];
?>
<style>
    .has-sub-list:after {
        content: url("<?=get_template_directory_uri()?>/assets/img/icons/caret-down.svg");
        position: absolute;
        top: 0;
        right: 0;
        transform: rotate(180deg);
        transition-duration: .3s;
    }
    .has-sub-list--opened:after {
        transform: rotate(0deg);
    }
    .header__nav-favorite.selected:after {
        content: '<?=count($favoriteItems)?>';
        background-color: var(--red-accent-color);
        width: 22px;
        height: 22px;;
        border-radius: 50%;
        display: inline-block;
        position: absolute;
        top: -11px;
        right: -11px;
        color: #fff;
        text-align: center;
    }
    .header__nav-shoppingcart.selected:after {
        content: '0';
        background-color: var(--red-accent-color);
        width: 22px;
        height: 22px;;
        border-radius: 50%;
        display: inline-block;
        position: absolute;
        top: -11px;
        right: -11px;
        color: #fff;
        text-align: center;
    }
</style>
<header class="header" style="display: none">
    <div class="header__top">
        <div class="container">
            <div class="header__top-wrapper">
                <div class="header__top-left">
                    <div class="header__top-description">
                        <?=get_bloginfo('name')?><span> • <?=pll__(get_bloginfo('description'))?></span>
                    </div>
                    <div class="header__top-left-address">
                        <img src="<?= get_template_directory_uri();?>/assets/img/icons/marker.svg">
                        <span><?=pll__('Адрес')?>:</span> <?=pll__(get_theme_mod('address'))?>
                    </div>
                </div>
                <div class="header__top-right">
                    <?php
                    $translations = pll_the_languages(array(
                        "raw" => 1,
                        'post_id' => $product ? $product->get_id() : null
                    ));
                    ?>
                    <div class="header__top-right-lang">
                        <?php foreach ($translations as $lang => $translation):?>
                            <a href="<?= $translation['url']?>" class="<?php if ($translation['current_lang']) echo 'lang--active';?> lang"><?=$lang?></a>
                        <?php
                        endforeach;
                        ?>
                    </div>
                    <div class="header__top-right-phone">
                        <img src="<?= get_template_directory_uri();?>/assets/img/icons/phone-call.svg" alt="">
                        <a href="tel:<?=str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone'))?>"><?=get_theme_mod('phone')?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header__nav" id="nav">
        <div class="container">
            <div class="shoppingcart__desktop-wrapper">
                <div class="shoppingcart__desktop">
                    <div class="shoppingcart__desktop-inner">
                        <ul class="shoppingcart__desktop-list">
                            <li class="shoppingcart__desktop-item"><p style="font-size: 16px;color: black;opacity: 0.4"><?=pll__('Вы еще ничего не выбрали')?></p></li>
                            <li class="shoppingcart__desktop-item" data-price="12340000">
                                <div class="shoppingcart__item-preview"></div>
                                <div class="shoppingcart__item-info">
                                    <div class="shoppingcart__item-code">
                                        Артикул: X643HWKSWD
                                    </div>
                                    <div class="shoppingcart__item-title">
                                        Тележка ручная MAGN...
                                    </div>
                                </div>
                                <div class="shoppingcart__item-price">
                                    12 340 000 <?=pll__('сум')?>
                                </div>
                                <div class="number" data-step="1" data-min="1" data-max="1000000">
                                    <input class="number-text" type="text" name="count" value="1">
                                    <a href="#" class="number-minus">−</a>
                                    <a href="#" class="number-plus">+</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="shoppingcart__desktop-sum">
                    <div class="shoppingcart__desktop-sum-inner">
                        <div class="shoppingcart__sum-result">
                            <?=pll__('Итого')?>: 0 <?=pll__('сум')?>
                        </div>
                        <div class="shoppingcart__sum-btn">
                            <a href="#"><?=pll__('Оформить')?></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header__nav-wrapper">
                <div class="header__nav-logo">
                    <a href="/"><img src="<?=get_theme_mod('header_logo')?>" alt="logo.png" width="130" height="31"></a>
                </div>
                <div class="header__nav-left">
                    <div class="header__nav-catalog">
                        <div class="header__desktop-menu">
                            <div class="desktop__menu-inner">
                                <ul class="desktop__menu-list">
                                    <?php
                                    if ( $terms && ! is_wp_error( $terms ) ) : // если категории найдены
                                        foreach ( $terms as $term ) { // перебираем категории
                                            $term_link = get_term_link( $term ); // получаем URL категории
                                            $term_thumb_url = get_term_meta( $term->term_id, 'thumbnail_id', true ); // получаем ID изображения миниатюры
                                            echo '<li class="desktop__menu-item"><a class="desktop__menu-link" href="' . esc_url( $term_link ) . '">' . esc_html( $term->name ) . '</a></li>'; // выводим заголовок и URL категории
                                        }
                                    endif;
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <a href="#">
                            <img src="<?= get_template_directory_uri();?>/assets/img/icons/bars.svg" class="bars-catalog">
                            <img src="<?= get_template_directory_uri();?>/assets/img/icons/close-catalog.svg" class="close-catalog close-catalog--hidden">
                            <span><?=pll__('Каталог')?></span>
                        </a>
                    </div>
                    <div class="header__nav-search-outer">
                        <?=get_search_form()?>
                        <ul class="ajax-search">
                            <li class="ajax-search__item">
                                <a href="#" class="ajax-search__link"></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="header__nav-right">
                    <div class="header__nav-favorite <?php if(!empty($favoriteItems)) echo 'selected';?>">
                        <a href="<?=get_permalink($fav_page)?>">
                            <img src="<?= get_template_directory_uri();?>/assets/img/icons/heart_filled.svg" alt="">
                            <span><?=pll__('Избранное')?></span>
                        </a>
                    </div>
                    <div class="header__nav-shoppingcart">
                        <a href="#" class="header__nav-shoppingcart-btn">
                            <img src="<?= get_template_directory_uri();?>/assets/img/icons/shopping-cart.svg">
                            <span><?=pll__('Корзина')?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header__mobile-menu">
        <div class="mobile__menu-inner">
            <div class="menu__mobile-close">
                <img src="<?= get_template_directory_uri();?>/assets/img/icons/close.svg" alt="">
            </div>
            <div class="menu__mobile-logo">
                <a href="/">
                    <img src="<?= get_template_directory_uri();?>/assets/img/logo_white.png" alt="">
                </a>
            </div>
            <nav class="menu__mobile-nav">
                <label><?=pll__('Навигация')?></label>
                <ul class="menu__mobile-list">
                    <li class="menu__mobile-item"><a href="<?=get_home_url()?>"><?=pll__('Главная страница')?></a></li>
                    <li class="menu__mobile-item has-sub-list">
                        <span><?=pll__('Каталог продукции')?></span>
                        <ul class="menu__mobile-sublist">
                            <?php
                            if ( $terms && ! is_wp_error( $terms ) ) : // если категории найдены
                                foreach ( $terms as $term ) { // перебираем категории
                                    $term_link = get_term_link( $term ); // получаем URL категории
                                    $term_thumb_url = get_term_meta( $term->term_id, 'thumbnail_id', true ); // получаем ID изображения миниатюры

                                    echo '<li class="menu__mobile-subitem"><a href="' . esc_url( $term_link ) . '">' . esc_html( $term->name ) . '</a></li>'; // выводим заголовок и URL категории
                                }
                            else :
                                echo '<li class="menu__mobile-subitem"><a href="#">'.pll__('Категорий не найдено.').'</a></li>';
                            endif;
                            ?>
                        </ul>
                    </li>
                    <li class="menu__mobile-item"><a href="<?php if(!is_home()) echo get_home_url();?>#hits"><?=pll__('Хиты продаж')?></a></li>
                    <li class="menu__mobile-item"><a href="<?php if(!is_home()) echo get_home_url();?>#offers"><?=pll__('Лучшие предложения')?></a></li>
                    <li class="menu__mobile-item"><a href="<?php if(!is_home()) echo get_home_url();?>#about"><?=pll__('О Компании')?></a></li>
                    <li class="menu__mobile-item"><a href="#footer"><?=pll__('Контакты')?></a></li>
                    <li class="menu__mobile-item has-sub-list">
                        <span><?=pll__('Язык')?></span>
                        <ul class="menu__mobile-sublist">
                            <?php
                            foreach ($translations as $lang => $translation):
                                ?>
                                <li class="menu__mobile-subitem"><a href="<?= $translation['url']?>" class="<?php if ($translation['current_lang']) echo 'lang--active';?> lang"><?=$lang?></a></li>
                            <?php
                            endforeach;
                            ?>
                        </ul>
                    </li>
                </ul>
            </nav>
            <div class="menu__mobile-contacts"></div>
        </div>
    </div>
</header>
<!-- Header end-->