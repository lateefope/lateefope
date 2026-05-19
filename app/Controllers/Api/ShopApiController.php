<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Request;
use App\Core\Response;

final class ShopApiController
{
    public function products(Request $request, Response $response): void { $response->json(['data' => [['name' => 'Prime Noir Jacket', 'sku' => 'PW-JKT-001']]]); }
    public function orders(Request $request, Response $response): void { $response->json(['data' => [], 'statuses' => ['pending','paid','processing','shipped','delivered','cancelled','refunded']]); }
    public function cart(Request $request, Response $response): void { $response->json(['data' => $_SESSION['cart'] ?? []]); }
    public function user(Request $request, Response $response): void { $response->json(['data' => $_SESSION['user'] ?? null]); }
}
