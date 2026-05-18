<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;

final class CartController
{
    public function index(Request $request, Response $response): void { $response->html(View::render('pages/cart', ['title' => 'Cart', 'items' => $_SESSION['cart'] ?? []])); }
    public function add(Request $request, Response $response): void { $_SESSION['cart'][] = ['slug' => $request->input('slug'), 'qty' => max(1, (int) $request->input('qty', 1))]; $response->redirect('/cart'); }
    public function checkout(Request $request, Response $response): void { $response->html(View::render('pages/checkout', ['title' => 'Checkout'])); }
    public function wishlist(Request $request, Response $response): void { $response->html(View::render('pages/wishlist', ['title' => 'Wishlist'])); }
    public function dashboard(Request $request, Response $response): void { $response->html(View::render('pages/user/dashboard', ['title' => 'Dashboard'])); }
}
