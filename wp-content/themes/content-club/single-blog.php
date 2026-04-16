<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package content-club
 */

get_header();

?>

<div class="page_template ">
    <div class="container">
        <div class="crumbs_block">
            <?php if( function_exists('kama_breadcrumbs') ) kama_breadcrumbs(''); ?>
        </div>
        <div class="head_block">
            <div>
                <h1><?= get_field('title_block'); ?></h1>
                <p>
                    <?= get_field('desc'); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="content_blog">
	<div class="container">
			<div class="left">
                <?php if (!empty(get_the_post_thumbnail_url())): ?>
                    <img class="post_img" src="<?= get_the_post_thumbnail_url(); ?>" alt="">
                <?php else: ?>
                    <div class="post_img_default"></div>
                <?php endif; ?>
				<div class="block_1260">
<!--					<div class="blog_list_autor">-->
<!--						--><?// $author_id = get_the_author_meta('ID'); ?>
<!--						--><?// if(get_field('author_position', 'user_'. $author_id ) != "Админ") { ?>
<!--						<a href="/?author=--><?php //echo $author_id;?><!--">-->
<!--							--><?// $author_id = get_the_author_meta('ID'); ?>
<!--							--><?// $author_photo = get_field('photo', 'user_'. $author_id ); ?>
<!--							--><?// $author_position = get_field('author_position', 'user_'. $author_id ); ?>
<!--		                    <img src="--><?//= $author_photo; ?><!--" alt="">-->
<!--							<div>-->
<!--								<span>Автор</span>-->
<!--								<p>--><?//= the_author_meta('first_name'); ?><!-- --><?//= the_author_meta('last_name'); ?><!--</p>-->
<!--							</div>-->
<!--						</a>-->
<!--						--><?// } ?>
<!--					</div>-->
<!--					<div class="blog_about anchors post_anchors">-->
<!--						<p>Содержание</p>-->
<!--						<ul>-->
<!--							--><?// $i = 0; ?>
<!--							--><?// foreach(get_field('anchors') as $item) { ?>
<!--								--><?// $i++; ?>
<!--								<li>-->
<!--									<a href="#a--><?//= $i; ?><!--">--><?//= $item['title'] ?><!--</a>-->
<!--								</li>-->
<!--							--><?// } ?>
<!--						</ul>-->
<!--					</div>-->
				</div>
				<div class="gutenberg_block">
					<? the_content(); ?>
				</div>
			</div>
<!--			<div class="right">-->
<!--				<div class="blog_info">-->
<!--					<div class="date">--><?//= get_the_date('d.m.Y'); ?><!--</div>-->
<!--					<div class="time">--><?//= bv2_get_post_reading_time(); ?><!--</div>-->
<!--					<div class="see">--><?//= get_field('views'); ?><!--</div>-->
<!--				</div>-->
<!--				<div class="blog_list_autor">-->
<!--					--><?// $author_id = get_the_author_meta('ID'); ?>
<!--					--><?// if(get_field('author_position', 'user_'. $author_id ) != "Админ") { ?>
<!--					<a href="/?author=--><?php //echo $author_id;?><!--">-->
<!--						--><?// $author_id = get_the_author_meta('ID'); ?>
<!--						--><?// $author_photo = get_field('photo', 'user_'. $author_id ); ?>
<!--						--><?// $author_position = get_field('author_position', 'user_'. $author_id ); ?>
<!--	                    <img src="--><?//= $author_photo; ?><!--" alt="">-->
<!--						<div>-->
<!--							<span>Автор</span>-->
<!--							<p>--><?//= the_author_meta('first_name'); ?><!-- --><?//= the_author_meta('last_name'); ?><!--</p>-->
<!--						</div>-->
<!--					</a>-->
<!--					--><?// } ?>
<!--				</div>-->
<!--				<div class="sticky">-->
<!--					<button class="like likebtn"></button>-->
<!--					<button class="repost share"></button>-->
<!--					<div class="share_popup" style="display: none;">-->
<!--						<script src="https://yastatic.net/share2/share.js"></script>-->
<!--						<div class="ya-share2" data-curtain data-shape="round" data-services="vkontakte,telegram,whatsapp"></div>-->
<!--					</div>-->
<!--					<div class="blog_about anchors post_anchors">-->
<!--						<p>Содержание</p>-->
<!--						<ul>-->
<!--							--><?// $i = 0; ?>
<!--							--><?// foreach(get_field('anchors') as $item) { ?>
<!--								--><?// $i++; ?>
<!--								<li>-->
<!--									<a href="#a--><?//= $i; ?><!--">--><?//= $item['title'] ?><!--</a>-->
<!--								</li>-->
<!--							--><?// } ?>
<!--						</ul>-->
<!--					</div>-->
<!--				</div>-->
<!---->
<!--			</div>-->
	</div>
</div>

<?php get_template_part('template-parts/blocks/home-contacts-static'); ?>

<script>
	$(document).ready(function () {
	    $(document).on("scroll", onScroll);
	    
	    //smoothscroll
	    $('a[href^="#"]').on('click', function (e) {
	        e.preventDefault();
	        $(document).off("scroll");
	        
	        $('a').each(function () {
	            $(this).removeClass('active');
	        })
	        $(this).addClass('active');
	      
	        var target = this.hash,
	            menu = target;
	        $target = $(target);
	        $('html, body').stop().animate({
	            'scrollTop': $target.offset().top+2
	        }, 500, 'swing', function () {
	            window.location.hash = target;
	            $(document).on("scroll", onScroll);
	        });
	    });
	});

	function onScroll(event){
	    var scrollPos = $(document).scrollTop();
	    $('.post_anchors a').each(function () {
	        var currLink = $(this);
	        var status_read = $(this).next('.status_read').find('div');
	        var refElement = $(currLink.attr("href"));
	        if (refElement.length) {
		        if (refElement.position().top <= scrollPos) {
		            currLink.addClass("active");
		            var scroll = scrollPos - refElement.position().top;
		            var refElementHeight = refElement.height();
		            var progress = 100 * scroll / refElementHeight;
		            status_read.css('width', progress + '%');
		        }
		        else if (refElement.position().top >= scrollPos){
		            currLink.removeClass("active");
		        }
		    }
	    });
	}
</script>

<?
get_footer();
?>