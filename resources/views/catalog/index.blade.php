@extends('layouts.app')

@section('title', config('store.name', 'Toko XCORA By Pilar Cerah Sejahtera'))

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
@endpush

@section('content')
<div class="container">
    @if (session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <section class="hero">
        <div class="hero-pill">
            <i class="fas fa-certificate"></i>
            {{ config('store.company', 'PT. Pilar Cerah Sejahtera') }}
        </div>
        <h1>{{ config('store.name', 'Toko XCORA By Pilar Cerah Sejahtera') }}</h1>
        <p>{{ config('store.tagline', 'Supplier Label Thermal, Barcode & Thermal Paper (Struk Kasir) Terpercaya') }}</p>
        <div class="hero-actions">
            <button type="button" class="hero-btn-light" onclick="openSidebar('checkout')">
                <i class="fas fa-shopping-cart"></i> Checkout
            </button>
            <button type="button" class="hero-btn-outline" onclick="openSidebar('track')">
                <i class="fas fa-truck-fast"></i> Lacak Pesanan &amp; Kurir
            </button>
        </div>
    </section>

    <section class="filter-panel">
        <form action="{{ route('catalog.index') }}" method="GET" class="search-bar">
            @if ($activeCategory)
                <input type="hidden" name="category" value="{{ $activeCategory }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari label thermal, struk kasir 57x40, 80x80, ribbon barcode...">
            <button type="submit" class="btn-primary">
                <i class="fas fa-search"></i> Cari
            </button>
            @if ($search || $activeCategory)
                <a href="{{ route('catalog.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </form>

        @if ($categories->isNotEmpty())
            <div class="category-pills">
                <a href="{{ route('catalog.index', $search ? ['q' => $search] : []) }}"
                   class="category-pill {{ $activeCategory === '' ? 'active' : '' }}">
                    Semua Kategori
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                       class="category-pill {{ $activeCategory === $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    @if ($bestSellers->isNotEmpty() && ! $search && ! $activeCategory)
        <section class="section-block">
            <div class="section-heading">
                <h2><i class="fas fa-fire" style="color: #f59e0b;"></i> Produk Terlaris (Label &amp; Struk Kasir)</h2>
            </div>
            <div class="product-grid">
                @foreach ($bestSellers as $product)
                    @include('catalog.partials.product-card', ['product' => $product, 'cart' => $cart])
                @endforeach
            </div>
        </section>
    @endif

    <section class="section-block">
        <div class="section-heading">
            <h2>
                <i class="fas fa-th-large" style="color: #0057b8;"></i>
                @if ($search || $activeCategory)
                    Hasil Pencarian Produk ({{ $products->count() }})
                @else
                    Semua Produk ({{ $products->count() }})
                @endif
            </h2>
        </div>

        @if ($products->isEmpty())
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <p>Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
            </div>
        @else
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('catalog.partials.product-card', ['product' => $product, 'cart' => $cart])
                @endforeach
            </div>
        @endif
    </section>

    @if ($articles->isNotEmpty())
        <section class="section-block">
            <div class="section-heading">
                <h2><i class="fas fa-newspaper" style="color: #0057b8;"></i> Artikel &amp; Panduan Thermal Paper</h2>
            </div>
            <div class="article-grid">
                @foreach ($articles as $article)
                    <article class="article-card" onclick="openArticle('{{ $article->slug }}')">
                        <div class="article-image">
                            @if ($article->image_url)
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                            @else
                                <i class="fas fa-receipt"></i>
                            @endif
                        </div>
                        <div class="article-body">
                            @if ($article->published_at)
                                <div class="article-date">{{ $article->published_at->translatedFormat('d M Y') }}</div>
                            @endif
                            <div class="article-title">{{ $article->title }}</div>
                            <div class="article-excerpt">{{ $article->excerpt }}</div>
                            <span class="article-read-more">Baca Selengkapnya &rarr;</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>

@include('catalog.partials.order-sidebar')

<div class="modal-overlay" id="articleModal" onclick="if (event.target === this) closeArticleModal();">
    <div class="modal">
        <div class="modal-header">
            <div>
                <h2 id="modalTitle" style="font-size: 20px; color: #111827;"></h2>
                <div id="modalDate" style="font-size: 12px; color: #6b7280; margin-top: 4px;"></div>
            </div>
            <button type="button" class="close-modal" onclick="closeArticleModal()">&times;</button>
        </div>
        <div id="modalBody" class="modal-content-body"></div>
    </div>
</div>
@endsection

@section('bottom-bar')
<div class="cart-bar">
    <div class="cart-bar-inner">
        <div class="cart-total-info">
            <div class="label">Total Belanja Produk (belum termasuk ongkir):</div>
            <div class="amount" id="cartTotalPrice">{{ $cart['formatted_total'] }}</div>
        </div>
        <button type="button"
                id="checkoutBtn"
                class="checkout-btn"
                onclick="openSidebar('checkout')"
                {{ $cart['total_count'] === 0 ? 'disabled' : '' }}>
            <i class="fas fa-shopping-cart"></i>
            Konfirmasi &amp; Checkout (<span id="cartItemCount">{{ $cart['total_count'] }}</span>)
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const couriersData = @json($couriers);
const originCoords = @json($origin);

let cartState = @json($cart);
let selectedCourierCode = couriersData.length ? couriersData[0].code : '';
let currentSlide = 1;
let lastCreatedOrder = null;
let shippingMap = null;
let shippingMarker = null;

function formatRupiah(amount) {
    return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

function showToast(message) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
}

function showDrawerError(msg) {
    const box = document.getElementById('drawerError');
    if (!msg) {
        box.style.display = 'none';
        box.innerHTML = '';
        return;
    }
    box.innerHTML = msg;
    box.style.display = 'block';
    document.getElementById('drawerBody').scrollTop = 0;
}

function copyText(text, successMessage) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => showToast(successMessage));
    } else {
        const input = document.createElement('input');
        input.value = text;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        showToast(successMessage);
    }
}

