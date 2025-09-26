<?php

return [

    'short_app_name' => 'Laravel',
    'api_key' => env('API_KEY', 'Laravel@123*'),
    'google_map_key' => env('GOOGLE_MAP_KEY', 'YOUR_API_KEY'),

    'date_format' => env('DATE_FORMAT', 'M d, Y'),
    'datetime_format' => env('DEFAULT_DATE_FORMAT', 'M d, Y H:i:s'),
    'date_format_js' => env('DATE_FORMAT', 'dd-mm-yyyy'),
    'date_format_api' => env('DATE_FORMAT_API', 'Y-m-d H:i:s'),

    'pagination_api' => '10',
    'currency_code' => 'USD',
    'currency_symbol' => '$',

    'android_app_url' => 'https://play.google.com/store/apps/details?id=com.example.c2c',
    'ios_app_url' => 'https://apps.apple.com/us/app/C2C%20Street%20Deals/id6746741974',

    'locale' => [
        'en' => 'English',
        'ar' => 'Arabic',
    ],

    'default_country_code' => '966',

    'invoice_config' => [
        'width' => 800,
        'height' => 1130,
        'tax_number' => '12345678906789',
        'logo' => 'invoice_logo.png',
        'issued_by' => [
            'title' => 'C2C Platform',
            'line1' => 'Jeddah 23425 - Al Zahra District 2417',
            'line2' => 'Kingdom of Saudi Arabia',
            'website' => 'www.c2c.sa',
            'phone' => '+966 331766152',
        ],
        'payment_method' => [
            'name' => 'EdfPay',
            'logo' => 'payment-method.png',
        ],
        'terms_and_condition' => [
            'title' => 'The Terms of Use Agreement have been read and agreed to.',
            'line1' => 'www.c2c.sale',
            'line2' => 'Saudi Arabia - Jeddah',
            'line3' => 'Info@c2c.sale',
            'line4' => 'Mobile: 0541100421',
        ],
        'seller_obligation' => [
            'title' => "Seller's obligations:",
            'line1' => 'Correctness of all information entered about the product',
            'line2' => 'Legality and legitimacy of commodity trading',
            'line3' => 'Ship the product to the buyer on time',
        ],
    ],

    'country_code' => [
        "966" =>  "Saudi Arabia",
    ],

];
