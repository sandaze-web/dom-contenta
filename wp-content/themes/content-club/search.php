<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package content-club
 */

get_header();
?>

<div class="container">
	<div class="crumbs_block">
		<?php if( function_exists('kama_breadcrumbs') ) kama_breadcrumbs(''); ?>
	</div>
</div>

<section class="archive_blog">
	<div class="container">
		<div class="row flex-center">
			<h1 class="">
					<?php
					/* translators: %s: search query. */
					printf( esc_html__( 'Поиск по: %s', 'stream-park' ), '' . get_search_query() . '' );
					?>
				</h1>
		</div>
		<div class="search_form">
			<div class="search_input">
				
				<form role="search-blog" method="get" id="searchform" action="<?= home_url( '/' ) ?>">
					<label>
						<input id="search" type="text" name="s" type="text" placeholder="Поиск по блогу" value="<?= get_search_query() ?>">
						<input type="hidden" value="blog" name="search-type" />
						<button></button>
					</label>
				</form>
			</div>
			<div class="select_default">
				<?
				$s1 = '';
				$s3 = '';
				?>
				<form method="get" id="order">
					<select class="select" name="select" onchange='this.form.submit()'>
					    <option value="newest"<?=$s1?> <?php if(isset($_GET['select']) && $_GET['select'] == 'newest') { echo 'selected'; } ?>>По дате</option>
					    <option value="popular"<?=$s3?> <? if(isset($_GET['select']) && $_GET['select'] == 'popular') { echo 'selected'; } ?>>По популярности</option>
					</select>
				</form>
			</div>
		</div>
	</div>
</section>

<section class="blog sections">
	<div class="container">
		<div class="blog_list">

		<?php if ( have_posts() ) : ?>


			<?php
			/* Start the Loop */
			$post_count = 0;
			while ( have_posts() ) :
				the_post();
				$post_count++;
				if ( $post_count === 1 ) {
					get_template_part( 'template-parts/content-blogone', get_post_type() );
				} else {
					get_template_part( 'template-parts/content-blog', get_post_type() );
				}

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

</div>
</div>
</section>

<?php
get_footer();
