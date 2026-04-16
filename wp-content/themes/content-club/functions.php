<?php
/**
 * content-club functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package content-club
 */

if (!defined('_S_VERSION')) {
    // Replace the version number of the theme on each release.
    define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function content_club_setup()
{
    /*
        * Make theme available for translation.
        * Translations can be filed in the /languages/ directory.
        * If you're building a theme based on content-club, use a find and replace
        * to change 'content-club' to the name of your theme in all the template files.
        */
    load_theme_textdomain('content-club', get_template_directory() . '/languages');

    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    /*
        * Let WordPress manage the document title.
        * By adding theme support, we declare that this theme does not use a
        * hard-coded <title> tag in the document head, and expect WordPress to
        * provide it for us.
        */
    add_theme_support('title-tag');

    /*
        * Enable support for Post Thumbnails on posts and pages.
        *
        * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
        */
    add_theme_support('post-thumbnails');

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(
        array(
            'menu-1' => esc_html__('Primary', 'content-club'),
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
            'content_club_custom_background_args',
            array(
                'default-color' => 'ffffff',
                'default-image' => '',
            )
        )
    );

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    /**
     * Add support for core custom logo.
     *
     * @link https://codex.wordpress.org/Theme_Logo
     */
    add_theme_support(
        'custom-logo',
        array(
            'height' => 250,
            'width' => 250,
            'flex-width' => true,
            'flex-height' => true,
        )
    );
}

add_action('after_setup_theme', 'content_club_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function content_club_content_width()
{
    $GLOBALS['content_width'] = apply_filters('content_club_content_width', 640);
}

add_action('after_setup_theme', 'content_club_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function content_club_widgets_init()
{
    register_sidebar(
        array(
            'name' => esc_html__('Sidebar', 'content-club'),
            'id' => 'sidebar-1',
            'description' => esc_html__('Add widgets here.', 'content-club'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        )
    );
}

add_action('widgets_init', 'content_club_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function content_club_scripts()
{
    wp_enqueue_style('content-club-style', get_stylesheet_uri(), array(), _S_VERSION);
    wp_style_add_data('content-club-style', 'rtl', 'replace');

    wp_enqueue_style('content-club-style_main', get_stylesheet_directory_uri() . '/css/main.css', _S_VERSION, '0.1');
    wp_enqueue_style('content-club-plyr', get_stylesheet_directory_uri() . '/css/plyr.css');
    wp_enqueue_style('content-club-style_slick', get_stylesheet_directory_uri() . '/slick-1.8.1/slick/slick.css', _S_VERSION, '1.8.1');
    wp_enqueue_style('content-club-style_slick_themes', get_stylesheet_directory_uri() . '/slick-1.8.1/slick/slick-theme.css', _S_VERSION, '1.8.1');

    wp_enqueue_script('yandex-maps-api', 'https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=b1636bea-a71f-4f63-83f5-554063b5a20b', array(), null, false);
    wp_enqueue_script('content-club-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);
    wp_enqueue_script('content-club-mainjs', get_template_directory_uri() . '/js/main.js', array(), _S_VERSION, '1.1');
    wp_enqueue_script('content-club-mask', get_template_directory_uri() . '/js/jquery.mask.js', array(), '1.0');
    wp_enqueue_script('content-club-slick', get_template_directory_uri() . '/slick-1.8.1/slick/slick.min.js', array(), '1.8.1');
    wp_enqueue_script('content-club-plyr', get_template_directory_uri() . '/js/plyr.js');

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}

add_action('wp_enqueue_scripts', 'content_club_scripts');

function custom_video_embed($url)
{
    // Rutube: video и shorts
    if (preg_match('#https?://(?:www\.)?rutube\.ru/(?:video|shorts)/([a-z0-9]+)#i', $url, $matches)) {
        $video_id = $matches[1];
        return '<iframe width="100%" height="100%" src="https://rutube.ru/play/embed/' . esc_attr($video_id) . '" frameborder="0" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>';
    }

    // YouTube: watch?v=
    if (preg_match('#https?://(?:www\.)?youtube\.com/watch\?v=([^&]+)#i', $url, $matches)) {
        $video_id = $matches[1];
        return '<iframe width="100%" height="100%" src="https://www.youtube.com/embed/' . esc_attr($video_id) . '" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
    }

    // YouTube: youtu.be/...
    if (preg_match('#https?://youtu\.be/([^?&]+)#i', $url, $matches)) {
        $video_id = $matches[1];
        return '<iframe width="100%" height="100%" src="https://www.youtube.com/embed/' . esc_attr($video_id) . '" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
    }

    // Vimeo
    if (preg_match('#https?://(?:www\.)?vimeo\.com/(\d+)#i', $url, $matches)) {
        $video_id = $matches[1];
        return '<iframe width="100%" height="100%" src="https://player.vimeo.com/video/' . esc_attr($video_id) . '" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
    }

    // fallback
    return wp_oembed_get($url) ?: '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">Смотреть видео</a>';
}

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
if (defined('JETPACK__VERSION')) {
    require get_template_directory() . '/inc/jetpack.php';
}


function podcast_blocks_cats($default_categories, $post)
{
    return array_merge(
        $default_categories,
        [
            [
                'slug' => 'wp_ol',
                'title' => 'Главная страница',
                'icon' => null,
            ],
            [
                'slug' => 'wp_il',
                'title' => 'Контакты',
                'icon' => null,
            ],
            [
                'slug' => 'wp_al',
                'title' => 'Студии',
                'icon' => null,
            ],
            [
                'slug' => 'wp_tl',
                'title' => 'Портфолио',
                'icon' => null,
            ],
            [
                'slug' => 'wp_kl',
                'title' => 'Страницы',
                'icon' => null,
            ],
        ]
    );
}

add_filter('block_categories_all', 'podcast_blocks_cats', 10, 2);

//function register_global_blocks_cpt() {
//    register_post_type('global_block', [
//        'label' => 'Глобальные блоки',
//        'public' => false,
//        'show_ui' => true,
//        'supports' => ['title', 'editor'],
//        'show_in_rest' => true,
//    ]);
//}
//add_action('init', 'register_global_blocks_cpt');


add_action('acf/init', 'home_blocks');
function home_blocks()
{
    if (function_exists('acf_register_block')) {

        acf_register_block(array(
            'name' => 'home-main',
            'title' => 'Главный экран',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'main'),
        ));

        acf_register_block(array(
            'name' => 'home-tags',
            'title' => 'Преимущества',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'tags'),
        ));

        acf_register_block(array(
            'name' => 'home-studios',
            'title' => 'Студии',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'studios'),
        ));


        acf_register_block(array(
            'name' => 'home-schema',
            'title' => 'Схема студии',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'schema'),
        ));
        acf_register_block(array(
            'name' => 'studios-steps',
            'title' => 'Шаги (постпродакшн)',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('studios', 'steps'),
        ));
        acf_register_block(array(
            'name' => 'studios-vertical',
            'title' => 'Блок с вертикальными видео',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('studios', 'vertical'),
        ));
        acf_register_block(array(
            'name' => 'video-block',
            'title' => 'Блок с видео',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('video', 'block'),
        ));
        acf_register_block(array(
            'name' => 'whom-will',
            'title' => 'Для кого подойдет',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('whom', 'will'),
        ));
        acf_register_block(array(
            'name' => 'studios-services',
            'title' => 'Наши услуги',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('studios', 'services'),
        ));

        acf_register_block(array(
            'name' => 'home-commanda',
            'title' => 'Команда',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'commanda'),
        ));

        acf_register_block(array(
            'name' => 'home-form1',
            'title' => 'Форма с услугами',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'form1'),
        ));
        acf_register_block(array(
            'name' => 'home-form-center',
            'title' => 'Форма с услугами (заголовок по центру)',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'form-center'),
        ));

        acf_register_block(array(
            'name' => 'home-form2',
            'title' => 'Форма - Цены',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'form2'),
        ));

        acf_register_block(array(
            'name' => 'movie-path',
            'title' => 'Съемочный путь',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('movie', 'path'),
        ));

        acf_register_block(array(
            'name' => 'home-photo',
            'title' => 'За кадром',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'photo'),
        ));

        acf_register_block(array(
            'name' => 'home-about',
            'title' => 'О студии',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'about'),
        ));

        acf_register_block(array(
            'name' => 'home-clients',
            'title' => 'Наши клиенты',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'clients'),
        ));

        acf_register_block(array(
            'name' => 'home-clients',
            'title' => 'Наши клиенты',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'clients'),
        ));

        acf_register_block(array(
            'name' => 'home-contacts',
            'title' => 'Контакты',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'contacts'),
        ));

        acf_register_block(array(
            'name' => 'portfolio-cases',
            'title' => 'Кейс',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('portfolio', 'cases'),
        ));
