<section class="sections">
    <div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center">
                <?php if (!empty(get_field('title_block'))): ?>
                    <?= get_field('title_block'); ?>
                <?php else: ?>
                    Оборудование подкаст-студии
                <?php endif; ?>
            </h2>
            <?php if (!empty(get_field('desc'))): ?>
                <div class="subtitle center_subtitle">
                    <?= get_field('desc'); ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="equipment_list">
            <? foreach (get_field('equipment') as $item) { ?>
                <div>
                    <div>
                        <div class="equipment-imgBx -ibg">
                            <img src="<?= $item['img']; ?>" alt="<?= $item['name']; ?>">
                        </div>
                        <div>
                            <span><?= $item['name']; ?></span>
                            <p><?= $item['desc']; ?></p>
                        </div>
                    </div>
                </div>
            <? } ?>
        </div>
        <div class="equipment_partner">
            Официальный партнёр <br>бренда Октава
            <img src="<?= get_template_directory_uri(); ?>/img/aktava.svg" alt="Официальный партнёр
бренда Октава">
        </div>
    </div>
</section>