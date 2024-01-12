<?php

add_theme_support( 'woocommerce' );

add_action( 'customize_register', 'smarttoys_customize_register' );
add_action( 'wp_enqueue_scripts', 'load_smarttoys_scripts' );
add_action( 'init', 'smarttoys_custom_post_type' );
function load_smarttoys_scripts()
{
    wp_enqueue_style('null', get_template_directory_uri() . '/assets/css/null.min.css');
    wp_enqueue_style('slick', get_template_directory_uri() . '/assets/css/libs/slick.css');
    wp_enqueue_style('checkout', get_template_directory_uri() . '/assets/css/checkout.css');
    wp_enqueue_style('slick-theme', get_template_directory_uri() . '/assets/css/libs/slick-theme.css');
    wp_enqueue_style( 'style', get_stylesheet_uri(), ['null', 'slick', 'slick-theme']);
    wp_enqueue_style('munulli-media', get_template_directory_uri() . '/assets/css/media.css', ['null', 'style']);

    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/libs/jquery.js');
    wp_enqueue_script('inputmask', get_template_directory_uri() . '/assets/js/libs/inputmask.js', ['jquery']);
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/libs/slick.js', ['jquery']);
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/script.js', ['jquery']);
    wp_enqueue_script('form-validator', get_template_directory_uri() . '/assets/js/libs/js-form-validator.min.js');

    wp_localize_script('main', 'translations', [
        'code' => pll__('Артикул'),
        'summary' => pll__('Итого'),
        'no_chose' => pll__('Вы еще ничего не выбрали'),
        'currency' => pll__('сум'),
        'current_lang' => pll_current_language(),
        'url' => admin_url('admin-ajax.php'),


        'ajax_url' => admin_url('admin-ajax.php'),
        'ajax_add_to_fav' => wp_create_nonce('ajax_add_to_fav'),
        'ajax_remove_from_fav' => wp_create_nonce('ajax_remove_from_fav'),
        'security' => wp_create_nonce('security'),
    ]);
}


// Initiate the WooCommerce Sessions manually for guest users.
add_action('woocommerce_init', function () {
    if (is_user_logged_in() || is_admin()) {
        return;
    }
    if (isset(WC()->session)) {
        if (!WC()->session->has_session()) {
            WC()->session->set_customer_session_cookie(true);
        }
    }
});




function smarttoys_customize_register($wp_customize )
{
    $wp_customize->add_section(
        'munulli_section',
        array(
            'title'       => 'Smarttoys Тема',
            'priority'    => 1,
            'description' => 'Тут вы можете заполнить контактную информацию',
        )
    );

    //address
    $wp_customize->add_setting( 'address',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
    );

    $wp_customize->add_control('address', [
        'label' => __( 'Адрес' ),
        'description' => esc_html__( 'Адрес компании, отображается в подвале и шапке сайта' ),
        'section' => 'munulli_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'text', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите адрес...' ),
        ),
    ]);

    //phone
    $wp_customize->add_setting( 'phone',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
    );

    $wp_customize->add_control('phone', [
        'label' => __( 'Телефон' ),
        'description' => esc_html__( 'Телефон, отображается в подвале и шапке сайта' ),
        'section' => 'munulli_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'text', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите телефон...' ),
        ),
    ]);

    $wp_customize->add_setting( 'header_logo' );
    $wp_customize->add_setting( 'footer_logo' );
    $wp_customize->add_setting( 'footer_image' );


    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'header_logo',
            [
                'label'    => 'Логотип сайта(шапка)',
                'settings' => 'header_logo',
                'section'  => 'munulli_section'
            ]
        )
    );
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'footer_logo',
            [
                'label'    => 'Логотип сайта(подвал)',
                'settings' => 'footer_logo',
                'section'  => 'munulli_section'
            ]
        )
    );
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'footer_image',
            [
                'label'    => 'Изображение в подвале сайта',
                'settings' => 'footer_image',
                'section'  => 'munulli_section'
            ]
        )
    );


    $wp_customize->add_setting( 'contacts_text',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
    );
    $wp_customize->add_control('contacts_text', [
        'label' => __( 'Текст формы' ),
        'description' => esc_html__( 'Текст который отобрадается в подвале перед формой' ),
        'section' => 'munulli_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'textarea', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите текс...' ),
        ),
    ]);
}

