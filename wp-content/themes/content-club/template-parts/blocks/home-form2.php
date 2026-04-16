<?php $selectedStudio = $_GET['studio'] ?? '2'; // значение по умолчанию — 2 ?>
<section class="sections formss">
    <div class="container">
        <div class="head_block head_block_center">
            <?php if (is_page('calculator')): ?>
                <h1 class="title_center"><?= get_field('title_block') ?></h1>
            <?php else: ?>
                <h2 class="title_center"><?= get_field('title_block') ?></h2>
            <?php endif; ?>

            <?php if (!empty(get_field('desc'))): ?>
            <p>
                <?= get_field('desc'); ?>
            </p>
            <?php endif; ?>
        </div>
        <div class="form_price calc_block">
            <div class="stage stg1">
                <span>Выберите формат съёмки</span>
                <div class="row format">
                    <label><input type="radio" name="format" value="podcast" checked><p>Запись подкаста</p></label>
                    <label><input type="radio" name="format" value="lesson"><p>Съемка видеоурока</p></label>
                    <label><input type="radio" name="format" value="reels"><p>Съемка reels</p></label>
                    <label><input type="radio" name="format" value="rental"><p>Аренда без оператора</p></label>
                    <label><input type="radio" name="format" value="webinar"><p>Вебинар/трансляция</p></label>
                    <label><input type="radio" name="format" value="audio"><p>Аудиоподкаст</p></label>
                </div>
            </div>

            <div class="stage stg2">
                <span>Выберите студию</span>
                <div class="row studio_sel">
                    <label>
                        <input type="radio" name="studio" value="1" <?= $selectedStudio == '1' ? 'checked' : '' ?>>
                        <img src="/wp-content/uploads/2024/11/s1.png" alt="Студия для записи"><div class="num">1</div>
                    </label>
                    <label>
                        <input type="radio" name="studio" value="2" <?= $selectedStudio == '2' ? 'checked' : '' ?>>
                        <img src="/wp-content/uploads/2024/11/s2.png" alt="Студия для записи"><div class="num">2</div>
                    </label>
                    <label>
                        <input type="radio" name="studio" value="3" <?= $selectedStudio == '3' ? 'checked' : '' ?>>
                        <img src="/wp-content/uploads/2024/11/s3.png" alt="Студия для записи"><div class="num">3</div>
                    </label>
                    <label>
                        <input type="radio" name="studio" value="4" <?= $selectedStudio == '4' ? 'checked' : '' ?>>
                        <img src="/wp-content/uploads/2024/11/s4.png" alt="Студия для записи"><div class="num">4</div>
                    </label>
                </div>
            </div>

            <div class="stage row">
                <div class="stage stg3 people">
                    <span>Кол-во человек в кадре</span>
                    <label><input type="radio" name="people" value="2" checked><div></div><p>1-2 человека</p></label>
                    <label><input type="radio" name="people" value="3"><div></div><p>3 человека</p></label>
                    <label><input type="radio" name="people" value="4"><div></div><p>4 человека</p></label>
                </div>

                <div class="stage stg4 camers">
                    <span>Кол-во камер</span>
                    <label><input type="radio" name="cameras" value="3" checked><div></div><p>до 3-х</p></label>
                    <label><input type="radio" name="cameras" value="4"><div></div><p>от 4 и более </p></label>
                </div>


                <div class="stage stg5 time">
                    <span>Продолжительность</span>
                    <label><input type="radio" name="duration" value="1" checked><div></div><p>1 час</p></label>
                    <label><input type="radio" name="duration" value="2"><div></div><p>2 часа</p></label>
                    <label><input type="radio" name="duration" value="3"><div></div><p>3 часа</p></label>
                    <label><input type="radio" name="duration" value="4"><div></div><p>4 часа</p></label>
                </div>
            </div>

            <div class="form_daw">
                <div class="left">
                    <div>
                        <span class="title">Итого</span>
                        <b><span id="total">0</span> ₽</b>
                        <p>
                            В стоимость включено всё необходимое оборудование, использование общих зон (чиллаут, гримерка), парковочное место и обслуживание.
                            <br><br>Первый час на подготовку, настройку и грим — включен в стоимость.
                        </p>
                    </div>
                </div>
                <div class="right">
                    <div>
                        <?= do_shortcode('[contact-form-7 id="f2f4fb5" title="Форма с ценами"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script defer="defer">
    const priceTable = {
        rental: {
            perHour: {
                1: <?= get_field('rental_price_studio1', 'option') ?>,
                2: <?= get_field('rental_price_studio2', 'option') ?>,
                3: <?= get_field('rental_price_studio3', 'option') ?>,
                4: <?= get_field('rental_price_studio4', 'option') ?>
            }
        },
        podcast: {
            perHour: {
                1: <?= get_field('podcast_price_studio1', 'option') ?>,
                2: <?= get_field('podcast_price_studio2', 'option') ?>,
                3: <?= get_field('podcast_price_studio3', 'option') ?>,
                4: <?= get_field('podcast_price_studio4', 'option') ?>
            },
            maxHours: <?= get_field('podcast_max_hours', 'option') ?>,
            discountAfter: <?= get_field('podcast_discount_after', 'option') ?>
        },
        lesson: {
            perHour: {
                1: <?= get_field('lesson_price_studio1', 'option') ?>,
                2: <?= get_field('lesson_price_studio2', 'option') ?>,
                3: <?= get_field('lesson_price_studio3', 'option') ?>,
                4: <?= get_field('lesson_price_studio4', 'option') ?>
            },
            maxHours: <?= get_field('lesson_max_hours', 'option') ?>,
            discountAfter: <?= get_field('lesson_discount_after', 'option') ?>
        },
        reels: {
            perHour: {
                1: <?= get_field('reels_price_studio1', 'option') ?>,
                2: <?= get_field('reels_price_studio2', 'option') ?>,
                3: <?= get_field('reels_price_studio3', 'option') ?>,
                4: <?= get_field('reels_price_studio4', 'option') ?>
            },
            maxHours: <?= get_field('reels_max_hours', 'option') ?>,
            discountAfter: <?= get_field('reels_discount_after', 'option') ?>
        },
        webinar: {
            perHour: {
                1: <?= get_field('webinar_price_studio1', 'option') ?>,
                2: <?= get_field('webinar_price_studio2', 'option') ?>,
                3: <?= get_field('webinar_price_studio3', 'option') ?>,
                4: <?= get_field('webinar_price_studio4', 'option') ?>
            },
            extra: <?= get_field('webinar_extra', 'option') ?>
        },
        audio: {
            perHour: {
                1: <?= get_field('audio_price_studio1', 'option') ?>,
                2: <?= get_field('audio_price_studio2', 'option') ?>,
                3: <?= get_field('audio_price_studio3', 'option') ?>,
                4: <?= get_field('audio_price_studio4', 'option') ?>
            },
            extraPerPerson: {
                default: <?= get_field('audio_extra_per_person', 'option') ?>
            }
        }
    };

    function calculateTotal() {
        const format = document.querySelector('input[name="format"]:checked').value;
        const studio = document.querySelector('input[name="studio"]:checked').value;
        const people = parseInt(document.querySelector('input[name="people"]:checked')?.value || 2);
        const duration = parseInt(document.querySelector('input[name="duration"]:checked')?.value || 1);

        const settings = priceTable[format];
        let basePrice = 0;

        // аренда — простое умножение
        if (format === 'rental') {
            basePrice = settings.perHour[studio] * duration;
        }

        // подкаст, уроки, reels
        else if (settings.maxHours) {
            const hourly = settings.perHour[studio];
            if (duration <= settings.maxHours) {
                basePrice = hourly * duration;
            } else {
                basePrice = hourly * settings.maxHours + (hourly - settings.discountAfter);
            }
        }

        // вебинар
        else if (format === 'webinar') {
            basePrice = settings.perHour[studio] * duration;
            basePrice += settings.extra;
        }

        // аудио
        else if (format === 'audio') {
            basePrice = settings.perHour[studio] * duration;
        }

        // доплата за людей
        let extraPeople = 0;
        if (people > 2) {
            if (format === 'podcast' && studio === '4') {
                extraPeople = (people - 2) * 500;
            } else if (format === 'audio') {
                extraPeople = (people - 2) * settings.extraPerPerson.default;
            } else {
                extraPeople = (people - 2) * 2500;
            }
        }

        document.getElementById('total').innerText = (basePrice + extraPeople).toLocaleString();
    }

    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('change', calculateTotal);
    });

    calculateTotal();
</script>
