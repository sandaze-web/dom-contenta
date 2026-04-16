<section class="sections">
    <div class="container">
        <div class="vertical-box">
            <div class="head_block ">
                <h2 class=""><?= get_field('title_block'); ?></h2>
            </div>

            <div class="vertical-videos">
                <?php if ( have_rows('videos') ): ?>
                        <?php while ( have_rows('videos') ): the_row(); ?>
                            <div class="vertical__video"> <?= custom_video_embed(get_sub_field('video_embed')); ?></div>
                        <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>