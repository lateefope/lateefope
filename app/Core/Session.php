<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('primewear_session');
        session_set_cookie_params([
            'lifetime' => (int) env('SESSION_LIFETIME', 7200),
            'path' => '/',
            'secure' => (bool) env('SESSION_SECURE', true),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}
