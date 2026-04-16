<div class="blog_bl">
	<div class="blog_list_one">
		<div class="left">
			<div>
				<?php
				$post_categories = get_the_category();
				if ( ! empty( $post_categories ) ) {
				    echo '<ul class="post-categories">';
				    foreach ( $post_categories as $category ) {
				        echo '<li><a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a></li>';
				    }
				    echo '</ul>';
				}
				?>
				<p class="title"><?= the_title(); ?></p>
			</div>
			<div>
				<a href="<?= get_permalink(); ?>">Читать</a>
				<div class="blog_list_autor">
					<? $author_id = get_the_author_meta('ID'); ?>
					<? if(get_field('author_position', 'user_'. $author_id ) != "Админ") { ?>
					<a href="/?author=<?php echo $author_id;?>">
						<? $author_id = get_the_author_meta('ID'); ?>
						<? $author_photo = get_field('photo', 'user_'. $author_id ); ?>
						<? $author_position = get_field('author_position', 'user_'. $author_id ); ?>
						<img src="<?= $author_photo; ?>" alt="">
						<div>
							<p><?= the_author_meta('first_name'); ?> <?= the_author_meta('last_name'); ?></p>
							<div class="blog_info">
								<div class="date"><?= get_the_date('d.m.Y'); ?></div>
								<div class="time"><?= bv2_get_post_reading_time(); ?></div>
								<div class="see"><?= get_field('views'); ?></div>
							</div>
						</div>
					</a>
					<? } ?>
				</div>
			</div>
		</div>
		<div class="right">
			<img src="<?= get_the_post_thumbnail_url(); ?>" alt="">
		</div>
	</div>
	
</div>