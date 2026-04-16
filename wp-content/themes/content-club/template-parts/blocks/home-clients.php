<section class="sections">
	<div class="container">
		<div class="head_block head_block_center">
			<h2 class="title_center"><?= get_field('title_block'); ?></h2>
		</div>
		<div class="row list_clients">
			<?php 
			$logos = get_field('logos');
			$logo_count = count($logos);

			if ($logo_count > 0) {
			    // Output the first logo separately
			    echo '<div><img src="' . $logos[0]['logo'] . '" alt=""></div>';

			    // Output the remaining logos in pairs
			    for ($i = 1; $i < $logo_count; $i += 2) {
			        echo '<div><img src="' . $logos[$i]['logo'] . '" alt=""></div>';
			        if ($i + 1 < $logo_count) {
			            echo '<div><img src="' . $logos[$i + 1]['logo'] . '" alt=""></div>';
			        }
			    }
			}
			?>
		</div>
	</div>
</section>