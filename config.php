<?php
declare(strict_types=1);

return [
    'site_url' => 'https://example.com/',
    'lead_email' => 'leads@example.com',
    'business' => [
        'name' => 'Кузовной',
        'legal_name' => 'Автосервис Кузовной',
        'phone' => '+7 (966) 057-55-55',
        'phone_href' => '+79660575555',
        'address' => 'Московская область, городской округ Солнечногорск, п. г. т. Андреевка, 42В',
        'short_address' => 'п. г. т. Андреевка, 42В',
        'rating' => '4,5',
        'rating_value' => 4.5,
        'rating_count' => 18,
        'review_count' => 14,
        'photo_count' => 24,
        'normal_hour' => '500–2500 ₽',
        'maps_url' => 'https://yandex.ru/maps/org/kuzovnoy/196788717179/',
        'route_url' => 'https://yandex.ru/maps/org/kuzovnoy/196788717179/?ll=37.146630%2C55.970151&z=16',
        'hours' => [
            'Пн–Пт' => '09:00–20:00',
            'Сб–Вс' => '10:00–18:00',
        ],
        'opening_hours_schema' => [
            'Mo-Fr 09:00-20:00',
            'Sa-Su 10:00-18:00',
        ],
        'payments' => ['наличные', 'банковская карта', 'СБП', 'банковский перевод', 'постоплата'],
        'amenities' => ['парковка', 'Wi-Fi', 'туалет', 'пандус', 'доступный вход', 'можно с животными'],
    ],
];
