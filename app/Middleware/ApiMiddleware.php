<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Jwt;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;

final class ApiMiddleware
{
    public function handle(Request $request, Response $response): void
    {
        if (RateLimiter::tooMany('api:' . $request->ip(), 120, 60)) {
            $response->json(['message' => 'Rate limit exceeded'], 429);
            exit;
        }
        $bearer = str_replace('Bearer ', '', $request->server['HTTP_AUTHORIZATION'] ?? '');
        if ($bearer && !Jwt::decode($bearer)) {
            $response->json(['message' => 'Invalid token'], 401);
            exit;
        }
    }
}
