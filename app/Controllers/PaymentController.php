<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\PaystackService;
use App\Services\VesselService;

final class PaymentController
{
    public function initializePaystack(Request $request, Response $response): void
    {
        $payload = ['email' => $_SESSION['user']['email'] ?? $request->input('email'), 'amount' => (int) $request->input('amount') * 100, 'callback_url' => url('/payment/paystack/callback')];
        $response->json((new PaystackService())->initialize($payload));
    }

    public function paystackWebhook(Request $request, Response $response): void
    {
        $body = (string) file_get_contents('php://input');
        if (!(new PaystackService())->validWebhook($body, $request->server['HTTP_X_PAYSTACK_SIGNATURE'] ?? '')) { $response->json(['message' => 'forbidden'], 403); return; }
        $response->json(['received' => true]);
    }

    public function vesselWebhook(Request $request, Response $response): void
    {
        $body = (string) file_get_contents('php://input');
        if (!(new VesselService())->validWebhook($body, $request->server['HTTP_X_VESSEL_SIGNATURE'] ?? '')) { $response->json(['message' => 'forbidden'], 403); return; }
        $response->json(['received' => true]);
    }
}
