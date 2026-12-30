<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $orderNumber = strtoupper(trim((string) $request->query('order_number', '')));

        if ($orderNumber === '') {
            return response()->json([
                'message' => 'Masukkan nomor pesanan terlebih dahulu.',
            ], 422);
        }

        $order = Order::with('items')->where('order_number', $orderNumber)->first();

        if (! $order) {
            return response()->json([
                'message' => "Pesanan {$orderNumber} tidak ditemukan. Periksa kembali nomor pesanan Anda.",
            ], 404);
        }

        $isOwner = in_array($order->order_number, session('allowed_order_numbers', []), true);

        return response()->json(self::formatOrderPayload($order, $isOwner));
    }

    public static function formatOrderPayload(Order $order, bool $isOwner = false): array
    {
        $statusSteps = [
            ['key' => Order::STATUS_PENDING, 'label' => 'Pesanan Diterima'],
            ['key' => Order::STATUS_CONFIRMED, 'label' => 'Pembayaran Terverifikasi'],
            ['key' => Order::STATUS_PROCESSING, 'label' => 'Sedang Dipacking'],
            ['key' => Order::STATUS_SHIPPED, 'label' => 'Dikirim Kurir'],
            ['key' => Order::STATUS_COMPLETED, 'label' => 'Selesai'],
        ];

        $orderRank = match ($order->status) {
            Order::STATUS_PENDING => 0,
            Order::STATUS_CONFIRMED => 1,
            Order::STATUS_PROCESSING => 2,
            Order::STATUS_SHIPPED => 3,
            Order::STATUS_COMPLETED => 4,
            default => -1,
        };

        $timeline = array_map(function ($step, $idx) use ($orderRank) {
            return [
                'key' => $step['key'],
                'label' => $step['label'],
                'completed' => $orderRank >= $idx && $orderRank !== -1,
                'current' => $orderRank === $idx,
            ];
        }, $statusSteps, array_keys($statusSteps));

        $maskedPhone = $order->buyer_phone;
        if (! $isOwner && filled($maskedPhone) && strlen($maskedPhone) > 6) {
            $maskedPhone = substr($maskedPhone, 0, 4) . '****' . substr($maskedPhone, -3);
        }

        return [
            'order_number' => $order->order_number,
            'buyer_name' => $order->buyer_name,
            'buyer_phone' => $maskedPhone,
            'shipping_address' => $isOwner ? $order->shipping_address : null,
            'latitude' => $isOwner ? $order->latitude : null,
            'longitude' => $isOwner ? $order->longitude : null,
            'maps_url' => $isOwner ? $order->maps_url : null,
            'delivery_schedule' => $order->delivery_schedule,
            'courier_name' => $order->courier_name,
            'courier_service' => $order->courier_service,
            'courier_label' => $order->courier_label,
            'courier_logo_url' => $order->courier_logo_url,
            'tracking_number' => $order->tracking_number,
            'subtotal_amount' => $order->subtotal_amount,
            'shipping_cost' => $order->shipping_cost,
            'total_amount' => $order->total_amount,
            'formatted_subtotal' => $order->formatted_subtotal,
            'formatted_shipping_cost' => $order->formatted_shipping_cost,
            'formatted_total' => $order->formatted_total,
            'status' => $order->status,
            'status_label' => Order::statusOptions()[$order->status] ?? $order->status,
            'status_color' => Order::statusColors()[$order->status] ?? 'gray',
            'payment_status' => $order->payment_status,
            'payment_status_label' => Order::paymentStatusOptions()[$order->payment_status] ?? $order->payment_status,
            'payment_status_color' => Order::paymentStatusColors()[$order->payment_status] ?? 'gray',
            'payment_proof_url' => $isOwner ? $order->payment_proof_url : null,
            'payment_proof_name' => $isOwner && $order->payment_proof ? basename($order->payment_proof) : null,
            'whatsapp_url' => $order->whatsapp_url,
            'created_at' => $order->created_at?->translatedFormat('d M Y, H:i'),
            'timeline' => $timeline,
            'items' => $order->items->map(fn ($item) => [
                'name' => $item->product_name,
                'quantity' => $item->quantity,
                'price' => $item->product_price,
                'subtotal' => $item->subtotal,
                'formatted_price' => 'Rp ' . number_format($item->product_price, 0, ',', '.'),
                'formatted_subtotal' => 'Rp ' . number_format($item->subtotal, 0, ',', '.'),
            ])->values()->all(),
        ];
    }
}
