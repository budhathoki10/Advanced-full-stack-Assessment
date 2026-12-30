<?php

return [
    /*
    | Prices are stored as plain decimals. Every amount on screen is shown in this one currency.
    */
    'currency' => [
        'code' => env('TRIPDESK_CURRENCY', 'NPR'),
        'symbol' => env('TRIPDESK_CURRENCY_SYMBOL', '₨ '),
    ],
];
