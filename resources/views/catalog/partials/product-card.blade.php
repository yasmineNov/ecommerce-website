@php
    $qty = $cart['quantities'][$product->id] ?? 0;
    $outOfStock = $product->stock <= 0;
@endphp

<div class="product-card" data-product-id="{{ $product->id }}">
    <div class="product-image">
        @if ($product->is_best_seller)
            <span class="best-seller-badge"><i class="fas fa-fire"></i> Best Seller</span>
        @endif

        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="320" height="175" loading="lazy" decoding="async">
        @else
            <span>{{ $product->emoji ?: '📦' }}</span>
        @endif

        <span class="stock-badge {{ $product->stock > 10 ? 'in-stock' : '' }}">
            {{ $outOfStock ? 'HABIS' : 'STOK ' . $product->stock }}
        </span>
    </div>

    <div class="product-info">
        <div class="product-name">{{ $product->name }}</div>
        <div class="product-category">{{ $product->category?->name ?? 'Umum' }}</div>
        @if ($product->description)
            <div class="product-desc">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</div>
        @endif
        <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        <div class="product-qty-control">
            <div class="qty-input">
                <button type="button"
                        onclick="updateCart({{ $product->id }}, -1)"
                        aria-label="Kurangi jumlah"
                        {{ $outOfStock ? 'disabled' : '' }}>−</button>
                <span data-qty-for="{{ $product->id }}">{{ $qty }}</span>
                <button type="button"
                        onclick="updateCart({{ $product->id }}, 1)"
                        aria-label="Tambah jumlah"
                        {{ $outOfStock ? 'disabled' : '' }}>+</button>
            </div>
            <span class="item-subtotal-label" data-subtotal-for="{{ $product->id }}" data-price="{{ $product->price }}">
                Rp {{ number_format($product->price * $qty, 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>
