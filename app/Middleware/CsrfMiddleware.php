<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;

final class CsrfMiddleware
{
    public function handle(Request $request, Response $response): void
    {
        if (!in_array($request->method, ['GET', 'HEAD', 'OPTIONS'], true) && !Csrf::verify($request->body['_csrf'] ?? $request->server['HTTP_X_CSRF_TOKEN'] ?? null)) {
            $response->json(['message' => 'Invalid CSRF token'], 419);
            exit;
        }
    }
}
