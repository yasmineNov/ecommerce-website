<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = CartController::buildCartSummary();

        if ($cart['total_count'] === 0) {
            return redirect()->route('catalog.index')
                ->with('error', 'Keranjang belanja masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        return redirect()->route('catalog.index', ['open_checkout' => 1]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $couriers = config('store.couriers', []);

        $validated = $request->validate([
            'buyer_name' => ['required', 'string', 'max:255'],
            'buyer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'delivery_schedule' => ['required', 'string', 'max:120'],
            'courier_code' => ['required', 'string', Rule::in(array_keys($couriers))],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'buyer_name.required' => 'Mohon isi nama customer terlebih dahulu.',
            'buyer_phone.required' => 'Mohon isi nomor WhatsApp aktif.',
            'shipping_address.required' => 'Mohon isi alamat pengiriman lengkap.',
            'delivery_schedule.required' => 'Mohon pilih jadwal pengiriman.',
            'courier_code.required' => 'Mohon pilih kurir pengiriman (GoSend / JNE).',
            'courier_code.in' => 'Layanan kurir tidak valid.',
            'payment_proof.required' => 'Mohon upload bukti transfer pembayaran terlebih dahulu.',
            'payment_proof.mimes' => 'Bukti bayar harus berformat JPG, PNG, WEBP, atau PDF.',
            'payment_proof.max' => 'Ukuran file bukti bayar maksimal 2 MB.',
        ]);

        $rawCart = session(CartController::SESSION_KEY, []);
        if (empty($rawCart)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Keranjang belanja Anda kosong. Silakan tambahkan produk terlebih dahulu.',
                ], 422);
            }

            return redirect()->route('catalog.index')
                ->with('error', 'Keranjang belanja Anda kosong.');
        }

        $selectedCourier = $couriers[$validated['courier_code']];
        $shippingCost = (int) $selectedCourier['cost'];
        $storedProofPath = null;

        try {
            $order = DB::transaction(function () use ($request, $validated, $rawCart, $selectedCourier, $shippingCost, &$storedProofPath) {
                $products = Product::whereIn('id', array_keys($rawCart))
                    ->active()
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $itemsData = [];
                $subtotalAmount = 0;
                $waLines = [];

                foreach ($rawCart as $productId => $qty) {
                    $qty = (int) $qty;
                    $product = $products->get((int) $productId);

                    if (! $product || $qty <= 0) {
                        continue;
                    }

                    if ($product->stock < $qty) {
                        throw ValidationException::withMessages([
                            'cart' => "Stok untuk {$product->name} tidak mencukupi (tersisa {$product->stock}).",
                        ]);
                    }

                    $lineSubtotal = $product->price * $qty;
                    $subtotalAmount += $lineSubtotal;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $lineSubtotal,
                    ];

                    $product->decrement('stock', $qty);

                    $emoji = $product->emoji ? $product->emoji . ' ' : '';
                    $waLines[] = "• {$emoji}{$product->name} x{$qty} = Rp " . number_format($lineSubtotal, 0, ',', '.');
                }

                if (empty($itemsData)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Tidak ada produk valid di dalam keranjang.',
                    ]);
                }

                $orderNumber = Order::generateOrderNumber();
                $totalAmount = $subtotalAmount + $shippingCost;

                // Simpan bukti bayar sebagai file di storage/app/public/payment-proofs/ (database hanya simpan nama file/path)
                $file = $request->file('payment_proof');
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = 'bukti-' . strtolower($orderNumber) . '-' . Str::lower(Str::random(6)) . '.' . $ext;
                $storedProofPath = $file->storeAs('payment-proofs', $filename, 'public');

                $courierLabel = $selectedCourier['courier'] . ' ' . $selectedCourier['service'] . ' (' . $selectedCourier['zone'] . ')';
                $mapsLine = (isset($validated['latitude'], $validated['longitude']))
                    ? "\nTitik Maps: https://www.google.com/maps?q={$validated['latitude']},{$validated['longitude']}"
                    : '';

                $message = "Halo " . config('store.name') . ", saya sudah checkout & upload bukti bayar (*{$orderNumber}*):\n\n"
                    . implode("\n", $waLines)
                    . "\n\nSubtotal: Rp " . number_format($subtotalAmount, 0, ',', '.')
                    . "\nOngkir ({$courierLabel}): Rp " . number_format($shippingCost, 0, ',', '.')
                    . "\n*Total Bayar: Rp " . number_format($totalAmount, 0, ',', '.') . '*'
                    . "\n\nNama: {$validated['buyer_name']}"
                    . "\nNo. WA: {$validated['buyer_phone']}"
                    . "\nAlamat: {$validated['shipping_address']}"
                    . $mapsLine
                    . "\nJadwal Kirim: {$validated['delivery_schedule']}"
                    . "\nTransfer ke: BCA " . config('store.bank.account_number') . ' a/n ' . config('store.bank.holder');

                if (filled($validated['notes'] ?? null)) {
                    $message .= "\nCatatan: {$validated['notes']}";
                }

                $message .= "\n\nMohon dicek & diproses. Terima kasih!";

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'buyer_name' => $validated['buyer_name'],
                    'buyer_phone' => $validated['buyer_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'delivery_schedule' => $validated['delivery_schedule'],
                    'courier_code' => $selectedCourier['code'],
                    'courier_name' => $selectedCourier['courier'],
                    'courier_service' => $selectedCourier['service'],
                    'notes' => $validated['notes'] ?? null,
                    'subtotal_amount' => $subtotalAmount,
                    'shipping_cost' => $shippingCost,
                    'total_amount' => $totalAmount,
                    'status' => Order::STATUS_PENDING,
                    'payment_proof' => $storedProofPath,
                    'payment_status' => Order::PAYMENT_WAITING,
                    'paid_at' => now(),
                    'whatsapp_message' => $message,
                ]);

                foreach ($itemsData as $item) {
                    $order->items()->create($item);
                }

                return $order->load('items');
            });
        } catch (\Throwable $e) {
            if ($storedProofPath) {
                Storage::disk('public')->delete($storedProofPath);
            }
            throw $e;
        }

        session()->forget(CartController::SESSION_KEY);

        $allowed = session('allowed_order_numbers', []);
        $allowed[] = $order->order_number;
        session(['allowed_order_numbers' => array_values(array_unique($allowed))]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan & bukti pembayaran berhasil dikirim! Admin kami akan segera memverifikasi.',
                'order' => OrderTrackingController::formatOrderPayload($order, true),
                'cart' => CartController::buildCartSummary(),
            ], 201);
        }

        return redirect()->route('checkout.success', ['order' => $order->order_number]);
    }

    public function success(Order $order): View
    {
        $allowed = session('allowed_order_numbers', []);
        abort_unless(in_array($order->order_number, $allowed, true), 403, 'Pesanan tidak ditemukan di sesi ini.');

        $order->load('items');

        return view('checkout.success', [
            'order' => $order,
        ]);
    }
}
