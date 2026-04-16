<section class="commanda sections">
    <div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center"><?= get_field('title_block'); ?></h2>
            <?php if(!empty(get_field('desc'))): ?>
                <div class="subtitle center_subtitle">
                    <?= get_field('desc'); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="commanda-box">
            <? $i = 0; ?>
            <? foreach (get_field('commanda') as $item) { ?>
            <? $i++; ?>
                <div class="commanda__item">
                    <div class="commanda__item-imgBx -ibg"> <img src="<?= $item['photo'] ?>" alt="<?= $item['name'] ?>"></div>
                    <div class="commanda__item-main">
                        <div class="commanda__item-titleBx">
                            <div class="commanda__item-title"><?= $item['name'] ?></div>
                            <div class="commanda__item-spec"><?= $item['position'] ?></div>
                        </div>
                        <div class="commanda__item-desc"><?= $item['desc'] ?></div>
                    </div>
                </div>
                <? } ?>
            </div>
        </div>
</section>