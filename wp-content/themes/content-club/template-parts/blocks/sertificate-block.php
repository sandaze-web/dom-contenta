<section class="sections sertificate_block page_template">
	<div class="container">
		<div class="head_block">
			<h1>
				<?= get_field('title_block'); ?>
			</h1>
		</div>
		<? $i = 0; ?>
		<? foreach(get_field('sertificate') as $item) { ?>
			<? $i++; ?>
			<? if($i % 2 !== 0) { ?>
				<div class="row sertificate">
					<div class="image">
						<img src="<?= $item['Img'] ?>" alt="">
					</div>
					<div>
						<span><?= $item['name'] ?></span>
						<img src="<?= $item['Img'] ?>" class="bl_991" alt="">
						<p>
							<?= $item['desc'] ?>
						</p>
						<div class="btns">
							<button class="blue scroll_form_bottom">Купить</button>
							<b><?= $item['price'] ?></b>
						</div>
                        <?php if(!empty($item['notice'])): ?>
                            <div class="notice">
                                <p><?= $item['notice'] ?></p>
                            </div>
                        <?php endif; ?>
					</div>
				</div>
			<? } else { ?>
				<div class="row sertificate">
					<div>
						<span><?= $item['name'] ?></span>
						<img src="<?= $item['Img'] ?>" class="bl_991" alt="">
						<p>
							<?= $item['desc'] ?>
						</p>
						<div class="btns">
							<button class="blue scroll_form_bottom">Купить</button>
							<b><?= $item['price'] ?></b>
						</div>
                        <?php if(!empty($item['notice'])): ?>
                            <div class="notice">
                                <p><?= $item['notice'] ?></p>
                            </div>
                        <?php endif; ?>
					</div>
					<div class="image">
						<img src="<?= $item['Img'] ?>" alt="">
					</div>
				</div>
			<? } ?>
		<? } ?>
	</div>
</section>