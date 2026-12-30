@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan — ' . config('store.name', 'Katalog XCORA'))

@section('content')
<div class="container">
    <div class="checkout-card">
        <div class="checkout-header">
            <h1>Konfirmasi Pesanan</h1>
            <p>Periksa kembali detail pesanan Anda sebelum dikirim ke database &amp; WhatsApp</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="checkout-items">
            @foreach ($cart['items'] as $item)
                <div class="checkout-item">
                    <div>
                        <strong>{{ $item['emoji'] }} {{ $item['name'] }}</strong>
                        <div style="font-size: 12px; color: #6b7280;">{{ $item['category'] }}</div>
                    </div>
                    <div class="text-right">{{ $item['quantity'] }}x</div>
                    <div class="text-right hide-mobile">{{ $item['formatted_price'] }}</div>
                    <div class="text-right" style="font-weight: 700;">{{ $item['formatted_subtotal'] }}</div>
                </div>
            @endforeach
        </div>

        <div class="checkout-summary">
            <div class="summary-row">
                <span>Total Item:</span>
                <span>{{ $cart['total_count'] }} pcs</span>
            </div>
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>{{ $cart['formatted_total'] }}</span>
            </div>
            <div class="summary-total">
                <span>Total Harga:</span>
                <span>{{ $cart['formatted_total'] }}</span>
            </div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="buyer_name">Nama Pembeli *</label>
                <input type="text" id="buyer_name" name="buyer_name" value="{{ old('buyer_name') }}" placeholder="Masukkan nama lengkap Anda" required>
                @error('buyer_name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="buyer_phone">No. WhatsApp Pembeli (Opsional)</label>
                <input type="text" id="buyer_phone" name="buyer_phone" value="{{ old('buyer_phone') }}" placeholder="Contoh: 081234567890">
                @error('buyer_phone')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="notes">Catatan Pesanan (Opsional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Alamat kirim, ukuran label khusus, atau catatan lainnya...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="checkout-actions">
                <button type="submit" class="btn-wa">
                    <i class="fab fa-whatsapp"></i> Buat Pesanan &amp; Pesan via WhatsApp
                </button>
                <a href="{{ route('catalog.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali Belanja
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
