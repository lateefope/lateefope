<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Jwt;
use App\Core\Request;
use App\Core\Response;

final class AuthApiController
{
    public function login(Request $request, Response $response): void
    {
        $email = filter_var($request->input('email'), FILTER_VALIDATE_EMAIL);
        if (!$email || strlen((string) $request->input('password')) < 8) {
            $response->json(['message' => 'Invalid credentials'], 422);
            return;
        }
        $response->json(['token' => Jwt::encode(['sub' => 1, 'email' => $email, 'role' => 'customer'])]);
    }
}
