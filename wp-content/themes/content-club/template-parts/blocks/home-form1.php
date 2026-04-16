<section class="sections formss offer">
	<div class="container">
		<div class="form_one offer-inner">
			<div class="left offer-main">
				<div>
					<h2>
						<?= get_field('title_block'); ?>
					</h2>
					<p>
						<?= get_field('desc'); ?>
					</p>
				</div>
				<img src="<?= get_field('img'); ?>" alt="Фото команды в студии">
			</div>
			<div class="right offer-formBx">
				<?= do_shortcode('[contact-form-7 id="391fd7e" title="Форма с услугами"]'); ?>
			</div>
		</div>
	</div>
</section>