function getSelectedCourier() {
    return couriersData.find(c => c.code === selectedCourierCode) || couriersData[0] || { cost: 0, courier: '-', service: '' };
}

function getGrandTotal() {
    const courier = getSelectedCourier();
    return Number(cartState.total_amount || 0) + Number(courier.cost || 0);
}

function selectCourier(code) {
    selectedCourierCode = code;
    document.querySelectorAll('.courier-card').forEach(el => {
        el.classList.toggle('selected', el.dataset.code === code);
    });
    updateTotalsUI();
}

function updateTotalsUI() {
    const count = Number(cartState.total_count || 0);
    const subtotal = Number(cartState.total_amount || 0);
    const courier = getSelectedCourier();
    const shipping = count > 0 ? Number(courier.cost || 0) : 0;
    const grandTotal = subtotal + shipping;

    document.getElementById('cartItemCount').textContent = count;
    document.getElementById('headerCartCount').textContent = count;
    document.getElementById('cartTotalPrice').textContent = formatRupiah(subtotal);
    document.getElementById('checkoutBtn').disabled = count === 0;
    document.getElementById('sidebarItemBadge').textContent = count + ' item';

    document.getElementById('ftSubtotal').textContent = formatRupiah(subtotal);
    document.getElementById('ftShipping').textContent = formatRupiah(shipping);
    document.getElementById('ftGrandTotal').textContent = formatRupiah(grandTotal);
    document.getElementById('ftSlide2Total').textContent = formatRupiah(grandTotal);
    document.getElementById('paySubtotalText').textContent = formatRupiah(subtotal);
    document.getElementById('payShippingText').textContent = formatRupiah(shipping);
    document.getElementById('payCourierName').textContent = courier.courier + ' ' + courier.service;
    document.getElementById('payGrandTotalText').textContent = formatRupiah(grandTotal);

    const btnPay = document.getElementById('btnGoToPay');
    if (btnPay) btnPay.disabled = count === 0;
}

