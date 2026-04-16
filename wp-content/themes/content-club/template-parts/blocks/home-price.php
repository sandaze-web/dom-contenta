<section class="sections included">
    <div class="container">
        <div class="included-inner">
            <div class="head_block">
                <h2><?= get_field('title_block'); ?></h2>
            </div>
            <div class="row price_list">
                <? foreach (get_field('add') as $item) { ?>
                    <div clas>
                        <div>
                            <div>
                                <span><?= $item['name']; ?></span>
                                <p>
                                    <?= $item['desc']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <? } ?>
            </div>
        </div>
    </div>
</section>