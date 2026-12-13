<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $stats = Order::where('status', '!=', 'Dibatalkan')
            ->selectRaw("
                COALESCE(SUM(total), 0) as total_penjualan,
                COALESCE(SUM(subtotal), 0) as total_omzet_produk,
                COUNT(id) as total_pesanan,
                COUNT(CASE WHEN status = 'Selesai' THEN 1 END) as pesanan_selesai
            ")
            ->first();

        $totalPenjualan = (float) $stats->total_penjualan;
        $totalOmzetProduk = (float) $stats->total_omzet_produk;
        $totalHpp = round($totalOmzetProduk * 0.48);
        $labaBersih = max(0, $totalPenjualan - $totalHpp);
        $pesananSelesai = (int) $stats->pesanan_selesai;
        $totalPesanan = (int) $stats->total_pesanan;

        $gradeData = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->select(
                'order_items.grade',
                DB::raw('SUM(order_items.qty) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_omzet')
            )
            ->groupBy('order_items.grade')
            ->orderByDesc('total_omzet')
            ->get();

        $productData = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->select(
                'order_items.product_name',
                'order_items.grade',
                DB::raw('SUM(order_items.qty) as terjual'),
                DB::raw('SUM(order_items.subtotal) as omzet')
            )
            ->groupBy('order_items.product_id', 'order_items.product_name', 'order_items.grade')
            ->orderByDesc('omzet')
            ->get();

        return view('admin.reports.index', compact(
            'totalPenjualan',
            'totalHpp',
            'labaBersih',
            'pesananSelesai',
            'totalPesanan',
            'gradeData',
            'productData'
        ));
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'Laporan_Penjualan_KopiKirLah_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID Pesanan', 'Tanggal', 'Pelanggan', 'Subtotal', 'Diskon', 'Ongkir', 'Pajak PPN', 'Total', 'Status']);

            Order::orderByDesc('created_at')
                ->chunk(200, function ($orders) use ($output): void {
                    foreach ($orders as $order) {
                        fputcsv($output, [
                            $order->order_code,
                            $order->created_at?->format('Y-m-d H:i:s'),
                            $order->customer_name,
                            $order->subtotal,
                            $order->discount,
                            $order->shipping_cost,
                            $order->tax,
                            $order->total,
                            $order->status,
                        ]);
                    }
                });

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=utf-8',
        ]);
    }
}