//	    acf_register_block(array(
//		    'name' => 'home-certificate',
//		   	'title' => 'Форма сертификаты',
//		    'description' => '',
//		    'render_callback' => 'blocks_render_callback',
//		    'category' => 'wp_il',
//		    'icon' => 'tagcloud',
//		    'keywords' => array('home', 'certificate'),
//	    ));

        acf_register_block(array(
            'name' => 'home-equipment',
            'title' => 'Оборудование',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'equipment'),
        ));

        acf_register_block(array(
            'name' => 'home-price',
            'title' => 'Включено в стоимость',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'price'),
        ));

        acf_register_block(array(
            'name' => 'home-portfolio',
            'title' => 'Портфолио',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_ol',
            'icon' => 'tagcloud',
            'keywords' => array('home', 'portfolio'),
        ));

        acf_register_block(array(
            'name' => 'contacts-block',
            'title' => 'Контакты',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_il',
            'icon' => 'tagcloud',
            'keywords' => array('contacts', 'block'),
        ));

        acf_register_block(array(
            'name' => 'contacts-video',
            'title' => 'Контакты видео',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_il',
            'icon' => 'tagcloud',
            'keywords' => array('contacts', 'video'),
        ));

        acf_register_block(array(
            'name' => 'contacts-partners',
            'title' => 'Сотрудничество',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_il',
            'icon' => 'tagcloud',
            'keywords' => array('contacts', 'partners'),
        ));

        acf_register_block(array(
            'name' => 'studios-main',
            'title' => 'Главный блок 1',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_al',
            'icon' => 'tagcloud',
            'keywords' => array('studios', 'main'),
        ));

        acf_register_block(array(
            'name' => 'defult-main',
            'title' => 'Главный блок 2',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_al',
            'icon' => 'tagcloud',
            'keywords' => array('default', 'main'),
        ));

        acf_register_block(array(
            'name' => 'good-block',
            'title' => 'Положительный блок',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_al',
            'icon' => 'tagcloud',
            'keywords' => array('good', 'block'),
        ));
        acf_register_block(array(
            'name' => 'notgood-block',
            'title' => 'Отрицательный блок',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_al',
            'icon' => 'tagcloud',
            'keywords' => array('notgood', 'block'),
        ));
        acf_register_block(array(
            'name' => 'reviews-block',
            'title' => 'Блок отзывов',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_al',
            'icon' => 'tagcloud',
            'keywords' => array('reviews', 'block'),
        ));
        acf_register_block(array(
            'name' => 'why-choose-us',
            'title' => 'Почему выбирают нас',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_al',
            'icon' => 'tagcloud',
            'keywords' => array('why', 'choose-us'),
        ));

        acf_register_block(array(
            'name' => 'blogs-list',
            'title' => 'Вывод постов блога',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_al',
            'icon' => 'tagcloud',
            'keywords' => array('blogs', 'list'),
        ));

        acf_register_block(array(
            'name' => 'portfolio-block',
            'title' => 'Портфолио',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_tl',
            'icon' => 'tagcloud',
            'keywords' => array('portfolio', 'block'),
        ));

        acf_register_block(array(
            'name' => 'page-faq',
            'title' => 'FAQ',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_kl',
            'icon' => 'tagcloud',
            'keywords' => array('page', 'faq'),
        ));

        acf_register_block(array(
            'name' => 'studios-list',
            'title' => 'Наши студии',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_kl',
            'icon' => 'tagcloud',
            'keywords' => array('studios', 'list'),
        ));

        acf_register_block(array(
            'name' => 'studios-complect',
            'title' => 'Комплектация',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_kl',
            'icon' => 'tagcloud',
            'keywords' => array('studios', 'complect'),
        ));

        acf_register_block(array(
            'name' => 'vakansii-block',
            'title' => 'Вакансии',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_kl',
            'icon' => 'tagcloud',
            'keywords' => array('vakansii', 'block'),
        ));

        acf_register_block(array(
            'name' => 'school-block',
            'title' => 'Обучаем',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_kl',
            'icon' => 'tagcloud',
            'keywords' => array('school', 'block'),
        ));

        acf_register_block(array(
            'name' => 'sertificate-block',
            'title' => 'Сертификаты',
            'description' => '',
            'render_callback' => 'blocks_render_callback',
            'category' => 'wp_kl',
            'icon' => 'tagcloud',
            'keywords' => array('sertificate', 'block'),
        ));
    }
}


