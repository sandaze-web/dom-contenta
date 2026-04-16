<section class="contact_video">
	<div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center">Как добраться до нашей студии</h2>
        </div>
		<div class="contact_video-box">
			<? foreach(get_field('videos') as $item) { ?>
				<div class="contact_video__item">
					<div class="head">
						<h2>
							<?= $item['title'] ?>
						</h2>
					</div>
					<p>
						<?= $item['desc'] ?>
					</p>
					<div class="video">
						<?= $item['video'] ?>
					</div>
<!--					<span>--><?//= $item['text'] ?><!--</span>-->
				</div>
			<? } ?>

		</div>
	</div>
</section>