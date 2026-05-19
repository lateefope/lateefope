<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

final class AuthMiddleware
{
    public function handle(Request $request, Response $response): void
    {
        if (empty($_SESSION['user'])) {
            $response->redirect('/login');
        }
    }
}
