<?php
$config = require __DIR__ . '/config.php';
$sent = isset($_GET['sent']) && $_GET['sent'] === '1';
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MICRO TRANS — пассажирские перевозки из ЛДНР и других областей</title>
    <meta name="description"
          content="Пассажирские перевозки из ЛДНР и других областей в любом направлении. Работаем с 2014 года. Без пешего перехода, без предоплаты, комфортные 8-местные минивэны. Бронирование: +7 949 418-86-39, +7 988 555-97-43.">
    <meta name="keywords"
          content="пассажирские перевозки, перевозки из ЛДНР, микроавтобус, минивэн, поездки, без пешего перехода, MICRO TRANS">
    <meta name="theme-color" content="#171717">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="MICRO TRANS — пассажирские перевозки">
    <meta property="og:description"
          content="Из ЛДНР и других областей — в любом направлении. Работаем с 2014 года. Без пешего перехода и без предоплаты.">
    <meta property="og:image" content="assets/poster.webp">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="<?= e($config['site_url']) ?>">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="icon" href="assets/icon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="#top" aria-label="MICRO TRANS — на главную"><span
                class="brand-mark">MT</span><span>MICRO<span
                    class="accent">TRANS</span><small>ПАССАЖИРСКИЕ ПЕРЕВОЗКИ</small></span></a>
    <nav class="desktop-nav"><a href="#advantages">Преимущества</a><a href="#comfort">Наш транспорт</a><a href="#steps">Как
            едем</a><a href="#contacts">Контакты</a></nav>
    <a class="header-phone" href="tel:+79494188639">+7 949 418-86-39</a>
    <button class="theme-toggle" type="button" aria-label="Переключить тему">☼</button>
    <button class="menu-toggle" type="button" aria-label="Открыть меню">☰</button>
