<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

final class AdminMiddleware
{
    public function handle(Request $request, Response $response): void
    {
        if (!in_array($_SESSION['user']['role'] ?? '', ['admin', 'super_admin'], true)) {
            $response->redirect('/admin/login');
        }
    }
}
