@extends('layouts.app')

@section('title', 'Pesanan Berhasil — ' . config('store.name', 'Toko XCORA By Pilar Cerah Sejahtera'))

@section('content')
<div class="container" style="max-width:720px;">
    <div class="card-box" style="text-align:center;padding:28px;">
        <div style="width:68px;height:68px;border-radius:50%;background:#dcfce7;color:#16a34a;display:inline-flex;align-items:center;justify-content:center;font-size:30px;margin-bottom:14px;">
            <i class="fas fa-check"></i>
        </div>
        <h1 style="font-size:24px;margin-bottom:6px;">Pesanan &amp; Bukti Bayar Diterima!</h1>
        <p style="color:#6b7280;margin-bottom:16px;">
            Nomor pesanan Anda: <strong style="color:#0057b8;">{{ $order->order_number }}</strong>
        </p>
        <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
            <span class="status-badge badge-{{ \App\Models\Order::paymentStatusColors()[$order->payment_status] ?? 'warning' }}">
                {{ \App\Models\Order::paymentStatusOptions()[$order->payment_status] ?? $order->payment_status }}
            </span>
            <span class="status-badge badge-{{ \App\Models\Order::statusColors()[$order->status] ?? 'gray' }}">
                {{ \App\Models\Order::statusOptions()[$order->status] ?? $order->status }}
            </span>
        </div>

        <div style="text-align:left;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:14px;margin-bottom:16px;">
            @foreach ($order->items as $item)
                <div class="drawer-item">
                    <div>
                        <div class="drawer-item-name">{{ $item->product_name }}</div>
                        <div class="drawer-item-sub">{{ $item->quantity }}x · Rp {{ number_format($item->product_price, 0, ',', '.') }}</div>
                    </div>
                    <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <div style="border-top:1px solid #e5e7eb;margin-top:10px;padding-top:10px;font-size:13.5px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                    <span>Subtotal</span><span>{{ $order->formatted_subtotal }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                    <span>Ongkir ({{ $order->courier_label }})</span><span>{{ $order->formatted_shipping_cost }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:18px;font-weight:800;color:#0057b8;">
                    <span>Total Bayar</span><span>{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ $order->whatsapp_url }}" target="_blank" rel="noopener" class="btn-wa">
                <i class="fab fa-whatsapp"></i> Konfirmasi ke WhatsApp Admin
            </a>
            <a href="{{ route('catalog.index', ['open_track' => 1]) }}" class="btn-primary">
                <i class="fas fa-truck-fast"></i> Lacak Pesanan
            </a>
            <a href="{{ route('catalog.index') }}" class="btn-secondary">
                <i class="fas fa-home"></i> Kembali ke Katalog
            </a>
        </div>
    </div>
</div>
@endsection
