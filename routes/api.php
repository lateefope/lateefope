<?php
use App\Controllers\Api\AuthApiController;
use App\Controllers\Api\ShopApiController;
use App\Middleware\ApiMiddleware;

$router->post('/api/auth/login', [AuthApiController::class, 'login'], [ApiMiddleware::class]);
$router->get('/api/products', [ShopApiController::class, 'products'], [ApiMiddleware::class]);
$router->get('/api/orders', [ShopApiController::class, 'orders'], [ApiMiddleware::class]);
$router->get('/api/payments', [ShopApiController::class, 'orders'], [ApiMiddleware::class]);
$router->get('/api/cart', [ShopApiController::class, 'cart'], [ApiMiddleware::class]);
$router->get('/api/user', [ShopApiController::class, 'user'], [ApiMiddleware::class]);
