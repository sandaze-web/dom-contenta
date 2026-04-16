<section class="sections school">
	<div class="container">
		<div class="head_block">
			<div>
				<h2><?= get_field('title_block'); ?></h2>
				<p>
					<?= get_field('desc'); ?>
				</p>
			</div>
		</div>
		<div class="row">
			<? foreach(get_field('add') as $item) { ?>
				<div>
					<p>
						<?= $item['text'] ?>
					</p>
				</div>
			<? } ?>
		</div>
		<div>
			<div class="school_slider">
				<? foreach(get_field('gallerey') as $item) { ?>
					<img src="<?= $item ?>" alt="">
				<? } ?>
			</div>
			<div class="btns_block">
				<button class="prev"></button>
				<button class="next"></button>
			</div>
		</div>
	</div>
</section>