<?php
declare(strict_types=1);

namespace App\Services;

final class PaystackService
{
    private string $base = 'https://api.paystack.co';

    public function initialize(array $payload): array
    {
        return $this->request('POST', '/transaction/initialize', $payload);
    }

    public function verify(string $reference): array
    {
        return $this->request('GET', '/transaction/verify/' . rawurlencode($reference));
    }

    public function validWebhook(string $body, string $signature): bool
    {
        return hash_equals(hash_hmac('sha512', $body, (string) env('PAYSTACK_WEBHOOK_SECRET', env('PAYSTACK_SECRET_KEY'))), $signature);
    }

    private function request(string $method, string $uri, array $payload = []): array
    {
        $ch = curl_init($this->base . $uri);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . env('PAYSTACK_SECRET_KEY'), 'Content-Type: application/json'], CURLOPT_TIMEOUT => 20]);
        if ($payload) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR));
        $raw = curl_exec($ch);
        return json_decode((string) $raw, true) ?: ['status' => false, 'message' => curl_error($ch)];
    }
}
