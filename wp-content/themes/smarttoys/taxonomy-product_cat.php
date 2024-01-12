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
                        $categories = get_the_terms( $product->id, 'product_cat' );
                        $imgUrl = wp_get_attachment_url($product->get_image_id());
                        if (!$imgUrl) $imgUrl = wc_placeholder_img_src();
                        ?>
                        <div class="category__item">
							<?php require 'templates/card.php';?>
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