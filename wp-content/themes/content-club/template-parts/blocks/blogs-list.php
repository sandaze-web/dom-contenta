<section class="blogs">
    <div class="container">
        <div class="blogs-box">
            <?php
            $args = array(
                'post_type' => 'blog',
                'posts_per_page' => 10, // количество постов для вывода
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    ?>
                    <a href="<?php the_permalink(); ?>" class="blogs-item">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="blogs-item__imgBx -ibg">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>
                        <?php else: ?>
                            <div class="post_img_default"></div>
                        <?php endif; ?>
                        <h2 class="blogs-item__title"><?php the_title(); ?></h2>
                    </a>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>Посты не найдены.</p>';
            endif;
            ?>
        </div>
    </div>
</section>