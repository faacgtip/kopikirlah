<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use App\Services\CoffeeAgroService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $shippingZone = $request->session()->get('shipping_zone', 'Jawa');
        $couponCode = $request->session()->get('applied_coupon', '');

        $subtotal = 0.0;
        $totalWeightGram = 0;

        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['qty']);
            $totalWeightGram += ($item['weight'] * $item['qty']);
        }

        $discountAmount = 0.0;
        if ($couponCode !== '' && $subtotal > 0) {
            $coupon = Coupon::where('code', $couponCode)->where('is_active', true)->first();
            if ($coupon) {
                $discountAmount = $coupon->calculateDiscount($subtotal);
            }
        }

        $shippingCost = CoffeeAgroService::calculateShipping($totalWeightGram, $shippingZone);
        $taxAmount = round(max(0, $subtotal - $discountAmount) * 0.11);
        $grandTotal = max(0, ($subtotal - $discountAmount) + $shippingCost + $taxAmount);

        $availableCoupons = Coupon::where('is_active', true)->get();

        return view('cart.index', compact(
            'cart',
            'shippingZone',
            'couponCode',
            'subtotal',
            'totalWeightGram',
            'discountAmount',
            'shippingCost',
            'taxAmount',
            'grandTotal',
            'availableCoupons'
        ));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = (int) ($data['qty'] ?? 1);

        $cart = $request->session()->get('cart', []);
        $currentQty = $cart[$product->id]['qty'] ?? 0;
        $desiredQty = $currentQty + $qty;

        if ($product->stock < $desiredQty) {
            return back()->with('error', "Stok {$product->name} tidak mencukupi (tersedia {$product->stock} pcs).");
        }

        $cart[$product->id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'grade' => $product->grade,
            'weight' => (int) $product->size_gram,
            'image' => $product->image,
            'qty' => $desiredQty,
        ];

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'qty' => ['required', 'array'],
            'qty.*' => ['integer', 'min:0', 'max:99'],
        ]);

        $cart = $request->session()->get('cart', []);
        $warnings = [];

        foreach ($request->input('qty', []) as $productId => $qty) {
            $productId = (int) $productId;
            $qty = (int) $qty;

            if ($qty <= 0) {
                unset($cart[$productId]);
                continue;
            }

            if (isset($cart[$productId])) {
                $product = Product::find($productId);
                if (! $product || $product->stock <= 0) {
                    unset($cart[$productId]);
                    $warnings[] = 'Produk yang stoknya habis telah dihapus.';
                    continue;
                }

                if ($qty > $product->stock) {
                    $cart[$productId]['qty'] = $product->stock;
                    $warnings[] = "Jumlah {$product->name} disesuaikan ke stok maksimal ({$product->stock} pcs).";
                } else {
                    $cart[$productId]['qty'] = $qty;
                    $cart[$productId]['price'] = (float) $product->price;
                }
            }
        }

        $request->session()->put('cart', $cart);

        if (! empty($warnings)) {
            return redirect()->route('cart.index')->with('error', implode(' ', $warnings));
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja diperbarui.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $cart = $request->session()->get('cart', []);
        unset($cart[(int) $data['product_id']]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $couponCode = strtoupper(trim((string) $request->input('coupon_code', '')));
        if ($couponCode === '') {
            $request->session()->forget('applied_coupon');

            return redirect()->route('cart.index')->with('success', 'Kupon dibersihkan.');
        }

        $coupon = Coupon::where('code', $couponCode)->where('is_active', true)->first();
        if (! $coupon) {
            $request->session()->forget('applied_coupon');

            return redirect()->route('cart.index')->with('error', 'Kupon tidak valid atau telah kadaluarsa!');
        }

        $request->session()->put('applied_coupon', $coupon->code);

        return redirect()->route('cart.index')->with('success', "Kupon {$coupon->code} berhasil diterapkan!");
    }

    public function updateZone(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_zone' => ['required', Rule::in(array_keys(CoffeeAgroService::SHIPPING_RATES))],
        ]);

        $request->session()->put('shipping_zone', $validated['shipping_zone']);

        return redirect()->route('cart.index');
    }
}
