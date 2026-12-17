<?php

use App\Http\Controllers\Admin\BatchController as AdminBatchController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NusantaraController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TraceabilityController;
use Illuminate\Support\Facades\Route;

// Halaman Pengunjung
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');

// Katalog & Detail Produk
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Ketertelusuran Batch
Route::get('/lacak', [TraceabilityController::class, 'index'])->name('traceability.index');

// Fitur Baru Berbasis Dataset Kopi Indonesia
Route::get('/eksplorasi-kopi', [NusantaraController::class, 'regions'])->name('nusantara.regions');
Route::get('/eksplorasi-kopi/{region}', [NusantaraController::class, 'regionShow'])->name('nusantara.regions.show');
Route::get('/indikasi-geografis', [NusantaraController::class, 'geographicalIndications'])->name('nusantara.gi');
Route::get('/statistik-kopi', [NusantaraController::class, 'statistics'])->name('nusantara.statistics');

// Keranjang, Checkout & Pesanan Pembeli
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/perbarui', [CartController::class, 'update'])->name('cart.update');
Route::post('/keranjang/hapus', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/kupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::post('/keranjang/zona', [CartController::class, 'updateZone'])->name('cart.zone');

Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/qris/{order}', [CheckoutController::class, 'qris'])->name('checkout.qris');
Route::post('/checkout/qris/{order}/konfirmasi', [CheckoutController::class, 'confirmPayment'])->name('checkout.confirm');
Route::get('/pesanan/{order}/sukses', [CheckoutController::class, 'success'])->name('orders.success');

Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])->name('orders.mine');

// Autentikasi
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin (Dilindungi Autentikasi + Middleware Admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/batch', [AdminBatchController::class, 'index'])->name('batches.index');
        Route::post('/batch', [AdminBatchController::class, 'store'])->name('batches.store');

        Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
        Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
        Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::post('/pesanan/{order}/lanjut', [AdminOrderController::class, 'advanceStatus'])->name('orders.advance');
        Route::post('/pesanan/{order}/batal', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor-csv', [AdminReportController::class, 'exportCsv'])->name('reports.export');
    });
