<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\ChargilyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('store.orders.index', [
            'orders' => Order::query()
                ->with(['items', 'store'])
                ->where('user_id', $request->user()->id)
                ->latest()
                ->paginate(15),
            'statuses' => Order::statuses(),
        ]);
    }

    public function store(Request $request, ChargilyService $chargily): RedirectResponse
    {
        if (! $request->user()->hasCompletePaymentProfile()) {
            session([
                'payment_profile_redirect' => route('store.cart.index'),
            ]);

            return redirect()
                ->route('payment-profile.edit')
                ->with('status', __('Please complete your payment information before creating the order.'));
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('status', __('Your cart is empty.'));
        }

        $productIds = array_map('intval', array_keys($cart));

        $products = Product::query()
            ->with('seller.store')
            ->whereIn('id', $productIds)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($products->isEmpty()) {
            return back()->with('status', __('No valid products found in cart.'));
        }

        $createdOrderId = DB::transaction(function () use ($request, $cart, $products): int {
            $items = [];
            $total = 0;
            $sellerIds = [];
            $storeIds = [];

            foreach ($cart as $productId => $row) {
                $product = $products->get((int) $productId);

                if (! $product) {
                    continue;
                }

                $quantity = max(1, (int) ($row['quantity'] ?? 1));
                $unitPrice = (float) $product->final_price;
                $lineTotal = $unitPrice * $quantity;
                $total += $lineTotal;

                if ($product->seller_id) {
                    $sellerIds[] = (int) $product->seller_id;
                }

                if ($product->seller?->store?->id) {
                    $storeIds[] = (int) $product->seller->store->id;
                }

                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $sellerIds = array_values(array_unique($sellerIds));
            $storeIds = array_values(array_unique($storeIds));

            $order = Order::query()->create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $request->user()->id,
                'seller_id' => count($sellerIds) === 1 ? $sellerIds[0] : null,
                'store_id' => count($storeIds) === 1 ? $storeIds[0] : null,
                'total_amount' => $total,
                'status' => Order::STATUS_PROCESSING,
                'payment_gateway' => 'chargily',
                'payment_status' => Order::PAYMENT_PENDING,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'sku' => $item['product']->sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                    'attributes' => [
                        'category' => $item['product']->category_id,
                        'seller_id' => $item['product']->seller_id,
                    ],
                ]);
            }

            return $order->id;
        });

        session()->forget('cart');

        $order = Order::query()->findOrFail($createdOrderId);

        try {
            $checkout = $chargily->createCheckout($order);

            $order->update([
                'payment_reference' => $checkout['id'] ?? null,
                'payment_url' => $checkout['checkout_url'] ?? null,
            ]);
        } catch (RuntimeException $exception) {
            Log::warning('Unable to start Chargily checkout for order.', [
                'order_id' => $order->id,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('store.orders.index')
                ->with('status', __('The order was created, but payment could not start because Chargily is not configured yet. Add CHARGILY_SECRET_KEY in your environment settings, then retry payment from My Orders.'));
        }

        return redirect()->away((string) $order->payment_url);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
    }
}
