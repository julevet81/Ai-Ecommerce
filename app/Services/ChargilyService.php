<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ChargilyService
{
    public function createCheckout(Order $order): array
    {
        if ($this->isMockEnabled()) {
            return [
                'id' => 'mock-checkout-'.$order->id,
                'status' => 'pending',
                'checkout_url' => route('payments.mock.show', $order),
            ];
        }

        $secretKey = (string) config('services.chargily.secret_key');

        if ($secretKey === '') {
            throw new RuntimeException('Chargily secret key is not configured.');
        }

        $response = Http::withToken($secretKey)
            ->acceptJson()
            ->post($this->endpoint('/checkouts'), [
                'amount' => $this->toMinorAmount((float) $order->total_amount),
                'currency' => 'dzd',
                'payment_method' => config('services.chargily.payment_method', 'edahabia'),
                'success_url' => route('store.payments.success', $order),
                'failure_url' => route('store.payments.failure', $order),
                'webhook_endpoint' => route('payments.chargily.webhook'),
                'description' => 'Order '.$order->order_number,
                'locale' => app()->getLocale() === 'ar' ? 'ar' : 'fr',
                'chargily_pay_fees_allocation' => config('services.chargily.fees_allocation', 'customer'),
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
            ]);

        return $this->handleResponse($response);
    }

    public function verifyWebhookSignature(string $payload, ?string $signature): bool
    {
        if ($this->isMockEnabled()) {
            return true;
        }

        $secret = (string) config('services.chargily.webhook_secret');

        if ($secret === '') {
            return app()->environment('local');
        }

        if ($signature === null || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }

    public function isMockEnabled(): bool
    {
        return (bool) config('services.chargily.mock', false);
    }

    private function endpoint(string $path): string
    {
        return rtrim((string) config('services.chargily.base_url'), '/').$path;
    }

    private function toMinorAmount(float $amount): int
    {
        return (int) round($amount * 100);
    }

    private function handleResponse(Response $response): array
    {
        if ($response->failed()) {
            Log::error('Chargily checkout creation failed.', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            throw new RuntimeException('Chargily checkout request failed.');
        }

        return $response->json();
    }
}
