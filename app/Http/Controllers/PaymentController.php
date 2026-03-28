<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\ChargilyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function mockShow(Order $order): View
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        return view('store.payments.mock', [
            'order' => $order->load('items'),
        ]);
    }

    public function mockProcess(Request $request, Order $order): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        $validated = $request->validate([
            'result' => ['required', 'in:paid,failed'],
        ]);

        if ($validated['result'] === 'paid') {
            $order->update([
                'payment_status' => Order::PAYMENT_PAID,
                'payment_reference' => 'mock-payment-'.$order->id,
                'paid_at' => now(),
            ]);

            return redirect()->route('store.payments.success', $order);
        }

        $order->update([
            'payment_status' => Order::PAYMENT_FAILED,
            'payment_reference' => 'mock-payment-'.$order->id,
        ]);

        return redirect()->route('store.payments.failure', $order);
    }

    public function success(Order $order): View
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        return view('store.payments.success', [
            'order' => $order->load('items'),
        ]);
    }

    public function failure(Order $order): View
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        return view('store.payments.failure', [
            'order' => $order->load('items'),
        ]);
    }

    public function webhook(Request $request, ChargilyService $chargily): Response
    {
        $payload = $request->getContent();
        $signature = $request->header('signature') ?? $request->header('x-chargily-signature');

        if (! $chargily->verifyWebhookSignature($payload, $signature)) {
            Log::warning('Chargily webhook signature verification failed.');

            return response('Invalid signature', 401);
        }

        $data = $request->json()->all();
        $metadata = $data['metadata'] ?? [];
        $orderId = $metadata['order_id'] ?? null;

        if (! $orderId) {
            return response('Missing order metadata', 422);
        }

        $order = Order::query()->find($orderId);

        if (! $order) {
            return response('Order not found', 404);
        }

        $status = (string) ($data['status'] ?? '');

        if ($status === 'paid') {
            $order->update([
                'payment_status' => Order::PAYMENT_PAID,
                'payment_reference' => $data['id'] ?? $order->payment_reference,
                'paid_at' => now(),
                'payment_url' => $data['checkout_url'] ?? $order->payment_url,
            ]);
        } elseif (in_array($status, ['failed', 'expired', 'canceled'], true)) {
            $order->update([
                'payment_status' => Order::PAYMENT_FAILED,
                'payment_reference' => $data['id'] ?? $order->payment_reference,
                'payment_url' => $data['checkout_url'] ?? $order->payment_url,
            ]);
        }

        return response('OK');
    }

    public function retry(Order $order, ChargilyService $chargily): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        if ($order->payment_status === Order::PAYMENT_PAID) {
            return redirect()->route('store.orders.index')->with('status', __('This order is already paid.'));
        }

        if (! auth()->user()->hasCompletePaymentProfile()) {
            session([
                'payment_profile_redirect' => route('store.orders.index'),
            ]);

            return redirect()
                ->route('payment-profile.edit')
                ->with('status', __('Please complete your payment information before continuing to payment.'));
        }

        try {
            $checkout = $chargily->createCheckout($order);
        } catch (RuntimeException $exception) {
            Log::warning('Retry Chargily payment failed.', [
                'order_id' => $order->id,
                'message' => $exception->getMessage(),
            ]);

            return redirect()->route('store.orders.index')->with('status', __('Payment retry failed because Chargily is not configured yet. Add CHARGILY_SECRET_KEY and retry.'));
        }

        $order->update([
            'payment_gateway' => 'chargily',
            'payment_reference' => $checkout['id'] ?? $order->payment_reference,
            'payment_url' => $checkout['checkout_url'] ?? $order->payment_url,
            'payment_status' => Order::PAYMENT_PENDING,
        ]);

        return redirect()->away((string) $order->payment_url);
    }
}
