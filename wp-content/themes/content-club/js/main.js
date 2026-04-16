jQuery(document).ready(function ($) {
    const body = document.body
    const pageWrapper = document.querySelector('.main')
    const lockPaddingElements = document.querySelectorAll('[data-lp]')

    const toggleBodyLock = (isLock) => {
        const lockPaddingValue = 30

        setTimeout(() => {
            if (lockPaddingElements) {
                lockPaddingElements.forEach((element) => {
                    element.style.paddingRight = isLock ? `${lockPaddingValue}px` : '0px'
                })
            }

            body.style.paddingRight = isLock ? `${lockPaddingValue}px` : '0px'
            body.classList.toggle('lock', isLock)
        }, isLock ? 0 : 500)
    }

    // Универсальная функция для открытия и закрытия попапо =================================================================================================================
    const togglePopupWindows = () => {
        document.addEventListener('click', ({target}) => {
            if (target.closest('[data-type]')) {
                const popup = document.querySelector(
                    `[data-popup="${target.dataset.type}"]`
                )

                if (document.querySelector('._is-open')) {
                    document.querySelectorAll('._is-open').forEach((modal) => {
                        modal.classList.remove('_is-open')
                    })
                }

                popup.classList.add('_is-open')
                toggleBodyLock(true)
            }

            if (
                target.classList.contains('_overlay-bg') ||
                target.closest('.button-close')
            ) {
                const popup = target.closest('._overlay-bg')

                popup.classList.remove('_is-open')
                toggleBodyLock(false)
            }
        })
    }
    togglePopupWindows()


    // input select стилилизация и работа
    jQuery('.select').each(function () {
        var target = $(this);
        var selected = target.find('option:selected');
        var selectedText = selected.text();
        var selectedValue = selected.attr('value');
        var selectedDetails = selected.data('details') || '';

        var map = jQuery('<div class="select_options"><span class="' + selectedValue + '">' + selectedText + ' <small>' + selectedDetails + '</small></span><ul class="options"></ul></div>').insertAfter(target);
        target.hide();

        function updateOptions() {
            var u = map.find('ul');
            u.empty(); // Очищаем текущий список

            target.find('option').each(function () {
                var c = $(this);
                if (c.attr('value') && !c.is(':selected')) {
                    var details = c.data('details') ? '<small>' + c.data('details') + '</small>' : '';
                    $('<li data-value="' + c.attr('value') + '" data-details="' + (c.data('details') || '') + '">' + c.text() + ' ' + details + '</li>').appendTo(u);
                }
            });
        }

        updateOptions();

        map.on('click', 'li', function () {
            var selectedValue = $(this).data('value');
            var selectedText = $(this).contents().filter(function () {
                return this.nodeType === 3;
            }).text().trim();
            var selectedDetails = $(this).data('details');

            map.find('span').removeClass().addClass(selectedValue).html(selectedText + ' <small>' + selectedDetails + '</small>');
            target.val(selectedValue).trigger('change').addClass('active');

            updateOptions();
        });
    });

    $('.select_options').on('click', function () {
        $('.select_options').not($(this)).removeClass('active').children('ul.options').slideUp();
        $(this).toggleClass('active').children('ul.options').slideToggle();

        $('.delivery_flex .select_options ul li').on('click', function () {
            $('.delivery_flex .select_options ul li').removeClass('active');
            $(this).addClass('active');
        });
    });

    $(document).on('mouseup', function (e) {
        var block = $(".select_options");
        if (!block.is(e.target)
            && block.has(e.target).length === 0) {
            $(block).removeClass('active');
            $(block).children('ul.options').slideUp();
        }
    });

    if($('.studios-slider-services img').length < 3 ){
        $('.studios-slider-services').slick({
            infinite: false,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            swipe: false
        });
    }else {
        $('.studios-slider-services').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
        });
    }

    $('.logos-slider').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 0,
        speed: 3000,
        cssEase: 'linear',
        arrows: false,
        dots: false,
        pauseOnHover: false,
        variableWidth: true,
        swipe: false,
    });


    $('.studios_slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1
    });
    $('.cases_slider').slick({
        infinite: false,
        slidesToShow: 1,
        slidesToScroll: 1
    });

    $('.slider_main').slick({
        infinite: true,
        arrows: false,
        dots: false,
        slidesToShow: 1,
        slidesToScroll: 1,
        speed: 500,
        cssEase: 'linear',
        autoplay: true,
        autoplaySpeed: 2500,
    });

    $('.slider_blog').slick({
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 1260,
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 575,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

    $('.recom_post').slick({
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 1260,
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 575,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

    if ($(window).width() < 767) {
        $('.main_three .list_img').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false
        });
    }
    ;

    $('.btns_slider .prev').on('click', function () {
        $(this).parents('.slider_studio').children('.slider').find('.slick-prev').click();
    });
    $('.btns_slider .next').on('click', function () {
        $(this).parents('.slider_studio').children('.slider').find('.slick-next').click();
    });

    $('.btns_slider .prev').on('click', function () {
        $(this).parents('section').find('.slick-prev').click();
    });
    $('.btns_slider .next').on('click', function () {
        $(this).parents('section').find('.slick-next').click();
    });

    $('.phone_input input').on('input', function () {
        let val = $(this).val();
        if (val[0] == 8 || val[0] == 7) {
            $(this).val('+7');
        }
    });

    $('.phone_input input').mask('+7 (000) 000-00-00');

    if ($(window).width() > 767) {
        $(window).scroll(function () {
            if ($(this).scrollTop() >= 700) {
                $('.header_home').slideDown();
            } else {
                $('.header_home').slideUp();
            }
        });
    }

    $('.question .head_faq').on('click', function () {
        $(this).toggleClass('active').next('.content').slideToggle();
    });

    $('.burger').on('click', function () {
        $('header').toggleClass('active');
        $('.burger_menu').slideToggle();
    });

    $('.list_people button').on('click', function () {
        let current = $(this).attr('class');
        $('.current_people').removeClass('active');
        $('#' + current).addClass('active');
        $(this).addClass('active').siblings().removeClass('active');
    });

    $('.tab_video .list_btn button').on('click', function () {
        let btnCurrent = $(this).attr('id');
        $('.tab_video .list_btn button').removeClass('active');
        $(this).addClass('active');
        $('.tab_video .right > div').removeClass('active');
        $('.tab_video').find('.' + btnCurrent).addClass('active');
    });

    let maxWidth = 0;
    $('.tab_video .list_btn button').each(function () {
        let width = parseFloat($(this).css('width'));
        if (width > maxWidth) {
            maxWidth = width;
        }
    });
    $('.tab_video .list_btn button').css('width', maxWidth);


    $('.select_soc input').on('click', function () {
        if ($(this).val() == 'Telegram') {
            $(this).parents('.select_soc').next('.phone_input').find('p').text('Ник Telegram');
            $(this).parents('.select_soc').next('.phone_input').find('input').attr('placeholder', '@');
            $('.phone_input input').off('input');
            $('.phone_input input').unmask();
        } else if ($(this).val() == 'WhatsApp') {
            $(this).parents('.select_soc').next('.phone_input').find('p').text('Ник WhatsApp');
            $(this).parents('.select_soc').next('.phone_input').find('input').attr('placeholder', '+7');
            $('.phone_input input').on('input', function () {
                let val = $(this).val();
                if (val[0] == 8 || val[0] == 7) {
                    $(this).val('+7');
                }
            });

            $('.phone_input input').mask('+7 (000) 000-00-00');
        } else {
            $(this).parents('.select_soc').next('.phone_input').find('p').text('Номер телефона');
            $(this).parents('.select_soc').next('.phone_input').find('input').attr('placeholder', '+7');
            $('.phone_input input').on('input', function () {
                let val = $(this).val();
                if (val[0] == 8 || val[0] == 7) {
                    $(this).val('+7');
                }
            });

            $('.phone_input input').mask('+7 (000) 000-00-00');
        }
    });

    $(document).ready(function () {
        $('.up').on('click', function (event) {
            event.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 1000);
        });
    });

    $('.mobile_video > div > div:first-child').on('click', function () {
        $(this).toggleClass('active');
        $(this).next().slideToggle();
    });

    $('.close_popup').on('click', function () {
        $(this).parents('.popup').fadeOut();
    });
    document.addEventListener('wpcf7mailsent', function (event) {
        $('.popup_thank').fadeIn();
    }, false);

    $('.scroll_form').on('click', function (event) {
        event.preventDefault();
        $('html, body').animate({
            scrollTop: $('.formss').offset().top - 50
        }, 1000);
    });
    $('.scroll_form_bottom').on('click', function (event) {
        event.preventDefault();
        $('html, body').animate({
            scrollTop: $('.offer-form').offset().top - 50
        }, 1000);
    });

    $('.more_map').on('click', function () {
        $('.map').slideToggle();
    });

    $('.portfolio_slider').slick({
        infinite: false,
        slidesToShow: 2,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

    $('.slider_studios .slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
    });

    $('.reviews-slider').slick({
        infinite: false,
        slidesToShow: 2.5,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

    // if(document.querySelector('.review-more')) {
    // 	let moreBtns = document.querySelectorAll('.review-more')
    // 	moreBtns.forEach(btn => {
    // 		btn.addEventListener('click', () => {
    // 			btn.parentNode.querySelector('.review-text').classList.toggle('show-text')
    // 			btn.parentNode.querySelector('.review-text').classList.contains('show-text') ? btn.textContent = 'Скрыть' : btn.textContent = 'Показать все'
    // 		})
    // 	})
    // }

    // if($(window).width() < 575) {
    // 	$('.equipment_list').slick({
    // 		infinite: false,
    // 		slidesToShow: 1,
    // 		slidesToScroll: 1,
    // 		arrows: false,
    // 		variableWidth: true
    // 	});
    // }

    $('.school_slider').slick({
        infinite: false,
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        variableWidth: true
    });

    $('.btns_block .prev').on('click', function () {
        $(this).parents('.sections').find('.slick-prev').click();
    });
    $('.btns_block .next').on('click', function () {
        $(this).parents('.sections').find('.slick-next').click();
    });


    function calc() {
        let people = parseFloat($('.people').find('input:checked').attr('data-price'));
        let camers = parseFloat($('.camers').find('input:checked').attr('data-price'));
        let time = parseFloat($('.time').find('input:checked').attr('data-price'));

        let textFormat = $('.format').find('input:checked').attr('data-name');
        let textStudio = $('.studio_sel').find('input:checked').attr('data-name');
        let textPeople = $('.people').find('input:checked').attr('data-name');
        let textCamers = $('.camers').find('input:checked').attr('data-name');
        let textTime = $('.time').find('input:checked').attr('data-name');

        let total = people + camers + time;

        if ($('.stg1 input:checked').attr('data-name') === "Съемка reels") {
            total = total - (total * 0.40);
        } else if ($('.stg1 input:checked').attr('data-name') === "Вебинар/трансляция") {
            total = total + 12000;
        } else if ($('.stg1 input:checked').attr('data-name') === "Аренда без оператора") {
            total = total - (total * 0.20);
        }

        let formattedTotal = total.toLocaleString('ru-RU');

        $('.form_daw b span').text(formattedTotal);
        $('.text-total').val(total);
        $('.text-services').val(textFormat);
        $('.text-studios').val(textStudio);
        $('.text-people').val(textPeople);
        $('.text-camers').val(textCamers);
        $('.text-time').val(textTime);
        console.log(total);

    }

    // $('.calc_block input').on('click', function() {
    // 	calc();
    // });

    // calc();

    $('.portfolio_tags button').on('click', function () {
        $('.port_block').hide();
        $('.portfolio_tags button').removeClass('active');
        $(this).addClass('active');

        let nameTag = $(this).text();


        $('.port_block').each(function () {
            var matchFound = false;
            $(this).find('.tags_none').each(function () {
                if (!matchFound && nameTag == '#' + $(this).text()) {
                    $(this).parents('.port_block').show();
                    matchFound = true;
                }
            });
            if (!matchFound) {
                $(this).hide();
            }
        });

        if (nameTag == '#Все') {
            $('.port_block').show();
        }

    });

    $('.faq_list .question').each(function (n) {
        if (n == 0) {
            $(this).addClass('active').find('.content').slideDown();
        }
    });

    $('.question .head').on('click', function () {
        $('.question').removeClass('active');
        $('.question .content').slideUp();
        $(this).parent('.question').toggleClass('active').find('.content').slideToggle();
    });

    $('.slider_studios button').on('click', function () {
        if ($(this).hasClass('prev')) {
            $(this).next('.slider').find('.slick-prev').click();
        } else if ($(this).hasClass('next')) {
            $(this).prev('.slider').find('.slick-next').click();
        }
    });

    $('.post_r button').on('click', function () {
        if ($(this).hasClass('prev')) {
            $(this).parents('.post_r').find('.slick-prev').click();
        } else if ($(this).hasClass('next')) {
            $(this).parents('.post_r').find('.slick-next').click();
        }
    });

    $('.school .btns_block button').on('click', function () {
        if ($(this).hasClass('prev')) {
            $(this).parents('.school').find('.slick-prev').click();
        } else if ($(this).hasClass('next')) {
            $(this).parents('.school').find('.slick-next').click();
        }
    });

    $('header .menu-item-has-children').on('hover', function () {
        $(this).addClass('active');
    });

    $('.popup .close').on('click', function () {
        $(this).parents('.popup').fadeOut();
    });

    $(document).ready(function () {
        var currentPage = window.location.pathname;
        var cachedValue = sessionStorage.getItem(currentPage);

        if (cachedValue) {
            $('.likebtn').toggleClass('active', JSON.parse(cachedValue));
        }

        $('.likebtn').on('click', function () {
            $(this).toggleClass('active');
            var currentState = $(this).hasClass('active');
            sessionStorage.setItem(currentPage, currentState);
        });

    });

    $('.share').on('click', function () {
        $('.share_popup').fadeToggle();
        $(this).toggleClass('active');
    });

    if (document.querySelector('.commanda') && window.innerWidth > 600) {
        let items = document.querySelectorAll('.commanda__item')
        items.forEach((item, index) => {
            index === 1 && item.classList.add('active')

            item.addEventListener('mouseover', () => {
                items.forEach(el => el.classList.remove('active'))
                item.classList.add('active')
            })
        })
    }

    if (window.innerWidth <= 600) {
        if ($('.tags-wrapper')) {
            $('.tags-wrapper').slick({
                infinite: false,
                slidesToShow: 1.1,
                slidesToScroll: 1,
                arrows: false,
            });
            // $('.tags-wrapper iframe').on('touchstart', function(e) {
            // 	e.stopPropagation(); // иногда помогает
            // });
        }
        if ($('.commanda-box')) {
            $('.commanda-box').slick({
                infinite: false,
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                centerMode: true,
                initialSlide: 1,
            });
        }
    }

    if ($('.photo_block-wrapper')) {
        $('.photo_block-wrapper').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            arrows: false,
            initialSlide: 0,
            speed: 10000, // большая скорость нужна для плавности
            autoplay: true,
            autoplaySpeed: 0, // нет паузы между прокрутками
            cssEase: 'linear', // плавная прокрутка
            infinite: true,
            dots: false,
            responsive: [
                {
                    breakpoint: 576, // до 576px
                    settings: {
                        slidesToShow: 1.2,
                        slidesToScroll: 1,
                        arrows: false,
                        speed: 500, // большая скорость нужна для плавности
                        autoplay: false,
                        cssEase: 'ease', // плавная прокрутка
                        infinite: false,
                        autoplaySpeed: 3000,
                    }
                }
            ]
        });
    }

    if (document.querySelector('.contact_block')) {
        ymaps.ready(init);

        let activeCoords = document.querySelector('.contacts-tags__item.active')

        function init() {
            // Создаем карту с центром в первой точке
            const myMap = new ymaps.Map("map", {
                center: [activeCoords.dataset.x, activeCoords.dataset.y],
                zoom: 15
            });

            // Создаем метку
            let placemark = new ymaps.Placemark([activeCoords.dataset.x, activeCoords.dataset.y], {}, {
                iconLayout: 'default#image',
                iconImageSize: [40, 40],
                iconImageOffset: [-20, -40]
            });

            // Добавляем метку на карту
            myMap.geoObjects.add(placemark);

            // Получаем элементы переключателей
            const switchers = document.querySelectorAll('.contacts-tags__item');

            // Обработчик клика для переключателей
            switchers.forEach(switcher => {
                switcher.addEventListener('click', function () {
                    // Удаляем активный класс у всех переключателей
                    switchers.forEach(item => item.classList.remove('active'));
                    // Добавляем активный класс текущему переключателю
                    this.classList.add('active');

                    // Получаем название места из текста переключателя
                    const locationName = this.textContent.trim();
                    // Получаем координаты для этого места
                    const newCoords = [switcher.dataset.x, switcher.dataset.y];

                    // Перемещаем метку
                    placemark.geometry.setCoordinates(newCoords);
                    // Центрируем карту на новой метке
                    myMap.setCenter(newCoords);
                });
            });
        }
    }

    // if (document.querySelector('.video-popup-trigger')) {
    //     const iframe = document.querySelector('.video-modal iframe')
    //     const iframeSrc = iframe.getAttribute("data-src")
    //     document.querySelectorAll(".video-popup-trigger").forEach(btn => {
    //         btn.addEventListener("click", () => {
    //             const videoUrl = btn.getAttribute("data-video-url");
    //             iframe.src = iframeSrc + videoUrl + "?autoplay=1";
    //             document.querySelector('.video-modal').classList.add('_is-open')
    //         });
    //     });
    // }

    if(document.querySelector('.videoBtn')) {
        const buttons = document.querySelectorAll('.videoBtn');
        const popup = document.querySelector('.video-modal');
        const videoContainer = document.getElementById('video-container');
        const closeBtn = document.querySelector('.video-modal-close');
        let player = null;

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const videoSrc = btn.getAttribute('data-src');
                let content = "";

                // проверяем, это mp4 или ссылка на embed
                if (videoSrc.endsWith(".mp4")) {
                    content = `<video controls autoplay>
                 <source src="${videoSrc}" type="video/mp4">
                 Ваш браузер не поддерживает видео.
               </video>`;
                    videoContainer.innerHTML = content; // вставляем видео в DOM
                    player = new Plyr('#video-container video'); // теперь можно инициализировать
                } else {
                    content = `<iframe src="${videoSrc}" frameborder="0" allowfullscreen></iframe>`;
                    videoContainer.innerHTML = content;
                }

                popup.classList.add('_is-open');
            });
        });

        closeBtn.addEventListener('click', closePopup);
        popup.addEventListener('click', (e) => {
            if (e.target === popup) closePopup();
        });

        function closePopup() {
            popup.classList.remove('_is-open');
            videoContainer.innerHTML = ""; // очищаем, чтобы видео останавливалось
            if (player) {
                player.destroy();
                player = null;
            }
        }
    }
});