function blocks_render_callback($block)
{
    // convert name ("acf/testimonial") into path friendly slug ("testimonial")
    $slug = str_replace('acf/', '', $block['name']);

    // include a template part from within the "template-parts/block" folder
    if (file_exists(get_theme_file_path("/template-parts/blocks/{$slug}.php"))) {
        include(get_theme_file_path("/template-parts/blocks/{$slug}.php"));
    }
}

add_filter('wpcf7_load_css', '__return_false');

add_filter('wpcf7_autop_or_not', '__return_false');


if (function_exists('acf_add_options_page')) {

    acf_add_options_page(array(
        'page_title' => 'Настройки сайта',
        'menu_title' => 'Настройки сайта',
        'menu_slug' => 'theme-settings',
        'icon_url' => 'dashicons-block-default',
        'capability' => 'edit_posts',
        'redirect' => false
    ));


}


function custom_gutenberg_width()
{
    echo '<style>
        .wp-block {
            max-width: 1200px;
        }
        .editor-post-title__block .editor-post-title__input {
            max-width: 1200px;
        }
        .wp-block[data-align="wide"] {
            max-width: 1400px;
        }
        .wp-block[data-align="full"] {
            max-width: none;
        }
    </style>';
}

add_action('admin_head', 'custom_gutenberg_width');


function get_current_site_acf_option_value($field_key)
{
    // Получаем значение поля ACF Options для текущего сайта
    return get_field($field_key, 'option');
}