function renderSidebarCart() {
    const container = document.getElementById('sidebarCartItems');
    if (!cartState.items || cartState.items.length === 0) {
        container.innerHTML = `<div style="text-align:center;color:#6b7280;font-size:13px;padding:12px 0;">
            <i class="fas fa-shopping-basket" style="font-size:24px;opacity:0.4;margin-bottom:6px;display:block;"></i>
            Keranjang masih kosong. Pilih produk label / thermal paper terlebih dahulu.
        </div>`;
        return;
    }

    container.innerHTML = cartState.items.map(item => `
        <div class="drawer-item">
            <div style="flex:1;min-width:0;">
                <div class="drawer-item-name">${escapeHtml(item.emoji)} ${escapeHtml(item.name)}</div>
                <div class="drawer-item-sub">${escapeHtml(item.formatted_price)} / pcs</div>
            </div>
            <div class="qty-input">
                <button type="button" onclick="updateCart(${item.id}, -1)">−</button>
                <span>${item.quantity}</span>
                <button type="button" onclick="updateCart(${item.id}, 1)">+</button>
            </div>
            <div style="min-width:78px;text-align:right;font-weight:700;color:#0057b8;font-size:12.5px;">
                ${escapeHtml(item.formatted_subtotal)}
            </div>
        </div>
    `).join('');
}

async function updateCart(productId, delta) {
    try {
        const res = await fetch('{{ route('cart.update') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ product_id: productId, delta: delta }),
        });

        if (!res.ok) {
            showToast('Gagal memperbarui keranjang.');
            return;
        }

        const data = await res.json();
        cartState = data;

        document.querySelectorAll(`[data-qty-for="${productId}"]`).forEach(el => {
            el.textContent = data.product_qty;
        });

        document.querySelectorAll(`[data-subtotal-for="${productId}"]`).forEach(el => {
            const price = Number(el.dataset.price || 0);
            el.textContent = formatRupiah(price * data.product_qty);
        });

        renderSidebarCart();
        updateTotalsUI();

        if (data.warning) {
            showToast(data.warning);
        }
    } catch (err) {
        showToast('Terjadi kesalahan koneksi.');
    }
}

function initShippingMap() {
    if (shippingMap || typeof L === 'undefined') return;

    const lat = Number(originCoords.lat || -6.2088);
    const lng = Number(originCoords.lng || 106.8456);

    shippingMap = L.map('shippingMap').setView([lat, lng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap',
        maxZoom: 19,
    }).addTo(shippingMap);

    shippingMarker = L.marker([lat, lng], { draggable: true }).addTo(shippingMap);

    const updateCoords = (pos) => {
        const rLat = Number(pos.lat).toFixed(6);
        const rLng = Number(pos.lng).toFixed(6);
        document.getElementById('coLatitude').value = rLat;
        document.getElementById('coLongitude').value = rLng;
        document.getElementById('mapCoordLabel').textContent = `Lat: ${rLat}, Lng: ${rLng}`;
    };

    shippingMarker.on('dragend', () => updateCoords(shippingMarker.getLatLng()));
    shippingMap.on('click', (e) => {
        shippingMarker.setLatLng(e.latlng);
        updateCoords(e.latlng);
    });
}

function locateCustomerGPS() {
    if (!navigator.geolocation) {
        showToast('Browser tidak mendukung GPS.');
        return;
    }
    showToast('Mencari titik lokasi GPS...');
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            const lat = Number(pos.coords.latitude.toFixed(6));
            const lng = Number(pos.coords.longitude.toFixed(6));
            document.getElementById('coLatitude').value = lat;
            document.getElementById('coLongitude').value = lng;
            document.getElementById('mapCoordLabel').textContent = `Lat: ${lat}, Lng: ${lng}`;
            if (shippingMap && shippingMarker) {
                shippingMap.setView([lat, lng], 16);
                shippingMarker.setLatLng([lat, lng]);
            }
            showToast('Titik lokasi GPS berhasil diperbarui!');
        },
        () => showToast('Izin lokasi ditolak. Silakan klik titik di peta.')
    );
}

function openSidebar(tab = 'checkout') {
    document.getElementById('drawerBackdrop').classList.add('open');
    document.getElementById('orderDrawer').classList.add('open');
    document.body.classList.add('drawer-open');
    switchDrawerTab(tab);
    renderSidebarCart();
    updateTotalsUI();
}

function closeSidebar() {
    document.getElementById('drawerBackdrop').classList.remove('open');
    document.getElementById('orderDrawer').classList.remove('open');
    document.body.classList.remove('drawer-open');
}

