<?php
/**
 * _S functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package _S
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function my_test_task_name_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on _S, use a find and replace
		* to change 'my-test-task-name' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'my-test-task-name', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'my-test-task-name' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'my_test_task_name_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'my_test_task_name_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function my_test_task_name_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'my_test_task_name_content_width', 640 );
}
add_action( 'after_setup_theme', 'my_test_task_name_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function my_test_task_name_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'my-test-task-name' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'my-test-task-name' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'my_test_task_name_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function my_test_task_name_scripts() {
	wp_enqueue_style( 'my-test-task-name-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'my-test-task-name-style', 'rtl', 'replace' );

	wp_enqueue_script( 'my-test-task-name-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
        // --- ДОБАВЛЯЕМ ПОДКЛЮЧЕНИЕ CUSTOM.JS ---
        wp_enqueue_script(
            'my-test-task-name-custom',          // Уникальный идентификатор скрипта
            get_template_directory_uri() . '/js/custom.js',  // Путь к файлу
            array('jquery'),                     // Зависимости (например, jQuery)
            _S_VERSION,                          // Версия (для кэша)
            true                                 // Подключать в футере (true) или хедере (false)
        );

        // Передаём переменные в скрипт (например, ajaxurl для AJAX-запросов)
        wp_localize_script(
            'my-test-task-name-custom',
            'myThemeData',
            array(
                'ajaxurl' => admin_url('admin-ajax.php'), // Обязательно для AJAX в фронтенде
                'nonce'   => wp_create_nonce('save_doctor_nonce') // Пример: nonce для безопасности
            )
        );
        // --- КОНЕЦ ДОБАВЛЕНИЯ ---
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'my_test_task_name_scripts' );



/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

if ( ! function_exists( 'register_doctors_cpt' ) ) {
    /**
 * Регистрация кастомного типа записи "Доктор"
 */
function register_doctors_cpt() {
    $labels = array(
        'name'                  => _x( 'Доктора', 'Post type general name', 'your-theme-textdomain' ),
        'singular_name'         => _x( 'Доктор', 'Post type singular name', 'your-theme-textdomain' ),
        'menu_name'             => _x( 'Доктора', 'Admin Menu text', 'your-theme-textdomain' ),
        'name_admin_bar'        => _x( 'Доктор', 'Add New on Toolbar', 'your-theme-textdomain' ),
        'add_new'               => __( 'Добавить нового', 'your-theme-textdomain' ),
        'add_new_item'          => __( 'Добавить нового доктора', 'your-theme-textdomain' ),
        'new_item'              => __( 'Новый доктор', 'your-theme-textdomain' ),
        'edit_item'             => __( 'Редактировать доктора', 'your-theme-textdomain' ),
        'view_item'             => __( 'Просмотреть доктора', 'your-theme-textdomain' ),
        'all_items'             => __( 'Все доктора', 'your-theme-textdomain' ),
        'search_items'          => __( 'Искать докторов', 'your-theme-textdomain' ),
        'parent_item_colon'     => __( 'Родительский доктор:', 'your-theme-textdomain' ),
        'not_found'             => __( 'Доктора не найдены.', 'your-theme-textdomain' ),
        'not_found_in_trash'    => __( 'В корзине доктора не найдены.', 'your-theme-textdomain' ),
        'featured_image'        => _x( 'Фото доктора', 'Overrides the “Featured Image” phrase', 'your-theme-textdomain' ),
        'set_featured_image'    => _x( 'Установить фото доктора', 'Overrides the “Set featured image” phrase', 'your-theme-textdomain' ),
        'remove_featured_image' => _x( 'Удалить фото доктора', 'Overrides the “Remove featured image” phrase', 'your-theme-textdomain' ),
        'use_featured_image'    => _x( 'Использовать как фото доктора', 'Overrides the “Use as featured image” phrase', 'your-theme-textdomain' ),
        'archives'              => _x( 'Архив докторов', 'The post type archive label used in nav menus.', 'your-theme-textdomain' ),
        'insert_into_item'      => _x( 'Вставить в описание доктора', 'Overrides the “Insert into post”/”Insert into page” phrase', 'your-theme-textdomain' ),
        'uploaded_to_this_item' => _x( 'Загружено для этого доктора', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase', 'your-theme-textdomain' ),
        'filter_items_list'     => _x( 'Фильтровать список докторов', 'Screen reader text for the filter links heading', 'your-theme-textdomain' ),
        'items_list_navigation' => _x( 'Навигация по докторам', 'Screen reader text for the pagination heading on the post type listing screen', 'your-theme-textdomain' ),
        'items_list'            => _x( 'Список докторов', 'Screen reader text for the items list heading on the post type listing screen', 'your-theme-textdomain' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,              // публичный тип записи
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'doctors' ),  // slug в URL: /doctors/имя-доктора/
        'capability_type'    => 'post',
        'has_archive'        => true,              // есть архив (/doctors/)
        'hierarchical'       => false,             // не как страницы, а как посты
        'menu_position'      => 20,                // позиция в меню (после "Записи")
        'menu_icon'          => 'dashicons-businessperson',  // иконка (можно поменять на dashicons-stethoscope или другую)
        'supports'           => array(             // поддержка нужных фич
            'title',          // заголовок
            /*'editor',         // редактор контента (Gutenberg)*/
            'thumbnail',      // изображение записи (featured image)
            'excerpt',        // отрывок
        ),
        'show_in_rest'       => true,              // обязательно для Gutenberg и REST API
        'taxonomies'         => array(),           // если потом добавишь категории/теги — укажи здесь
    );

    register_post_type( 'doctors', $args );
    }
add_action( 'init', 'register_doctors_cpt' );
}

