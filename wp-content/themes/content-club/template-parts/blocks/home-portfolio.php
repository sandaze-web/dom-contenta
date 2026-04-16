<section class="sections">
	<div class="container">
		<div class="head_block portfolio_head head_block_center">
			<h2 class="title_center">
				<?= get_field('title_block'); ?>
			</h2>
            <?php if(!empty(get_field('desc'))): ?>
                <div class="subtitle center_subtitle">
                    <?= get_field('desc'); ?>
                </div>
            <?php endif; ?>
		</div>
		<div class="portfolio_slider">
			<?
			foreach(get_field('video') as $item) { ?>
			    <div class="port_block">
			        <div>
			            <?= $item['video']; ?>
			            <p><?= $item['name']; ?></p>
			            <a href="<?= $item['link']; ?>"><?= $item['link']; ?></a>
			        </div>
			    </div>
			<? } ?>
		</div>
	</div>
</section>