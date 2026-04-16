<section class="sections offer-form">
	<div class="container">
		<div class="head_block head_block_center">
			<h2 class="title_center">
				<?= get_field('title_block'); ?>
			</h2>
            <?php if(!empty(get_field('desc'))): ?>
                <div class="subtitle center_subtitle">
                    <?= get_field('desc'); ?>
                </div>
            <?php endif; ?>
		</div>
		<div class="home_contacts">
			<div class="left">
				<span>Заполните форму</span>
				<div>
<!--					--><?//= do_shortcode('[contact-form-7 id="5a06c58" title="Форма"]'); ?>
                    <?php
                    if ( is_page('sertificate') ) {
                        echo do_shortcode('[contact-form-7 id="a84885b" title="Форма для страницы сертификатов"]');
                    } else {
                        echo do_shortcode('[contact-form-7 id="5a06c58" title="Форма"]');
                    }
                    ?>
				</div>
			</div>
			<div class="right">
				<span>Или свяжитесь с нами напрямую</span>
				<div class="row">
					<div>
						<a href="tel:<?= get_field('phone', 'options') ?>" class="phone">
							<p>Позвонить</p>
						</a>
					</div>
					<div>
						<a href="<?= get_field('telegram', 'options'); ?>" class="tg">
							<p>Написать в <br>Telegram</p>
						</a>
					</div>
					<div>
						<a href="<?= get_field('whats_app', 'options'); ?>" class="wh">
							<p>Написать в <br>WhatsApp</p>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>