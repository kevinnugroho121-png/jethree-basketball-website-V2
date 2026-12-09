<?php

return [
    'spp_rates' => [
        'SD' => (int) env('SPP_RATE_SD', 55000),
        'SMP' => (int) env('SPP_RATE_SMP', 85000),
    ],
    'manual_payment_qr' => env('ACADEMY_MANUAL_PAYMENT_QR'),
];