</header>
<main id="top">
    <section class="hero section-wrap">
        <div class="hero-copy">
            <div class="eyebrow"><span></span> НА ДОРОГЕ С 2014 ГОДА</div>
            <h1>Дорога начинается<br><em>с комфорта.</em></h1>
            <p class="hero-lead">Пассажирские перевозки из ЛДНР и других областей — в любом направлении. Без пешего
                перехода, с сопровождением и заботой о каждой поездке.</p>
            <div class="hero-actions"><a class="btn btn-primary" href="#booking">Забронировать место
                    <span>↗</span></a><a class="btn btn-outline" href="tel:+79494188639">Позвонить нам</a></div>
            <div class="hero-proof">
                <div><b>2014</b><span>год начала работы</span></div>
                <i></i>
                <div><b>8 мест</b><span>в комфортном минивэне</span></div>
                <i></i>
                <div><b>0 ₽</b><span>предоплата не нужна</span></div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-image" role="img" aria-label="Пассажирский минивэн на осенней дороге"></div>
            <div class="image-label"><span class="pulse"></span> ПОЕЗДКИ С ЗАБОТОЙ О ВАС</div>
            <div class="round-stamp">MICRO<br>TRANS<br><small>С 2014</small></div>
        </div>
    </section>
    <section class="ticker" aria-label="Наши преимущества">
        <div>БЕЗ ПЕШЕГО ПЕРЕХОДА <b>✳</b> БЕЗ ПРЕДОПЛАТЫ <b>✳</b> ПРЯМЫЕ МАШИНЫ <b>✳</b> ПОЛНОЕ СОПРОВОЖДЕНИЕ <b>✳</b>
            КОМФОРТ В ПУТИ <b>✳</b></div>
    </section>
    <section class="section-wrap advantages" id="advantages">
        <div class="section-heading">
            <div>
                <div class="eyebrow">ПОЧЕМУ MICRO TRANS</div>
                <h2>Путешествуйте спокойно.<br><em>Остальное — наша забота.</em></h2></div>
            <p>Мы продумываем детали поездки заранее, чтобы вы чувствовали себя уверенно от первого звонка до
                прибытия.</p></div>
        <div class="adv-grid">
            <article class="adv-card featured"><span class="card-number">01 / ГЛАВНОЕ</span>
                <div class="adv-icon">↔</div>
                <h3>Без пешего перехода</h3>
                <p>Организуем поездку с полным сопровождением на маршруте.</p></article>
            <article class="adv-card"><span class="card-number">02</span>
                <div class="adv-icon">₽</div>
                <h3>Без предоплаты</h3>
                <p>Оплата поездки — удобным для вас способом и валютой.</p></article>
            <article class="adv-card"><span class="card-number">03</span>
                <div class="adv-icon">⌖</div>
                <h3>От адреса до адреса</h3>
                <p>Встречаем и забираем на автовокзале, в аэропорту или по вашему адресу — по согласованию.</p>
            </article>
            <article class="adv-card"><span class="card-number">04</span>
                <div class="adv-icon">♧</div>
                <h3>Опытные водители</h3>
                <p>Вежливые водители, консультация и помощь перед поездкой.</p></article>
            <article class="adv-card"><span class="card-number">05</span>
                <div class="adv-icon">✓</div>
                <h3>Продуманный маршрут</h3>
                <p>Официальные и безопасные маршруты. Условия и детали заранее обсудим с вами.</p></article>
            <article class="adv-card"><span class="card-number">06</span>
                <div class="adv-icon">◎</div>
                <h3>Поддержка на связи</h3>
                <p>Можно задать вопросы и уточнить детали до оформления поездки.</p></article>
        </div>
    </section>
    <section class="ldnr-strip" aria-label="География перевозок">
        <div class="section-wrap ldnr-inner">
            <div class="ldnr-head">
                <div class="eyebrow"><span></span> ГЕОГРАФИЯ ПОЕЗДОК</div>
                <h3>Перевозки по ЛДНР<br><em>и другим областям.</em></h3>
            </div>
            <div class="ldnr-groups">
                <div class="ldnr-row">
                    <b class="ldnr-label">ДНР</b>
                    <div class="ldnr-cities">
                        <span>Донецк</span><span>Макеевка</span><span>Горловка</span><span>Енакиево</span>
                        <span>Харцызск</span><span>Зугрес</span><span>Шахтёрск</span><span>Торез</span><span>Снежное</span>
                        <span>Ясиноватая</span><span>Дебальцево</span><span>Амвросиевка</span><span>Новоазовск</span>
                        <span>Докучаевск</span><span>Ждановка</span><span>Угледар</span>
                        <span>Волноваха</span><span>Мариуполь</span>
                    </div>
                </div>
                <div class="ldnr-row">
                    <b class="ldnr-label">ЛНР</b>
                    <div class="ldnr-cities">
                        <span>Луганск</span><span>Алчевск</span><span>Стаханов</span><span>Кировск</span>
                        <span>Брянка</span><span>Красный Луч</span><span>Ровеньки</span><span>Антрацит</span>
                        <span>Свердловск</span><span>Перевальск</span><span>Артемовск</span><span>Лутугино</span>
                        <span>Краснодон</span>
                        <span>Северодонецк</span>
                        <span>Лисичанск</span>
                    </div>
                </div>
                <p class="ldnr-note">Также организуем поездки из Ростовской, Воронежской, Волгоградской областей и других направлений — уточняйте у оператора.</p>
            </div>
        </div>
    </section>
    <section class="discount-section">
        <div class="section-wrap discount-inner">
            <div class="discount-content">
                <div class="eyebrow"><span></span> СПЕЦИАЛЬНОЕ ПРЕДЛОЖЕНИЕ</div>
                <h2>Скидка для пенсионеров<br><em>10% на все поездки.</em></h2>
                <p>Мы ценим наших пассажиров старшего поколения. При бронировании поездки просто сообщите оператору, что
                    вы пенсионер — и получите скидку 10% от стоимости билета.</p>
                <div class="discount-features">
                    <div class="discount-feature">
                        <div class="feature-icon">%</div>
                        <div>
                            <h3>Скидка 10%</h3>
                            <p>На все направления без ограничений</p>
                        </div>
                    </div>
                    <div class="discount-feature">
                        <div class="feature-icon">✓</div>
                        <div>
                            <h3>Простое оформление</h3>
                            <p>Достаточно сообщить при бронировании</p>
                        </div>
                    </div>
                    <div class="discount-feature">
                        <div class="feature-icon">♧</div>
                        <div>
                            <h3>Без дополнительных условий</h3>
                            <p>Действует постоянно, без акций и ограничений</p>
                        </div>
                    </div>
                </div>
                <a href="#booking" class="btn btn-primary">Забронировать со скидкой <span>↗</span></a>
            </div>
            <div class="discount-visual">
                <div class="discount-badge">
                    <span class="discount-number">10%</span>
                    <span class="discount-label">СКИДКА</span>
                </div>
            </div>
        </div>
    </section>
    <section class="comfort" id="comfort">
        <div class="section-wrap comfort-inner">
            <div class="comfort-photo">
                <div class="comfort-photo-inset"></div>
                <span class="photo-caption">ВАШ КОМФОРТ — НАШ ПРИОРИТЕТ</span></div>
            <div class="comfort-copy">
                <div class="eyebrow">ПРОСТРАНСТВО ДЛЯ ПОЕЗДКИ</div>
                <h2>Комфорт начинается<br><em>с правильной машины.</em></h2>
                <p>Для поездок используем 8-местные минивэны с индивидуальными раскладными сиденьями — чтобы дорога
                    проходила удобнее.</p>
                <ul class="check-list">
                    <li>Кондиционер</li>
                    <li>Wi-Fi в дороге</li>
                    <li>Зарядки для телефонов</li>
                    <li>Индивидуальные раскладные сиденья</li>
                    <li>Прямые машины</li>
                </ul>
                <a href="#booking" class="text-link">Подобрать поездку <span>↗</span></a></div>
        </div>
    </section>
    <section class="section-wrap steps" id="steps">
        <div class="section-heading">
            <div>
                <div class="eyebrow">ВСЁ ПРОСТО</div>
                <h2>От заявки до прибытия —<br><em>четыре понятных шага.</em></h2></div>
            <p>Никаких сложных процедур. Свяжитесь с нами, и мы поможем организовать поездку.</p></div>
        <div class="steps-grid">
            <article><b>01</b>
                <h3>Оставьте заявку</h3>
                <p>Укажите маршрут, дату и контакты.</p></article>
            <article><b>02</b>
                <h3>Получите консультацию</h3>
                <p>Уточним детали, наличие мест и условия поездки.</p></article>
            <article><b>03</b>
                <h3>Подтвердите бронь</h3>
                <p>Согласуем место, время и способ встречи.</p></article>
            <article><b>04</b>
                <h3>Отправляйтесь в путь</h3>
                <p>Водитель и команда будут на связи.</p></article>
        </div>
    </section>
    <section class="booking-section" id="booking">
        <div class="section-wrap booking-layout">
            <div class="booking-intro">
                <div class="eyebrow">ВАША ПОЕЗДКА</div>
                <h2>Забронируйте<br><em>место заранее.</em></h2>
                <p>Заполните короткую форму. Это предварительная заявка — мы свяжемся с вами, уточним наличие мест и
                    подтвердим детали поездки.</p>
                <div class="booking-call"><span>Нужна помощь?</span><a href="tel:+79494188639">+7 949
                        418-86-39</a><small>Татьяна · консультация и запись</small></div>
            </div>
            <form class="booking-form" action="send.php" method="post" id="bookingForm" aria-busy="false">
                <div class="form-loading" id="formLoading" aria-live="polite" aria-hidden="true">
                    <div class="form-loading-card">
                        <span class="form-spinner" aria-hidden="true"></span>
                        <strong>Отправляем заявку</strong>
                        <span>Пожалуйста, подождите и не закрывайте страницу</span>
                    </div>
                </div>
                <div class="form-title"><h3>Заявка на поездку</h3><span>* обязательные поля</span></div>
                <?php if ($sent): ?>
                    <div class="notice success">Спасибо! Заявка отправлена. Мы свяжемся с вами для подтверждения.
                    </div><?php elseif ($error): ?>
                    <div class="notice error"><?= e($error) ?></div><?php endif; ?>
                <div class="form-grid"><label>Откуда *<input name="from" required maxlength="120"
                                                             placeholder="Город / адрес отправления"></label><label>Куда
                        *<input name="to" required maxlength="120" placeholder="Город / адрес прибытия"></label><label>Дата
                        поездки *<input name="trip_date" type="date" required min="<?= date('Y-m-d') ?>"></label><label>Количество
                        пассажиров *<select name="passengers" required>
                            <option value="" selected disabled>Выберите</option><?php for ($i = 1; $i <= 8; $i++): ?>
                                <option
                                value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'пассажир' : ($i < 5 ? 'пассажира' : 'пассажиров') ?></option><?php endfor; ?>
                        </select></label><label>Ваше имя *<input name="name" required maxlength="100"
                                                                 placeholder="Как к вам обращаться"></label><label>Телефон
                        *<input name="phone" type="tel" required maxlength="30"
                                placeholder="+7 (___) ___-__-__"></label><label class="full">Дополнительная
                        информация<textarea name="comment" rows="3" maxlength="1200"
                                            placeholder="Количество и размеры багажа, адрес подачи, пожелания по поездке..."></textarea></label>
                    <label class="full baggage-toggle" for="no_baggage">
                        <input
                                type="checkbox"
                                name="no_baggage"
                                id="no_baggage"
                                value="1"
                        >
                        <span class="baggage-toggle-icon">✓</span>
                        <span class="baggage-toggle-text">Без багажа (еду налегке)</span>
                    </label>
                </div>
                <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="consents"><label class="consent"><input type="checkbox" name="personal_consent" value="1"
                                                                    required><span>Я даю согласие на обработку моих персональных данных (ФИО, телефон, адреса отправления и прибытия, сведения о поездке) <?= e($config['operator_name']) ?> в целях заключения и исполнения договора перевозки, а также информирования меня о статусе исполнения заявки. <a
                                    href="consent.php" target="_blank">Полный текст согласия</a>.</span></label>
                    <label class="consent"><input type="checkbox" name="transfer_consent" value="1" required><span>Я даю согласие на передачу моих персональных данных привлечённым перевозчикам, экспедиторам, водителям и иным подрядчикам, участвующим в организации перевозки, а также операторам связи — в объёме, необходимом для оказания услуг. <a
                                    href="consent.php#third-parties" target="_blank">Подробнее</a>.</span></label>
                    <label class="consent optional"><input type="checkbox" name="marketing_consent" value="1"><span>Я согласен(на) получать рекламные и информационные сообщения от <?= e($config['operator_name']) ?> по SMS, e-mail и в мессенджерах. <a
                                    href="consent.php#marketing" target="_blank">Условия согласия</a>.</span></label>
                </div>
                <button class="btn btn-primary submit-btn" id="bookingSubmit" type="submit" disabled>Отправить заявку <span>↗</span></button>
                <p class="form-note">Нажимая кнопку, вы отправляете предварительную заявку. Бронирование считается
                    подтверждённым после согласования с оператором.</p>
            </form>
        </div>
    </section>
    <section class="contacts section-wrap" id="contacts">
        <div class="contacts-main">
            <div class="eyebrow">МЫ НА СВЯЗИ</div>
            <h2>Давайте обсудим<br><em>вашу поездку.</em></h2>
            <p>Позвоните Татьяне или напишите в удобный мессенджер. Ответим на вопросы и поможем с маршрутом.</p>
            <div class="phone-list"><a href="tel:+79494188639"><span>ТАТЬЯНА</span>+7 949 418-86-39 <small>↗</small></a><a
                        href="tel:+79885559743"><span>БРОНИРОВАНИЕ</span>+7 988 555-97-43 <small>↗</small></a></div>
        </div>
        <div class="contacts-side">
            <div class="messenger-list"><a href="https://t.me/micro_trans" target="_blank" rel="noopener"><b>↗</b><span>Telegram<small>@micro_trans</small></span></a><a
                        href="https://wa.me/79885559743" target="_blank" rel="noopener"><b>↗</b><span>WhatsApp<small>Написать нам</small></span></a><a
                        href="https://max.ru/" target="_blank"
                        rel="noopener"><b>↗</b><span>MAX<small>+7 949 418-86-39</small></span></a><a
                        href="https://vk.ru/club236701756" target="_blank" rel="noopener"><b>↗</b><span>ВКонтакте<small>Наша группа</small></span></a>
            </div>
            <a class="qr-card" href="https://t.me/micro_trans" target="_blank" rel="noopener"><img
                        src="assets/telegram-qr.webp" alt="QR-код Telegram @micro_trans"><span>Наведите камеру, чтобы открыть Telegram <b>↗</b></span></a>
        </div>
    </section>
    <section class="final-cta">
        <div class="section-wrap final-cta-inner">
            <div>
                <div class="eyebrow">MICRO TRANS · С 2014 ГОДА</div>
                <h2>Увидимся<br><em>в дороге.</em></h2></div>
            <a class="btn btn-light" href="#booking">Оставить заявку <span>↗</span></a></div>
    </section>