function smarttoys_custom_post_type()
{
    // Set the labels. This variable is used in the $args array
    $labels = array(
        'name'               => __( 'Бренд' ),
        'singular_name'      => __( 'Бренд' ),
        'add_new'            => __( 'Добавить бренд' ),
        'add_new_item'       => __( 'Добавить бренд' ),
        'edit_item'          => __( 'Редактировать бренд' ),
        'new_item'           => __( 'Новый бренд' ),
        'all_items'          => __( 'Все бренды' ),
        'view_item'          => __( 'Посмотреть бренд' ),
        'search_items'       => __( 'Поиск бренда' ),
        'featured_image'     => 'Логотип',
        'set_featured_image' => 'Добавить логотип'
    );
// The arguments for our post type, to be entered as parameter 2 of register_post_type()
    $args = array(
        'labels'            => $labels,
        'description'       => 'Раздел Бренды',
        'public'            => true,
        'menu_position'     => 5,
        'supports'          => array('thumbnail', 'title'),
        'has_archive'       => true,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'query_var'         => true,
        'menu_icon' => 'dashicons-businessperson'
    );
    // Call the actual WordPress function
    // Parameter 1 is a name for the post type
    // Parameter 2 is the $args array
    register_post_type('our_clients', $args);


    // Set the labels. This variable is used in the $args array
    $labels = array(
        'name'               => __( 'Слайдер' ),
        'singular_name'      => __( 'Слайд' ),
        'add_new'            => __( 'Добавить слайд' ),
        'add_new_item'       => __( 'Добавить слайд' ),
        'edit_item'          => __( 'Редактировать слайд' ),
        'new_item'           => __( 'Новый слайд' ),
        'all_items'          => __( 'Все слайды' ),
        'view_item'          => __( 'Посмотреть слайды' ),
        'search_items'       => __( 'Поиск слайда' ),
        'featured_image'     => 'Задний фон',
        'set_featured_image' => 'Добавить задний фон'
    );
// The arguments for our post type, to be entered as parameter 2 of register_post_type()
    $args = array(
        'labels'            => $labels,
        'description'       => 'Слайдер на главной странице',
        'public'            => true,
        'menu_position'     => 5,
        'supports'          => array('thumbnail', 'title', 'excerpt'),
        'has_archive'       => true,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'query_var'         => true,
        'taxonomies'        => ['product_cat'],
        'menu_icon' => 'dashicons-slides'
    );
    // Call the actual WordPress function
    // Parameter 1 is a name for the post type
    // Parameter 2 is the $args array
    register_post_type('main_slider', $args);


    // Set the labels. This variable is used in the $args array
    $labels = array(
        'name'               => __( 'Акции' ),
        'singular_name'      => __( 'Акция' ),
        'add_new'            => __( 'Добавить акцию' ),
        'add_new_item'       => __( 'Добавить акцию' ),
        'edit_item'          => __( 'Редактировать акцию' ),
        'new_item'           => __( 'Новая акция' ),
        'all_items'          => __( 'Все акции' ),
        'view_item'          => __( 'Посмотреть акцию' ),
        'search_items'       => __( 'Поиск акции' ),
        'featured_image'     => 'Задний фон',
        'set_featured_image' => 'Добавить задний фон'
    );
// The arguments for our post type, to be entered as parameter 2 of register_post_type()
    $args = array(
        'labels'            => $labels,
        'description'       => 'Раздел с акциями',
        'public'            => true,
        'menu_position'     => 5,
        'supports'          => array('thumbnail', 'title', 'editor', 'excerpt'),
        'has_archive'       => true,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'query_var'         => true,
        'menu_icon' => 'dashicons-money-alt'
    );
    // Call the actual WordPress function
    // Parameter 1 is a name for the post type
    // Parameter 2 is the $args array
    register_post_type('sales', $args);
}

add_filter('navigation_markup_template', 'munulli_navigation_template', 10, 2 );
function munulli_navigation_template( $template, $class )
{
    return '
 <nav class="%1$s" role="navigation">
  <div class="nav-links">%3$s</div>
 </nav>    
 ';
}

