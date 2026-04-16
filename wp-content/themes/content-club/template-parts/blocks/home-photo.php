<section class="sections photo_block">
    <div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center"><?= get_field('title_block'); ?></h2>
            <?php if(!empty(get_field('desc'))): ?>
                <div class="subtitle center_subtitle">
                    <?= get_field('desc'); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="photo_block_scroll">
        <div class="photo_block-wrapper">
            <?php
            $photos = get_field('photos');
            //            $photos = array_slice($photos, 0, 6); // берем только первые 6
            for ($i = 0; $i < count($photos); $i += 2) {
                echo '<div class="photo_row">';

                // первая фотка в ряду
                echo '<div class="photo_blockBx -ibg">';
                echo '<img src="' . $photos[$i]['img'] . '" alt="Закадровая картинка">';
                echo '</div>';

                // вторая фотка в ряду, если есть
                if (isset($photos[$i + 1])) {
                    echo '<div class="photo_blockBx -ibg">';
                    echo '<img src="' . $photos[$i + 1]['img'] . '" alt="Закадровая картинка">';
                    echo '</div>';
                }

                echo '</div>';
            }
            ?>
        </div>

    </div>
</section>