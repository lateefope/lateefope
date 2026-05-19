<?php
declare(strict_types=1);

namespace App\Core;

final class Jwt
{
    public static function encode(array $payload): string
    {
        $header = self::b64(json_encode(['typ' => 'JWT', 'alg' => 'HS256'], JSON_THROW_ON_ERROR));
        $body = self::b64(json_encode($payload + ['iat' => time(), 'exp' => time() + 3600], JSON_THROW_ON_ERROR));
        $sig = self::b64(hash_hmac('sha256', "$header.$body", (string) env('JWT_SECRET'), true));
        return "$header.$body.$sig";
    }

    public static function decode(string $jwt): ?array
    {
        [$header, $body, $sig] = array_pad(explode('.', $jwt), 3, '');
        $valid = hash_equals(self::b64(hash_hmac('sha256', "$header.$body", (string) env('JWT_SECRET'), true)), $sig);
        $payload = json_decode(base64_decode(strtr($body, '-_', '+/')) ?: '[]', true) ?: [];
        return $valid && ($payload['exp'] ?? 0) >= time() ? $payload : null;
    }

    private static function b64(string $raw): string
    {
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }
}
