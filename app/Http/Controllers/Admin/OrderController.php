<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CoffeeAgroService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['items', 'allocations'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function advanceStatus(Order $order): RedirectResponse
    {
        $next = CoffeeAgroService::nextStatus($order->status);

        if (! $next) {
            return back()->with('error', 'Pesanan ini sudah berada pada status akhir dan tidak dapat dimajukan lagi.');
        }

        $payload = ['status' => $next];
        if ($next === 'Dibayar' && ! $order->paid_at) {
            $payload['paid_at'] = now();
        }

        $order->update($payload);

        return back()->with('success', "Status pesanan {$order->order_code} berhasil diubah menjadi {$next}.");
    }

    public function cancel(Order $order): RedirectResponse
    {
        if ($order->status === 'Selesai') {
            return back()->with('error', 'Pesanan yang sudah berstatus Selesai tidak dapat dibatalkan sesuai ketentuan sistem!');
        }

        $order->update(['status' => 'Dibatalkan']);

        return back()->with('warning', "Pesanan {$order->order_code} telah dibatalkan.");
    }
}
