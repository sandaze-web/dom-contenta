<section class="sections page_template">
	<div class="container">
        <div class="crumbs_block">
            <?php if( function_exists('kama_breadcrumbs') ) kama_breadcrumbs(''); ?>
        </div>
		<div class="head_block">
			<div>
				<h1><?= get_field('title_block'); ?></h1>
				<p>
					<?= get_field('desc'); ?>
				</p>
			</div>
		</div>
		<? $i = 0; ?>
		<? foreach(get_field('studios') as $item) { ?>
			<? $i++; ?>
			<div class="list_studios">
				<div class="left">
					<div>
						<div class="num"><?= $i; ?></div>
						<p>
							<?= $item['desc']; ?>
						</p>
						<ul>
							<li>
								<?= $item['people']; ?>
							</li>
							<li>
								<?= $item['s']; ?>
							</li>
							<li>
                                <?php if (!empty($item['video']) ): ?>
                                    <div class="studios__video video-popup-trigger" data-video-url="<?= $item['video'] ?>">
                                        <div class="iconBx">
                                            <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#4D5255" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                                            </svg>
                                        </div>
                                        <p>Посмотреть видео</p>
                                    </div>
                                <?php endif; ?>
							</li>
						</ul>
					</div>
					<button data-num="<?= $i; ?>" class="blue scroll_form">забронировать</button>
				</div>
				<div class="right">
					<div class="slider_studios">
						<button class="prev"></button>
						<div class="slider">
							<? foreach($item['photo'] as $photo) { ?>
								<img src="<?= $photo; ?>" alt="<?= $item['desc']; ?>">
							<? } ?>
						</div>
						<button class="next"></button>
					</div>
				</div>
			</div>
		<? } ?>
	</div>
</section>