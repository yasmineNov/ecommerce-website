<?php

return [
    'name' => env('STORE_NAME', 'Toko XCORA By Pilar Cerah Sejahtera'),
    'brand' => env('STORE_BRAND', 'Toko XCORA'),
    'company' => env('STORE_COMPANY', 'PT. Pilar Cerah Sejahtera'),
    'tagline' => env('STORE_TAGLINE', 'Supplier Label Thermal, Barcode & Thermal Paper (Struk Kasir) Terpercaya'),
    'whatsapp_number' => env('STORE_WHATSAPP_NUMBER', '6281175500095'),

    'bank' => [
        'name' => env('STORE_BANK_NAME', 'BCA'),
        'holder' => env('STORE_BANK_HOLDER', 'PT. Pilar Cerah Sejahtera'),
        'account_number' => env('STORE_BANK_ACCOUNT', '009-3333-095'),
    ],

    'origin' => [
        'label' => 'Gudang PT. Pilar Cerah Sejahtera',
        'lat' => (float) env('STORE_ORIGIN_LAT', -6.2088),
        'lng' => (float) env('STORE_ORIGIN_LNG', 106.8456),
    ],

    'couriers' => [
        'gosend_sameday' => [
            'code' => 'gosend_sameday',
            'courier' => 'GoSend',
            'service' => 'Same Day',
            'zone' => 'Dalam Kota',
            'eta' => '6–8 jam',
            'cost' => 15000,
            'logo' => 'images/couriers/gosend.svg',
            'color' => '#00AA13',
        ],
        'gosend_instant' => [
            'code' => 'gosend_instant',
            'courier' => 'GoSend',
            'service' => 'Instant',
            'zone' => 'Dalam Kota',
            'eta' => '1–3 jam',
            'cost' => 28000,
            'logo' => 'images/couriers/gosend.svg',
            'color' => '#00AA13',
        ],
        'jne_reg' => [
            'code' => 'jne_reg',
            'courier' => 'JNE',
            'service' => 'REG',
            'zone' => 'Luar Kota',
            'eta' => '2–4 hari kerja',
            'cost' => 22000,
            'logo' => 'images/couriers/jne.svg',
            'color' => '#1E3378',
        ],
        'jne_yes' => [
            'code' => 'jne_yes',
            'courier' => 'JNE',
            'service' => 'YES',
            'zone' => 'Luar Kota',
            'eta' => '1 hari sampai',
            'cost' => 38000,
            'logo' => 'images/couriers/jne.svg',
            'color' => '#E11B22',
        ],
    ],
];
