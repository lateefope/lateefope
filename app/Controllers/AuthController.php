<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Core\View;

final class AuthController
{
    public function login(Request $request, Response $response): void { $response->html(View::render('pages/auth/login', ['title' => 'Login'])); }
    public function register(Request $request, Response $response): void { $response->html(View::render('pages/auth/register', ['title' => 'Register'])); }
    public function forgot(Request $request, Response $response): void { $response->html(View::render('pages/auth/forgot', ['title' => 'Forgot password'])); }

    public function authenticate(Request $request, Response $response): void
    {
        if (!Csrf::verify($request->body['_csrf'] ?? null) || RateLimiter::tooMany('login:' . $request->ip(), 5, 900)) {
            $response->redirect('/login?error=security');
        }
        $email = filter_var($request->input('email'), FILTER_VALIDATE_EMAIL);
        if (!$email || strlen((string) $request->input('password')) < 8) {
            $response->redirect('/login?error=invalid');
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => 1, 'name' => 'Prime Customer', 'email' => $email, 'role' => str_contains((string) $email, 'admin') ? 'admin' : 'customer'];
        $response->redirect(str_contains((string) $email, 'admin') ? '/admin' : '/dashboard');
    }

    public function logout(Request $request, Response $response): void
    {
        $_SESSION = [];
        session_destroy();
        $response->redirect('/');
    }
}
