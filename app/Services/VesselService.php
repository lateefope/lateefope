<?php
declare(strict_types=1);

namespace App\Services;

final class VesselService
{
    public function banks(): array { return $this->request('GET', '/banks'); }
    public function createVirtualAccount(array $payload): array { return $this->request('POST', '/virtual-accounts', $payload); }
    public function verifyPayment(string $reference): array { return $this->request('GET', '/transactions/' . rawurlencode($reference)); }

    public function validWebhook(string $body, string $signature): bool
    {
        return hash_equals(hash_hmac('sha256', $body, (string) env('VESSEL_WEBHOOK_SECRET')), $signature);
    }

    private function request(string $method, string $uri, array $payload = [], int $attempt = 1): array
    {
        $ch = curl_init(rtrim((string) env('VESSEL_BASE_URL'), '/') . $uri);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . env('VESSEL_SECRET_KEY'), 'Content-Type: application/json'], CURLOPT_TIMEOUT => 20]);
        if ($payload) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR));
        $raw = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        if ($code >= 500 && $attempt < 3) { usleep(150000 * $attempt); return $this->request($method, $uri, $payload, $attempt + 1); }
        return json_decode((string) $raw, true) ?: ['status' => false, 'message' => curl_error($ch)];
    }
}
