<section class="schema sections">
	<div class="container">
		<div class="schema-inner">
			<div class="left">
                <div>
                    <h2>
                        <?= get_field('title_block'); ?>
                    </h2>
                    <?php if(!empty(get_field('desc'))): ?>
                    <div class="subtitle">
                        <?= get_field('desc'); ?>
                    </div>
                    <?php endif; ?>
                </div>
				<div class="flex">
                    <div class="schema-tags">
                        <div class="schema-tags__item"><?= get_field('квадраты'); ?></div>
                        <div class="schema-tags__item">4 съемочные зоны <br> (студии)</div>
                        <div class="schema-tags__item">профессиональное оборудование</div>
                    </div>
                    <a href="https://dom-contenta.ru/calculator/" class="blue schema__button">Забронировать</a>
				</div>
			</div>
			<div class="right">
				<img src="<?= get_field('schema'); ?>" alt="Схема студии">
			</div>
		</div>
	</div>
</section>