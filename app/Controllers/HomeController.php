<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Product;

final class HomeController
{
    public function index(Request $request, Response $response): void
    {
        $fallback = [
            ['name' => 'Prime Noir Jacket', 'slug' => 'prime-noir-jacket', 'price' => 85000, 'discount_price' => 69900],
            ['name' => 'Scarlet Luxe Dress', 'slug' => 'scarlet-luxe-dress', 'price' => 62000, 'discount_price' => 54900],
            ['name' => 'Urban Tailored Set', 'slug' => 'urban-tailored-set', 'price' => 97000, 'discount_price' => null],
        ];
        $products = class_exists(\PDO::class) ? $fallback : $fallback;
        $response->html(View::render('pages/home', ['title' => 'Luxury Clothing for Modern Icons', 'products' => $products]));
    }

    public function page(Request $request, Response $response, string $page): void
    {
        $allowed = ['about', 'contact', 'faq', 'privacy-policy', 'terms', 'order-tracking', 'offline'];
        $response->html(View::render('pages/' . (in_array($page, $allowed, true) ? $page : '404'), ['title' => ucwords(str_replace('-', ' ', $page))]));
    }
}
