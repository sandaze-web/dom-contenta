<section class="portfolio_page">
    <div class="container">
        <div class="row portfolio_tags">
            <button class="active">#Все</button>
            <?php 
            $displayed_tags = array();
            foreach(get_field('video') as $item) { 
                foreach($item['tags'] as $tag) { 
                    if (!in_array($tag['tag'], $displayed_tags)) {
                        $displayed_tags[] = $tag['tag'];
                        ?>
                        <button>#<?= $tag['tag'] ?></button>
                        <?php 
                    }
                } 
            }
            ?>
        </div>
        <div class="row portfolio_list">
            <?
            foreach(get_field('video') as $item) { ?>
                <div class="port_block">
                    <div>
                        <?= $item['video']; ?>
                        <p><?= $item['name']; ?></p>
                        <a href="<?= $item['link']; ?>"><?= $item['link']; ?></a>
                        <? foreach($item['tags'] as $tag) { ?>
                            <div class="tags_none" style="display: none;"><?= $tag['tag']; ?></div>
                        <? } ?>
                    </div>
                </div>
            <? } ?>
        </div>
    </div>
</section>