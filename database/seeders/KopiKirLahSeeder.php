<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\CoffeeGeographicalIndication;
use App\Models\CoffeeRegion;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderAllocation;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KopiKirLahSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (Autentikasi & Otorisasi Laravel)
        User::updateOrCreate(
            ['email' => 'admin@kopikirlah.id'],
            [
                'name' => 'Admin Agroindustri KopiKirLah',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081200001111',
                'address' => 'Jl. Kalimantan No. 37, Jember, Jawa Timur',
            ]
        );

        $buyer = User::updateOrCreate(
            ['email' => 'pembeli@kopikirlah.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('pembeli123'),
                'role' => 'pembeli',
                'phone' => '081234567890',
                'address' => 'Jl. Kalimantan No. 37, Sumbersari, Jember',
            ]
        );

        // Referensi dataset kopi Indonesia untuk relasi awal
        $regionsByName = CoffeeRegion::all()->keyBy('name');
        $igsByCode = CoffeeGeographicalIndication::all()->keyBy('idg_number');

        // 2. Seed Batches (sesuai database.sql)
        $batchesData = [
            [
                'code' => 'B-2026-001',
                'origin' => 'Gayo, Aceh',
                'coffee_region_id' => $regionsByName['Gayo']->id ?? null,
                'green_kg' => 500.00,
                'harvest_date' => '2026-02-10',
                'buy_price_per_kg' => 85000,
                'cupping_aroma' => 8.8,
                'cupping_flavor' => 8.7,
                'cupping_aftertaste' => 8.5,
                'cupping_acidity' => 8.7,
                'cupping_body' => 8.6,
                'cupping_balance' => 8.7,
                'cupping_score' => 86.50,
                'grade' => 'Specialty',
                'roast_level' => 'Medium',
                'roast_loss_pct' => 15.00,
                'roasted_kg' => 425.00,
                'remaining_kg' => 312.00,
                'notes' => 'Karakter floral, brown sugar, peach, keasaman sitrun lembut.',
            ],
            [
                'code' => 'B-2026-002',
                'origin' => 'Toraja, Sulawesi',
                'coffee_region_id' => $regionsByName['Toraja']->id ?? null,
                'green_kg' => 350.00,
                'harvest_date' => '2026-03-01',
                'buy_price_per_kg' => 72000,
                'cupping_aroma' => 8.2,
                'cupping_flavor' => 8.3,
                'cupping_aftertaste' => 8.1,
                'cupping_acidity' => 8.2,
                'cupping_body' => 8.4,
                'cupping_balance' => 8.1,
                'cupping_score' => 82.00,
                'grade' => 'Premium',
                'roast_level' => 'Medium',
                'roast_loss_pct' => 16.00,
                'roasted_kg' => 294.00,
                'remaining_kg' => 140.00,
                'notes' => 'Body tebal, earthy khas Toraja, aroma rempah kayu manis.',
            ],
            [
                'code' => 'B-2026-003',
                'origin' => 'Flores Bajawa',
                'coffee_region_id' => $regionsByName['Bajawa']->id ?? null,
                'green_kg' => 200.00,
                'harvest_date' => '2026-03-15',
                'buy_price_per_kg' => 78000,
                'cupping_aroma' => 8.6,
                'cupping_flavor' => 8.5,
                'cupping_aftertaste' => 8.4,
                'cupping_acidity' => 8.5,
                'cupping_body' => 8.5,
                'cupping_balance' => 8.5,
                'cupping_score' => 85.50,
                'grade' => 'Specialty',
                'roast_level' => 'Light',
                'roast_loss_pct' => 14.00,
                'roasted_kg' => 172.00,
                'remaining_kg' => 172.00,
                'notes' => 'Aroma cokelat manis, vanila, kacang almond, acidity seimbang.',
            ],
            [
                'code' => 'B-2026-004',
                'origin' => 'Kintamani, Bali',
                'coffee_region_id' => $regionsByName['Kintamani']->id ?? null,
                'green_kg' => 300.00,
                'harvest_date' => '2026-02-20',
                'buy_price_per_kg' => 65000,
                'cupping_aroma' => 8.0,
                'cupping_flavor' => 8.1,
                'cupping_aftertaste' => 8.0,
                'cupping_acidity' => 8.2,
                'cupping_body' => 8.0,
                'cupping_balance' => 8.0,
                'cupping_score' => 80.50,
                'grade' => 'Premium',
                'roast_level' => 'Light',
                'roast_loss_pct' => 15.00,
                'roasted_kg' => 255.00,
                'remaining_kg' => 190.00,
                'notes' => 'Citrusy segar khas jeruk Kintamani, clean aftertaste.',
            ],
            [
                'code' => 'B-2026-005',
                'origin' => 'Java Preanger',
                'coffee_region_id' => $regionsByName['Preanger']->id ?? null,
                'green_kg' => 400.00,
                'harvest_date' => '2026-01-25',
                'buy_price_per_kg' => 55000,
                'cupping_aroma' => 7.6,
                'cupping_flavor' => 7.5,
                'cupping_aftertaste' => 7.4,
                'cupping_acidity' => 7.5,
                'cupping_body' => 7.7,
                'cupping_balance' => 7.5,
                'cupping_score' => 75.20,
                'grade' => 'Komersial',
                'roast_level' => 'Dark',
                'roast_loss_pct' => 18.00,
                'roasted_kg' => 328.00,
                'remaining_kg' => 240.00,
                'notes' => 'Kopi dark roast berkarakter bold, smoky, cokelat pekat cocok untuk espresso.',
            ],
        ];

        $batchesByCode = [];
        foreach ($batchesData as $b) {
            $batchesByCode[$b['code']] = Batch::updateOrCreate(['code' => $b['code']], $b);
        }

        // 3. Seed Products (terhubung dengan Batch, CoffeeRegion, dan IG jika relevan)
        $productsData = [
            [
                'code' => 'PRD-001',
                'name' => 'Gayo Natural 250g',
                'origin' => 'Gayo, Aceh',
                'coffee_region_id' => $regionsByName['Gayo']->id ?? null,
                'coffee_geographical_indication_id' => $igsByCode['IDG000000005']->id ?? null,
                'grade' => 'Specialty',
                'roast_level' => 'Medium',
                'size_gram' => 250,
                'price' => 85000,
                'description' => 'Kopi Arabika Gayo proses Natural dengan notes buah berry, gula aren manis, dan aroma melati.',
                'image' => 'assets/images/products/kopikirlah-product-mockup.jpg',
                'batch_id' => $batchesByCode['B-2026-001']->id,
                'stock' => 40,
                'category' => 'Single Origin',
            ],
            [
                'code' => 'PRD-002',
                'name' => 'Toraja Washed 250g',
                'origin' => 'Toraja, Sulawesi',
                'coffee_region_id' => $regionsByName['Toraja']->id ?? null,
                'coffee_geographical_indication_id' => $igsByCode['IDG000000032']->id ?? null,
                'grade' => 'Premium',
                'roast_level' => 'Medium',
                'size_gram' => 250,
                'price' => 72000,
                'description' => 'Kopi legendaris Toraja dengan rempah khas, aftertaste herbal hangat, dan crema lembut.',
                'image' => 'assets/images/products/kopikirlah-product-mockup.jpg',
                'batch_id' => $batchesByCode['B-2026-002']->id,
                'stock' => 25,
                'category' => 'Single Origin',
            ],
            [
                'code' => 'PRD-003',
                'name' => 'Flores Honey 250g',
                'origin' => 'Flores Bajawa',
                'coffee_region_id' => $regionsByName['Bajawa']->id ?? null,
                'coffee_geographical_indication_id' => $igsByCode['IDG000000012']->id ?? null,
                'grade' => 'Specialty',
                'roast_level' => 'Light',
                'size_gram' => 250,
                'price' => 90000,
                'description' => 'Proses honey menghasilkan rasa madu alami, aroma almond panggang, dan aftertaste manis halus.',
                'image' => 'assets/images/products/kopikirlah-product-mockup.jpg',
                'batch_id' => $batchesByCode['B-2026-003']->id,
                'stock' => 12,
                'category' => 'Single Origin',
            ],
            [
                'code' => 'PRD-004',
                'name' => 'Java Preanger 500g',
                'origin' => 'Java Preanger',
                'coffee_region_id' => $regionsByName['Preanger']->id ?? null,
                'coffee_geographical_indication_id' => $igsByCode['IDG000000022']->id ?? null,
                'grade' => 'Komersial',
                'roast_level' => 'Dark',
                'size_gram' => 500,
                'price' => 98000,
                'description' => 'Kopi Jawa Barat sangrai gelap pekat, rasa kakao pahit-manis yang mantap untuk kopi susu kekinian.',
                'image' => 'assets/images/products/kopikirlah-product-mockup.jpg',
                'batch_id' => $batchesByCode['B-2026-005']->id,
                'stock' => 60,
                'category' => 'Commercial Grade',
            ],
            [
                'code' => 'PRD-005',
                'name' => 'Kintamani Citrus 250g',
                'origin' => 'Kintamani, Bali',
                'coffee_region_id' => $regionsByName['Kintamani']->id ?? null,
                'coffee_geographical_indication_id' => $igsByCode['IDG000000001']->id ?? null,
                'grade' => 'Premium',
                'roast_level' => 'Light',
                'size_gram' => 250,
                'price' => 78000,
                'description' => 'Cita rasa unik jeruk keprok Kintamani dengan sentuhan bunga melati dan body ringan menyegarkan.',
                'image' => 'assets/images/products/kopikirlah-product-mockup.jpg',
                'batch_id' => $batchesByCode['B-2026-004']->id,
                'stock' => 15,
                'category' => 'Single Origin',
            ],
            [
                'code' => 'PRD-006',
                'name' => 'Bali Blend Agro 1kg',
                'origin' => 'Bali & Jawa',
                'coffee_region_id' => null, // Produk blend lintas daerah, tidak diklaim single origin / IG tunggal
                'coffee_geographical_indication_id' => null,
                'grade' => 'Komersial',
                'roast_level' => 'Medium',
                'size_gram' => 1000,
                'price' => 160000,
                'description' => 'Racikan seimbang Arabika & Robusta komersial kualitas tinggi, aroma cokelat karamel.',
                'image' => 'assets/images/products/kopikirlah-product-mockup.jpg',
                'batch_id' => $batchesByCode['B-2026-004']->id,
                'stock' => 18,
                'category' => 'House Blend',
            ],
        ];

        $productsByCode = [];
        foreach ($productsData as $p) {
            $productsByCode[$p['code']] = Product::updateOrCreate(['code' => $p['code']], $p);
        }

        // 4. Seed Coupons
        $coupons = [
            ['code' => 'KOPI10', 'type' => 'percentage', 'value' => 10.00, 'min_purchase' => 100000.00, 'description' => 'Diskon 10% untuk pesanan minimal Rp 100.000', 'is_active' => true],
            ['code' => 'HEMAT20K', 'type' => 'flat', 'value' => 20000.00, 'min_purchase' => 150000.00, 'description' => 'Potongan langsung Rp 20.000 minimal belanja Rp 150.000', 'is_active' => true],
            ['code' => 'WELCOME15', 'type' => 'percentage', 'value' => 15.00, 'min_purchase' => 200000.00, 'description' => 'Diskon 15% untuk pelanggan baru minimal Rp 200.000', 'is_active' => true],
        ];

        foreach ($coupons as $c) {
            Coupon::updateOrCreate(['code' => $c['code']], $c);
        }

        // 5. Seed Orders, Items, Allocations (idempoten berdasarkan order_code)
        if (Order::count() === 0) {
            $o1 = Order::create([
                'order_code' => 'ORD-2026-1021',
                'user_id' => $buyer->id,
                'customer_name' => 'Ahmad Fauzi',
                'customer_phone' => '081234567890',
                'customer_address' => 'Jl. Kalimantan No. 37, Sumbersari, Jember',
                'shipping_zone' => 'Jawa',
                'subtotal' => 330000,
                'discount' => 33000,
                'coupon_code' => 'KOPI10',
                'shipping_cost' => 27000,
                'tax' => 29370,
                'total' => 353370,
                'status' => 'Selesai',
                'payment_method' => 'QRIS',
                'paid_at' => '2026-10-12 10:20:00',
                'created_at' => '2026-10-12 10:15:00',
            ]);
            OrderItem::create(['order_id' => $o1->id, 'product_id' => $productsByCode['PRD-001']->id, 'product_name' => 'Gayo Natural 250g', 'grade' => 'Specialty', 'weight_gram' => 250, 'qty' => 2, 'price' => 85000, 'subtotal' => 170000]);
            OrderItem::create(['order_id' => $o1->id, 'product_id' => $productsByCode['PRD-006']->id, 'product_name' => 'Bali Blend Agro 1kg', 'grade' => 'Komersial', 'weight_gram' => 1000, 'qty' => 1, 'price' => 160000, 'subtotal' => 160000]);
            OrderAllocation::create(['order_id' => $o1->id, 'batch_id' => $batchesByCode['B-2026-001']->id, 'batch_code' => 'B-2026-001', 'qty_kg' => 0.500]);
            OrderAllocation::create(['order_id' => $o1->id, 'batch_id' => $batchesByCode['B-2026-004']->id, 'batch_code' => 'B-2026-004', 'qty_kg' => 1.000]);

            $o2 = Order::create([
                'order_code' => 'ORD-2026-1034',
                'user_id' => null,
                'customer_name' => 'Siti Nurhaliza',
                'customer_phone' => '085712349988',
                'customer_address' => 'Jl. Hayam Wuruk No. 12, Kaliwates, Jember',
                'shipping_zone' => 'Jawa',
                'subtotal' => 170000,
                'discount' => 0,
                'coupon_code' => null,
                'shipping_cost' => 15000,
                'tax' => 18700,
                'total' => 203700,
                'status' => 'Dikirim',
                'payment_method' => 'QRIS',
                'paid_at' => '2026-10-14 14:35:00',
                'created_at' => '2026-10-14 14:30:00',
            ]);
            OrderItem::create(['order_id' => $o2->id, 'product_id' => $productsByCode['PRD-001']->id, 'product_name' => 'Gayo Natural 250g', 'grade' => 'Specialty', 'weight_gram' => 250, 'qty' => 2, 'price' => 85000, 'subtotal' => 170000]);
            OrderAllocation::create(['order_id' => $o2->id, 'batch_id' => $batchesByCode['B-2026-001']->id, 'batch_code' => 'B-2026-001', 'qty_kg' => 0.500]);

            $o3 = Order::create([
                'order_code' => 'ORD-2026-1045',
                'user_id' => null,
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '082199887766',
                'customer_address' => 'Jl. R.A. Kartini No. 88, Surabaya',
                'shipping_zone' => 'Jawa',
                'subtotal' => 168000,
                'discount' => 20000,
                'coupon_code' => 'HEMAT20K',
                'shipping_cost' => 15000,
                'tax' => 16280,
                'total' => 179280,
                'status' => 'Dibayar',
                'payment_method' => 'QRIS',
                'paid_at' => '2026-10-16 09:05:00',
                'created_at' => '2026-10-16 09:00:00',
            ]);
            OrderItem::create(['order_id' => $o3->id, 'product_id' => $productsByCode['PRD-003']->id, 'product_name' => 'Flores Honey 250g', 'grade' => 'Specialty', 'weight_gram' => 250, 'qty' => 1, 'price' => 90000, 'subtotal' => 90000]);
            OrderItem::create(['order_id' => $o3->id, 'product_id' => $productsByCode['PRD-005']->id, 'product_name' => 'Kintamani Citrus 250g', 'grade' => 'Premium', 'weight_gram' => 250, 'qty' => 1, 'price' => 78000, 'subtotal' => 78000]);
            OrderAllocation::create(['order_id' => $o3->id, 'batch_id' => $batchesByCode['B-2026-003']->id, 'batch_code' => 'B-2026-003', 'qty_kg' => 0.250]);
            OrderAllocation::create(['order_id' => $o3->id, 'batch_id' => $batchesByCode['B-2026-004']->id, 'batch_code' => 'B-2026-004', 'qty_kg' => 0.250]);
        }
    }
}
