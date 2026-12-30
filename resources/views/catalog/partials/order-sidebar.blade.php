<div id="drawerBackdrop" class="drawer-backdrop" onclick="closeSidebar()"></div>

<aside id="orderDrawer" class="order-drawer" aria-label="Sidebar Checkout dan Lacak Pesanan">
    <div class="drawer-header">
        <div class="drawer-header-top">
            <h2><i class="fas fa-bag-shopping"></i> <span id="drawerTitle">Konfirmasi Pesanan</span></h2>
            <button type="button" class="drawer-close" onclick="closeSidebar()" aria-label="Tutup sidebar">&times;</button>
        </div>
        <div class="drawer-tabs">
            <button type="button" id="tabCheckoutBtn" class="drawer-tab active" onclick="switchDrawerTab('checkout')">
                <i class="fas fa-cash-register"></i> Checkout &amp; Bayar
            </button>
            <button type="button" id="tabTrackBtn" class="drawer-tab" onclick="switchDrawerTab('track')">
                <i class="fas fa-truck-fast"></i> Lacak &amp; Kurir
            </button>
        </div>
    </div>

    <div class="drawer-body" id="drawerBody">
        <div id="drawerError" class="drawer-error"></div>

        <!-- ===================== TAB CHECKOUT ===================== -->
        <div id="drawerCheckoutPane">
            <div class="step-indicator">
                <div class="step-pill active" id="stepPill1">1. Pesanan &amp; Kurir</div>
                <div class="step-pill" id="stepPill2">2. Transfer &amp; Bukti</div>
                <div class="step-pill" id="stepPill3">3. Selesai</div>
            </div>

            <!-- SLIDE 1: KONFIRMASI PESANAN, ALAMAT, MAPS, JADWAL, KURIR -->
            <div class="slide-panel active" id="checkoutSlide1">
                <div class="card-box">
                    <div class="card-box-title">
                        <span><i class="fas fa-box-open" style="color:#0057b8;"></i> Pastikan Pesanan Anda</span>
                        <span id="sidebarItemBadge" style="font-size:12px;color:#0057b8;">{{ $cart['total_count'] }} item</span>
                    </div>
                    <div id="sidebarCartItems"></div>
                </div>

                <div class="card-box">
                    <div class="card-box-title">
                        <span><i class="fas fa-user" style="color:#0057b8;"></i> Data Customer &amp; Alamat</span>
                    </div>
                    <div class="form-group">
                        <label for="coBuyerName">Nama Customer *</label>
                        <input type="text" id="coBuyerName" placeholder="Nama lengkap / nama toko">
                    </div>
                    <div class="form-group">
                        <label for="coBuyerPhone">No. WhatsApp *</label>
                        <input type="text" id="coBuyerPhone" placeholder="Contoh: 081234567890">
                    </div>
                    <div class="form-group">
                        <label for="coAddress">Alamat Pengiriman Lengkap *</label>
                        <textarea id="coAddress" rows="2" placeholder="Nama jalan, nomor, RT/RW, kelurahan, kota, patokan..."></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Titik Lokasi Maps (Klik / geser pin)</label>
                        <div id="shippingMap"></div>
                        <div class="map-meta">
                            <span id="mapCoordLabel">Lat: {{ $origin['lat'] ?? -6.2088 }}, Lng: {{ $origin['lng'] ?? 106.8456 }}</span>
                            <button type="button" class="gps-btn" onclick="locateCustomerGPS()">
                                <i class="fas fa-location-crosshairs"></i> Lokasi Saya
                            </button>
                        </div>
                        <input type="hidden" id="coLatitude" value="{{ $origin['lat'] ?? -6.2088 }}">
                        <input type="hidden" id="coLongitude" value="{{ $origin['lng'] ?? 106.8456 }}">
                    </div>
                </div>

                <div class="card-box">
                    <div class="card-box-title">
                        <span><i class="fas fa-calendar-check" style="color:#0057b8;"></i> Jadwal Kirim</span>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="coScheduleDate">Tanggal Kirim *</label>
                            <input type="date" id="coScheduleDate" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="coScheduleSlot">Jam / Sesi *</label>
                            <select id="coScheduleSlot">
                                <option value="Secepatnya (Instant)">Secepatnya (Instant)</option>
                                <option value="Pagi (09:00–12:00)" selected>Pagi (09:00–12:00)</option>
                                <option value="Siang (12:00–15:00)">Siang (12:00–15:00)</option>
                                <option value="Sore (15:00–17:00)">Sore (15:00–17:00)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-box">
                    <div class="card-box-title">
                        <span><i class="fas fa-truck" style="color:#0057b8;"></i> Estimasi Harga Kurir</span>
                        <span style="font-size:11px;color:#6b7280;">Estimasi</span>
                    </div>
                    <div class="courier-grid" id="courierGrid">
                        @foreach ($couriers as $index => $courier)
                            <div class="courier-card {{ $index === 0 ? 'selected' : '' }}"
                                 data-code="{{ $courier['code'] }}"
                                 data-cost="{{ $courier['cost'] }}"
                                 data-label="{{ $courier['courier'] }} {{ $courier['service'] }}"
                                 onclick="selectCourier('{{ $courier['code'] }}')">
                                <img src="{{ asset($courier['logo']) }}" alt="{{ $courier['courier'] }}" class="courier-logo">
                                <span class="courier-zone {{ $courier['zone'] === 'Dalam Kota' ? 'in-city' : 'out-city' }}">
                                    {{ $courier['zone'] }}
                                </span>
                                <div class="courier-service">{{ $courier['courier'] }} {{ $courier['service'] }}</div>
                                <div class="courier-eta">{{ $courier['eta'] }}</div>
                                <div class="courier-price">Rp {{ number_format($courier['cost'], 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card-box">
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="coNotes">Catatan Tambahan (Opsional)</label>
                        <textarea id="coNotes" rows="2" placeholder="Contoh: minta dus ekstra, ukuran core label, dll..."></textarea>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2: REKENING BCA & UPLOAD BUKTI BAYAR -->
            <div class="slide-panel" id="checkoutSlide2">
                <div class="card-box">
                    <div class="card-box-title">
                        <span><i class="fas fa-receipt" style="color:#0057b8;"></i> Ringkasan Tagihan</span>
                        <button type="button" class="copy-btn-dark" onclick="copyText(String(getGrandTotal()), 'Nominal pembayaran disalin!')">
                            <i class="fas fa-copy"></i> Salin Nominal
                        </button>
                    </div>
                    <div style="font-size:13px;color:#4b5563;display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span>Subtotal Produk</span>
                        <strong id="paySubtotalText">Rp 0</strong>
                    </div>
                    <div style="font-size:13px;color:#4b5563;display:flex;justify-content:space-between;margin-bottom:8px;">
                        <span>Ongkir Estimasi (<span id="payCourierName">-</span>)</span>
                        <strong id="payShippingText">Rp 0</strong>
                    </div>
                    <div style="border-top:1px solid #e5e7eb;padding-top:8px;display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-weight:700;font-size:13.5px;">Total Transfer</span>
                        <strong id="payGrandTotalText" style="font-size:20px;color:#0057b8;">Rp 0</strong>
                    </div>
                </div>

                <div class="bank-card">
                    <div class="bank-card-top">
                        <img src="{{ asset('images/bank-bca.svg') }}" alt="BCA" style="height:28px;border-radius:5px;">
                        <button type="button" class="copy-btn" onclick="copyText('{{ $bank['account_number'] ?? '009-3333-095' }}', 'No. Rekening BCA disalin!')">
                            <i class="fas fa-copy"></i> Salin No. Rek
                        </button>
                    </div>
                    <div style="font-size:12px;opacity:0.85;">Transfer ke Rekening {{ $bank['name'] ?? 'BCA' }}</div>
                    <div class="bank-account-number">{{ $bank['account_number'] ?? '009-3333-095' }}</div>
                    <div style="font-size:14px;font-weight:600;">a/n {{ $bank['holder'] ?? 'PT. Pilar Cerah Sejahtera' }}</div>
                </div>

                <div class="card-box">
                    <div class="card-box-title">
                        <span><i class="fas fa-cloud-arrow-up" style="color:#0057b8;"></i> Upload Bukti Bayar *</span>
                    </div>
                    <div class="upload-zone" onclick="document.getElementById('coPaymentProof').click()">
                        <i class="fas fa-file-arrow-up" style="font-size:30px;color:#0057b8;margin-bottom:6px;"></i>
                        <div style="font-size:13.5px;font-weight:600;color:#111827;" id="uploadLabel">Klik untuk pilih foto / PDF bukti transfer</div>
                        <div style="font-size:11.5px;color:#6b7280;margin-top:4px;">Format: JPG, PNG, WEBP, atau PDF (maks. 2 MB) · Tersimpan aman sebagai file</div>
                        <input type="file" id="coPaymentProof" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*" style="display:none;" onchange="handleProofSelected(this)">
                        <img id="proofPreview" class="upload-preview" alt="Preview bukti bayar">
                    </div>
                </div>

                <div style="font-size:12px;color:#6b7280;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:10px 12px;">
                    <i class="fas fa-shield-check" style="color:#16a34a;"></i>
                    Setelah bukti bayar dikirim, pesanan otomatis masuk ke <strong>Admin Panel Filament</strong> kami untuk diverifikasi dan dijadwalkan pengiriman.
                </div>
            </div>

            <!-- SLIDE 3: SUKSES -->
            <div class="slide-panel" id="checkoutSlide3">
                <div class="card-box" style="text-align:center;padding:22px 16px;">
                    <div style="width:58px;height:58px;border-radius:50%;background:#dcfce7;color:#16a34a;display:inline-flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:10px;">
                        <i class="fas fa-check"></i>
                    </div>
                    <h3 style="font-size:18px;margin-bottom:4px;">Pesanan &amp; Bukti Bayar Diterima!</h3>
                    <p style="font-size:13px;color:#6b7280;margin-bottom:10px;">No. Pesanan Anda:</p>
                    <div id="successOrderNumber" style="font-size:20px;font-weight:800;color:#0057b8;margin-bottom:8px;">-</div>
                    <span class="status-badge badge-warning"><i class="fas fa-clock"></i> Menunggu Verifikasi Admin</span>
                </div>
                <div id="successOrderDetails"></div>
            </div>
        </div>

        <!-- ===================== TAB LACAK PESANAN & KURIR ===================== -->
        <div id="drawerTrackPane" style="display:none;">
            <div class="card-box">
                <div class="card-box-title">
                    <span><i class="fas fa-magnifying-glass-location" style="color:#0057b8;"></i> Lacak Pesanan &amp; Kurir</span>
                </div>
                <div style="display:flex;gap:8px;">
                    <input type="text" id="trackOrderInput" placeholder="Masukkan No. Pesanan (cth: XCR-20261229-0001)" style="flex:1;padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;">
                    <button type="button" class="btn-primary" style="padding:9px 16px;" onclick="trackOrder()">Lacak</button>
                </div>

                @if ($recentOrders->isNotEmpty())
                    <div style="margin-top:12px;">
                        <div style="font-size:11.5px;color:#6b7280;margin-bottom:6px;">Pesanan terbaru Anda:</div>
                        @foreach ($recentOrders as $ro)
                            <button type="button" class="recent-order-chip" onclick="trackOrder('{{ $ro->order_number }}')">
                                <div>
                                    <strong>{{ $ro->order_number }}</strong>
                                    <div style="font-size:11px;color:#6b7280;">{{ $ro->courier_label }} · Rp {{ number_format($ro->total_amount, 0, ',', '.') }}</div>
                                </div>
                                <span class="status-badge badge-{{ \App\Models\Order::statusColors()[$ro->status] ?? 'gray' }}">
                                    {{ \App\Models\Order::statusOptions()[$ro->status] ?? $ro->status }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div id="trackingResult"></div>
        </div>
    </div>

    <!-- STICKY BOTTOM NAVBAR SIDEBAR -->
    <div class="drawer-footer" id="drawerFooter">
        <!-- Footer Slide 1 -->
        <div id="footerSlide1">
            <div class="footer-total-row">
                <div>
                    <div class="footer-breakdown">
                        Item <span id="ftSubtotal">Rp 0</span> + Ongkir <span id="ftShipping">Rp 0</span>
                    </div>
                    <div style="font-size:12px;color:#374151;font-weight:600;">Total Pembayaran</div>
                </div>
                <div class="footer-grand-total" id="ftGrandTotal">Rp 0</div>
            </div>
            <button type="button" class="btn-primary" id="btnGoToPay" style="width:100%;padding:12px;font-size:15px;" onclick="goToSlide(2)">
                Bayar <i class="fas fa-arrow-right"></i>
            </button>
        </div>

        <!-- Footer Slide 2 -->
        <div id="footerSlide2" style="display:none;">
            <div class="footer-total-row">
                <div style="font-size:12.5px;color:#374151;">Total Transfer BCA</div>
                <div class="footer-grand-total" id="ftSlide2Total">Rp 0</div>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="button" class="btn-secondary" onclick="goToSlide(1)">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
                <button type="button" class="btn-wa" id="btnSubmitOrder" style="flex:1;" onclick="submitCheckoutOrder()">
                    <i class="fas fa-paper-plane"></i> Kirim Bukti Bayar
                </button>
            </div>
        </div>

        <!-- Footer Slide 3 -->
        <div id="footerSlide3" style="display:none;">
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a id="successWaLink" href="#" target="_blank" rel="noopener" class="btn-wa" style="flex:1;">
                    <i class="fab fa-whatsapp"></i> Chat WA Admin
                </a>
                <button type="button" class="btn-primary" style="flex:1;" onclick="openLatestInTrack()">
                    <i class="fas fa-truck-fast"></i> Lacak Kurir
                </button>
            </div>
        </div>
    </div>
</aside>