if ( ! function_exists( 'register_specialization_taxonomy' ) ) {
    function register_specialization_taxonomy() {
    $labels = array(
        'name'              => _x( 'Специализации', 'taxonomy general name', 'your-theme' ),
        'singular_name'     => _x( 'Специализация', 'taxonomy singular name', 'your-theme' ),
        'search_items'      => __( 'Искать специализации', 'your-theme' ),
        'all_items'         => __( 'Все специализации', 'your-theme' ),
        'parent_item'       => __( 'Родительская специализация', 'your-theme' ),
        'parent_item_colon' => __( 'Родительская специализация:', 'your-theme' ),
        'edit_item'         => __( 'Редактировать специализацию', 'your-theme' ),
        'update_item'       => __( 'Обновить специализацию', 'your-theme' ),
        'add_new_item'      => __( 'Добавить новую специализацию', 'your-theme' ),
        'new_item_name'     => __( 'Название новой специализации', 'your-theme' ),
        'menu_name'         => __( 'Специализации', 'your-theme' ),
    );

    $args = array(
        'hierarchical'      => true,          // ← вот ключ: true = как категории
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'specialization' ),
        'show_in_rest'      => true,          // для Gutenberg + REST API
    );

    register_taxonomy( 'specialization', array( 'doctors' ), $args );
}
add_action( 'init', 'register_specialization_taxonomy', 0 );
}
if ( ! function_exists( 'doctors_add_meta_box' ) ) {
    /**
 * Добавляем метабокс для докторов
 */
function doctors_add_meta_box() {
    add_meta_box(
        'doctors_meta_box',           // ID метабокса
        'Дополнительные данные врача', // Заголовок
        'doctors_meta_box_callback',  // Функция вывода полей
        'doctors',                    // Тип записи
        'normal',                     // Расположение (normal, side, advanced)
        'high'                        // Приоритет (high, low)
    );
}
}
add_action( 'add_meta_boxes', 'doctors_add_meta_box' );
// Скрываем стрелку свёртывания метабокса
function doctors_meta_box_hide_handle() {
    echo '<style>
        #doctors_meta_box .handlediv {
            display: none !important;
        }
        #doctors_meta_box {
            display: block !important;
        }
    </style>';
}
add_action('admin_head', 'doctors_meta_box_hide_handle');
/**
 * Вывод полей внутри метабокса
 */

function doctors_meta_box_callback( $post ) {
    // Nonce для безопасности (обязательно!)
    wp_nonce_field( 'doctors_meta_save', 'doctors_meta_nonce' );

    // Получаем текущие значения (если есть)
    $experience = get_post_meta( $post->ID, 'doctor_experience', true );
    $price_from = get_post_meta( $post->ID, 'doctor_price_from', true );
    $rating     = get_post_meta( $post->ID, 'doctor_rating', true );

    // Поля
    ?>
    <p>
        <label for="doctor_experience">Стаж врача (лет):</label><br>
        <input type="number" id="doctor_experience" name="doctor_experience" 
               value="<?php echo esc_attr( $experience ); ?>" min="0" step="1" style="width:100%;">
    </p>

    <p>
        <label for="doctor_price_from">Цена от (₽ / € / $):</label><br>
        <input type="number" id="doctor_price_from" name="doctor_price_from" 
               value="<?php echo esc_attr( $price_from ); ?>" min="0" step="any" style="width:100%;">
    </p>

    <p>
        <label for="doctor_rating">Рейтинг (0–5):</label><br>
        <input type="number" id="doctor_rating" name="doctor_rating" 
               value="<?php echo esc_attr( $rating ); ?>" min="0" max="5" step="0.1" style="width:100%;">
        <small>Например: 4.7</small>
    </p>
    <?php



   
}
/**
 * Сохранение мета-полей
 */
