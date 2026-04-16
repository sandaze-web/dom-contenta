<?php
/*
Template Name: Типовая страницы
*/


get_header(); ?>


    <div class="page_template">
        <div class="container">
            <div class="crumbs_block">
                <?php if (function_exists('kama_breadcrumbs')) kama_breadcrumbs(''); ?>
            </div>
        </div>

        <div class="container ">
            <div class="page_head">
                <h1><?= the_title(); ?></h1>
                <? if (get_field('descpage')) { ?>
                    <p><?= get_field('descpage'); ?></p>
                <? } ?>
            </div>
        </div>
    </div>

<?= the_content(); ?>


<?php get_footer(); ?>