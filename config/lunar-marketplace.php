<?php

return [
    'marketplaces' => [
        'amazon.co.uk' => [
            'code' => 'amazon.co.uk',
            'marketplace_id' => env('AMAZON_UK_MARKETPLACE_ID', 'A1F83G8C2ARO7P'),
            'region' => env('AMAZON_UK_REGION', 'eu-west-1'),
            'base_url' => env('AMAZON_UK_BASE_URL', 'https://sellingpartnerapi-eu.amazon.com'),
            'currency' => env('AMAZON_UK_CURRENCY', 'GBP'),
        ],
        'ebay.co.uk' => [
            'code' => 'ebay.co.uk',
            'marketplace_id' => env('EBAY_UK_MARKETPLACE_ID', 'EBAY_GB'),
            'base_url' => env('EBAY_UK_BASE_URL', 'https://api.ebay.com'),
            'currency' => env('EBAY_UK_CURRENCY', 'GBP'),
        ],
        'etsy.com/uk' => [
            'code' => 'etsy.com/uk',
            'base_url' => env('ETSY_BASE_URL', 'https://api.etsy.com'),
            'currency' => env('ETSY_CURRENCY', 'GBP'),
        ],
    ],
    'http' => [
        'timeout' => env('LUNAR_MARKETPLACE_TIMEOUT', 20),
        'connect_timeout' => env('LUNAR_MARKETPLACE_CONNECT_TIMEOUT', 10),
        'retry_times' => env('LUNAR_MARKETPLACE_RETRY_TIMES', 3),
        'user_agent' => env('APP_NAME', 'Laravel').'/lunar-marketplace',
    ],
];
