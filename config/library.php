<?php

return [
    'timezone' => 'Asia/Jakarta',
    'opening_hours' => [
        'monday' => [
            'enabled' => true,
            'open' => '07:30',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'close' => '15:30',
        ],
        'tuesday' => [
            'enabled' => true,
            'open' => '07:30',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'close' => '15:30',
        ],
        'wednesday' => [
            'enabled' => true,
            'open' => '07:30',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'close' => '15:30',
        ],
        'thursday' => [
            'enabled' => true,
            'open' => '07:30',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'close' => '15:30',
        ],
        'friday' => [
            'enabled' => false,
            'note' => 'WFH',
            'open' => '07:30',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'close' => '15:30',
        ],
        'saturday' => [
            'enabled' => false,
            'note' => 'Tutup',
            'open' => '',
            'break_start' => '',
            'break_end' => '',
            'close' => '',
        ],
        'sunday' => [
            'enabled' => false,
            'note' => 'Tutup',
            'open' => '',
            'break_start' => '',
            'break_end' => '',
            'close' => '',
        ],
    ],
    'survey' => [
        'enabled' => true,
        'title' => 'Survey Kepuasan',
        'description' => 'Bantu kami meningkatkan kualitas layanan perpustakaan.',
        'button_text' => 'Isi Survey',
        'url' => 'https://example.com/survey'
    ]
];
