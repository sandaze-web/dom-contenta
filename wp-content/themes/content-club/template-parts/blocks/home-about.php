<section class="home_about sections">
	<div class="container">
        <?php if(!empty(get_field('title_block'))): ?>
		<div class="head_block">
			<h2><?= get_field('title_block'); ?></h2>
		</div>
        <?php endif; ?>
		<div class="row text_block">
			<div class="left">
				<p><?= get_field('desc1'); ?></p>
			</div>
			<div class="right">
				<p><?= get_field('desc2'); ?></p>
			</div>
		</div>
		<? $more = get_field('more'); ?>
		<? if($more) { ?>
			<div class="row tab_video">
				<div class="left">
					<div class="list_btn">
						<? $i = 0; ?>
						<? foreach($more as $name) { ?>
							<? $i++; ?>
							<button id="a<?= $i; ?>" class="<? if($i == 1) { echo 'active'; } ?>"><?= $name['name'] ?></button>
						<? } ?>
					</div>
				</div>
				<div class="right">
					<? $a = 0; ?>
					<? foreach($more as $name) { ?>
						<? $a++; ?>
                        <div class="a<?= $a; ?> <?php if ($a == 1) echo 'active'; ?>">
                            <?php if (!empty($name['video'])): ?>
                                <?= $name['video']; ?>
                            <?php else: ?>
                            <div class="home_about-imgBx -ibg">
                                <img src="<?php echo get_template_directory_uri() ?>/img/default-video.jpeg" alt="">
                            </div>
                            <?php endif; ?>
                        </div>
					<? } ?>
				</div>
			</div>
			<div class="mobile_video">
				<? foreach($more as $name) { ?>
					<div>
						<div>
							<p>
								<?= $name['name'] ?>
							</p>
						</div>
						<div>
                            <?php if (!empty($name['video'])): ?>
                                <?= $name['video']; ?>
                            <?php else: ?>
                                <div class="home_about-imgBx -ibg">
                                    <img src="<?php echo get_template_directory_uri() ?>/img/default-video.jpeg" alt="">
                                </div>
                            <?php endif; ?>
						</div>
					</div>
				<? } ?>
			</div>
		<? } ?>
	</div>
</section>