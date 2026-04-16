<section class="sections">
    <div class="container">
        <div class="video-box-wrapper">
            <div class="head_block head_block_center">
                <h2 class="title_center"><?= get_field('title_block'); ?></h2>
            </div>

            <?php if(!empty(get_field('video_embed'))): ?>
                <div class="video-blockBx">
                    <div class="video-block__item"> <?= custom_video_embed(get_field('video_embed')); ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>