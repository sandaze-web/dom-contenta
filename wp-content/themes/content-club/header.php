<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package content-club
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<meta name="yandex-verification" content="ee2fcd419bb07be7" />


	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jomolhari&family=Manrope:wght@200..800&family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

	<?php wp_head(); ?>
    <?= get_field('header', 'options'); ?>

    <style>
        .hero {
            padding-top: 170px;
            padding-bottom: 135px;
        }
        .hero{
            background: url("<?php echo get_template_directory_uri() ?>/img/bg.png") no-repeat 100% 60%;
            background-size: contain;
            position: relative;
            z-index: 1;
        }
        .studios-hero h1 {
            font-size: 60px;
            max-width: 808px;
        }
        .hero:after {
            content: '';
            background: rgba(26, 26, 26, 1);
            width: 43%;
            height: 100%;
            left: 0;
            top: 0;
            position: absolute;
            z-index: -1;
            pointer-events: none;
        }
        .hero:before {
            content: '';
            width: 275px;
            background: rgba(26, 26, 26, 1);
            filter: blur(30px);
            height: 130%;
            left: 44%;
            transform: translateX(-30%) translateY(-50%);
            top: 50%;
            position: absolute;
            z-index: -1;
            pointer-events: none;
        }
        .hero__pretitle {
            color: var(--text-grey);
            max-width: 547px;
        }

        .hero-tags {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }
        .hero-tags__item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(150, 158, 164, 1);
        }
        .hero-tags__item p {
            color: rgba(150, 158, 164, 1);
        }
        .hero-tags__item span {
            color: #fff;
            font-weight: 700;
        }
        .hero__button {
            width: 100%;
            max-width: 290px;
            margin-top: 30px;
            height: auto;
            padding: 19px 0;
        }
        .header-social-icons {
            display: flex;
            align-items: center;
            gap: 13px;
        }
        .tags {
            position: relative;
            margin-top: -61px;
            z-index: 2;
        }
        .tags-box {
            display: flex;
            gap: 20px;
        }
        .tags__item {
            background-color: rgba(26, 26, 26, 1);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(25, 25, 25, 1);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 10px;
            flex-basis: 50%;
        }
        .tags-desc {
            background-color: rgba(26, 26, 26, 1);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(25, 25, 25, 1);
            color: rgba(198, 209, 215, 1);
            margin-bottom: 20px;
        }
        .tags__item .price {
            padding: 20px;
            -webkit-border-radius: 50px;
            -moz-border-radius: 50px;
            border-radius: 50px;
            color: #969ea4;
            text-align: center;
            border: 1px solid #8f69f6;

        }
        .tags__item .price span {
            font-weight: 700;
            color: #fff;
        }
        .tags__item-title {
            font-size: 18px;
            color: #fff;
            font-weight: 700;
        }
        .tags__item-title:first-letter {
            text-transform: uppercase;
        }
        .tags__item-desc {
            color: rgba(198, 209, 215, 1);
            line-height: 140%;
        }
        .tags__item-desc ul, .tags__item-desc ol {
            margin-top: 0;
            padding-left: 20px;
            margin-bottom: 0;
        }
        .tags-wrapper {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-gap: 4px;
        }
        .tags-wrapper .slick-slide iframe {
            pointer-events: none;
        }

        .tags-wrapper .slick-slide:hover iframe {
            pointer-events: auto;
        }
        .tags-imgBx {
            height: 320px;
            -webkit-border-radius: 12px;
            -moz-border-radius: 12px;
            border-radius: 12px;
            overflow: hidden;
        }


        .page_template {
            padding-top: 103px;
        }
        .page_template h1{
            font-size: 84px;
            font-weight: 100;
        }
        .hero-inner {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-mediaBx {
            width: 100%;
            max-width: 507px;
            height: 349px;
            border-radius: 25px;
            border: 1px solid rgb(81 81 81);
            position: relative;
        }
        .hero-mediaBx img, .hero-mediaBx video, .hero-mediaBx iframe {
            border-radius: 25px;
            overflow: hidden;
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        @media screen and (max-width: 786px) {
            .tags-box {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                grid-gap: 6px;
            }
        }
        @media screen and (max-width: 768px) {
            .hero {
                padding-top: 60px;
            }
        }
        @media screen and (max-width: 600px) {

            .hero {
                padding-top: 20px;
                padding-bottom: 55px;
                height: calc(100vh - 77px);
            }

            .hero {
                background: url("<?php echo get_template_directory_uri() ?>/img/bg.png") no-repeat 70% 100%;
                background-size: auto calc(100% - 221px);
            }

            .hero:after {
                content: none;
            }
            .studios-hero h1 {
                font-size: 34px;
            }
            .studios-hero .hero-tags {
                margin-top: 15px;
            }
            .hero:before {
                width: 120%;
                height: 90px;
                transform: translateX(-50%);
                bottom: calc(100% - 291px);
                left: 50%;
                top: auto;
            }
            .hero .container{
                height: 100%;
            }
            .hero-inner {
                height: 100%;
                display: flex;
                align-items: center;
                flex-direction: column;
                gap: 16px;
            }
            .hero-main {
                height: 100%;
                display: flex;
                flex-direction: column;
                width: 100%;
            }


            .main_title {
                font-size: 44px;
                line-height: 100%;
                margin-top: 14px;
            }
            .hero__pretitle {
                max-width: 285px;
            }
            .hero-tags {
                margin-top: 60px;
            }
            .hero__button {
                margin-top: auto;
                width: 100%;
                max-width: none;
            }

            .hero {
                position: relative;
                z-index: 1;
            }
            .hero:after {
                content: none;
            }
            .tags__item {
                border: 1px solid #202020;
            }
            .tags__item .price {
                padding: 12px 20px;
                font-size: 16px;
            }
            .hero.after_short:after {
                height: calc(100vh - 339px);
            }
            .page_template {
                padding-top: 20px;
                margin-bottom: 60px;
            }
            .page_template h1 {
                font-size: 44px;
            }
            .page_template .head_block {
                margin-bottom: 0;
            }
            .page_template .head_block h1 {
                margin-bottom: 0;
            }

            .tags {
                margin-top: 0;
            }

            .tags {
                margin-top: 60px;
            }
            .tags .slick-slide{
                margin: 0 10px;
            }
            .tags-box {
                grid-template-columns: repeat(1, 1fr);
                grid-gap: 16px;
            }
            .tags-imgBx {
                height: 344px !important;
            }
            .tags-wrapper {
                display: block;
            }
        }
        @media screen and (max-width: 425px) {

            .hero.hero-studios {
                background-size: 500% auto;
                background-position: -900px 100%;
            }
        }

    </style>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "LocalBusiness",
            "name": "Дом контента",
            "url": "https://dom-contenta.ru",
            "telephone": "+7 964 774-0170",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Садовая-Каретная ул., 20, стр. 2",
                "addressLocality": "Москва",
                "addressCountry": "RU"
            },
            "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "4.9",
                "reviewCount": "55",
                "bestRating": "5",
                "worstRating": "1"
            },
            "sameAs": "https://yandex.ru/maps/org/dom_kontenta/108237345762"
        }
    </script>

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'content-club' ); ?></a>

	<header>
        <div class="container">
            <div class="row">
                <div class="left">
                    <a href="/" class="header_logo">
                        <img src="<?= get_template_directory_uri(); ?>/img/logo.svg" alt="">
                    </a>
                </div>
                <div class="center">
                    <?php
                    wp_nav_menu( [
                        'theme_location'  => '',
                        'menu'            => 'Шапка',
                        'container'       => '',
                        'container_class' => '',
                        'container_id'    => '',
                        'menu_class'      => '',
                        'menu_id'         => '',
                        'echo'            => true,
                        'fallback_cb'     => 'wp_page_menu',
                        'before'          => '',
                        'after'           => '',
                        'link_before'     => '',
                        'link_after'      => '',
                        'items_wrap'      => '<ul>%3$s</ul>',
                        'depth'           => 0,
                        'walker'          => '',
                    ] );
                    ?>
                </div>
                <div class="right">
                    <div class="header-contactsBx">
                        <a href="tel:<?= get_field('phone', 'options'); ?>" class="phone"><?= get_field('phone', 'options'); ?></a>
                        <a href="mailto:<?= get_field('email', 'options'); ?>" class="email"><?= get_field('email', 'options'); ?></a>
                    </div>
                    <div class="header-social-icons">

                        <a href="<?= get_field('max', 'options'); ?>" class="max"></a>
                        <a href="<?= get_field('telegram', 'options'); ?>" class="tg"></a>
                        <a href="<?= get_field('whats_app', 'options'); ?>" class="wh"></a>
                    </div>
                    <button class="burger">
                        <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.5 7.5H24.5" stroke="white" stroke-width="2"/>
                            <path d="M8 13H27" stroke="white" stroke-width="2"/>
                            <path d="M0.5 18.5H24.5" stroke="white" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="burger_menu" style="display: none;">
            <div class="container">
                <div class="head">
                    <p>
                        <?= get_field('address', 'options'); ?>
                    </p>
                    <span><?= get_field('address2', 'options'); ?></span>
                </div>
                <div class="contact">
                    <p>Связаться с нами</p>
                    <a href="tel:<?= get_field('phone', 'options'); ?>" class="phone"><?= get_field('phone', 'options'); ?></a>
                    <a href="<?= get_field('telegram', 'options'); ?>" class="tg"></a>
                    <a href="<?= get_field('whats_app', 'options'); ?>" class="wh"></a>
                    <a href="mailTo:<?= get_field('email', 'options'); ?>" class="email"><?= get_field('email', 'options'); ?></a>
                </div>
                <div class="menu">
                    <?
                        wp_nav_menu( [
                            'theme_location'  => '',
                            'menu'            => 'Бургер 1',
                            'container'       => '',
                            'container_class' => '',
                            'container_id'    => '',
                            'menu_class'      => '',
                            'menu_id'         => '',
                            'echo'            => true,
                            'fallback_cb'     => 'wp_page_menu',
                            'before'          => '',
                            'after'           => '',
                            'link_before'     => '',
                            'link_after'      => '',
                            'items_wrap'      => '<ul>%3$s</ul>',
                            'depth'           => 0,
                            'walker'          => '',
                        ] );
                    ?>
                    <?
                        wp_nav_menu( [
                            'theme_location'  => '',
                            'menu'            => 'Бургер 2',
                            'container'       => '',
                            'container_class' => '',
                            'container_id'    => '',
                            'menu_class'      => '',
                            'menu_id'         => '',
                            'echo'            => true,
                            'fallback_cb'     => 'wp_page_menu',
                            'before'          => '',
                            'after'           => '',
                            'link_before'     => '',
                            'link_after'      => '',
                            'items_wrap'      => '<ul>%3$s</ul>',
                            'depth'           => 0,
                            'walker'          => '',
                        ] );
                    ?>
                </div>
                <div class="soc">
                    <p>Подписывайтесь</p>
                    <div class="flex">
                        <a href="<?= get_field('vk', 'options'); ?>" class="vk"></a>
                        <a href="<?= get_field('instagram', 'options'); ?>" class="inst"></a>
                        <a href="<?= get_field('youtube', 'options'); ?>" class="youtube"></a>
                    </div>
                </div>
            </div>
        </div>
    </header>
