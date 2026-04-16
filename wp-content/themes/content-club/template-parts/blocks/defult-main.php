<div class="page_template ">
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
	</div>
</div>