<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package content-club
 */

?>

	<footer>
    <div class="container">
    	<div class="footer_one">
    		<div class="left">
	    		<a href="">
	    			<img src="<?= get_template_directory_uri(); ?>/img/logo.svg" alt="">
	    		</a>
	    		<?php
                    wp_nav_menu( [
                        'theme_location'  => '',
                        'menu'            => 'Подвал 1',
                        'container'       => '',
                        'container_class' => '',
                        'container_id'    => '',
                        'menu_class'      => '',
                        'menu_id'         => '',
                        'echo'            => true,
                        'fallback_cb'     => 'wp_page_menu',
                        'before'          => '',
                        'after'           => '',
                        'link_before'     => '',
                        'link_after'      => '',
                        'items_wrap'      => '<ul>%3$s</ul>',
                        'depth'           => 0,
                        'walker'          => '',
                    ] );
                    ?>
	    		<?php
                    wp_nav_menu( [
                        'theme_location'  => '',
                        'menu'            => 'Подвал 2',
                        'container'       => '',
                        'container_class' => '',
                        'container_id'    => '',
                        'menu_class'      => '',
                        'menu_id'         => '',
                        'echo'            => true,
                        'fallback_cb'     => 'wp_page_menu',
                        'before'          => '',
                        'after'           => '',
                        'link_before'     => '',
                        'link_after'      => '',
                        'items_wrap'      => '<ul>%3$s</ul>',
                        'depth'           => 0,
                        'walker'          => '',
                    ] );
                    ?>
<!--	    		<img src="./img/widget.svg" alt="">-->
	    	</div>
	    	<div class="right">
	    		<div>
		    		<a href="mailTo:<?= get_field('email', 'options'); ?>" class="email"><?= get_field('email', 'options'); ?></a>
		    		<a href="tel:<?= get_field('phone', 'options'); ?>" class="phone"><?= get_field('phone', 'options'); ?></a>
		    		<a href="<?= get_field('telegram', 'options'); ?>" class="tg"></a>
		    		<a href="<?= get_field('whats_app', 'options'); ?>" class="wh"></a>
		    	</div>
		    	<div>
		    		<p class="address"><?= get_field('address', 'options'); ?></p>
		    		<span><?= get_field('address2', 'options'); ?></span>
		    	</div>
		    	<div>
		    		<div>
		    			<a href="<?= get_field('vk', 'options'); ?>" class="vk"></a>
                        <a href="<?= get_field('instagram', 'options'); ?>" class="inst"></a>
                        <a href="<?= get_field('youtube', 'options'); ?>" class="youtube"></a>
		    		</div>
		    		<a href="mailTo:<?= get_field('email2', 'options'); ?>">Написать ген. продюсеру</a>
		    	</div>
	    	</div>
    	</div>
    	<div class="footer_two">
    		<p>ИП Петрук Григорий Владимирович , ОГРН/ОГРНИП 324508100325760, ИНН 500112748550</p>

    		<a target="_blank" href="<?php echo esc_url( get_template_directory_uri() ); ?>/docs/oferta.pdf">Договор оферты</a>
    		<a target="_blank" href="<?php echo esc_url( get_template_directory_uri() ); ?>/docs/politics.pdf">Политика конфиденциальности</a>
    	</div>
    </div>
    <button class="up"></button>
</footer>
</div><!-- #page -->

<!--<div class="_overlay-bg video-modal">-->
<!--    <div class="video-popup-inner">-->
<!--        <span class="close-video button-close">X</span>-->
<!--        <iframe src="" data-src="https://rutube.ru/play/embed/" frameborder="0" width="100%" height="100%" allowfullscreen></iframe>-->
<!--    </div>-->
<!--</div>-->


<div class="popup popup_thank" style="display: none;">
    <div class="content">
        <div class="close"></div>
        <div class="popup-logo">
            <img src="<?= get_template_directory_uri(); ?>/img/logo.svg" alt="">
        </div>
        <p class="popup__title">Спасибо! ваша заявка принята</p>
        <span class="popup__subtitle">
            В ближайшее время мы свяжемся с вами для уточнения деталей
        </span>
        <button class="blue popup__close close">Хорошо</button>
    </div>
</div>

<div class="_overlay-bg modal video-modal">
    <div class="video-modal-inner">
        <div class="video-modal-content">
            <div id="video-container"></div>
        </div>
        <span class="close-video button-close video-modal-close">X</span>
    </div>
</div>

<?= get_field('footer', 'options'); ?>

<?php wp_footer(); ?>

</body>
</html>