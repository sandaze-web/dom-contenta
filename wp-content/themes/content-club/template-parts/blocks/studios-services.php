<section class="sections">
    <div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center"><?= get_field('title_block'); ?></h2>
        </div>

        <div class="services-box">
            <?php
            $studios = get_field('studios');
            if ($studios):
                foreach ($studios as $index => $item):
                    ?>
                    <div class="studios-box">
                        <div>
                            <div class=" studios-slider-services">
                                <?php foreach ($item['photos'] as $photo): ?>
                                    <img src="<?= esc_url($photo['photo']); ?>" alt="<?= esc_html($item['text1']); ?>">
                                <?php endforeach; ?>
                            </div>
                            <div class="content">
                                <div class="services-content">
                                    <div class="services-content__title"><?=$item['text1'] ?></div>
                                    <?php if(!empty($item['text2'])): ?>
                                        <div class="services-content__subtitle"><?= $item['text2'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                endforeach;
            endif;
            ?>
        </div>

        <?php if(!empty(get_field('notice'))): ?>
            <div class="whom-notice">
                <?= get_field('notice'); ?>
            </div>
        <?php endif; ?>

    </div>
</section>