function switchDrawerTab(tab) {
    showDrawerError('');
    const isCheckout = tab === 'checkout';

    document.getElementById('tabCheckoutBtn').classList.toggle('active', isCheckout);
    document.getElementById('tabTrackBtn').classList.toggle('active', !isCheckout);
    document.getElementById('drawerCheckoutPane').style.display = isCheckout ? 'block' : 'none';
    document.getElementById('drawerTrackPane').style.display = isCheckout ? 'none' : 'block';
    document.getElementById('drawerFooter').style.display = isCheckout ? 'block' : 'none';
    document.getElementById('drawerTitle').textContent = isCheckout ? 'Konfirmasi Pesanan & Bayar' : 'Lacak Pesanan & Kurir';

    if (isCheckout) {
        goToSlide(currentSlide === 3 ? 1 : currentSlide, true);
        setTimeout(() => {
            initShippingMap();
            if (shippingMap) shippingMap.invalidateSize();
        }, 280);
    }
}

function validateSlide1() {
    if (!cartState.total_count || cartState.total_count <= 0) {
        return 'Keranjang masih kosong. Silakan pilih produk terlebih dahulu.';
    }
    if (!document.getElementById('coBuyerName').value.trim()) {
        return 'Mohon isi <strong>Nama Customer</strong> terlebih dahulu.';
    }
    if (!document.getElementById('coBuyerPhone').value.trim()) {
        return 'Mohon isi <strong>No. WhatsApp</strong> terlebih dahulu.';
    }
    if (!document.getElementById('coAddress').value.trim()) {
        return 'Mohon isi <strong>Alamat Pengiriman</strong> lengkap.';
    }
    if (!document.getElementById('coScheduleDate').value) {
        return 'Mohon pilih <strong>Tanggal Kirim</strong>.';
    }
    if (!selectedCourierCode) {
        return 'Mohon pilih kurir (<strong>GoSend</strong> / <strong>JNE</strong>).';
    }
    return null;
}

function goToSlide(slide, skipValidation = false) {
    if (!skipValidation && slide === 2) {
        const err = validateSlide1();
        if (err) {
            showDrawerError(err);
            return;
        }
    }

    showDrawerError('');
    currentSlide = slide;

    [1, 2, 3].forEach(i => {
        document.getElementById('checkoutSlide' + i).classList.toggle('active', i === slide);
        document.getElementById('footerSlide' + i).style.display = i === slide ? 'block' : 'none';
        const pill = document.getElementById('stepPill' + i);
        pill.classList.remove('active', 'done');
        if (i === slide) pill.classList.add('active');
        if (i < slide) pill.classList.add('done');
    });

    updateTotalsUI();
    document.getElementById('drawerBody').scrollTop = 0;

    if (slide === 1) {
        setTimeout(() => {
            initShippingMap();
            if (shippingMap) shippingMap.invalidateSize();
        }, 120);
    }
}

