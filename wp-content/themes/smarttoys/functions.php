<?php

add_theme_support( 'woocommerce' );

add_action( 'customize_register', 'smarttoys_customize_register' );
add_action( 'wp_enqueue_scripts', 'load_munulli_scripts' );
add_action( 'init', 'smarttoys_custom_post_type' );
function load_munulli_scripts()
{
    wp_enqueue_style('null', get_template_directory_uri() . '/assets/css/null.min.css');
    wp_enqueue_style('slick', get_template_directory_uri() . '/assets/css/libs/slick.css');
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
        'url' => admin_url('admin-ajax.php')
    ]);
}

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
        'name'               => __( 'Наши клиенты' ),
        'singular_name'      => __( 'Клиент' ),
        'add_new'            => __( 'Добавить клиента' ),
        'add_new_item'       => __( 'Добавить клиента' ),
        'edit_item'          => __( 'Редактировать клиента' ),
        'new_item'           => __( 'Новый клиент' ),
        'all_items'          => __( 'Все клиенты' ),
        'view_item'          => __( 'Посмотреть клиента' ),
        'search_items'       => __( 'Поиск клиента' ),
        'featured_image'     => 'Логотип',
        'set_featured_image' => 'Добавить логотип'
    );
// The arguments for our post type, to be entered as parameter 2 of register_post_type()
    $args = array(
        'labels'            => $labels,
        'description'       => 'Раздел наши клиенты',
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

//favorite posts array
function favorite_id_array() {
    if (!empty( $_COOKIE['favorite_post_ids'])) {
        return array_map(function ($e) {return intval($e);}, explode(',', $_COOKIE['favorite_post_ids']));
    }
    else {
        return [];
    }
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


add_action('wp_ajax_ajax_order', 'ajax_order_callback_wp');
add_action( 'wp_ajax_nopriv_ajax_order', 'ajax_order_callback_wp' );

function ajax_order_callback_wp() {

    $address = [
        'first_name' => $_POST['name'],
        'phone'      => $_POST['phone'],
    ];
    if(empty($_POST['name']) || empty('phone'))
        exit('Empty required fields');

    //[id => count]
    $products_request = $_POST['products'];
    foreach ($products_request as $p) {
        if (empty($p))
            exit('Empty products');
    }
    $products = wc_get_products([
        'include' => array_keys($products_request)
    ]);
    $order = wc_create_order();
    $goods_text = '';
    $total_cost = 0;
    foreach ($products as $product) {
        $product_count = $products_request[$product->get_id()];
        $order->add_product($product, $product_count);
        $total_cost += $product->get_price()*$product_count;
        $goods_text .= PHP_EOL . PHP_EOL . "● Название: " . $product->get_name() . PHP_EOL . "<i>- Количество: " . $product_count . '</i>' . PHP_EOL . '<i>- Цена за единицу: ' . $product->get_price()  . '</i>' . PHP_EOL . "<i>- Итог: " . $product->get_price()*$product_count . '</i>';
    }
    $order->set_address( $address, 'billing' );
    $order->calculate_totals();

    $text = '<b>Номер заказа: ' . get_post_meta($order->get_id(), '_order_number', true) . '</b>' . PHP_EOL . 'ФИО: ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . PHP_EOL . 'Телефон: ' . $_POST['phone'] . PHP_EOL .
        PHP_EOL . 'Товары:' . $goods_text . PHP_EOL . PHP_EOL . '<b>Общая стоимость: ' . $total_cost . '</b>';
    wp_remote_get('https://api.telegram.org/bot6691928539:AAGjA7iYFrQZnysXjBQk0ETFHbJF9tR9UVk/sendMessage?chat_id=-4029956208&parse_mode=html&text=' . $text);
}

add_action('wp_ajax_ajax_lead', 'ajax_lead_callback_wp');
add_action( 'wp_ajax_nopriv_ajax_lead', 'ajax_lead_callback_wp' );

function ajax_lead_callback_wp()
{
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $comment = $_POST['comment'];
    $url = $_POST['url'];

    $text = 'Имя: ' . $name . PHP_EOL . 'Телефон: ' . $phone . PHP_EOL . 'Комментарий: ' . $comment . PHP_EOL . PHP_EOL . "<a href=\"$url\">Ссылка</a>";
    wp_remote_get('https://api.telegram.org/bot6691928539:AAGjA7iYFrQZnysXjBQk0ETFHbJF9tR9UVk/sendMessage?chat_id=-4029956208&parse_mode=html&text=' . $text);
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