<?php

get_header();
?>

<section class="page_main page_main_autor">
    <div class="container">
        <div class="row">
            <div class="crumbs_block">
                <?php if( function_exists('kama_breadcrumbs') ) kama_breadcrumbs(''); ?>
            </div>
        </div>
    </div>
</section>



<section class="autor_list_blog">
    <div class="container">
        <div class="page_head">
            <h1>
                <?= the_author_meta('first_name'); ?> <?= the_author_meta('last_name'); ?>
            </h1>
            <div class="autor_info">
                <? $author_id = get_the_author_meta('ID'); ?>
                <? $author_photo = get_field('photo', 'user_'. $author_id ); ?>
                <? $author_position = get_field('position', 'user_'. $author_id ); ?>
                <? $author_bio = get_the_author_meta('description', $author_id); ?>
                <img src="<?= $author_photo; ?>" alt="">
                <div>
                    <span>Автор</span>
                    <p class="position">- <?= $author_position; ?></p>
                    <div class="desc">
                        <?php echo wpautop(wp_kses_post($author_bio)); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php

            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

            $array = array(
                'post_type' => 'blog',
                'author' => $author_id,
                'paged' => $paged,
                'posts_per_page' => 10
                
            );

            query_posts($array);

            
        ?>

        <div class="public_autor">
            <h2>публикации автора</h2>
            <div class="table_head">
                <div>
                    <span>Превью</span>
                </div>
                <div>
                    <span>Название</span>
                </div>
                <div>
                    <span>Дата/Время/Кол-во просмотров</span>
                </div>
                <div>
                    <span>Теги</span>
                </div>
            </div>
            <div class="blog_table">

                    <?php
                    if ( have_posts() ) :
                        /* Start the Loop */
                        while ( have_posts() ) :
                            the_post();             
                    ?>
                    <div class="blog_bl">
                        <a class="blog_list_block" href="<?= get_permalink(); ?>">
                            <div>
                                <img src="<?= get_the_post_thumbnail_url(); ?>" alt="">
                            </div>
                            <div>
                                <p><?php the_title(); ?></p>
                            </div>
                            <div>
                                
                                <div class="blog_info">
                                    <div class="date"><?= get_the_date('d.m.Y'); ?></div>
                                    <div class="time"><?= bv2_get_post_reading_time(); ?></div>
                                    <div class="see"><?= get_field('views'); ?></div>
                                </div>
                            </div>
                            <div class="list_cat_autor">
                                <div>
                                    <?php
                                    $categories = get_the_category();
                                    if (!empty($categories)) {
                                        foreach ($categories as $category) {
                                            echo '<span class="category">' . esc_html($category->name) . '</span> ';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </a>
                    </div>

                    <?php endwhile; ?>
            
                <div class="pagination">
                    <ul>
                        <li class="nav-previous"><?php next_posts_link( '← ' . 'Предыдущие' ); ?></li>
                        <li class="nav-next"><?php previous_posts_link( 'Следующие' . ' →' ); ?></li>
                    </ul>
                </div>
     
            <?php
                else :

                get_template_part( 'template-parts/content-none', 'none' );

                endif;
                
            ?>



            </div>
        </div>
    </div>
</section>

<?php

get_footer();