// ajax поиск по сайту
add_action("wp_ajax_nopriv_ajax_search", "ajax_search");
add_action("wp_ajax_ajax_search", "ajax_search");
function ajax_search()
{
    $args = array(
        "post_type"      => "product", // Тип записи: post, page, кастомный тип записи
        "post_status"    => "publish",
        "order"          => "DESC",
        "orderby"        => "date",
        "s"              => $_POST["term"],
        "posts_per_page" => 10
    );
    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();
            $link = get_the_permalink();
            $title = get_the_title();

            echo "<li class='ajax-search__item'>
    <a href='$link' class='ajax-search__link'>$title</a>
</li>";
        endwhile;
        $url = get_home_url();
        if ($query->max_num_pages > 1)
            echo "<li class='ajax-search__item'>
    <a href='$url?s={$_POST['term']}' class='ajax-search__link' style='font-weight: 600;'>".pll__('Посмотреть все результаты')."</a>
</li>";
    } else {
        echo pll__('Ничего не найдено');
    }
    exit;
}
/**
 * Задание дефолтной цены для товара в 0,
 * если она не указана вручную
 *
 * @param int    $post_id идентификатор товара
 * @param object $post    объект поста
 */
function mihdan_product_default_price( $post_id, $post ) {
    $product     = wc_get_product( $post_id );
    $already_set = get_post_meta( $post_id, '_set_default_price', true );
    $price       = $product->get_price();

    if ( 'yes' !== $already_set && empty( $price ) ) {
        $product->set_regular_price( '0' );
        $product->save();

        update_post_meta( $post_id, '_set_default_price', 'yes' );
    }
}
add_action( 'woocommerce_process_product_meta', 'mihdan_product_default_price', 999, 2 );


// add to cart api
add_action('wp_ajax_ajax_add_to_cart', 'add_to_cart');
add_action( 'wp_ajax_nopriv_add_to_cart', 'add_to_cart' );

function add_to_cart() {
    if (!isset($_POST['security']) && !wp_verify_nonce($_POST['security'], 'security')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($product_id > 0) {
        // Add the product to the cart
        WC()->cart->add_to_cart($product_id);
        
        // Return a JSON response
        wp_send_json_success(['cart_count' => WC()->cart->get_cart_contents_count()]);
    } else {
        // Return a JSON response for failure
        wp_send_json_error();
    }
    
    wp_die();
}

// add to favorite api
add_action('wp_ajax_add_to_favorites', 'add_to_favorites_ajax');
add_action('wp_ajax_nopriv_add_to_favorites', 'add_to_favorites_ajax');

function add_to_favorites_ajax() {
    // Check nonce
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_add_to_fav')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }
    
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    // Perform actions to add product to favorites
    // You can use WooCommerce functions like wc_add_to_favorites here
    
    $favorites =  WC()->session->get( 'favorites_ids' );
    if(empty($favorites)) {
        $favorites = [$product_id];
    } else if(!in_array($product_id, $favorites)) {
        $favorites[] = $product_id;
    }
    WC()->session->set('favorites_ids', $favorites);
    wp_send_json_success(['count' => count($favorites)]);
}



// delete from cart api
add_action('wp_ajax_ajax_delete_from_cart', 'delete_from_cart');
add_action( 'wp_ajax_nopriv_delete_from_cart', 'delete_from_cart' );

function delete_from_cart() {
    if ( !isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'security') ) {
        die('Permission check failed');
    }
    
    WC()->cart->remove_cart_item($_POST['cart_item_key']);
    wp_send_json_success(['cart_count' => WC()->cart->get_cart_contents_count(), 'total_count' => WC()->cart->get_cart_contents_total()]);
}

// delete from favorite api

add_action('wp_ajax_remove_from_favorites', 'remove_from_favorites_ajax');
add_action('wp_ajax_nopriv_remove_from_favorites', 'remove_from_favorites_ajax');

