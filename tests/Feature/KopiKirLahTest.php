<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\CoffeeGeographicalIndication;
use App\Models\CoffeeRegion;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KopiKirLahTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_dataset_import_is_exact_and_idempotent(): void
    {
        $this->assertEquals(25, CoffeeRegion::count());
        $this->assertEquals(44, CoffeeGeographicalIndication::count());

        // Jalankan ulang perintah impor untuk memastikan tidak terjadi duplikasi
        $this->artisan('kopikirlah:import-dataset')->assertExitCode(0);

        $this->assertEquals(25, CoffeeRegion::count());
        $this->assertEquals(44, CoffeeGeographicalIndication::count());
    }

    public function test_visitor_pages_render_successfully(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('KopiKirLah');
        $this->get(route('catalog.index'))->assertOk()->assertSee('Gayo Natural 250g');
        $this->get(route('about'))->assertOk()->assertSee('barisankopiindonesia.com');
        $this->get(route('traceability.index'))->assertOk()->assertSee('B-2026-001');
        $this->get(route('orders.mine'))->assertOk()->assertSee('ORD-2026-1021');

        $product = Product::where('code', 'PRD-001')->firstOrFail();
        $this->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee('IDG000000005')
            ->assertSee('Aceh');

        // Produk blend tanpa IG tidak boleh dianggap memiliki sertifikasi IG
        $blend = Product::where('code', 'PRD-006')->firstOrFail();
        $this->get(route('catalog.show', $blend))
            ->assertOk()
            ->assertSee('belum/tidak memiliki tautan sertifikasi Indikasi Geografis');
    }

    public function test_nusantara_explorer_gi_directory_and_statistics_pages(): void
    {
        $this->get(route('nusantara.regions'))
            ->assertOk()
            ->assertSee('Tungkal Jambi')
            ->assertSee('Papua (Baliem–Wamena)');

        $this->get(route('nusantara.regions', ['province' => 'Aceh', 'coffee_type' => 'Arabika']))
            ->assertOk()
            ->assertSee('Gayo')
            ->assertDontSee('Dampit');

        $this->get(route('nusantara.gi'))
            ->assertOk()
            ->assertSee('IDG000000001')
            ->assertSee('Kopi Arabika Kintamani Bali')
            ->assertSee('Kopi Excelsa Wonosalam Jombang');

        $this->get(route('nusantara.statistics'))
            ->assertOk()
            ->assertSee('Dashboard Statistik Kopi Indonesia')
            ->assertSee('Peta Skematik Sebaran Kawasan Kopi Indonesia');
    }

    public function test_admin_routes_require_authenticated_admin_user(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $buyer = User::where('email', 'pembeli@kopikirlah.id')->firstOrFail();
        $this->actingAs($buyer)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::where('email', 'admin@kopikirlah.id')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.batches.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.export'))->assertOk();
    }

    public function test_checkout_validates_stock_allocates_fifo_and_qris_confirmation(): void
    {
        $product = Product::where('code', 'PRD-001')->firstOrFail();
        $initialStock = $product->stock;

        // Coba tambah melebihi stok
        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => $initialStock + 5])
            ->assertSessionHas('error');

        // Tambah 2 pcs ke keranjang
        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 2])
            ->assertRedirect(route('cart.index'));

        // Checkout
        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Dewi Lestari',
            'customer_phone' => '08123450000',
            'customer_address' => 'Jl. Sumatra No. 10, Jember',
            'shipping_zone' => 'Jawa',
            'coupon_code' => 'KOPI10',
        ]);

        $order = Order::where('customer_name', 'Dewi Lestari')->firstOrFail();
        $response->assertRedirect(route('checkout.qris', $order));

        $this->assertEquals('Baru', $order->status);
        $this->assertEquals($initialStock - 2, $product->fresh()->stock);
        $this->assertDatabaseHas('order_allocations', ['order_id' => $order->id]);

        // Konfirmasi QRIS
        $this->post(route('checkout.confirm', $order))
            ->assertRedirect(route('orders.success', $order));
        $this->assertEquals('Dibayar', $order->fresh()->status);
    }

    public function test_admin_can_create_batch_and_product_linked_to_dataset(): void
    {
        $admin = User::where('email', 'admin@kopikirlah.id')->firstOrFail();
        $region = CoffeeRegion::where('name', 'Kerinci')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.batches.store'), [
            'origin' => 'Kerinci, Jambi',
            'coffee_region_id' => $region->id,
            'green_kg' => 100,
            'harvest_date' => '2026-04-01',
            'buy_price_per_kg' => 75000,
            'roast_level' => 'Medium',
            'roast_loss_pct' => 15,
            'cupping_aroma' => 8.6,
            'cupping_flavor' => 8.6,
            'cupping_aftertaste' => 8.5,
            'cupping_acidity' => 8.5,
            'cupping_body' => 8.5,
            'cupping_balance' => 8.5,
            'notes' => 'Sweet floral',
        ])->assertRedirect(route('admin.batches.index'));

        $batch = Batch::where('origin', 'Kerinci, Jambi')->firstOrFail();
        $this->assertEquals('Specialty', $batch->grade);
        $this->assertEquals(85.0, $batch->roasted_kg);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Kerinci Reserve 250g',
            'batch_id' => $batch->id,
            'coffee_region_id' => $region->id,
            'size_gram' => 250,
            'roast_level' => 'Medium',
            'price' => 92000,
            'stock' => 30,
            'category' => 'Single Origin',
            'image' => 'assets/images/products/product-oolong.png',
            'description' => 'Kopi Kerinci premium',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Kerinci Reserve 250g',
            'coffee_region_id' => $region->id,
            'origin' => 'Kerinci, Jambi',
        ]);
    }

    public function test_admin_order_status_flow_and_completed_order_cannot_be_cancelled(): void
    {
        $admin = User::where('email', 'admin@kopikirlah.id')->firstOrFail();

        $paidOrder = Order::where('order_code', 'ORD-2026-1045')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.orders.advance', $paidOrder))
            ->assertRedirect();
        $this->assertEquals('Dikemas', $paidOrder->fresh()->status);

        $completedOrder = Order::where('order_code', 'ORD-2026-1021')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.orders.cancel', $completedOrder))
            ->assertSessionHas('error');
        $this->assertEquals('Selesai', $completedOrder->fresh()->status);
    }

    public function test_cart_coupon_and_zone_and_catalog_filters(): void
    {
        $product = Product::where('code', 'PRD-001')->firstOrFail();

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 2]);
        $this->post(route('cart.coupon'), ['coupon_code' => 'KOPI10'])
            ->assertSessionHas('applied_coupon', 'KOPI10');
        $this->post(route('cart.zone'), ['shipping_zone' => 'Sumatera'])
            ->assertSessionHas('shipping_zone', 'Sumatera');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('KOPI10')
            ->assertSee('Sumatera');

        $this->get(route('catalog.index', ['grade' => 'Specialty', 'roast' => 'Medium', 'sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('Gayo Natural 250g');
    }
}
