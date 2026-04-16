<section class="sections">
    <div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center"><?= get_field('title_block'); ?></h2>
        </div>

        <div class="video-block">

            <div class="video-block__left">
                <?php if (have_rows('video_steps')): ?>
                    <?php while (have_rows('video_steps')): the_row(); ?>
                        <div class="step-card">
                            <?php if ($desc = get_sub_field('step_description')): ?>
                                <div class="step-description"><?= wp_kses_post($desc) ?></div>
                            <?php endif; ?>

                            <?php if ($price = get_sub_field('step_price')): ?>
                                <div class="step-price"><?= esc_html($price) ?></div>
                            <?php endif; ?>

                            <?php if ($note = get_sub_field('step_note')): ?>
                                <div class="step-note"><?= esc_html($note) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>

            <div class="video-block__right">
                <?php if (have_rows('video_reviews')): ?>
                    <?php while (have_rows('video_reviews')): the_row(); ?>
                        <div class="video-review">
                            <?php if ($embed = get_sub_field('video_embed')): ?>
                                <div class="video-embed">
                                    <?= custom_video_embed($embed); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>

        </div>

    </div>
</section>