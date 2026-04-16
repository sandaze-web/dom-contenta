<section class="sections formss offer">
	<div class="container">
        <div class="head_block head_block_center">
            <h2 class="title_center"><?= get_field('title_block'); ?></h2>
        </div>
		<div class="form_one form-without-services offer-inner">
			<div class="left offer-main">
				<img src="<?= get_field('img'); ?>" alt="Фото команды в студии">
			</div>
			<div class="right offer-formBx">
				<?= do_shortcode('[contact-form-7 id="3416a95" title="Форма с услугами без студий"]'); ?>
			</div>
		</div>
	</div>
</section>