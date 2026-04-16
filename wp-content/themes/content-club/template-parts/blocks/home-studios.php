<section class="sections studios">
    <div class="container">
        <div class="head_block head_block_center">
            <div class="row">
                <h2 class="title_center max_w"><?= esc_html(get_field('title_block')); ?></h2>
                <?php if (!empty(get_field('desc'))): ?>
                    <div class="subtitle center_subtitle">
                        <?= get_field('desc'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <?php
            $studios = get_field('studios');
            if ($studios):
                foreach ($studios as $index => $item):
                    ?>
                    <div class="studios-box">
                        <div>
                            <div class="studios_slider">
                                <?php foreach ($item['photos'] as $photo): ?>
                                    <img src="<?= esc_url($photo['photo']); ?>" alt="<?= esc_html($item['text1']); ?>">
                                <?php endforeach; ?>
                            </div>
                            <div class="content">
                                <div class="content_box">
                                    <p><?= esc_html($item['text1']); ?></p>
                                    <span><?= esc_html($item['text2']); ?></span>
                                </div>

                                <?php if (!empty($item['video']) ): ?>
                                <button class="studios__video videoBtn blue video-popup-trigger" data-video-btn
                                    data-src="<?php echo $item['video'] ? esc_url($item['video']['url']) : ''; ?>">
                                    <div class="iconBx">
                                        <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                                        </svg>
                                    </div>
                                    <p>посмотреть видео</p>
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</section>
