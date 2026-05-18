<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;

final class DashboardController
{
    public function index(Request $request, Response $response): void
    {
        $response->html(View::render('pages/admin/dashboard', ['title' => 'Admin Dashboard'], 'layouts/admin'));
    }
    public function resource(Request $request, Response $response, string $resource): void
    {
        $response->html(View::render('pages/admin/resource', ['title' => ucwords($resource), 'resource' => $resource], 'layouts/admin'));
    }
}
