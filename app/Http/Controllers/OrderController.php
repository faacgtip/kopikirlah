<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function myOrders(Request $request): View
    {
        $searchOrder = trim((string) $request->query('order_code', ''));

        $query = Order::with(['items', 'allocations'])->orderByDesc('created_at');

        if ($searchOrder !== '') {
            $query->where(function ($q) use ($searchOrder): void {
                $q->where('order_code', 'like', "%{$searchOrder}%")
                    ->orWhere('customer_phone', 'like', "%{$searchOrder}%");
            });
            $orders = $query->get();
        } elseif ($request->user()) {
            $user = $request->user();
            $orders = $query->where(function ($q) use ($user): void {
                $q->where('user_id', $user->id);
                if ($user->phone) {
                    $q->orWhere('customer_phone', $user->phone);
                }
            })->limit(15)->get();

            if ($orders->isEmpty()) {
                $orders = Order::with(['items', 'allocations'])
                    ->orderByDesc('created_at')
                    ->limit(10)
                    ->get();
            }
        } else {
            $orders = $query->limit(10)->get();
        }

        return view('orders.index', compact('orders', 'searchOrder'));
    }
}
