<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;

final class ShopController
{
    private array $demo = [
        ['name' => 'Prime Noir Jacket', 'slug' => 'prime-noir-jacket', 'price' => 85000, 'discount_price' => 69900, 'gender' => 'Men'],
        ['name' => 'Scarlet Luxe Dress', 'slug' => 'scarlet-luxe-dress', 'price' => 62000, 'discount_price' => 54900, 'gender' => 'Women'],
        ['name' => 'Monogram Hoodie', 'slug' => 'monogram-hoodie', 'price' => 44000, 'discount_price' => null, 'gender' => 'Unisex'],
    ];

    public function index(Request $request, Response $response): void
    {
        $response->html(View::render('pages/shop/index', ['title' => 'Shop', 'products' => $this->demo]));
    }

    public function show(Request $request, Response $response, string $slug): void
    {
        $product = array_values(array_filter($this->demo, fn ($p) => $p['slug'] === $slug))[0] ?? $this->demo[0];
        $_SESSION['recently_viewed'][$slug] = time();
        $response->html(View::render('pages/shop/show', ['title' => $product['name'], 'product' => $product, 'related' => $this->demo]));
    }

    public function category(Request $request, Response $response, string $slug): void
    {
        $response->html(View::render('pages/shop/category', ['title' => ucwords($slug), 'products' => $this->demo, 'category' => $slug]));
    }
}
