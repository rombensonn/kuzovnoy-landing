<?php
declare(strict_types=1);

session_start();

$config = require __DIR__ . '/config.php';
$business = $config['business'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$flash = $_SESSION['form_flash'] ?? null;
unset($_SESSION['form_flash']);
$old = is_array($flash['old'] ?? null) ? $flash['old'] : [];

function e(string|int|float $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$services = [
    [
        'title' => 'Кузовной ремонт после ДТП',
        'tag' => 'Вмятины, перекосы, повреждения кузова',
        'what' => 'Восстанавливаем элементы кузова, геометрию и внешний вид автомобиля после столкновений, притёртостей и парковочных повреждений.',
        'when' => 'Подходит, если после ДТП появились зазоры, вмятины, нарушилась геометрия или нужно подготовить машину к продаже.',
        'why' => 'Работаем по предварительной записи, согласуем объём до ремонта и выдаём автомобиль после проверки качества.',
    ],
    [
        'title' => 'Покраска автомобиля и деталей',
        'tag' => 'Крыло, бампер, дверь, капот, локальная покраска',
        'what' => 'Подбираем цвет, готовим поверхность, красим отдельные детали или несколько элементов с аккуратным переходом.',
        'when' => 'Нужно после царапин, сколов, коррозии, ДТП или когда старая краска отличается от общего состояния авто.',
        'why' => 'В отзывах отмечают попадание в цвет «тон в тон», аккуратную работу и неизменную цену после согласования.',
    ],
    [
        'title' => 'Ремонт и покраска бамперов',
        'tag' => 'Трещины, сколы, крепления, пластик',
        'what' => 'Ремонтируем пластиковые бамперы, восстанавливаем форму, крепления и лакокрасочное покрытие.',
        'when' => 'Актуально после парковочных ударов, бордюров, трещин на пластике и потертостей.',
        'why' => 'Не навязываем замену, если деталь можно восстановить качественно и разумно по бюджету.',
    ],
    [
        'title' => 'Геометрия кузова и стапельные работы',
        'tag' => 'Контроль зазоров и силовых элементов',
        'what' => 'Проверяем и восстанавливаем геометрию кузова, возвращаем правильное положение элементов после сильных ударов.',
        'when' => 'Нужно, если машину тянет, двери закрываются с усилием, видны неровные зазоры или был серьёзный удар.',
        'why' => 'Клиенты отмечают профессиональные стапельные работы и быстрые сроки восстановления.',
    ],
    [
        'title' => 'Сварочные и аргонные работы',
        'tag' => 'Ремонт автодеталей и сложных соединений',
        'what' => 'Выполняем сварочные работы, включая аргонную сварку, ремонтируем элементы кузова и детали, где нужна прочность.',
        'when' => 'Подходит для внедорожников, повреждений металла, усилителей, кронштейнов и деталей, которые нельзя просто заменить.',
        'why' => 'Делаем надёжно и аккуратно, чтобы следы ремонта были минимальны визуально и безопасны технически.',
    ],
    [
        'title' => 'Антикор и покраска раптором',
        'tag' => 'Защита кузова, днища и рабочих поверхностей',
        'what' => 'Обрабатываем кузов от коррозии и наносим прочные защитные покрытия для эксплуатации в сложных условиях.',
        'when' => 'Полезно перед сезоном реагентов, для внедорожников, коммерческого транспорта и машин с первыми следами коррозии.',
        'why' => 'Подскажем нужный объём без лишних работ, а стоимость согласуем до начала.',
    ],
    [
        'title' => 'Полировка, фары и защитные плёнки',
        'tag' => 'Внешний вид и защита лакокрасочного покрытия',
        'what' => 'Полируем кузов, ремонтируем фары, бронируем стёкла и элементы плёнкой для защиты от сколов.',
        'when' => 'Когда кузов потускнел, фары хуже светят, появились мелкие риски или нужно сохранить свежую покраску.',
        'why' => 'Объединяем косметику и техническую проверку: можно сразу оценить состояние кузова и узлов.',
    ],
    [
        'title' => 'Диагностика, ТО и слесарные работы',
        'tag' => 'Масло, ходовая, тормоза, электрика',
        'what' => 'Делаем компьютерную диагностику, базовое обслуживание, замену масла, ремонт ходовой, тормозной системы и автоэлектрики.',
        'when' => 'Подходит перед дальней поездкой, после покупки авто, при стуках, ошибках, вибрациях или плановом ТО.',
        'why' => 'Можно совместить кузовные работы с обслуживанием, чтобы забрать автомобиль полностью готовым.',
    ],
    [
        'title' => 'Запчасти и комплектующие под заказ',
        'tag' => 'Подбор деталей для ремонта',
        'what' => 'Помогаем подобрать и заказать необходимые комплектующие, в том числе для внедорожников и редких задач.',
        'when' => 'Нужно, если деталь сложно найти, хочется согласовать ремонт и комплектующие в одном месте.',
        'why' => 'Клиенты отмечают наличие и заказ комплектующих, адекватные цены и понятные рекомендации мастеров.',
    ],
];

$benefits = [
    ['title' => 'Цена согласуется заранее', 'text' => 'После осмотра объясняем объём работ и не меняем сумму без согласования.'],
    ['title' => 'Аккуратная покраска', 'text' => 'В отзывах чаще всего хвалят подбор цвета, покраску крыльев, бамперов и боковых элементов.'],
    ['title' => 'Гарантия на работы', 'text' => 'В карточке указана гарантия, предварительная запись и сервисные условия для спокойного ремонта.'],
    ['title' => 'Удобно приехать', 'text' => 'Есть парковка, Wi-Fi, оплата картой, СБП, наличными и банковским переводом.'],
];

$reviews = [
    ['name' => 'Elena S', 'text' => 'Покраску бампера и жестяные работы сделали аккуратно и быстро. По факту ничего не навязали, сумма не изменилась.'],
    ['name' => 'Alim Shan', 'text' => 'Красили крыло и меняли элемент после ДТП. Краска попала тон в тон, детали и цену быстро согласовали.'],
    ['name' => 'Глеб', 'text' => 'Нужно было восстановить геометрию кузова. Провели стапельные работы, кузов вернули в отличное состояние.'],
    ['name' => 'Андрей', 'text' => 'После царапины на парковке оперативно подобрали цвет и покрасили бок. Цвет как родной.'],
];

$gallery = [
    ['src' => '/assets/images/work-bay.jpg', 'alt' => 'Рабочая зона автосервиса Кузовной в Андреевке'],
    ['src' => '/assets/images/paint-work.jpg', 'alt' => 'Кузовные и покрасочные работы в автосервисе Кузовной'],
    ['src' => '/assets/images/body-repair.jpg', 'alt' => 'Ремонт кузова автомобиля в автосервисе Кузовной'],
];

$serviceTabs = array_slice($services, 0, 4);

$faq = [
    ['q' => 'Можно ли заранее узнать точную цену?', 'a' => 'Ориентир по нормочасу в карточке — 500–2500 ₽. Точную стоимость называем после осмотра повреждений и согласования деталей ремонта.'],
    ['q' => 'Можно ли приехать только на осмотр?', 'a' => 'Да, лучше записаться заранее: мастер посмотрит повреждения, объяснит варианты ремонта и подскажет сроки.'],
    ['q' => 'Делаете только кузовной ремонт?', 'a' => 'Нет. Помимо кузовных и покрасочных работ выполняем диагностику, ТО, замену масла, ремонт ходовой, тормозной системы и автоэлектрики.'],
    ['q' => 'Можно ли оплатить картой?', 'a' => 'Да. Доступны карта, наличные, СБП, банковский перевод и постоплата.'],
];

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $business['legal_name'],
    'image' => $config['site_url'] . 'assets/images/service-hero.jpg',
    'url' => $config['site_url'],
    'telephone' => $business['phone'],
    'priceRange' => '₽₽',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'п. г. т. Андреевка, 42В',
        'addressLocality' => 'Андреевка',
        'addressRegion' => 'Московская область',
        'addressCountry' => 'RU',
    ],
    'openingHours' => $business['opening_hours_schema'],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => $business['rating_value'],
        'reviewCount' => $business['review_count'],
        'ratingCount' => $business['rating_count'],
    ],
    'sameAs' => [$business['maps_url']],
];

