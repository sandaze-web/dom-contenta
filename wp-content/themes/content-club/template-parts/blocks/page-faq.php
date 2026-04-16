<section class="sections page_faq page_template">
	<div class="container">
		<? $url = $_SERVER['REQUEST_URI']; ?>
		<? if (substr($url, -strlen('/faq/')) === '/faq/') { ?>
		    <h1><?= get_field('title_block'); ?></h1>
		<? } else { ?>
			<div class="head_block">
				<h2><?= get_field('title_block'); ?></h2>
			</div>
		<? } ?>
		<div class="faq_list">
			<? foreach(get_field('questions') as $item) { ?>
				<div class="question">
					<div class="head">
						<p><?= $item['vopros']; ?></p>
					</div>
					<div class="content">
						<p>
							<?= $item['reply']; ?>
						</p>
					</div>
				</div>
			<? } ?>
		</div>
	</div>
</section>