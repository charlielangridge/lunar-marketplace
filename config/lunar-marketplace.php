<?php

return [
    'marketplaces' => [
        'amazon.co.uk' => [
            'code' => 'amazon.co.uk',
            'marketplace_id' => 'A1F83G8C2ARO7P',
            'region' => 'eu-west-1',
            'base_url' => 'https://sellingpartnerapi-eu.amazon.com',
            'currency' => 'GBP',
        ],
        'ebay.co.uk' => [
            'code' => 'ebay.co.uk',
            'marketplace_id' => 'EBAY_GB',
            'base_url' => 'https://api.ebay.com',
            'currency' => 'GBP',
        ],
        'etsy.com/uk' => [
            'code' => 'etsy.com/uk',
            'base_url' => 'https://api.etsy.com',
            'currency' => 'GBP',
        ],
    ],
    'http' => [
        'timeout' => 20,
        'connect_timeout' => 10,
        'retry_times' => 3,
        'user_agent' => env('APP_NAME', 'Laravel').'/lunar-marketplace',
    ],
];
