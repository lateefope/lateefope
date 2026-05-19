<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(public string $method, public string $path, public array $query, public array $body, public array $server, public array $files) {}

    public static function capture(): self
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $method = strtoupper($_POST['_method'] ?? $_SERVER['REQUEST_METHOD'] ?? 'GET');
        $body = str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')
            ? (json_decode((string) file_get_contents('php://input'), true) ?: [])
            : $_POST;
        return new self($method, '/' . trim($path, '/'), $_GET, $body, $_SERVER, $_FILES);
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function ip(): string
    {
        $trusted = array_filter(array_map('trim', explode(',', (string) env('CLOUDFLARE_TRUSTED_PROXIES', ''))));
        $remote = $this->server['REMOTE_ADDR'] ?? '0.0.0.0';
        if (in_array($remote, $trusted, true)) {
            return $this->server['HTTP_CF_CONNECTING_IP'] ?? $remote;
        }
        return $remote;
    }
}
