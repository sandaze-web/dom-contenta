<section class="contact_block">
	<div class="container">
		<div class="row">
			<div class="left">
                <div class="contacts-tags">
                    <div class="contacts-tags__item active" data-x="55.7718" data-y="37.6206">
                        <div class="metro-icon"></div>
                        Цветной бульвар
                    </div>
                </div>
                <!-- /.contacts-tags -->
				<div class="contacts__socials">
					<a href="tel:<?= get_field('phone', 'options') ?>" class="phone">
						Позвонить
					</a>
					<a href="<?= get_field('telegram', 'options'); ?>" class="tg">
						<p>Написать в Telegram</p>
					</a>
					<a href="<?= get_field('whats_app', 'options'); ?>" class="wh">
						<p>Написать в WhatsApp</p>
					</a>
				</div>
			</div>
			<div class="right">
                <div class="map">
                    <iframe src="https://yandex.ru/map-widget/v1/?z=12&ol=biz&oid=108237345762" width="100%" height="100%" frameborder="0"></iframe>
                </div>
			</div>
		</div>
	</div>
</section>