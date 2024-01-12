<?php wp_head();?>
<!DOCTYPE html>
<html lang="<?=pll_current_language();?>">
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
<!-- Header start-->
<?php
$args = array(
    'taxonomy' => 'product_cat', // указываем таксономию товаров
    'hide_empty' => true, // показываем пустые категории,
);
$terms = get_terms( $args ); // получаем список категорий
global $product;
$favoriteItems = WC()->session->get('favorites_ids');
if(empty($favoriteItems))
    $favoriteItems = [];
?>
<style>
    .has-sub-list--desktop:after{
        content: url('<?=get_template_directory_uri()?>/assets/img/icons/category_right.svg')
    }
    .has-sub-list--desktop:hover:after{
        content: url('<?=get_template_directory_uri()?>/assets/img/icons/category_right-blue.svg')
    }
    .has-sub-list:after {
        content: url("<?=get_template_directory_uri()?>/assets/img/icons/caret-down.svg");
        position: absolute;
        top: 20px;
        right: 20px;
        transition-duration: .3s;
    }
    .has-sub-list--opened:after {
        transform: rotate(90deg);
    }
    .header__nav-favorite:after {
        content: attr(data-count);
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
    .header__nav-shoppingcart:after {
        content: attr(data-count);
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
    .header__nav-centeritem:first-child:before {
        content: url('<?=get_template_directory_uri()?>/assets/img/icons/percentage.svg');
    }
    .header__nav-centeritem:last-child::before {
        content: url('<?=get_template_directory_uri()?>/assets/img/icons/megaphone.svg');
    }
    @media (max-width: 1000px) {
        .search-form::after {
        	content: url('<?=get_template_directory_uri()?>/assets/img/icons/search.svg');
        	position: absolute;
        	top: 33%;
        	right: 31px;
        }
    }
    .header__nav-shoppingcart[data-count="0"]::after,
    .header__nav-favorite[data-count="0"]::after {
        display:none;
    }
</style>
<header class="header">
    <div class="header__top">
        <div class="container">
            <div class="header__top-wrapper">
				<div class="header__top-desktop">
                    <div class="header__top-left">
    					<div class="header__top-logo">
    						<a href="<?=home_url();?>">
    							<img src="<?=get_template_directory_uri()?>/assets/img/logo_train_smart.svg" alt="logo" width="277" height="42">
    						</a>
    					</div>
                    </div>
                    <div class="header__top-center">
                        <div class="header__nav-search-outer">
                            <?=get_search_form()?>
                            <ul class="ajax-search">
                                <li class="ajax-search__item">
                                    <a href="#" class="ajax-search__link"></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="header__top-right">
                        <div class="header__nav-favorite" data-count="<?=count($favoriteItems)?>">
                            <a href="<?=get_page_link(68)?>">
                                <img src="<?= get_template_directory_uri();?>/assets/img/icons/heart.svg" alt="">
                            </a>
                        </div>
                        <div class="header__nav-shoppingcart" data-count="<?=WC()->cart->get_cart_contents_count()?>">
                            <a href="<?=wc_get_cart_url()?>" class="header__nav-shoppingcart-btn">
                                <img src="<?= get_template_directory_uri();?>/assets/img/icons/cart.svg">
                                <span class="header__nav-shoppingcart-text"><?=pll__('Корзина')?></span>
                            </a>
                        </div>
                    </div>
				</div>
 				<div class="header__top-mobile">
					<div class="header__top-left">
                        <div class="header__memu-burger header__nav-catalog">
                        	<img src="<?=get_template_directory_uri()?>/assets/img/icons/menu-burger.svg" alt="" />
                        </div>
    					<div class="header__top-logo">
    						<a href="<?=home_url();?>">
    							<img src="<?=get_template_directory_uri()?>/assets/img/logo_smart.svg" alt="logo" width="277" height="42">
    							<img src="<?=get_template_directory_uri()?>/assets/img/logo_train.svg" alt="logo" />
    						</a>
    					</div>
					</div>
					<div class="header__top-right">
                        <div class="header__nav-favorite" data-count="<?=count($favoriteItems)?>">
                            <a href="<?=get_page_link(68)?>">
                                <img src="<?= get_template_directory_uri();?>/assets/img/icons/heart.svg" alt="">
                            </a>
                        </div>
                        <div class="header__nav-shoppingcart" data-count="<?=WC()->cart->get_cart_contents_count()?>">
                            <a href="<?=wc_get_cart_url()?>" class="header__nav-shoppingcart-btn">
                                <img src="<?= get_template_directory_uri();?>/assets/img/icons/cart.svg">
                                <span class="header__nav-shoppingcart-text"><?=pll__('Корзина')?></span>
                            </a>
                        </div>
					</div>
 				</div>
            </div>
        </div>
    </div>
    <div class="header__nav" id="nav">
        <div class="container">
            <div class="header__nav-wrapper">
                <div class="header__nav-left">
                    <div class="header__nav-catalog">
                    <?php
                    if ( $terms && ! is_wp_error( $terms ) ){
                        renderCategories($terms);
                    }
                    ?>
                        <a href="#">
                            <img src="<?= get_template_directory_uri();?>/assets/img/icons/burger.svg" class="bars-catalog">
                            <img src="<?= get_template_directory_uri();?>/assets/img/icons/close-catalog.svg" class="close-catalog close-catalog--hidden">
                            <span><?=pll__('Категории товаров')?></span>
                        </a>
                    </div>

                </div>
                <div class="header__nav-center">
                	<ul class="header__nav-centermenu">
                		<li class="header__nav-centeritem"><a href="<?=get_page_link(79)?>"><?=pll__('Товары со скидкой')?></a></li>
                		<li class="header__nav-centeritem"><a href="<?php if (is_home()) echo '#sales' ; else echo home_url().'#sales'?>"><?=pll__('Акции')?></a></li>
                	</ul>
                </div>
                <div class="header__nav-right">
                	<ul class="header__nav-menu">
                		<li class="header__nav-item"><a href="">Новинки</a></li>
                		<li class="header__nav-item"><a href="<?php if (is_home()) echo '#hits' ; else echo home_url().'#hits'?>">Хиты продаж</a></li>
                		<li class="header__nav-item"><a href="<?php if (is_home()) echo '#about' ; else echo home_url().'#about'?>">О нас</a></li>
                		<li class="header__nav-item"><a href="#footer">Контакты</a></li>
                		<li class="header__nav-item lang --active"><a href="">RU</a></li>
                		<li class="header__nav-item lang"><a href="">UZ</a></li>
                	</ul>
                </div>



                <div class="header__mobile-search">
                    <div class="header__nav-search-outer">
                        <?=get_search_form()?>
                        <ul class="ajax-search">
                            <li class="ajax-search__item">
                                <a href="#" class="ajax-search__link"></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header__mobile-menu">
    		<div class="mobile__menu-inner">
				<div style="display: flex; justify-content: space-between;">
					<ul style="padding-left: 0; display: flex;">
						<?php
						  $translations = pll_the_languages( array( 'raw' => 1 ) );
						  
						  foreach ($translations as $lang):
						?>
						<li class="lang <?php if(pll_current_language() === $lang['slug']) echo '--active';?>"><a href="<?=$lang['url']?>"><?=$lang['slug']?></a></li>
						<?php endforeach;?>
					</ul>
                    <div class="menu__mobile-close">
                        <img src="<?= get_template_directory_uri();?>/assets/img/icons/close.svg" alt="">
                    </div>
				</div>
    		</div>
            <div class="mobile__menu-inner">
                <div class="menu__mobile-logo">
                    <a href="/">
                        <img src="<?=get_template_directory_uri();?>/assets/img/logo_train_smart.svg" alt="">
                    </a>
                </div>
            </div>
            <nav class="menu__mobile-nav">
            	<div class="mobile__menu-inner">
            		<label class="mobile_label"><?=pll__('Каталог')?></label>
            	</div>
                <ul class="menu__mobile-list">
                	<?php
                	   $categories = get_terms([
                	       'taxonomy' => 'product_cat'
                	   ]);
                	   foreach ($categories as $category):
                	       $children_categories = get_terms([
                	           'parent' => $category->term_id,
                	           'taxonomy' => 'product_cat',
                	           'hide_empty' => false
                	       ]);
                	?>
                        <li class="menu__mobile-item <?php if(!empty($children_categories)) echo 'has-sub-list';?>">
                        	<?php if(empty($children_categories)):?>
                    			<a class="menu__mobile-item-link" href="<?=get_term_link($category, 'product_cat')?>"><?=$category->name?></a>
                			<?php else:?>
                				<span class="menu__mobile-item-link"><?=$category->name?></span>
                    			<ul class="menu__mobile-sublist">                    			
                				<?php foreach ($children_categories as $children_category):?>
                    				<li class="menu__mobile-subitem">
                    					<a class="menu__mobile-item-link" href="<?=get_term_link($children_category, 'product_cat')?>"><?=$children_category->name?></a>
                    				</li>
                				<?php endforeach;?>
                				</ul>
            				<?php endif;?>
                        </li>
                	<?php endforeach;?>
                </ul>
            </nav>
            <nav class="navigation">
            	<div class="mobile__menu-inner">
            		<label class="mobile_label"><?=pll__('Навигация')?></label>
            		<ul class="menu__mobile-list">
            			<li class="nav-item">
            				<a class="nav-link" href="#"><?=pll__('Новинки');?></a>
            			</li>
            			<li class="nav-item">
            				<a class="nav-link" href="#"><?=pll__('Хиты продаж');?></a>
            			</li>
            			<li class="nav-item">
            				<a class="nav-link" href="#"><?=pll__('О нас');?></a>
            			</li>
            			<li class="nav-item">
            				<a class="nav-link" href="#"><?=pll__('Контакты');?></a>
            			</li>
            		</ul>
            	</div>
            </nav>
    </div>
</header>
<!-- Header end-->
<?php
function renderCategories(array $terms, bool $isChild = false) {
    ?>
    <div class="header__desktop-menu <?php if($isChild) echo '--sublist';?>">
        <div class="desktop__menu-inner">
            <ul class="desktop__menu-list">
                <?php
                if(!$isChild) {
                    echo '<li style="border-bottom: 1px solid #4686d0;
  padding: 14px 0;
  font-weight: 500;
  color: #4686d0;"class="desktop__menu-item"><a class="desktop__menu-link" href="' . get_page_link(64) . '">Все категории</a></li>';
                }
                if ( $terms && ! is_wp_error( $terms ) ) :
                    foreach ( $terms as $term ) {
                        $term_link = get_term_link( $term );
                        $term_thumb_url = get_term_meta( $term->term_id, 'thumbnail_id', true );
                        $children_terms = get_terms([
                            'parent' => $term->term_id,
                            'hide_empty' => false,
                            'taxonomy' => 'product_cat'
                        ]);
                        if(!empty($children_terms)) {
                            ?>
                            <li class="desktop__menu-item has-sub-list--desktop">
                            	<span><?=$term->name?></span>
                            <?php
                            renderCategories($children_terms, true);
                            ?>
                            </li>
                            <?php
                        } else {
                            echo '<li class="desktop__menu-item"><a class="desktop__menu-link" href="' . esc_url( $term_link ) . '">' . esc_html( $term->name ) . '</a></li>';
                        }
                    }
                endif;
                ?>
            </ul>
        </div>
    </div>
    <?php
}