function wpcf7_modify_this($WPCF7_ContactForm)
{
    $form_title = $WPCF7_ContactForm->title();

    if ($form_title == 'Форма с услугами') { // Замените 'Название первой формы' на заголовок первой формы
        // Отправка данных в amoCRM для первой формы
        $radioSoc = isset($_POST['radio_soc']) ? $_POST['radio_soc'] : null;
        $textSoc = isset($_POST['text-soc']) ? $_POST['text-soc'] : null;
        if ($radioSoc == 'Phone' || $radioSoc == 'WhatsApp') {
            $phone = isset($_POST['text-soc']) ? $_POST['text-soc'] : null;
        }

        $roistatData = array(
            'roistat' => isset($_COOKIE['roistat_visit']) ? $_COOKIE['roistat_visit'] : null,
            'key' => 'MTk3NTg0MDIzZWE3NjA5YWExOGM5MzFlMTlkNzViYzY6MjQ3NTY5',
            'title' => 'Форма с услугами',
            'name' => isset($_POST['text-name']) ? $_POST['text-name'] : null,
            'phone' => $phone ? $phone : null,
            'fields' => array(
                "1698565" => $radioSoc && $textSoc ? "$radioSoc : $textSoc" : null,
                "1750907" => isset($_POST['radio_services']) ? $_POST['radio_services'] : null,
            ),
        );
        file_get_contents("https://cloud.roistat.com/api/proxy/1.0/leads/add?" . http_build_query($roistatData));
    } elseif ($form_title == 'Форма') { // Замените 'Название второй формы' на заголовок второй формы
        // Отправка данных в amoCRM для второй формы
        $radioSoc = isset($_POST['radio_soc']) ? $_POST['radio_soc'] : null;
        $textSoc = isset($_POST['text-soc']) ? $_POST['text-soc'] : null;
        if ($radioSoc == 'Phone' || $radioSoc == 'WhatsApp') {
            $phone = isset($_POST['text-soc']) ? $_POST['text-soc'] : null;
        }

        $roistatData = array(
            'roistat' => isset($_COOKIE['roistat_visit']) ? $_COOKIE['roistat_visit'] : null,
            'key' => 'MTk3NTg0MDIzZWE3NjA5YWExOGM5MzFlMTlkNzViYzY6MjQ3NTY5',
            'title' => 'Форма',
            'name' => isset($_POST['text-name']) ? $_POST['text-name'] : null,
            'phone' => $phone ? $phone : null,
            'fields' => array(
                "1698565" => $radioSoc && $textSoc ? "$radioSoc : $textSoc" : null,
            ),
        );
        file_get_contents("https://cloud.roistat.com/api/proxy/1.0/leads/add?" . http_build_query($roistatData));
    } elseif ($form_title == 'Форма с ценами') { // Замените 'Название второй формы' на заголовок второй формы
        // Отправка данных в amoCRM для второй формы
        $radioSoc = isset($_POST['radio_soc']) ? $_POST['radio_soc'] : null;
        $textSoc = isset($_POST['text-soc']) ? $_POST['text-soc'] : null;
        if ($radioSoc == 'Phone' || $radioSoc == 'WhatsApp') {
            $phone = isset($_POST['text-soc']) ? $_POST['text-soc'] : null;
        }

        $roistatData = array(
            'roistat' => isset($_COOKIE['roistat_visit']) ? $_COOKIE['roistat_visit'] : null,
            'key' => 'MTk3NTg0MDIzZWE3NjA5YWExOGM5MzFlMTlkNzViYzY6MjQ3NTY5',
            'title' => 'Форма с ценами',
            'name' => isset($_POST['text-name']) ? $_POST['text-name'] : null,
            'price' => isset($_POST['text-total']) ? $_POST['text-total'] : null,
            'phone' => $phone ? $phone : null,
            'fields' => array(
                "1698565" => $radioSoc && $textSoc ? "$radioSoc : $textSoc" : null,
                "1750907" => isset($_POST['text-services']) ? $_POST['text-services'] : null,
                "1743321" => isset($_POST['text-studios']) ? $_POST['text-studios'] : null,
                "1750909" => isset($_POST['text-people']) ? $_POST['text-people'] : null,
                "1750911" => isset($_POST['text-camers']) ? $_POST['text-camers'] : null,
                "1750913" => isset($_POST['text-time']) ? $_POST['text-time'] : null,
                "1750915" => isset($_POST['text-total']) ? $_POST['text-total'] : null,
                "price" => isset($_POST['text-total']) ? $_POST['text-total'] : null,
            ),
        );
        file_get_contents("https://cloud.roistat.com/api/proxy/1.0/leads/add?" . http_build_query($roistatData));
    }
}

add_action("wpcf7_before_send_mail", "wpcf7_modify_this");


/**
 * Хлебные крошки для WordPress (breadcrumbs)
 *
 * @param string [$sep  = '']      Разделитель. По умолчанию ' » '
 * @param array  [$l10n = array()] Для локализации. См. переменную $default_l10n.
 * @param array  [$args = array()] Опции. См. переменную $def_args
 * @return string Выводит на экран HTML код
 *
 * version 3.3.2
 */
function kama_breadcrumbs($sep = ' » ', $l10n = array(), $args = array())
{
    $kb = new Kama_Breadcrumbs;
    echo $kb->get_crumbs($sep, $l10n, $args);
}

class Kama_Breadcrumbs
{

    public $arg;