function handleProofSelected(input) {
    const file = input.files[0];
    const preview = document.getElementById('proofPreview');
    const label = document.getElementById('uploadLabel');

    if (!file) {
        label.textContent = 'Klik untuk pilih foto / PDF bukti transfer';
        preview.style.display = 'none';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        showDrawerError('Ukuran file maksimal 2 MB.');
        input.value = '';
        return;
    }

    showDrawerError('');
    label.textContent = 'File dipilih: ' + file.name;

    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.style.display = 'inline-block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}

async function submitCheckoutOrder() {
    const proofInput = document.getElementById('coPaymentProof');
    if (!proofInput.files || !proofInput.files[0]) {
        showDrawerError('Mohon upload <strong>Bukti Transfer Pembayaran</strong> terlebih dahulu.');
        return;
    }

    const scheduleDate = document.getElementById('coScheduleDate').value;
    const scheduleSlot = document.getElementById('coScheduleSlot').value;

    const formData = new FormData();
    formData.append('buyer_name', document.getElementById('coBuyerName').value.trim());
    formData.append('buyer_phone', document.getElementById('coBuyerPhone').value.trim());
    formData.append('shipping_address', document.getElementById('coAddress').value.trim());
    formData.append('latitude', document.getElementById('coLatitude').value);
    formData.append('longitude', document.getElementById('coLongitude').value);
    formData.append('delivery_schedule', `${scheduleDate} · ${scheduleSlot}`);
    formData.append('courier_code', selectedCourierCode);
    formData.append('notes', document.getElementById('coNotes').value.trim());
    formData.append('payment_proof', proofInput.files[0]);

    const btn = document.getElementById('btnSubmitOrder');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    showDrawerError('');

    try {
        const res = await fetch('{{ route('checkout.store') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: formData,
        });

        const data = await res.json();

        if (!res.ok) {
            const firstErrors = data.errors
                ? Object.values(data.errors).flat().join('<br>')
                : (data.message || 'Gagal menyimpan pesanan.');
            showDrawerError(firstErrors);
            return;
        }

        lastCreatedOrder = data.order;
        cartState = data.cart;

        document.querySelectorAll('[data-qty-for]').forEach(el => { el.textContent = '0'; });
        document.querySelectorAll('[data-subtotal-for]').forEach(el => { el.textContent = 'Rp 0'; });
        renderSidebarCart();
        updateTotalsUI();

        renderSuccessSlide(data.order);
        goToSlide(3, true);
        showToast('Pesanan & bukti bayar berhasil dikirim ke admin!');
    } catch (err) {
        showDrawerError('Terjadi kesalahan koneksi saat mengunggah pesanan.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Bukti Bayar';
    }
}

function renderSuccessSlide(order) {
    document.getElementById('successOrderNumber').textContent = order.order_number;
    document.getElementById('successWaLink').href = order.whatsapp_url;
    document.getElementById('successOrderDetails').innerHTML = renderOrderDetailHtml(order);
}

function openLatestInTrack() {
    switchDrawerTab('track');
    if (lastCreatedOrder) {
        document.getElementById('trackOrderInput').value = lastCreatedOrder.order_number;
        document.getElementById('trackingResult').innerHTML = renderOrderDetailHtml(lastCreatedOrder);
    }
}

async function trackOrder(orderNumberOverride = null) {
    const input = document.getElementById('trackOrderInput');
    const orderNumber = (orderNumberOverride || input.value || '').trim().toUpperCase();
    const container = document.getElementById('trackingResult');

    if (!orderNumber) {
        showDrawerError('Masukkan nomor pesanan terlebih dahulu.');
        return;
    }

    input.value = orderNumber;
    showDrawerError('');
    container.innerHTML = '<div class="card-box" style="text-align:center;color:#6b7280;"><i class="fas fa-spinner fa-spin"></i> Mencari pesanan...</div>';

    try {
        const res = await fetch(`{{ route('orders.track') }}?order_number=${encodeURIComponent(orderNumber)}`, {
            headers: { 'Accept': 'application/json' },
        });
        const data = await res.json();

        if (!res.ok) {
            container.innerHTML = '';
            showDrawerError(data.message || 'Pesanan tidak ditemukan.');
            return;
        }

        container.innerHTML = renderOrderDetailHtml(data);
    } catch (err) {
        container.innerHTML = '';
        showDrawerError('Gagal memuat data pelacakan pesanan.');
    }
}

function renderOrderDetailHtml(order) {
    const timelineHtml = (order.timeline || []).map(step => `
        <div class="timeline-step ${step.completed ? 'completed' : ''} ${step.current ? 'current' : ''}">
            <span class="timeline-dot">
                ${step.completed ? '<i class="fas fa-check"></i>' : ''}
            </span>
            <span>${escapeHtml(step.label)}</span>
        </div>
    `).join('');

    const itemsHtml = (order.items || []).map(item => `
        <div class="drawer-item">
            <div>
                <div class="drawer-item-name">${escapeHtml(item.name)}</div>
                <div class="drawer-item-sub">${item.quantity}x · ${escapeHtml(item.formatted_price)}</div>
            </div>
            <strong>${escapeHtml(item.formatted_subtotal)}</strong>
        </div>
    `).join('');

    const logoHtml = order.courier_logo_url
        ? `<img src="${escapeHtml(order.courier_logo_url)}" alt="${escapeHtml(order.courier_name)}" style="height:26px;">`
        : '';

    const mapsHtml = order.maps_url
        ? `<div style="margin-top:6px;"><a href="${escapeHtml(order.maps_url)}" target="_blank" style="color:#0057b8;font-weight:600;font-size:12px;"><i class="fas fa-map-pin"></i> Buka Titik Google Maps</a></div>`
        : '';

    const proofHtml = order.payment_proof_url
        ? `<div style="margin-top:8px;font-size:12px;">
               <i class="fas fa-file-image" style="color:#0057b8;"></i> Bukti bayar:
               <a href="${escapeHtml(order.payment_proof_url)}" target="_blank" style="color:#0057b8;font-weight:600;text-decoration:underline;">
                   ${escapeHtml(order.payment_proof_name || 'Lihat Bukti')}
               </a>
           </div>`
        : '';

    const resiHtml = order.tracking_number
        ? `<div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:8px 10px;margin-top:8px;font-size:12.5px;">
               <strong>No. Resi / Lacak:</strong> ${escapeHtml(order.tracking_number)}
           </div>`
        : `<div style="font-size:12px;color:#6b7280;margin-top:6px;">No. resi akan muncul setelah pesanan dikirim kurir.</div>`;

    return `
        <div class="card-box">
            <div class="card-box-title">
                <span>${escapeHtml(order.order_number)}</span>
                <span class="status-badge badge-${escapeHtml(order.payment_status_color)}">${escapeHtml(order.payment_status_label)}</span>
            </div>
            <div style="font-size:12px;color:#6b7280;margin-bottom:8px;">
                ${escapeHtml(order.buyer_name)} · ${escapeHtml(order.buyer_phone || '-')} · ${escapeHtml(order.created_at || '')}
            </div>
            <span class="status-badge badge-${escapeHtml(order.status_color)}">
                <i class="fas fa-truck"></i> ${escapeHtml(order.status_label)}
            </span>
            <div class="timeline">${timelineHtml}</div>
        </div>

        <div class="card-box">
            <div class="card-box-title">
                <span><i class="fas fa-truck-fast" style="color:#0057b8;"></i> Kurir &amp; Pengiriman</span>
                ${logoHtml}
            </div>
            <div style="font-size:13px;"><strong>${escapeHtml(order.courier_label)}</strong></div>
            <div style="font-size:12.5px;color:#4b5563;margin-top:2px;">Jadwal: ${escapeHtml(order.delivery_schedule || '-')}</div>
            ${order.shipping_address ? `<div style="font-size:12.5px;color:#4b5563;margin-top:4px;">Alamat: ${escapeHtml(order.shipping_address)}</div>` : ''}
            ${mapsHtml}
            ${resiHtml}
            ${proofHtml}
        </div>

        <div class="card-box">
            <div class="card-box-title"><span>Rincian Produk</span></div>
            ${itemsHtml}
            <div style="border-top:1px solid #e5e7eb;margin-top:10px;padding-top:10px;font-size:12.5px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                    <span>Subtotal</span><span>${escapeHtml(order.formatted_subtotal)}</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                    <span>Ongkir (${escapeHtml(order.courier_label)})</span><span>${escapeHtml(order.formatted_shipping_cost)}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:800;color:#0057b8;">
                    <span>Total</span><span>${escapeHtml(order.formatted_total)}</span>
                </div>
            </div>
        </div>
    `;
}

async function openArticle(slug) {
    try {
        const res = await fetch(`/articles/${encodeURIComponent(slug)}`, {
            headers: { 'Accept': 'application/json' },
        });
        if (!res.ok) return;
        const article = await res.json();

        document.getElementById('modalTitle').textContent = article.title;
        document.getElementById('modalDate').textContent = article.published_at || '';

        const body = document.getElementById('modalBody');
        body.innerHTML = '';

        if (article.image_url) {
            const img = document.createElement('img');
            img.src = article.image_url;
            img.alt = article.title;
            body.appendChild(img);
        }

        const contentDiv = document.createElement('div');
        contentDiv.innerHTML = article.content;
        body.appendChild(contentDiv);

        document.getElementById('articleModal').classList.add('active');
    } catch (err) {
        showToast('Gagal memuat artikel.');
    }
}

function closeArticleModal() {
    document.getElementById('articleModal').classList.remove('active');
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeArticleModal();
        closeSidebar();
    }
});

renderSidebarCart();
updateTotalsUI();

@if (request()->boolean('open_checkout'))
    openSidebar('checkout');
@elseif (request()->boolean('open_track'))
    openSidebar('track');
@endif
</script>
@endpush
