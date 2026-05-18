<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use Throwable;

final class SystemController
{
    public function health(Request $request, Response $response): void
    {
        $database = 'skipped';

        if (env('DB_DATABASE')) {
            try {
                Database::pdo()->query('SELECT 1');
                $database = 'ok';
            } catch (Throwable) {
                $database = 'unavailable';
            }
        }

        $response->json([
            'status' => $database === 'unavailable' ? 'degraded' : 'ok',
            'app' => env('APP_NAME', 'PrimeWear'),
            'environment' => env('APP_ENV', 'local'),
            'php' => PHP_VERSION,
            'database' => $database,
            'time' => gmdate(DATE_ATOM),
        ], $database === 'unavailable' ? 503 : 200);
    }
}
