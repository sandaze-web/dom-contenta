<?php
//function custom_video_embed($url)
//{
//    if (strpos($url, 'rutube.ru/video/') !== false) {
//        // Получаем ID видео
//        preg_match('#/video/([a-z0-9]+)/#i', $url, $matches);
//        if (!empty($matches[1])) {
//            $video_id = $matches[1];
//            return '<iframe width="100%" height="100%" src="https://rutube.ru/play/embed/' . esc_attr($video_id) . '" frameborder="0" allow="autoplay" allowfullscreen></iframe>';
//        }
//    }
//
//    // Для YouTube, Vimeo и т.д.
//    return wp_oembed_get($url);
//}
//
//?>

<section class="sections studios cases">
    <div class="container">
        <?php if (!empty(get_field('title_section'))): ?>
        <div class="head_block head_block_center">
            <div>
                <h2 class="title_center"><?= get_field('title_section'); ?></h2>
            </div>
        </div>
        <?php endif; ?>
        <div class="row">
            <div class="cases-inner">
                <div class="cases-main">
                    <h2 class="cases__title"><?= get_field('title_block') ?></h2>
                    <div class="cases__subtitle"><?= get_field('kvm') ?></div>
                </div>
                <div class="cases-wrapper">
                    <?php $items = get_field('cases'); ?>
                    <div class="studios-box">
                        <div>
                            <div class="cases_slider">
                                <?php if ($items): ?>
                                    <?php foreach ($items as $item): ?>
                                            <?php if ($item['media_type'] === 'image' && !empty($item['media_image'])): ?>
                                            <div class="cases__slide -ibg">
                                                <img src="<?= esc_url($item['media_image']['url']); ?>"
                                                     alt="<?= esc_attr($item['media_image']['alt'] ?? ''); ?>">
                                            </div>

                                            <?php elseif ($item['media_type'] === 'video' && !empty($item['media_video'])): ?>
                                            <div class="cases__slide">
                                                <?= custom_video_embed($item['media_video']); ?>
                                            </div>

                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <div class="content">
                                <p><?= get_field('desc'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
