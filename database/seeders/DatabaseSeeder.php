<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@xcora.test'],
            [
                'name' => 'Admin PT. Pilar Cerah Sejahtera',
                'password' => Hash::make('admin12345'),
            ]
        );

        $categoriesData = [
            [
                'name' => 'Thermal Paper (Struk Kasir)',
                'slug' => 'thermal-paper',
                'description' => 'Kertas struk kasir & EDC berbagai ukuran (57mm, 80mm) hasil cetak hitam pekat dan tajam.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Label Thermal',
                'slug' => 'label-thermal',
                'description' => 'Label resi pengiriman, label barcode, dan stiker thermal direct tahan air & minyak.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Label Semicoated & Ribbon',
                'slug' => 'label-semicoated-ribbon',
                'description' => 'Label semicoated barcode dan pita ribbon wax/resin untuk ketahanan cetak jangka panjang.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Printer & Aksesori',
                'slug' => 'printer-aksesori',
                'description' => 'Printer resi/kasir thermal, barcode printer, dan perlengkapan pendukung operasional.',
                'sort_order' => 4,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        $productsData = [
            [
                'category_id' => $categories['thermal-paper']->id,
                'name' => 'Thermal Paper Roll 57x40mm (Struk EDC)',
                'slug' => 'thermal-paper-57x40mm-edc',
                'price' => 4500,
                'stock' => 500,
                'emoji' => '🧾',
                'image' => 'thermal-57x40.svg',
                'description' => 'Kertas thermal struk kasir mini & mesin EDC ukuran 57x40mm, cetakan hitam pekat, bebas debu, aman untuk head printer.',
                'is_best_seller' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['thermal-paper']->id,
                'name' => 'Thermal Paper Roll 80x80mm (Struk Kasir)',
                'slug' => 'thermal-paper-80x80mm-kasir',
                'price' => 12500,
                'stock' => 350,
                'emoji' => '🧾',
                'image' => 'thermal-80x80.svg',
                'description' => 'Kertas struk kasir POS ukuran standar 80x80mm (core kecil), cocok untuk restoran, cafe, minimarket, dan apotek.',
                'is_best_seller' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['thermal-paper']->id,
                'name' => 'Thermal Paper Roll 80x50mm (POS Compact)',
                'slug' => 'thermal-paper-80x50mm-pos',
                'price' => 8500,
                'stock' => 280,
                'emoji' => '📄',
                'image' => 'thermal-80x50.svg',
                'description' => 'Kertas thermal roll 80x50mm untuk printer kasir portable/desktop ruang terbatas dengan hasil cetak jelas.',
                'is_best_seller' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['label-thermal']->id,
                'name' => 'Label Thermal Resi 100x150mm (500 pcs)',
                'slug' => 'label-thermal-resi-100x150',
                'price' => 32000,
                'stock' => 400,
                'emoji' => '🏷️',
                'image' => 'label-resi-100x150.svg',
                'description' => 'Label thermal resi marketplace ukuran A6 (100x150mm) isi 500 lembar/roll, lem kuat, tahan air dan gores ringan.',
                'is_best_seller' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['label-thermal']->id,
                'name' => 'Label Thermal Barcode 50x30mm (1000 pcs)',
                'slug' => 'label-thermal-barcode-50x30',
                'price' => 18000,
                'stock' => 300,
                'emoji' => '🔖',
                'image' => 'label-barcode-50x30.svg',
                'description' => 'Stiker label barcode direct thermal 50x30mm isi 1000 pcs/roll, praktis tanpa ribbon untuk harga dan SKU produk.',
                'is_best_seller' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['label-semicoated-ribbon']->id,
                'name' => 'Label Semicoated 33x15mm (3 Line / 5000 pcs)',
                'slug' => 'label-semicoated-33x15-3line',
                'price' => 38000,
                'stock' => 180,
                'emoji' => '📦',
                'image' => 'label-semicoated-33x15.svg',
                'description' => 'Label semicoated 3 kolom ukuran 33x15mm untuk retail, farmasi, dan gudang. Dicetak menggunakan ribbon wax/wax-resin.',
                'is_best_seller' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['label-semicoated-ribbon']->id,
                'name' => 'Ribbon Barcode Wax 110mm x 300m',
                'slug' => 'ribbon-wax-110x300m',
                'price' => 55000,
                'stock' => 120,
                'emoji' => '🎞️',
                'image' => 'ribbon-wax-110x300.svg',
                'description' => 'Pita ribbon wax premium 110mm x 300m face out (FO) untuk printer barcode desktop & semi-industri.',
                'is_best_seller' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['printer-aksesori']->id,
                'name' => 'Printer Thermal Resi & Barcode 108mm',
                'slug' => 'printer-thermal-barcode-108mm',
                'price' => 1450000,
                'stock' => 8,
                'emoji' => '🖨️',
                'image' => 'printer-thermal-108mm.svg',
                'description' => 'Printer direct thermal kecepatan tinggi hingga 152mm/detik untuk cetak resi 100x150mm & label barcode USB/Bluetooth.',
                'is_best_seller' => true,
                'is_active' => true,
            ],
        ];

        $productModels = [];
        foreach ($productsData as $product) {
            $productModels[$product['slug']] = Product::updateOrCreate(['slug' => $product['slug']], $product);
        }

        Article::updateOrCreate(
            ['slug' => 'beda-kertas-thermal-57mm-dan-80mm'],
            [
                'title' => 'Perbedaan Kertas Struk Kasir 57mm vs 80mm untuk Bisnis',
                'excerpt' => 'Panduan memilih ukuran thermal paper roll yang tepat agar printer kasir dan mesin EDC berjalan optimal.',
                'content' => '<p>Memilih ukuran kertas thermal yang sesuai tidak hanya membuat tampilan struk lebih rapi, tetapi juga menjaga keawetan head printer kasir Anda.</p><p><strong>1. Thermal Paper 57x40mm:</strong> Cocok untuk mesin EDC bank, printer Bluetooth portable, dan kasir mobile UMKM.</p><p><strong>2. Thermal Paper 80x80mm:</strong> Ukuran standar minimarket, kafe, dan restoran yang menampilkan detail item, diskon, serta QR pembayaran lebih lega.</p><p>Pastikan selalu memilih kertas thermal bebas debu dari <strong>PT. Pilar Cerah Sejahtera</strong> agar hasil cetak hitam pekat dan tidak cepat pudar.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'tips-memilih-label-thermal-dan-semicoated'],
            [
                'title' => 'Kapan Harus Pakai Label Thermal vs Semicoated + Ribbon?',
                'excerpt' => 'Kenali perbedaan ketahanan cetak direct thermal dan thermal transfer untuk kebutuhan resi maupun stok gudang.',
                'content' => '<p>Label barcode terbagi menjadi dua jenis utama yang sama-sama tersedia di <strong>Toko XCORA By Pilar Cerah Sejahtera</strong>.</p><p><strong>Label Direct Thermal:</strong> Tidak memerlukan tinta/ribbon sehingga hemat biaya dan cepat untuk cetak resi pengiriman marketplace (100x150mm).</p><p><strong>Label Semicoated + Ribbon Wax:</strong> Cocok untuk label produk jangka panjang di rak toko, gudang, atau kemasan yang sering tersentuh tangan dan suhu hangat.</p>',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]
        );

        // Contoh 1 pesanan dummy agar admin Filament & fitur lacak pesanan langsung terlihat hidup
        $sampleOrder = Order::firstOrCreate(
            ['order_number' => 'XCR-DEMO-0001'],
            [
                'buyer_name' => 'Cafe Kopi Nusantara',
                'buyer_phone' => '081234567890',
                'shipping_address' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'latitude' => -6.21462,
                'longitude' => 106.82112,
                'delivery_schedule' => now()->addDay()->toDateString() . ' · Pagi (09:00–12:00)',
                'courier_code' => 'gosend_instant',
                'courier_name' => 'GoSend',
                'courier_service' => 'Instant',
                'notes' => 'Mohon packing rapi untuk stok mingguan.',
                'subtotal_amount' => 170000,
                'shipping_cost' => 28000,
                'total_amount' => 198000,
                'status' => Order::STATUS_SHIPPED,
                'tracking_number' => 'GK-INST-998812',
                'payment_status' => Order::PAYMENT_VERIFIED,
                'paid_at' => now()->subHours(5),
                'whatsapp_message' => 'Pesanan demo Toko XCORA By Pilar Cerah Sejahtera (XCR-DEMO-0001).',
            ]
        );

        if ($sampleOrder->items()->count() === 0) {
            $sampleOrder->items()->create([
                'product_id' => $productModels['thermal-paper-80x80mm-kasir']->id,
                'product_name' => $productModels['thermal-paper-80x80mm-kasir']->name,
                'product_price' => 12500,
                'quantity' => 10,
                'subtotal' => 125000,
            ]);
            $sampleOrder->items()->create([
                'product_id' => $productModels['thermal-paper-57x40mm-edc']->id,
                'product_name' => $productModels['thermal-paper-57x40mm-edc']->name,
                'product_price' => 4500,
                'quantity' => 10,
                'subtotal' => 45000,
            ]);
        }
    }
}