    // Локализация
    static $l10n = array(
        'home' => 'Главная',
        'paged' => 'Страница %d',
        '_404' => 'Ошибка 404',
        'search' => '<span>Поиск</span>',
        'author' => '<span class="kb_title">%s</span>',
        'year' => 'Архив за <b>%d</b> год',
        'month' => 'Архив за: <b>%s</b>',
        'day' => '',
        'attachment' => 'Медиа: %s',
        'tag' => 'Записи по метке: <b>%s</b>',
        'tax_tag' => 'тег: %3$s',
        // tax_tag выведет: 'тип_записи из "название_таксы" по тегу: имя_термина'.
        // Если нужны отдельные холдеры, например только имя термина, пишем так: 'записи по тегу: %3$s'
    );

    // Параметры по умолчанию
    static $args = array(
        'on_front_page' => true,  // выводить крошки на главной странице
        'show_post_title' => true,  // показывать ли название записи в конце (последний элемент). Для записей, страниц, вложений
        'show_term_title' => true,  // показывать ли название элемента таксономии в конце (последний элемент). Для меток, рубрик и других такс
        'title_patt' => '<span class="kb_title">%s</span>', // шаблон для последнего заголовка. Если включено: show_post_title или show_term_title
        'last_sep' => true,  // показывать последний разделитель, когда заголовок в конце не отображается
        'markup' => 'schema.org', // 'markup' - микроразметка. Может быть: 'rdf.data-vocabulary.org', 'schema.org', '' - без микроразметки
        // или можно указать свой массив разметки:
        // array( 'wrappatt'=>'<div class="kama_breadcrumbs">%s</div>', 'linkpatt'=>'<a href="%s">%s</a>', 'sep_after'=>'', )
        'priority_tax' => array('category'), // приоритетные таксономии, нужно когда запись в нескольких таксах
        'priority_terms' => array(), // 'priority_terms' - приоритетные элементы таксономий, когда запись находится в нескольких элементах одной таксы одновременно.
        // Например: array( 'category'=>array(45,'term_name'), 'tax_name'=>array(1,2,'name') )
        // 'category' - такса для которой указываются приор. элементы: 45 - ID термина и 'term_name' - ярлык.
        // порядок 45 и 'term_name' имеет значение: чем раньше тем важнее. Все указанные термины важнее неуказанных...
        'nofollow' => false, // добавлять rel=nofollow к ссылкам?

        // служебные
        'sep' => '',
        'linkpatt' => '',
        'pg_end' => '',
    );