</main>
<footer class="footer">
    <div class="section-wrap footer-inner"><a class="brand" href="#top"><span
                    class="brand-mark">MT</span><span>MICRO<span class="accent">TRANS</span><small>ПАССАЖИРСКИЕ ПЕРЕВОЗКИ</small></span></a>
        <div class="footer-links"><a href="privacy.php">Политика конфиденциальности</a><a href="consent.php">Согласие на
                обработку данных</a><a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></div>
        <span class="copyright">© <?= date('Y') ?> MICRO TRANS</span></div>
</footer>
<div class="mobile-bar"><a href="tel:+79494188639">☎ Позвонить</a><a href="#booking">Забронировать</a></div>

<style>
.booking-form { position: relative; }
.submit-btn:disabled { opacity: .48; cursor: not-allowed; transform: none; }
.form-loading { display: none; position: absolute; inset: 0; z-index: 20; align-items: center; justify-content: center; padding: 24px; background: rgba(255,255,255,.88); backdrop-filter: blur(5px); }
.form-loading.is-visible { display: flex; }
.form-loading-card { display: grid; justify-items: center; gap: 12px; max-width: 290px; text-align: center; color: #191919; }
.form-loading-card strong { font-size: 17px; }
.form-loading-card > span:last-child { color: #77736e; font-size: 12px; }
.form-spinner { width: 46px; height: 46px; border: 4px solid #e8d5c8; border-top-color: #e87526; border-radius: 50%; animation: bookingSpin .8s linear infinite; }
@keyframes bookingSpin { to { transform: rotate(360deg); } }
.dark-mode .form-loading { background: rgba(25,25,25,.9); }
.dark-mode .form-loading-card { color: #f4f2ee; }
.dark-mode .form-loading-card > span:last-child { color: #aaa; }
@media (prefers-reduced-motion: reduce) { .form-spinner { animation-duration: 1.8s; } }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    const personalConsent = form.querySelector('[name="personal_consent"]');
    const transferConsent = form.querySelector('[name="transfer_consent"]');
    const submitButton = document.getElementById('bookingSubmit');
    const loading = document.getElementById('formLoading');
    const phoneInput = form.querySelector('[name="phone"]');
    let submitting = false;

    // Маска российского номера: +7 (XXX) XXX-XX-XX.
    function formatPhone(value) {
        let digits = String(value || '').replace(/\D/g, '');
        if (digits.startsWith('8')) digits = '7' + digits.slice(1);
        else if (digits.startsWith('7')) digits = digits;
        else digits = '7' + digits;
        digits = digits.slice(0, 11);
        let result = '+7';
        if (digits.length > 1) result += ' (' + digits.slice(1, 4);
        if (digits.length >= 4) result += ')';
        if (digits.length > 4) result += ' ' + digits.slice(4, 7);
        if (digits.length > 7) result += '-' + digits.slice(7, 9);
        if (digits.length > 9) result += '-' + digits.slice(9, 11);
        return result;
    }

    phoneInput.setAttribute('maxlength', '18');
    phoneInput.setAttribute('inputmode', 'tel');
    phoneInput.addEventListener('focus', function () {
        if (!phoneInput.value.trim()) phoneInput.value = '+7';
    });
    phoneInput.addEventListener('input', function () {
        phoneInput.value = formatPhone(phoneInput.value);
    });
    phoneInput.addEventListener('blur', function () {
        if (phoneInput.value === '+7') phoneInput.value = '';
    });

    function updateSubmitState() {
        submitButton.disabled = submitting || !personalConsent.checked || !transferConsent.checked;
    }

    personalConsent.addEventListener('change', updateSubmitState);
    transferConsent.addEventListener('change', updateSubmitState);
    updateSubmitState();

    form.addEventListener('submit', function (event) {
        if (submitting) {
            event.preventDefault();
            return;
        }
        if (!personalConsent.checked || !transferConsent.checked) {
            event.preventDefault();
            updateSubmitState();
            return;
        }
        if (!form.checkValidity()) return;

        submitting = true;
        form.setAttribute('aria-busy', 'true');
        loading.classList.add('is-visible');
        loading.setAttribute('aria-hidden', 'false');
        submitButton.disabled = true;
        submitButton.querySelector('span').textContent = '…';

        // Не отключаем поля ввода: disabled-поля браузер исключает из POST-запроса.
        // Оверлей уже блокирует повторные действия, а кнопка отправки отключена выше.
    });
});
</script>

<script src="assets/app.js" defer></script>
</body>
</html>
