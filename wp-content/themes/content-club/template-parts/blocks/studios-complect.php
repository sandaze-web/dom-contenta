<section class="sections included">
	<div class="container">
        <div class="included-inner">
            <div class="head_block">
                <h2><?= get_field('title_block'); ?></h2>
            </div>
            <div class=" price_list">
                <? foreach(get_field('complect') as $item) { ?>
                    <div>
                        <div>
                            <p class="name"><?= $item['name'] ?></p>
                            <p><?= $item['desc'] ?></p>
                        </div>
                    </div>
                <? } ?>
            </div>
        </div>
	</div>
</section>