    function get_crumbs($sep, $l10n, $args)
    {
        global $post, $wp_query, $wp_post_types;

        self::$args['sep'] = $sep;

        // Фильтрует дефолты и сливает
        $loc = (object)array_merge(apply_filters('kama_breadcrumbs_default_loc', self::$l10n), $l10n);
        $arg = (object)array_merge(apply_filters('kama_breadcrumbs_default_args', self::$args), $args);

        $arg->sep = '<span class="kb_sep">' . $arg->sep . '</span>'; // дополним

        // упростим
        $sep = &$arg->sep;
        $this->arg = &$arg;

        // микроразметка ---
        if (1) {
            $mark = &$arg->markup;

            // Разметка по умолчанию
            if (!$mark) $mark = array(
                'wrappatt' => '<div class="kama_breadcrumbs">%s</div>',
                'linkpatt' => '<a href="%s">%s</a>',
                'sep_after' => '',
            );
            // rdf
            elseif ($mark === 'rdf.data-vocabulary.org') $mark = array(
                'wrappatt' => '<div class="crumbs" prefix="v: http://rdf.data-vocabulary.org/#">%s</div>',
                'linkpatt' => '<span typeof="v:Breadcrumb"><a href="%s" rel="v:url" property="v:title">%s</a>',
                'sep_after' => '</span>', // закрываем span после разделителя!
            );
            // schema.org
            elseif ($mark === 'schema.org') $mark = array(
                'wrappatt' => '<div class="crumbs" itemscope itemtype="http://schema.org/BreadcrumbList">%s</div>',
                'linkpatt' => '<a href="%s" itemprop="item">%s</a>',
                'sep_after' => '',
            );

            elseif (!is_array($mark))
                die(__CLASS__ . ': "markup" parameter must be array...');

            $wrappatt = $mark['wrappatt'];
            $arg->linkpatt = $arg->nofollow ? str_replace('<a ', '<a rel="nofollow"', $mark['linkpatt']) : $mark['linkpatt'];
            $arg->sep .= $mark['sep_after'] . "\n";
        }

        $linkpatt = $arg->linkpatt; // упростим

        $q_obj = get_queried_object();

        // может это архив пустой таксы?
        $ptype = null;
        if (empty($post)) {
            if (isset($q_obj->taxonomy))
                $ptype = &$wp_post_types[get_taxonomy($q_obj->taxonomy)->object_type[0]];
        } else $ptype = &$wp_post_types[$post->post_type];

        // paged
        $arg->pg_end = '';
        if (($paged_num = get_query_var('paged')) || ($paged_num = get_query_var('page')))
            $arg->pg_end = $sep . sprintf($loc->paged, (int)$paged_num);

        $pg_end = $arg->pg_end; // упростим

        $out = '';

        if (is_front_page()) {
            return $arg->on_front_page ? sprintf($wrappatt, ($paged_num ? sprintf($linkpatt, get_home_url(), $loc->home) . $pg_end : $loc->home)) : '';
        } // страница записей, когда для главной установлена отдельная страница.
        elseif (is_home()) {
            $out = $paged_num ? (sprintf($linkpatt, get_permalink($q_obj), esc_html($q_obj->post_title)) . $pg_end) : esc_html($q_obj->post_title);
        } elseif (is_404()) {
            $out = $loc->_404;
        } elseif (is_search()) {
            $out = sprintf($loc->search, esc_html($GLOBALS['s']));
        } elseif (is_author()) {
            $tit = sprintf($loc->author, esc_html($q_obj->display_name));
            $out = ($paged_num ? sprintf($linkpatt, get_author_posts_url($q_obj->ID, $q_obj->user_nicename) . $pg_end, $tit) : $tit);
        } elseif (is_year() || is_month() || is_day()) {
            $y_url = get_year_link($year = get_the_time('Y'));

            if (is_year()) {
                $tit = sprintf($loc->year, $year);
                $out = ($paged_num ? sprintf($linkpatt, $y_url, $tit) . $pg_end : $tit);
            } // month day
            else {
                $y_link = sprintf($linkpatt, $y_url, $year);
                $m_url = get_month_link($year, get_the_time('m'));

                if (is_month()) {
                    $tit = sprintf($loc->month, get_the_time('F'));
                    $out = $y_link . $sep . ($paged_num ? sprintf($linkpatt, $m_url, $tit) . $pg_end : $tit);
                } elseif (is_day()) {
                    $m_link = sprintf($linkpatt, $m_url, get_the_time('F'));
                    $out = $y_link . $sep . $m_link . $sep . get_the_time('l');
                }
            }
        } // Древовидные записи
        elseif (is_singular() && $ptype->hierarchical) {
            $out = $this->_add_title($this->_page_crumbs($post), $post);
        } // Таксы, плоские записи и вложения
        else {
            $term = $q_obj; // таксономии

            // определяем термин для записей (включая вложения attachments)
            if (is_singular()) {
                // изменим $post, чтобы определить термин родителя вложения
                if (is_attachment() && $post->post_parent) {
                    $save_post = $post; // сохраним
                    $post = get_post($post->post_parent);
                }

                // учитывает если вложения прикрепляются к таксам древовидным - все бывает :)
                $taxonomies = get_object_taxonomies($post->post_type);
                // оставим только древовидные и публичные, мало ли...
                $taxonomies = array_intersect($taxonomies, get_taxonomies(array('hierarchical' => true, 'public' => true)));

                if ($taxonomies) {
                    // сортируем по приоритету
                    if (!empty($arg->priority_tax)) {
                        usort($taxonomies, function ($a, $b) use ($arg) {
                            $a_index = array_search($a, $arg->priority_tax);
                            if ($a_index === false) $a_index = 9999999;

                            $b_index = array_search($b, $arg->priority_tax);
                            if ($b_index === false) $b_index = 9999999;

                            return ($b_index === $a_index) ? 0 : ($b_index < $a_index ? 1 : -1); // меньше индекс - выше
                        });
                    }

                    // пробуем получить термины, в порядке приоритета такс
                    foreach ($taxonomies as $taxname) {
                        if ($terms = get_the_terms($post->ID, $taxname)) {
                            // проверим приоритетные термины для таксы
                            $prior_terms = &$arg->priority_terms[$taxname];
                            if ($prior_terms && count($terms) > 2) {
                                foreach ((array)$prior_terms as $term_id) {
                                    $filter_field = is_numeric($term_id) ? 'term_id' : 'slug';
                                    $_terms = wp_list_filter($terms, array($filter_field => $term_id));

                                    if ($_terms) {
                                        $term = array_shift($_terms);
                                        break;
                                    }
                                }
                            } else
                                $term = array_shift($terms);

                            break;
                        }
                    }
                }

                if (isset($save_post)) $post = $save_post; // вернем обратно (для вложений)
            }

            // вывод

            // все виды записей с терминами или термины
            if ($term && isset($term->term_id)) {
                $term = apply_filters('kama_breadcrumbs_term', $term);

                // attachment
                if (is_attachment()) {
                    if (!$post->post_parent)
                        $out = sprintf($loc->attachment, esc_html($post->post_title));
                    else {
                        if (!$out = apply_filters('attachment_tax_crumbs', '', $term, $this)) {
                            $_crumbs = $this->_tax_crumbs($term, 'self');
                            $parent_tit = sprintf($linkpatt, get_permalink($post->post_parent), get_the_title($post->post_parent));
                            $_out = implode($sep, array($_crumbs, $parent_tit));
                            $out = $this->_add_title($_out, $post);
                        }
                    }
                } // single
                elseif (is_single()) {
                    if (!$out = apply_filters('post_tax_crumbs', '', $term, $this)) {
                        $_crumbs = $this->_tax_crumbs($term, 'self');
                        $out = $this->_add_title($_crumbs, $post);
                    }
                } // не древовидная такса (метки)
                elseif (!is_taxonomy_hierarchical($term->taxonomy)) {
                    // метка
                    if (is_tag())
                        $out = $this->_add_title('', $term, sprintf($loc->tag, esc_html($term->name)));
                    // такса
                    elseif (is_tax()) {
                        $post_label = $ptype->labels->name;
                        $tax_label = $GLOBALS['wp_taxonomies'][$term->taxonomy]->labels->name;
                        $out = $this->_add_title('', $term, sprintf($loc->tax_tag, $post_label, $tax_label, esc_html($term->name)));
                    }
                } // древовидная такса (рибрики)
                else {
                    if (!$out = apply_filters('term_tax_crumbs', '', $term, $this)) {
                        $_crumbs = $this->_tax_crumbs($term, 'parent');
                        $out = $this->_add_title($_crumbs, $term, esc_html($term->name));
                    }
                }
            } // влоежния от записи без терминов
            elseif (is_attachment()) {
                $parent = get_post($post->post_parent);
                $parent_link = sprintf($linkpatt, get_permalink($parent), esc_html($parent->post_title));
                $_out = $parent_link;

                // вложение от записи древовидного типа записи
                if (is_post_type_hierarchical($parent->post_type)) {
                    $parent_crumbs = $this->_page_crumbs($parent);
                    $_out = implode($sep, array($parent_crumbs, $parent_link));
                }

                $out = $this->_add_title($_out, $post);
            } // записи без терминов
            elseif (is_singular()) {
                $out = $this->_add_title('', $post);
            }
        }

        // замена ссылки на архивную страницу для типа записи
        $home_after = apply_filters('kama_breadcrumbs_home_after', '', $linkpatt, $sep, $ptype);

        if ('' === $home_after) {
            // Ссылка на архивную страницу типа записи для: отдельных страниц этого типа; архивов этого типа; таксономий связанных с этим типом.
            if ($ptype && $ptype->has_archive && !in_array($ptype->name, array('post', 'page', 'attachment'))
                && (is_post_type_archive() || is_singular() || (is_tax() && in_array($term->taxonomy, $ptype->taxonomies)))
            ) {
                $pt_title = $ptype->labels->name;

                // первая страница архива типа записи
                if (is_post_type_archive() && !$paged_num)
                    $home_after = sprintf($this->arg->title_patt, $pt_title);
                // singular, paged post_type_archive, tax
                else {
                    $home_after = sprintf($linkpatt, get_post_type_archive_link($ptype->name), $pt_title);

                    $home_after .= (($paged_num && !is_tax()) ? $pg_end : $sep); // пагинация
                }
            }
        }

        $before_out = sprintf($linkpatt, home_url(), $loc->home) . ($home_after ? $sep . $home_after : ($out ? $sep : ''));

        $out = apply_filters('kama_breadcrumbs_pre_out', $out, $sep, $loc, $arg);

        $out = sprintf($wrappatt, $before_out . $out);

        return apply_filters('kama_breadcrumbs', $out, $sep, $loc, $arg);
    }

