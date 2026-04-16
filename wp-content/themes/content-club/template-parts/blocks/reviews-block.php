<?php
$reviews = get_field('reviews_block');
if ($reviews): ?>
    <section class="reviews-block section">
        <div class="container">
            <div class="reviews-inner">
                <div class="head_block head_block_center">
                    <div>
                        <h2 class="title_center"><?= get_field('title_block') ?></h2>
                    </div>
                </div>
                <div class="reviews-slider slick-slider">
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <div class="review-header">
                                <div class="review-avatar -ibg <?php if(empty($review['avatar'])): echo 'not-avatar'; endif; ?>">
                                    <?php if (!empty($review['avatar'])): ?>
                                        <img src="<?php echo esc_url($review['avatar']); ?>" alt="<?php echo esc_attr($review['name']); ?>">
                                    <?php else: ?>
                                        <!-- user-icon.svg -->
                                        <svg width="40" height="40" fill="#1A1A1A" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M4 20c0-4 4-6 8-6s8 2 8 6" fill="none" stroke="#1A1A1A" stroke-width="2"/>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                                <div class="review-meta">
                                    <div class="review-name"><?php echo esc_html($review['name']); ?></div>
                                    <div class="review-date"><?php echo esc_html($review['date']); ?></div>
                                </div>
                            </div>

                            <div class="review-text">
                                <?php echo esc_html($review['text']); ?>
                            </div>

                            <a target="_blank" href="<?= get_field('ya_link') ?>" class="review-more">
                                Показать все
                            </a>

                            <!--                    --><?php //if (!empty($review['link'])): ?>
                            <!--                        <div class="review-link">-->
                            <!--                            <a href="--><?php //echo esc_url($review['link']['url']); ?><!--" target="_blank" rel="noopener">-->
                            <!--                                --><?php //echo esc_html($review['link']['title']); ?>
                            <!--                            </a>-->
                            <!--                        </div>-->
                            <!--                    --><?php //endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Стрелки слайдера -->
            <div class="slider-controls btns_slider">
                <div class="slider-prev prev"><img style="transform: scale(-1, 1)" src="<?= get_template_directory_uri() ?>/img/faq.svg" alt=""></div>
                <div class="slider-next next"><img src="<?= get_template_directory_uri() ?>/img/faq.svg" alt=""></div>
            </div>
        </div>
    </section>
<?php endif; ?>
