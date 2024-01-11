<?php
/**
 * Template Name: Каталог
 *
 */
get_header();
$hide_empty = false;
$args = array(
    'taxonomy' => 'product_cat',
    'hide_empty' => $hide_empty,
);
$isSubCatalog = false;
$currentTerm = null;

if (isset ($_GET['child_category']) && !empty($_GET['child_category'])) {
    $args = [
        'parent' => $_GET['child_category'],
        'taxonomy' => 'product_cat',
        'hide_empty' => $hide_empty
    ];
    $currentTerm = get_term($_GET['child_category']);
    $isSubCatalog = true;
}

$terms = get_terms( $args );
?>
<main class="main">
	<div class="container">
	
        <!--  Categories start -->
        <section class="categories">
            <a name="popular-categories"></a>
            <h3 class="title categories__title" style="margin-top: 0;"><?php if($isSubCatalog) echo $currentTerm->name; else echo pll__('Все категории')?></h3>
            <div class="categories__items all_categories">
                <?php
                if ( $terms && ! is_wp_error( $terms )) : // если категории найдены
                    foreach ( $terms as $term ) : // перебираем категории
                        $children_terms = get_terms([
                            'parent' => $term->term_id,
                            'taxonomy' => 'product_cat',
                            'hide_empty' => $hide_empty
                        ]);
                        
                        $term_link = get_term_link( $term ); // получаем URL категории
                        if (!empty($children_terms)) {
                            $term_link = get_permalink();
                            
                            if(strpos($term_link, '?') !== false) {
                                $term_link .= "&child_category=" . $term->term_id;
                            } else {
                                $term_link .= "?child_category=" . $term->term_id;
                            }
                        }
                        
                        $term_thumb_url = get_term_meta( $term->term_id, 'thumbnail_id', true ); // получаем ID изображения миниатюры
                            ?>
                            <div class="categories__item"
                                 style="background-image: url('<?php if ( $term_thumb_url ) {echo wp_get_attachment_url( $term_thumb_url, 'full' );} else {echo get_template_directory_uri() . '/assets/img/category_default.png';}?>');">
                                <a href="<?=esc_url( $term_link )?>">
                                    <span class="categories__item-description">
                                        <span class="categories__item-label"><?=pll__('Раздел')?></span>
                                        <span class="categories__item-title">
                                            <?=esc_html( $term->name )?>
                                        </span>
                                        <span class="morebtn categories_more">Смотреть</span>
                                    </span>
                                </a>
                            </div>
                        <?php
                    endforeach;
                endif;
                ?>
            </div>
        </section>
        <!--  Categories end -->
        
	</div>
	<style>
	.all_categories {
	   display: grid;
	   grid-template-columns: repeat(3, 1fr);
	}
	</style>
</main>
<?php
get_footer();