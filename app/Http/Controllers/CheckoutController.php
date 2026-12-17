<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Batch;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderAllocation;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CoffeeAgroService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validated();
        $shippingZone = $validated['shipping_zone'];
        $couponCode = strtoupper(trim((string) ($validated['coupon_code'] ?? $request->session()->get('applied_coupon', ''))));

        try {
            $order = DB::transaction(function () use ($cart, $validated, $shippingZone, $couponCode, $request): Order {
                $subtotal = 0.0;
                $totalWeightGram = 0;
                $lockedProducts = [];

                // 1. Validasi stok & harga terbaru langsung dari DB dengan lockForUpdate
                foreach ($cart as $productId => $item) {
                    $product = Product::where('id', $productId)->lockForUpdate()->first();
                    if (! $product) {
                        throw new RuntimeException("Produk {$item['name']} tidak lagi tersedia.");
                    }

                    $qty = (int) $item['qty'];
                    if ($product->stock < $qty) {
                        throw new RuntimeException("Stok produk {$product->name} tidak mencukupi (tersisa {$product->stock} pcs).");
                    }

                    $lockedProducts[$productId] = ['product' => $product, 'qty' => $qty];
                    $subtotal += ((float) $product->price * $qty);
                    $totalWeightGram += ($product->size_gram * $qty);
                }

                // 2. Hitung diskon kupon
                $discountAmount = 0.0;
                $validCouponCode = null;
                if ($couponCode !== '') {
                    $coupon = Coupon::where('code', $couponCode)->where('is_active', true)->first();
                    if ($coupon && $subtotal >= $coupon->min_purchase) {
                        $discountAmount = $coupon->calculateDiscount($subtotal);
                        $validCouponCode = $coupon->code;
                    }
                }

                $shippingCost = CoffeeAgroService::calculateShipping($totalWeightGram, $shippingZone);
                $tax = round(max(0, $subtotal - $discountAmount) * 0.11);
                $total = max(0, ($subtotal - $discountAmount) + $shippingCost + $tax);

                $orderCode = 'ORD-' . date('Y') . '-' . random_int(1000, 9999);
                while (Order::where('order_code', $orderCode)->exists()) {
                    $orderCode = 'ORD-' . date('Y') . '-' . random_int(1000, 9999);
                }

                // 3. Simpan Pesanan
                $order = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => $request->user()?->id,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_address' => $validated['customer_address'],
                    'shipping_zone' => $shippingZone,
                    'subtotal' => $subtotal,
                    'discount' => $discountAmount,
                    'coupon_code' => $validCouponCode,
                    'shipping_cost' => $shippingCost,
                    'tax' => $tax,
                    'total' => $total,
                    'status' => 'Baru',
                    'payment_method' => 'QRIS',
                ]);

                // 4. Simpan Order Items, Kurangi Stok Produk & Alokasi FIFO Batch
                foreach ($lockedProducts as $entry) {
                    /** @var Product $product */
                    $product = $entry['product'];
                    $qty = $entry['qty'];
                    $itemSubtotal = (float) $product->price * $qty;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'grade' => $product->grade,
                        'weight_gram' => $product->size_gram,
                        'qty' => $qty,
                        'price' => $product->price,
                        'subtotal' => $itemSubtotal,
                    ]);

                    $product->decrement('stock', $qty);

                    // FIFO Batch Allocation berdasarkan harvest_date tertua
                    $neededKg = ($product->size_gram * $qty) / 1000;
                    $availableBatches = Batch::where('remaining_kg', '>', 0)
                        ->orderBy('harvest_date', 'asc')
                        ->lockForUpdate()
                        ->get();

                    foreach ($availableBatches as $batch) {
                        if ($neededKg <= 0) {
                            break;
                        }
                        $takeKg = min((float) $batch->remaining_kg, $neededKg);
                        $neededKg = round($neededKg - $takeKg, 3);

                        $batch->remaining_kg = round((float) $batch->remaining_kg - $takeKg, 2);
                        $batch->save();

                        OrderAllocation::create([
                            'order_id' => $order->id,
                            'batch_id' => $batch->id,
                            'batch_code' => $batch->code,
                            'qty_kg' => $takeKg,
                        ]);
                    }
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $request->session()->forget(['cart', 'applied_coupon']);
        $request->session()->put('last_order_id', $order->id);

        return redirect()->route('checkout.qris', $order);
    }

    public function qris(Order $order): View
    {
        return view('checkout.qris', compact('order'));
    }

    public function confirmPayment(Order $order): RedirectResponse
    {
        if ($order->status === 'Baru') {
            $order->update([
                'status' => 'Dibayar',
                'paid_at' => now(),
            ]);
        }

        return redirect()->route('orders.success', $order)
            ->with('success', 'Pembayaran QRIS berhasil dikonfirmasi!');
    }

    public function success(Order $order): View
    {
        $order->load(['items', 'allocations.batch']);

        return view('checkout.success', compact('order'));
    }
}
