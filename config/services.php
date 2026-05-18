<?php
declare(strict_types=1);

return [
    'paystack' => ['secret' => env('PAYSTACK_SECRET_KEY'), 'public' => env('PAYSTACK_PUBLIC_KEY')],
    'vessel' => ['base_url' => env('VESSEL_BASE_URL'), 'secret' => env('VESSEL_SECRET_KEY')],
    'recaptcha' => ['site_key' => env('RECAPTCHA_SITE_KEY'), 'secret' => env('RECAPTCHA_SECRET_KEY')],
];