$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn (array $item): array => [
        '@type' => 'Question',
        'name' => $item['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $item['a'],
        ],
    ], $faq),
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Кузовной ремонт и покраска авто в Андреевке — автосервис Кузовной</title>
    <meta name="description" content="Автосервис Кузовной в Андреевке: кузовной ремонт, покраска авто, стапельные работы, антикор, ТО и диагностика. Адрес: п. г. т. Андреевка, 42В. Телефон: +7 (966) 057-55-55.">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Кузовной ремонт и покраска авто в Андреевке">
    <meta property="og:description" content="Покраска тон в тон, кузовной ремонт после ДТП, стапель, антикор, ТО и диагностика.">
    <meta property="og:image" content="/assets/images/service-hero.jpg">
    <link rel="canonical" href="<?= e($config['site_url']) ?>">
    <link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/images/service-hero.jpg" as="image">
    <link rel="stylesheet" href="/assets/css/styles.css?v=astropay">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?></script>
    <script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?></script>
</head>
<body>
    <a class="skip-link" href="#services">Перейти к услугам</a>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/" aria-label="Кузовной, на главную">
                <span class="brand-mark">К</span>
                <span>
                    <strong>Кузовной</strong>
                    <small>автосервис в Андреевке</small>
                </span>
            </a>
            <nav class="main-nav" aria-label="Основная навигация">
                <a href="#services">Услуги</a>
                <a href="#gallery">Фото</a>
                <a href="#reviews">Отзывы</a>
                <a href="#contacts">Контакты</a>
            </nav>
            <a class="header-phone pill mint" href="tel:<?= e($business['phone_href']) ?>">Позвонить</a>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-shell">
                <div class="hero-copy">
                    <p class="eyebrow">Кузовной ремонт · покраска · диагностика</p>
                    <h1>Кузовной ремонт и покраска авто в Андреевке</h1>
                    <p class="hero-lead">Оценим повреждение, согласуем цену до ремонта и вернём автомобиль в аккуратном состоянии. Работаем с кузовом, покраской, стапелем, антикором и ТО.</p>
                    <div class="hero-actions">
                        <a class="pill mint" href="#lead-form">Записаться на осмотр</a>
                        <a class="pill glass" href="tel:<?= e($business['phone_href']) ?>">Позвонить сейчас</a>
                    </div>
                    <div class="app-ratings" aria-label="Рейтинг и отзывы">
                        <span><?= e($business['rating']) ?> на Яндекс Картах</span>
                        <span><?= e($business['review_count']) ?> отзывов</span>
                        <span><?= e($business['photo_count']) ?> фото</span>
                    </div>
                </div>
                <aside class="estimate-card" aria-label="Быстрая оценка ремонта">
                    <div class="estimate-top">
                        <span>Оценка ремонта</span>
                        <strong><?= e($business['rating']) ?> рейтинг</strong>
                    </div>
                    <span class="estimate-label">Услуга</span>
                    <div class="estimate-field">
                        <span id="estimate-service">Кузовной ремонт после ДТП</span>
                        <small>выбрано</small>
                    </div>
                    <span class="estimate-label">Ориентир</span>
                    <div class="estimate-field split-field">
                        <span><?= e($business['normal_hour']) ?></span>
                        <small>нормочас</small>
                    </div>
                    <span class="estimate-label estimate-address">Адрес</span>
                    <div class="estimate-field estimate-address">
                        <span><?= e($business['short_address']) ?></span>
                        <small>маршрут</small>
                    </div>
                    <a class="pill mint full" href="#lead-form">Получить оценку</a>
                </aside>
            </div>
        </section>

        <section class="section services-section" id="services">
            <div class="container">
                <div class="section-kicker">
                    <p class="eyebrow">Услуги</p>
                    <h2>Сразу понятно, с какой задачей к нам ехать</h2>
                    <a class="text-action" href="#lead-form">Записаться на осмотр</a>
                </div>
                <div class="services-intro">
                    <div class="phone-preview" aria-label="Превью записи в сервис">
                        <img src="/assets/images/work-bay.jpg" alt="Рабочая зона автосервиса Кузовной">
                        <div class="phone-screen">
                            <span>Сегодня</span>
                            <strong><?= e($business['normal_hour']) ?></strong>
                            <small>нормочас</small>
                            <div class="phone-actions">
                                <b>Осмотр</b>
                                <b>Покраска</b>
                                <b>Кузов</b>
                            </div>
                        </div>
                    </div>
                    <div class="service-accordion" aria-label="Основные направления услуг">
                        <?php foreach ($serviceTabs as $index => $service): ?>
                            <a class="<?= $index === 0 ? 'active' : '' ?>" href="#lead-form" data-service="<?= e($service['title']) ?>">
                                <span><?= e($service['title']) ?></span>
                                <small><?= $index === 0 ? '−' : '+' ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="services-stack">
                    <?php foreach ($services as $index => $service): ?>
                        <article class="service-card">
                            <div class="service-visual" aria-hidden="true">
                                <span><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            </div>
                            <div class="service-body">
                                <span><?= e($service['tag']) ?></span>
                                <h3><?= e($service['title']) ?></h3>
                                <p><?= e($service['what']) ?></p>
                                <dl>
                                    <div>
                                        <dt>Когда нужна</dt>
                                        <dd><?= e($service['when']) ?></dd>
                                    </div>
                                    <div>
                                        <dt>Почему у нас</dt>
                                        <dd><?= e($service['why']) ?></dd>
                                    </div>
                                </dl>
                                <a href="#lead-form" class="card-action" data-service="<?= e($service['title']) ?>">Записаться</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section trust-section">
            <div class="container centered-block">
                <div>
                    <p class="eyebrow">Почему выбирают</p>
                    <h2>Держим ремонт под контролем</h2>
                </div>
                <p class="section-copy">В отзывах чаще всего отмечают, что здесь не навязывают лишнее, держат согласованную сумму, быстро обсуждают детали и аккуратно попадают в цвет.</p>
            </div>
            <div class="container benefits-grid">
                <?php foreach ($benefits as $benefit): ?>
                    <article>
                        <span class="feature-dot"></span>
                        <h3><?= e($benefit['title']) ?></h3>
                        <p><?= e($benefit['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section process-section">
            <div class="container promo-card">
                <div class="promo-copy">
                    <p class="eyebrow">Процесс</p>
                    <h2>Ремонт без границ неопределённости</h2>
                    <p>От заявки до выдачи автомобиля: понятно, последовательно и с согласованием цены до начала работ.</p>
                    <a class="pill mint" href="#lead-form">Начать с осмотра</a>
                </div>
                <div class="promo-device" aria-hidden="true">
                    <span>Кузовной</span>
                    <strong>Осмотр</strong>
                    <small>сегодня · Андреевка</small>
                </div>
            </div>
            <div class="container process-panel">
                <ol class="process-list">
                    <li><strong>Заявка</strong><span>Вы звоните или оставляете форму с описанием задачи.</span></li>
                    <li><strong>Осмотр</strong><span>Мастер проверяет повреждения, геометрию и сопутствующие узлы.</span></li>
                    <li><strong>Согласование</strong><span>Фиксируем объём, сроки и стоимость до начала ремонта.</span></li>
                    <li><strong>Ремонт</strong><span>Выполняем кузовные, покрасочные или сервисные работы.</span></li>
                    <li><strong>Выдача</strong><span>Проверяем результат вместе с вами и отдаём автомобиль.</span></li>
                </ol>
            </div>
        </section>

        <section class="section gallery-section" id="gallery">
            <div class="container split">
                <div>
                    <p class="eyebrow">Фото</p>
                    <h2>Реальные изображения сервиса</h2>
                </div>
                <p class="section-copy">В карточке Яндекс Карт опубликовано <?= e($business['photo_count']) ?> фото. На странице используются локально сохранённые изображения из карточки бизнеса.</p>
            </div>
            <div class="container showcase-card">
                <div class="gallery-grid">
                    <?php foreach ($gallery as $image): ?>
                        <figure>
                            <img src="<?= e($image['src']) ?>" alt="<?= e($image['alt']) ?>" loading="lazy">
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section reviews-section" id="reviews">
            <div class="container split">
                <div>
                    <p class="eyebrow">Отзывы</p>
                    <h2><?= e($business['rating']) ?> из 5 по <?= e($business['rating_count']) ?> оценкам</h2>
                </div>
                <p class="section-copy">Короткие выдержки по смыслу из отзывов Яндекс Карт. Полные отзывы доступны в карточке организации.</p>
            </div>
            <div class="container reviews-grid">
                <?php foreach ($reviews as $review): ?>
                    <blockquote>
                        <p>«<?= e($review['text']) ?>»</p>
                        <cite><?= e($review['name']) ?></cite>
                    </blockquote>
                <?php endforeach; ?>
            </div>
            <div class="container section-link-row">
                <a class="pill light" href="<?= e($business['maps_url']) ?>reviews/" target="_blank" rel="noopener">Смотреть отзывы на Яндекс Картах</a>
            </div>
        </section>

        <section class="section price-section" id="prices">
            <div class="container price-card">
                <div>
                    <p class="eyebrow">Ориентир по стоимости</p>
                    <h2>Нормочас <?= e($business['normal_hour']) ?></h2>
                    <p>Кузовной ремонт зависит от площади повреждения, состояния металла, необходимости стапеля, сварки, покраски и запчастей. Точную цену называем после осмотра и согласования работ.</p>
                </div>
                <a class="pill mint" href="#lead-form">Получить оценку</a>
            </div>
        </section>

        <section class="section form-section" id="lead-form">
            <div class="container form-grid">
                <div>
                    <p class="eyebrow">Заявка</p>
                    <h2>Опишите задачу, мы подскажем следующий шаг</h2>
                    <p>Для срочной записи лучше звонить. Если удобно письменно — оставьте телефон, услугу и пару слов о повреждении.</p>
                    <ul class="contact-list">
                        <li><a href="tel:<?= e($business['phone_href']) ?>"><?= e($business['phone']) ?></a></li>
                        <li><?= e($business['short_address']) ?></li>
                        <li>Пн–Пт <?= e($business['hours']['Пн–Пт']) ?>, Сб–Вс <?= e($business['hours']['Сб–Вс']) ?></li>
                    </ul>
                </div>
                <form class="lead-form" action="/submit.php" method="post" novalidate>
                    <?php if (is_array($flash)): ?>
                        <div class="form-message <?= e($flash['status'] === 'success' ? 'success' : 'error') ?>" role="status">
                            <?= e((string)($flash['message'] ?? '')) ?>
                        </div>
                    <?php endif; ?>
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Сайт</label>
                        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <label for="name">Имя</label>
                    <input id="name" name="name" type="text" autocomplete="name" required value="<?= e((string)($old['name'] ?? '')) ?>">
                    <label for="phone">Телефон</label>
                    <input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required placeholder="+7 (___) ___-__-__" value="<?= e((string)($old['phone'] ?? '')) ?>">
                    <label for="service">Услуга</label>
                    <select id="service" name="service" required>
                        <option value="">Выберите услугу</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= e($service['title']) ?>" <?= (($old['service'] ?? '') === $service['title']) ? 'selected' : '' ?>><?= e($service['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="comment">Комментарий</label>
                    <textarea id="comment" name="comment" rows="4" placeholder="Например: поцарапали бок на парковке, нужна покраска и оценка сроков"><?= e((string)($old['comment'] ?? '')) ?></textarea>
                    <label class="checkbox">
                        <input type="checkbox" name="consent" value="1" required>
                        <span>Согласен на обработку данных для связи по заявке</span>
                    </label>
                    <button class="pill mint full" type="submit">Отправить заявку</button>
                </form>
            </div>
        </section>

        <section class="section faq-section" id="faq">
            <div class="container split">
                <div>
                    <p class="eyebrow">FAQ</p>
                    <h2>Частые вопросы</h2>
                </div>
                <div class="faq-list">
                    <?php foreach ($faq as $item): ?>
                        <details>
                            <summary><?= e($item['q']) ?></summary>
                            <p><?= e($item['a']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section contacts-section" id="contacts">
            <div class="container contact-card">
                <div>
                    <p class="eyebrow">Контакты</p>
                    <h2><?= e($business['legal_name']) ?></h2>
                    <p><?= e($business['address']) ?></p>
                    <p><a href="tel:<?= e($business['phone_href']) ?>"><?= e($business['phone']) ?></a></p>
                    <p>Оплата: <?= e(implode(', ', $business['payments'])) ?>.</p>
                    <p>Удобства: <?= e(implode(', ', $business['amenities'])) ?>.</p>
                </div>
                <div class="map-box">
                    <strong>Как добраться</strong>
                    <span>Остановка «16-й микрорайон» примерно в 320 м. Есть парковка.</span>
                    <a class="pill light" href="<?= e($business['route_url']) ?>" target="_blank" rel="noopener">Открыть маршрут</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="brand footer-brand" href="/" aria-label="Кузовной, на главную">
                <span class="brand-mark">К</span>
                <span>
                    <strong>Кузовной</strong>
                    <small>автосервис в Андреевке</small>
                </span>
            </a>
            <nav aria-label="Навигация в подвале">
                <a href="#services">Услуги</a>
                <a href="#reviews">Отзывы</a>
                <a href="#lead-form">Заявка</a>
                <a href="<?= e($business['maps_url']) ?>" target="_blank" rel="noopener">Яндекс Карты</a>
            </nav>
        </div>
    </footer>

    <div class="mobile-cta" aria-label="Быстрые действия">
        <a href="tel:<?= e($business['phone_href']) ?>">Позвонить</a>
        <a href="<?= e($business['route_url']) ?>" target="_blank" rel="noopener">Маршрут</a>
        <a href="#lead-form">Заявка</a>
    </div>

    <script src="/assets/js/main.js?v=astropay" defer></script>
</body>
</html>