function remove_from_favorites_ajax() {
    // Check nonce
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_remove_from_fav')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

    // Perform actions to remove product from favorites
    // You can use WooCommerce functions like wc_remove_from_favorites here

    $favorites = WC()->session->get('favorites_ids');

    if (($key = array_search($product_id, $favorites)) !== false) {
        unset($favorites[$key]);
    }

    WC()->session->set('favorites_ids', $favorites);
    wp_send_json_success(['count' => count($favorites)]);
}

// set product amount

add_action('wp_ajax_set_product_amount', 'set_product_amount');
add_action('wp_ajax_nopriv_set_product_amount', 'set_product_amount');

function set_product_amount() {
    // Check nonce
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'security')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }

    $key = $_POST['cart_item_key'];
    $count = (int)$_POST['count'];

    WC()->cart->set_quantity( $key, $count );


    wp_send_json_success(['cart_count' => WC()->cart->get_cart_contents_count(), 'total_count' => WC()->cart->get_cart_contents_total()]);
}

pll_register_string('popular_category', 'Популярные категории');
pll_register_string('hit_sales', 'Хиты продаж');
pll_register_string('bets_offers', 'Лучшие предложения');
pll_register_string('contacts_footer', 'Контакты');
pll_register_string('search', 'Поиск');
pll_register_string('catalog', 'Каталог');
pll_register_string('favorite', 'Избранное');
pll_register_string('shoppinkcart', 'Корзина');
pll_register_string('our_clients', 'Наши клиенты');
pll_register_string('header_description', get_bloginfo('description'));
pll_register_string('header_address', 'Адрес');
pll_register_string('header_search', 'Поиск по каталогу');
pll_register_string('about', 'О Компании');
pll_register_string('policy', 'Отправляя данную форму вы соглашаетесь на обработку персональных данных.');
pll_register_string('address', get_theme_mod('address'));
pll_register_string('form_text', get_theme_mod('contacts_text'));
pll_register_string('send_form', 'Отправить заявку');
pll_register_string('similar_products', 'Похожие товары');
pll_register_string('category', 'Категория');
pll_register_string('check', 'Смотреть');
pll_register_string('main_page', 'Главная страница');
pll_register_string('product_register', 'Оформить');
pll_register_string('code', 'Артикул');
pll_register_string('navigation', 'Навигация');
pll_register_string('catalog_products', 'Каталог продукции');
pll_register_string('name', 'Ваше имя');
pll_register_string('phone', 'Номер телефона');
pll_register_string('comment', 'Комментарий (не обязательно)');
pll_register_string('properties', 'Характеристики');
pll_register_string('product_description', 'Описание');
pll_register_string('call_us', 'Звоните нам по номеру:');
pll_register_string('search_not_found', 'По вашему запросу ничего не найдено');
pll_register_string('have_questions', 'Возникли вопросы?');
pll_register_string('buy_product', 'Оформление заказа');
pll_register_string('buy_product_btn', 'Оформить заказ');
pll_register_string('summary', 'Итого');
pll_register_string('no_chose', 'Вы еще ничего не выбрали');
pll_register_string('category_not_found', 'Категорий не найдено.');
pll_register_string('lead_form', 'Укажите ваши контактные данные и наши менеджеры свяжутся с Вами в ближайшее время');
pll_register_string('abot_card1', 'Скидка до 20% для оптовых клиентов');
pll_register_string('abot_card2', 'Сертифицированная продукция');
pll_register_string('abot_card3', 'Доставка по всей территории Республике Узбекистан');
pll_register_string('wait_for_call', 'Скоро мы с вами свяжемся, пожалуйста, ожидайте.');
pll_register_string('form_sent', 'Заявка успешно отправлена!');
pll_register_string('ajax_not_found', 'Ничего не найдено');
pll_register_string('to_shoppingcart', 'В корзину');
pll_register_string('to_favorite', 'В избранное');
pll_register_string('in_favorite', 'В избранном');
pll_register_string('in_stock', 'В наличии');
pll_register_string('out_of_stock', 'Нет в наличии');
pll_register_string('empty_favorite', 'Ваш список избранного пока пуст');
pll_register_string('check_all', 'Посмотреть все результаты');
pll_register_string('currency', 'сум');
pll_register_string('lang', 'Язык');