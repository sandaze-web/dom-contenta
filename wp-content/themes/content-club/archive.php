<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Podcast_Club
 */

get_header();
?>
    <div class="page_template ">
        <div class="container">
            <div class="crumbs_block">
                <?php if (function_exists('kama_breadcrumbs')) kama_breadcrumbs(''); ?>
            </div>
            <div class="head_block">
                <div>
                    <h1>Блог</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="archive_blog">
        <div class="container">
            <div class="row flex-center">
                <ul class="list_cat">
                    <?php
                    $currentUrl = $_SERVER['REQUEST_URI'];
                    $isActive = strpos($currentUrl, '/blog/') !== false ? 'active' : '';
                    ?>
                    <li>
                        <a href="/blog/">#Все</a>
                    </li>
                    <?php

                    $cat_id = get_query_var('cat');

                    $all_categories = get_categories('hide_empty=1');
                    $category_link_array = array();
                    foreach ($all_categories as $single_cat) {
                        $category_link_array[] = '<li class="' . ($cat_id == $single_cat->term_id ? 'active' : '') . '"><a href="' . get_category_link($single_cat->term_id) . '">#' . $single_cat->name . '</a></li>';
                    }
                    echo implode($category_link_array);
                    ?>
                </ul>
            </div>
            <div class="search_form">
                <div class="search_input">

                    <form role="search-blog" method="get" id="searchform" action="<?= home_url('/') ?>">
                        <label>
                            <input id="search" type="text" name="s" type="text" placeholder="Поиск по блогу"
                                   value="<?= get_search_query() ?>">
                            <input type="hidden" value="blog" name="search-type"/>
                            <button></button>
                        </label>
                    </form>
                </div>
                <div class="select_default">
                    <?
                    $s1 = '';
                    $s3 = '';
                    ?>
                    <form method="get" id="order">
                        <select class="select" name="select" onchange='this.form.submit()'>
                            <option value="newest"<?= $s1 ?> <?php if (isset($_GET['select']) && $_GET['select'] == 'newest') {
                                echo 'selected';
                            } ?>>По дате
                            </option>
                            <option value="popular"<?= $s3 ?> <? if (isset($_GET['select']) && $_GET['select'] == 'popular') {
                                echo 'selected';
                            } ?>>По популярности
                            </option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <section class="blog sections">
        <div class="container">
            <div class="blog_list">
                <?php

                if (isset($_GET['select']) && $_GET['select'] == 'newest') {
                    $order = "&orderby=date&order=DESC";
                    $s1 = ' selected="selected"';
                }
                if (isset($_GET['select']) && $_GET['select'] == 'popular') {
                    $order = "&meta_key=views&orderby=meta_value_num";
                    $s3 = ' selected="selected"';
                }


                if (get_query_var('paged')) {
                    $paged = get_query_var('paged');
                } elseif (get_query_var('page')) {
                    $paged = get_query_var('page');
                } else {
                    $paged = 1;
                }

                query_posts('post_type=blog&&cat=' . $cat_id . '&orderby=date&order=DESC&posts_per_page=13&paged=' . $paged . '&' . $order);


                ?>


                <?php if (have_posts()) : ?>

                <?php
                $post_count = 0;
                while (have_posts()) :
                    the_post();
                    $post_count++;
                    if ($post_count === 1) {
                        get_template_part('template-parts/content-blogone', get_post_type());
                    } else{
                        ?>

                        <a href="<?php the_permalink(); ?>" class="blogs-item">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="blogs-item__imgBx -ibg">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>
                            <?php endif; ?>
                            <h2 class="blogs-item__title"><?php the_title(); ?></h2>
                        </a>
                    <?php
                    }

                endwhile;

                ?>
            </div>
            <div class="pagination">
                <ul>
                    <li class="nav-previous"><?php next_posts_link('← ' . 'Предыдущие'); ?></li>
                    <li class="nav-next"><?php previous_posts_link('Следующие' . ' →'); ?></li>
                </ul>
            </div>
            <?

            else :

                get_template_part('template-parts/content', 'none');

            endif;
            ?>

        </div>
    </section>

<?php

get_footer();
