<div class="vakansii_block good-block notgood-block">
    <?
    $ok = get_field('ok');
    $no_ok = get_field('no_ok');
    ?>
    <div class="flex">
        <div>
            <div>
                <span><?= get_field('title_block') ?></span>
                <ul>
                    <? foreach ($ok as $it) { ?>
                        <li>
                            <?= $it['text']; ?>
                        </li>
                    <? } ?>
                </ul>
            </div>
        </div>
    </div>
</div>