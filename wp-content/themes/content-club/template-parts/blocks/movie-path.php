<?php if( have_rows('steps') ): ?>
    <section class="process-timeline">
        <div class="container process-container">
            <?php while( have_rows('steps') ): the_row();
                $number = get_sub_field('number');
                $title = get_sub_field('title');
                $subtitle = get_sub_field('subtitle');
                $text = get_sub_field('text');
                ?>
                <div class="step-block">
                    <div class="step-header">
                        <div class="step-number"><?php echo esc_html($number); ?></div>
                        <div class="step-title"><?php echo esc_html($title); ?></div>
                    </div>
                    <div class="step-subtitle"><?php echo esc_html($subtitle); ?></div>
                    <div class="step-text"><?php echo wp_kses_post($text); ?></div>
                </div>
            <?php endwhile; ?>
        <img class="process-svg" src="<?= get_template_directory_uri() ?>/img/path.svg" alt="">
        </div>
    </section>
<?php endif; ?>