function doctors_save_meta($post_id) {
    // 1. Проверка nonce
    if (!isset($_POST['doctors_meta_nonce']) || !wp_verify_nonce($_POST['doctors_meta_nonce'], 'doctors_meta_save')) {
        return;
    }

    // 2. Проверка автосохранения
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // 3. Проверка прав пользователя
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // 4. Проверка типа записи (чтобы не сохранять для других типов)
    if (get_post_type($post_id) !== 'doctors') {
        return;
    }

    // 5. Сохраняем метаполя
    $fields = [
        'doctor_experience' => 'intval',
        'doctor_price_from' => 'intval',
        'doctor_rating'    => function($value) { return max(0, min(5, floatval($value))); }, // Ограничиваем рейтинг 0–5
    ];

    foreach ($fields as $field => $sanitize_func) {
        if (isset($_POST[$field])) {
            $value = call_user_func($sanitize_func, $_POST[$field]);
            update_post_meta($post_id, $field, $value);
        }
    }
}
add_action('save_post', 'doctors_save_meta');

function doctors_query_vars( $vars ) {
    $vars[] = 'specialization';   // slug термина
    $vars[] = 'city';
    $vars[] = 'sort';             // rating_desc, price_asc, experience_desc
    return $vars;
}
/* Фильтр */
add_filter( 'query_vars', 'doctors_query_vars' );
// Включаем классический редактор для типа записи "Доктора"
add_post_type_support('doctors', 'editor'); // Это нужно, чтобы поле заголовка осталось
add_filter('gutenberg_can_edit_post_type', 'disable_gutenberg_for_doctors', 10, 2);
add_filter('use_block_editor_for_post_type', 'disable_gutenberg_for_doctors', 10, 2);

// Отключаем Gutenberg для типа записи "Доктора"
add_filter('use_block_editor_for_post_type', 'disable_gutenberg_for_doctors', 10, 2);
function disable_gutenberg_for_doctors($use_block_editor, $post_type) {
    if ($post_type === 'doctors') {
        return false; // Отключаем Gutenberg
    }
    return $use_block_editor;
}

add_action('admin_footer', 'remove_doctor_title_placeholder');

function doctors_archive_filters( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( $query->is_post_type_archive( 'doctors' ) ) {

        $tax_query = array( 'relation' => 'AND' );

        // Фильтр по специализации
        if ( $spec = $query->get( 'specialization' ) ) {
            $tax_query[] = array(
                'taxonomy' => 'specialization',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $spec ),
            );
        }

        // Фильтр по городу
        if ( $city = $query->get( 'city' ) ) {
            $tax_query[] = array(
                'taxonomy' => 'city',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $city ),
            );
        }

        if ( count( $tax_query ) > 1 ) {  // если есть хоть один фильтр
            $query->set( 'tax_query', $tax_query );
        }

        // Сортировка
        $sort = $query->get( 'sort' );
        switch ( $sort ) {
            case 'rating_desc':
                $query->set( 'meta_key', 'doctor_rating' );
                $query->set( 'orderby', 'meta_value_num' );
                $query->set( 'order', 'DESC' );
                break;

            case 'price_asc':
                $query->set( 'meta_key', 'doctor_price_from' );
                $query->set( 'orderby', 'meta_value_num' );
                $query->set( 'order', 'ASC' );
                break;

            case 'experience_desc':
                $query->set( 'meta_key', 'doctor_experience' );
                $query->set( 'orderby', 'meta_value_num' );
                $query->set( 'order', 'DESC' );
                break;

            default:
                // дефолт — по дате DESC или как хочешь
                $query->set( 'orderby', 'date' );
                $query->set( 'order', 'DESC' );
                break;
        }
    }
}
add_action( 'pre_get_posts', 'doctors_archive_filters' );

// Обработчик AJAX для добавления/сохранения доктора
add_action('wp_ajax_save_doctor', 'save_doctor_ajax');
add_action('wp_ajax_nopriv_save_doctor', 'save_doctor_ajax'); // Для неавторизованных пользователей (если нужно)

function save_doctor_ajax() {
    // Проверка nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'save_doctor_nonce')) {
        wp_send_json_error('Неверный nonce!');
    }

    // Обработка данных
    $doctor_data = [
        'post_title'  => sanitize_text_field($_POST['name']),
        'post_type'   => 'doctors',
        'post_status' => 'publish',
    ];

    // Создаём или обновляем запись
    $doctor_id = wp_insert_post($doctor_data);

    // Сохраняем мета-поля
    if ($doctor_id) {
        update_post_meta($doctor_id, 'doctor_experience', intval($_POST['experience']));
        update_post_meta($doctor_id, 'doctor_price_from', floatval($_POST['price']));
        update_post_meta($doctor_id, 'doctor_rating', floatval($_POST['rating']));
    }

    // Возвращаем результат
    if (is_wp_error($doctor_id)) {
        wp_send_json_error('Ошибка сохранения доктора!');
    } else {
        wp_send_json_success(['doctor_id' => $doctor_id]);
    }
}