    function _page_crumbs($post)
    {
        $parent = $post->post_parent;

        $crumbs = array();
        while ($parent) {
            $page = get_post($parent);
            $crumbs[] = sprintf($this->arg->linkpatt, get_permalink($page), esc_html($page->post_title));
            $parent = $page->post_parent;
        }

        return implode($this->arg->sep, array_reverse($crumbs));
    }

    function _tax_crumbs($term, $start_from = 'self')
    {
        $termlinks = array();
        $term_id = ($start_from === 'parent') ? $term->parent : $term->term_id;
        while ($term_id) {
            $term = get_term($term_id, $term->taxonomy);
            $termlinks[] = sprintf($this->arg->linkpatt, get_term_link($term), esc_html($term->name));
            $term_id = $term->parent;
        }

        if ($termlinks)
            return implode($this->arg->sep, array_reverse($termlinks)) /*. $this->arg->sep*/ ;
        return '';
    }

    // добалвяет заголовок к переданному тексту, с учетом всех опций. Добавляет разделитель в начало, если надо.
    function _add_title($add_to, $obj, $term_title = '')
    {
        $arg = &$this->arg; // упростим...
        $title = $term_title ? $term_title : esc_html($obj->post_title); // $term_title чиститься отдельно, теги моугт быть...
        $show_title = $term_title ? $arg->show_term_title : $arg->show_post_title;

        // пагинация
        if ($arg->pg_end) {
            $link = $term_title ? get_term_link($obj) : get_permalink($obj);
            $add_to .= ($add_to ? $arg->sep : '') . sprintf($arg->linkpatt, $link, $title) . $arg->pg_end;
        } // дополняем - ставим sep
        elseif ($add_to) {
            if ($show_title)
                $add_to .= $arg->sep . sprintf($arg->title_patt, $title);
            elseif ($arg->last_sep)
                $add_to .= $arg->sep;
        } // sep будет потом...
        elseif ($show_title)
            $add_to = sprintf($arg->title_patt, $title);

        return $add_to;
    }

}

