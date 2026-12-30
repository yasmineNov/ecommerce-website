<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_catalog_homepage_displays_brand_sidebar_and_thermal_products(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Toko XCORA By Pilar Cerah Sejahtera');
        $response->assertSee('Thermal Paper Roll 57x40mm (Struk EDC)');
        $response->assertSee('Label Thermal Resi 100x150mm (500 pcs)');
        $response->assertSee('PT. Pilar Cerah Sejahtera');
        $response->assertSee('009-3333-095');
        $response->assertSee('gosend.svg');
        $response->assertSee('jne.svg');
        $response->assertSee('Lacak Pesanan &amp; Kurir', false);
    }

    public function test_catalog_search_and_category_filter(): void
    {
        $response = $this->get('/?q=57x40');
        $response->assertStatus(200);
        $response->assertSee('Thermal Paper Roll 57x40mm (Struk EDC)');
        $response->assertDontSee('Ribbon Barcode Wax 110mm x 300m');

        $catResponse = $this->get('/?category=label-thermal');
        $catResponse->assertStatus(200);
        $catResponse->assertSee('Label Thermal Resi 100x150mm (500 pcs)');
        $catResponse->assertDontSee('Thermal Paper Roll 57x40mm (Struk EDC)');
    }

    public function test_article_json_endpoint_returns_article(): void
    {
        $article = Article::firstOrFail();

        $response = $this->getJson('/articles/' . $article->slug);
        $response->assertStatus(200)
            ->assertJsonFragment(['title' => $article->title]);
    }

    public function test_sidebar_checkout_saves_order_shipping_proof_as_filename_and_tracks(): void
    {
        Storage::fake('public');
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        $product = Product::where('slug', 'label-thermal-resi-100x150')->firstOrFail();
        $initialStock = $product->stock;

        $this->postJson('/cart/update', [
            'product_id' => $product->id,
            'delta' => 3,
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                'total_count' => 3,
                'total_amount' => $product->price * 3,
            ]);

        $proofFile = UploadedFile::fake()->image('bukti-bca.jpg');

        $response = $this->postJson('/checkout', [
            'buyer_name' => 'Toko Maju Jaya',
            'buyer_phone' => '081298765432',
            'shipping_address' => 'Jl. Gatot Subroto No. 12, Jakarta',
            'latitude' => -6.2297,
            'longitude' => 106.8295,
            'delivery_schedule' => '2026-12-30 · Pagi (09:00–12:00)',
            'courier_code' => 'gosend_instant',
            'notes' => 'Tolong segera dipickup',
            'payment_proof' => $proofFile,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('order.courier_name', 'GoSend')
            ->assertJsonPath('order.courier_service', 'Instant')
            ->assertJsonPath('order.shipping_cost', 28000)
            ->assertJsonPath('order.payment_status', Order::PAYMENT_WAITING);

        $order = Order::with('items')->latest('id')->firstOrFail();
        $expectedTotal = ($product->price * 3) + 28000;

        $this->assertEquals($expectedTotal, $order->total_amount);
        $this->assertEquals($initialStock - 3, $product->fresh()->stock);
        $this->assertStringStartsWith('payment-proofs/bukti-', $order->payment_proof);
        $this->assertStringEndsWith('.jpg', $order->payment_proof);
        $disk->assertExists($order->payment_proof);

        $this->getJson('/orders/track?order_number=' . $order->order_number)
            ->assertStatus(200)
            ->assertJsonPath('order_number', $order->order_number)
            ->assertJsonPath('courier_label', 'GoSend Instant')
            ->assertJsonPath('payment_status', Order::PAYMENT_WAITING);

        $buyerWaMessage = $order->buyer_whatsapp_message;
        $this->assertStringContainsString($order->order_number, $buyerWaMessage);
        $this->assertStringContainsString($product->name, $buyerWaMessage);
        $this->assertStringContainsString('Subtotal:', $buyerWaMessage);
        $this->assertStringContainsString('Ongkir (GoSend Instant', $buyerWaMessage);
        $this->assertStringContainsString('Jl. Gatot Subroto No. 12, Jakarta', $buyerWaMessage);
        $this->assertStringContainsString('https://www.google.com/maps?q=', $buyerWaMessage);
        $this->assertStringContainsString('009-3333-095', $buyerWaMessage);
        $this->assertStringStartsWith('https://wa.me/6281298765432?text=', $order->buyer_whatsapp_url);
    }

    public function test_filament_admin_login_and_pages_are_accessible(): void
    {
        $this->get('/admin/login')->assertStatus(200);

        $admin = User::where('email', 'admin@xcora.test')->firstOrFail();
        $this->actingAs($admin);

        foreach ([
            '/admin',
            '/admin/categories',
            '/admin/products',
            '/admin/articles',
            '/admin/orders',
            '/admin/users',
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }
        $this->get('/admin/orders')
            ->assertStatus(200)
            ->assertSee('Export Excel');
    }

    public function test_product_images_are_stored_as_filenames_and_cleaned_up(): void
    {
        Storage::fake('katalog');
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('katalog');

        $product = Product::firstOrFail();
        $firstFile = UploadedFile::fake()->image('label-termal.jpg')->storeAs('', 'label-termal-abc123.jpg', 'katalog');
        $product->update(['image' => $firstFile]);

        $this->assertSame('label-termal-abc123.jpg', $product->fresh()->image);
        $this->assertStringEndsWith('/images/katalog/label-termal-abc123.jpg', $product->fresh()->image_url);
        $disk->assertExists($firstFile);

        $secondFile = UploadedFile::fake()->image('label-baru.png')->storeAs('', 'label-baru-def456.png', 'katalog');
        $product->update(['image' => $secondFile]);

        $disk->assertMissing($firstFile);
        $disk->assertExists($secondFile);

        $product->delete();
        $disk->assertMissing($secondFile);
    }
}
