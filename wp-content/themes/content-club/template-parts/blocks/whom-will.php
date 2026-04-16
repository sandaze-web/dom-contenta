<section class="sections">
    <div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center"><?= get_field('title_block'); ?></h2>
        </div>

        <div class="whom-box">
            <div class="whom-desc">
                <?= get_field('desc'); ?>
            </div>
            <div class="whom-video">
                <?php if (get_field('media_type') === 'image' && !empty(get_field('media_image'))): ?>
                    <div class="whom-imgBx -ibg">
                        <img src="<?= esc_url(get_field('media_image')['url']); ?>" alt="<?= esc_attr(get_field('media_image')['alt'] ?? ''); ?>">
                    </div>
                <?php elseif (get_field('media_type') === 'video' && !empty(get_field('video_embed'))): ?>
                    <?= custom_video_embed(get_field('video_embed')); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="whom-images">
            <?php $items = get_field('images'); ?>

            <?php if ($items): ?>
                <?php foreach ($items as $item): ?>
                    <div class="whom-imgBx -ibg">
                        <img src="<?= esc_url($item['url']); ?>" alt="<?= esc_attr($item['alt']); ?>">
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
        </div>

        <?php if(!empty(get_field('notice'))): ?>
            <div class="whom-notice">
                <?= get_field('notice'); ?>
            </div>
        <?php endif; ?>

    </div>
</section>