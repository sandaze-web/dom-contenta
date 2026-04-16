<section class="sections vakansii_block">
	<div class="container">
		<div class="row">
			<div class="left">
				<? foreach(get_field('vakansii') as $item) { ?>
					<div class="vak">
						<?= $item['vak'] ?>
					</div>
				<? } ?>
			</div>
			<div class="right">
				<div>
					<p>
						Не нашли интересующую вас вакансию? Напишите письмо <a href="mailTo:hr@dom-contenta.ru"> hr@dom-contenta.ru</a> с темой «Хочу в команду Content Club» и коротко расскажите о своем опыте, приложите портфолио и ссылки на соц.сети.
					</p>
					<div>
						<a href="<?= get_field('hhru'); ?>">Страница компании на hh.ru</a>
					</div>
				</div>
			</div>
		</div>

		<?
			$ok = get_field('ok');
			$no_ok = get_field('no_ok');
		?>

		<div class="flex">
			<div>
				<div>
					<span>Ценим</span>
					<ul>
						<? foreach($ok as $it) { ?>
							<li>
								<?= $it['text']; ?>
							</li>
						<? } ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>