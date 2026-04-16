<?php
$features = get_field('features');
if ($features):
    $count = count($features);
    $last_item = array_pop($features); // Убираем последний элемент для отдельного блока

    $left = [];
    $right = [];

    foreach ($features as $index => $item) {
        if ($index % 2 === 0) {
            $left[] = $item;
        } else {
            $right[] = $item;
        }
    }
    ?>

    <section class="why-choose-us">
        <div class="container">

            <div class="head_block head_block_center">
                <div>
                    <h2 class="title_center"><?= get_field('title_block'); ?></h2>
                </div>
            </div>

            <div class="why-choose-us-inner">
                <div class="why-choose-us__columns">
                    <div class="why-choose-us__column">
                        <?php foreach ($left as $item): ?>
                            <div class="why-choose-us__item">
                                <h3><?php echo esc_html($item['title']); ?></h3>
                                <p><?php echo esc_html($item['description']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="why-choose-us__column">
                        <?php foreach ($right as $item): ?>
                            <div class="why-choose-us__item">
                                <h3><?php echo esc_html($item['title']); ?></h3>
                                <p><?php echo esc_html($item['description']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="why-choose-us__bottom">
                    <div class="why-choose-us__item">
                        <h3><?php echo esc_html($last_item['title']); ?></h3>
                        <p><?php echo esc_html($last_item['description']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php endif; ?>