/**
 * Изменения:
 * 3.3 - новые хуки: attachment_tax_crumbs, post_tax_crumbs, term_tax_crumbs. Позволяют дополнить крошки таксономий.
 * 3.2 - баг с разделителем, с отключенным 'show_term_title'. Стабилизировал логику.
 * 3.1 - баг с esc_html() для заголовка терминов - с тегами получалось криво...
 * 3.0 - Обернул в класс. Добавил опции: 'title_patt', 'last_sep'. Доработал код. Добавил пагинацию для постов.
 * 2.5 - ADD: Опция 'show_term_title'
 * 2.4 - Мелкие правки кода
 * 2.3 - ADD: Страница записей, когда для главной установлена отделенная страница.
 * 2.2 - ADD: Link to post type archive on taxonomies page
 * 2.1 - ADD: $sep, $loc, $args params to hooks
 * 2.0 - ADD: в фильтр 'kama_breadcrumbs_home_after' добавлен четвертый аргумент $ptype
 * 1.9 - ADD: фильтр 'kama_breadcrumbs_default_loc' для изменения локализации по умолчанию
 * 1.8 - FIX: заметки, когда в рубрике нет записей
 * 1.7 - Улучшена работа с приоритетными таксономиями.
 */


/**
 * Получить примерное время чтение записи в WordPress
 *
 * @return string
 */
function bv2_get_post_reading_time()
{
    $words_per_minutes = 250;
    $content_text = is_single() ? get_the_content() : get_post(get_the_ID())->post_content;
    $minutes = round(count(preg_split('/\s/', $content_text)) / $words_per_minutes);

    if ($minutes == 0) {
        return '1 мин';
    } else {
        return $minutes . ' мин';
    }
}


// Подсчет количества посещений страниц
add_action('wp_head', 'kama_postviews');

/**
 * @param array $args
 *
 * @return null
 */
function kama_postviews($args = [])
{
    global $user_ID, $post, $wpdb;

    if (!$post || !is_singular())
        return;

    $rg = (object)wp_parse_args($args, [
        // Ключ мета поля поста, куда будет записываться количество просмотров.
        'meta_key' => 'views',
        // Чьи посещения считать? 0 - Всех. 1 - Только гостей. 2 - Только зарегистрированных пользователей.
        'who_count' => 0,
        // Исключить ботов, роботов? 0 - нет, пусть тоже считаются. 1 - да, исключить из подсчета.
        'exclude_bots' => true,
    ]);

    $do_count = false;
    switch ($rg->who_count) {

        case 0:
            $do_count = true;
            break;
        case 1:
            if (!$user_ID)
                $do_count = true;
            break;
        case 2:
            if ($user_ID)
                $do_count = true;
            break;
    }

    if ($do_count && $rg->exclude_bots) {

        $notbot = 'Mozilla|Opera'; // Chrome|Safari|Firefox|Netscape - все равны Mozilla
        $bot = 'Bot/|robot|Slurp/|yahoo';
        if (
            !preg_match("/$notbot/i", $_SERVER['HTTP_USER_AGENT']) ||
            preg_match("~$bot~i", $_SERVER['HTTP_USER_AGENT'])
        ) {
            $do_count = false;
        }

    }

    if ($do_count) {

        $up = $wpdb->query($wpdb->prepare(
            "UPDATE $wpdb->postmeta SET meta_value = (meta_value+1) WHERE post_id = %d AND meta_key = %s", $post->ID, $rg->meta_key
        ));

        if (!$up)
            add_post_meta($post->ID, $rg->meta_key, 1, true);

        wp_cache_delete($post->ID, 'post_meta');
    }

}


add_action('wp_footer', 'artabr_lm_footer_scripts');
function artabr_lm_footer_scripts()
{

    wp_enqueue_script('artabr_lm_ajax', get_template_directory_uri() . '/js/ajax.js', true);
    wp_enqueue_script('historyjs', get_template_directory_uri() . '/js/history.js', true);

    // Add parameters for the JS
    global $wp_query;
    $max = $wp_query->max_num_pages;
    $paged = (get_query_var('paged') > 1) ? get_query_var('paged') : 1;
    wp_localize_script(
        'artabr_lm_ajax',
        'mts_ajax_loadposts',
        array(
            'startPage' => $paged,
            'maxPages' => $max,
            'nextLink' => next_posts($max, false),
            'i18n_loadmore' => __(' Показать еще...', 'mythemeshop'),
            'i18n_nomore' => __(' Больше нет', 'mythemeshop'),
            'i18n_loading' => __(' Загрузка...', 'mythemeshop'),
        )
    );

}



if( function_exists('acf_add_options_page') ) {
    acf_add_options_page([
        'page_title' => 'Настройки калькулятора',
        'menu_title' => 'Калькулятор',
        'menu_slug'  => 'calculator-settings',
        'capability' => 'edit_posts',
        'redirect'   => false
    ]);
}


function restrict_search_to_blog_post_type($query)
{
    if ($query->is_search && !is_admin()) {
        $query->set('post_type', 'blog');
    }
    return $query;
}

add_filter('pre_get_posts', 'restrict_search_to_blog_post_type');
