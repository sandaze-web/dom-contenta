<?php
/*
Template Name: Типовая страница 2
*/


get_header(); ?>



<div class="container page_template">
	<div class="page_head">
		<h1><?= the_title(); ?></h1>
	</div>
</div>

<div class="text_page">
	<div class="container">
		<div class="content">
			<?= the_content(); ?>
		</div>
	</div>
</div>


<?php get_footer(); ?>