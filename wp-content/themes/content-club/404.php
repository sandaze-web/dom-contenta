<?php get_header() ?>

<div class="error-page">
    <div class="error-page-logoBx">
        <img src="<?= get_template_directory_uri() ?>/img/logo.svg" alt="">
    </div>
    <div class="error-page-code" data-code="404">
        <img src="<?= get_template_directory_uri() ?>/img/404.png" alt="">
    </div>
    <div class="error-page-main">
        <div class="error-page__text">Ой! Кажется, страница не найдена. Возможно, вы неправильно ввели ссылку или ее вовсе не существует</div>
        <a href="/" class="blue error-page__button">Вернуться на главную</a>
    </div>
</div>