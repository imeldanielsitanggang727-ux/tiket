@extends('layouts.app')

@section('title', 'Detail Event: ' . $event->nama_event)

@section('extra_styles')
<style>
    /* ── Banner ── */
    .event-banner {
        width: 100%;
        height: 360px;
        border-radius: 20px;
        overflow: hidden;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }
    .event-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .event-banner .no-image {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        color: #94a3b8;
    }

    /* ── Info Pills ── */
    .info-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        border-radius: 999px;
        padding: 6px 14px;
        color: #4338ca;
        font-size: 0.875rem;
        font-weight: 500;
        margin-right: 8px;
        margin-bottom: 8px;
    }
    .info-pill i { color: #6366f1; }

    /* ── Purchase Card (light) ── */
    .purchase-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 32px rgba(79,70,229,0.08);
        padding: 28px;
        position: sticky;
        top: 24px;
    }
    .purchase-card .section-label {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        margin-bottom: 10px;
    }

    /* ── Quantity Control ── */
    .qty-control {
        display: flex;
        align-items: center;
        border: 1.5px solid #c7d2fe;
        border-radius: 12px;
        overflow: hidden;
        background: #f8fafc;
    }
    .qty-btn {
        background: #eef2ff;
        border: none;
        color: #4f46e5;
        width: 48px;
        height: 48px;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s;
        flex-shrink: 0;
    }
    .qty-btn:hover:not(:disabled) { background: #c7d2fe; }
    .qty-btn:disabled { opacity: 0.4; cursor: not-allowed; }
    .qty-input {
        flex: 1;
        background: transparent !important;
        border: none !important;
        color: #0f172a !important;
        font-size: 1.15rem !important;
        font-weight: 700 !important;
        text-align: center;
        box-shadow: none !important;
        height: 48px;
        padding: 0 !important;
    }
    .qty-input:focus { outline: none; box-shadow: none !important; }

    /* ── Addon Items ── */
    .addon-item {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        user-select: none;
    }
    .addon-item:hover { background: #eef2ff; border-color: #c7d2fe; }
    .addon-item.selected {
        background: #eef2ff;
        border-color: #6366f1;
    }
    .addon-check { color: #cbd5e1; font-size: 1.1rem; transition: color 0.2s; }
    .addon-item.selected .addon-check { color: #6366f1; }
    .addon-name { color: #334155; font-weight: 500; font-size: 0.95rem; }
    .addon-price { color: #6366f1; font-weight: 700; font-size: 0.875rem; white-space: nowrap; }

    /* ── Payment Methods ── */
    .payment-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .payment-option input { display: none; }
    .payment-label {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        cursor: pointer;
        transition: all 0.2s;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 600;
        min-height: 44px;
    }
    .payment-label i { font-size: 1rem; color: #94a3b8; }
    .payment-option input:checked + .payment-label {
        background: #eef2ff;
        border-color: #6366f1;
        color: #4338ca;
    }
    .payment-option input:checked + .payment-label i { color: #6366f1; }

    /* ── Payment Info Box ── */
    .payment-info-box {
        display: none;
        background: #f0fdf4;
        border: 1.5px solid #86efac;
        border-radius: 14px;
        padding: 16px;
        margin-top: 12px;
    }
    .payment-info-box.show { display: block; }
    .payment-info-box .bank-name {
        font-weight: 700;
        color: #166534;
        font-size: 0.95rem;
        margin-bottom: 6px;
    }
    .payment-info-box .account-number {
        font-size: 1.4rem;
        font-weight: 800;
        color: #15803d;
        letter-spacing: 2px;
        margin-bottom: 4px;
    }
    .payment-info-box .account-name {
        font-size: 0.875rem;
        color: #166534;
    }
    .payment-info-box .copy-btn {
        background: #dcfce7;
        border: 1px solid #86efac;
        color: #166534;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s;
        margin-top: 8px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .payment-info-box .copy-btn:hover { background: #bbf7d0; }

    /* ── Price Summary ── */
    .price-summary {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
    }
    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 0.9rem;
        color: #334155;
    }
    .price-row .label { color: #64748b; }
    .price-row .value { font-weight: 600; color: #334155; }
    .price-row.total {
        margin-top: 10px;
        padding-top: 12px;
        border-top: 1.5px solid #e2e8f0;
        margin-bottom: 0;
    }
    .price-row.total .label { color: #0f172a; font-weight: 700; font-size: 1rem; }
    .price-row.total .value { color: #4f46e5; font-weight: 800; font-size: 1.3rem; }

    /* ── Submit Button ── */
    .btn-buy {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        border: none;
        color: white;
        font-weight: 700;
        padding: 15px;
        border-radius: 14px;
        font-size: 1.05rem;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(99,102,241,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .btn-buy:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(99,102,241,0.4); }
    .btn-buy:active { transform: translateY(0); }
    .btn-buy:disabled {
        background: #e2e8f0;
        color: #94a3b8;
        box-shadow: none;
        transform: none;
        cursor: not-allowed;
    }

    /* ── About Section ── */
    .about-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        padding: 28px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
    }
    .about-card h5 { color: #0f172a; font-weight: 700; }
    .about-card p  { color: #475569; line-height: 1.8; white-space: pre-line; }

    hr.divider-light { border-color: #e2e8f0; margin: 18px 0; }
</style>
@endsection

@section('content')

{{-- Back Link --}}
<div class="mb-4">
    <a href="{{ route('peserta.dashboard') }}" class="text-decoration-none d-inline-flex align-items-center gap-2"
       style="color: #6366f1; font-weight: 500;">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    {{-- ── Kolom Kiri: Detail Event ── --}}
    <div class="col-lg-7">

        {{-- Banner --}}
        <div class="event-banner">
            @if($event->poster_event)
                <img src="{{ asset('storage/' . $event->poster_event) }}"
                     alt="{{ $event->nama_event }}"
                     onerror="this.parentElement.innerHTML='<div class=\'no-image\'><i class=\'bi bi-image\' style=\'font-size:3rem\'></i><span>Gambar tidak tersedia</span></div>'">
            @else
                <div class="no-image">
                    <i class="bi bi-calendar-event" style="font-size: 3.5rem;"></i>
                    <span style="font-size:1rem; font-weight:600;">{{ $event->nama_event }}</span>
                </div>
            @endif
        </div>

        {{-- Judul & Info --}}
        <h1 class="fw-bold mb-3" style="color: #0f172a; font-size: 1.9rem; letter-spacing: -0.5px;">
            {{ $event->nama_event }}
        </h1>

        <div class="mb-4">
            <span class="info-pill">
                <i class="bi bi-calendar-event-fill"></i>
                {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('l, d F Y') }}
                &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($event->tanggal_event)->format('H:i') }} WIB
            </span>
            <span class="info-pill">
                <i class="bi bi-geo-alt-fill"></i>
                {{ $event->lokasi }}
            </span>
            <span class="info-pill" style="background:#f0fdf4; border-color:#86efac; color:#166534;">
                <i class="bi bi-people-fill" style="color:#16a34a;"></i>
                Sisa {{ $event->kuota_tiket }} Kursi
            </span>
        </div>

        {{-- Deskripsi --}}
        <div class="about-card">
            <h5 class="mb-3">
                <i class="bi bi-info-circle-fill me-2" style="color:#6366f1;"></i> Tentang Event
            </h5>
            <p class="mb-0">{{ $event->deskripsi }}</p>
        </div>
    </div>

    {{-- ── Kolom Kanan: Form Pembelian ── --}}
    <div class="col-lg-5">
        <div class="purchase-card">

            {{-- Harga --}}
            <div class="d-flex justify-content-between align-items-start mb-1">
                <div>
                    <div class="section-label">Harga Tiket</div>
                    <div style="color: #4f46e5; font-size: 2rem; font-weight: 800; line-height: 1.2;">
                        Mulai Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}
                    </div>
                </div>
                @if($event->kuota_tiket > 0)
                    <span class="badge rounded-pill px-3 py-2" style="background:#f0fdf4; color:#16a34a; border:1px solid #86efac; font-size:0.8rem;">
                        <i class="bi bi-check-circle-fill me-1"></i> Tersedia
                    </span>
                @else
                    <span class="badge rounded-pill px-3 py-2" style="background:#fef2f2; color:#dc2626; border:1px solid #fca5a5; font-size:0.8rem;">
                        <i class="bi bi-x-circle-fill me-1"></i> Habis
                    </span>
                @endif
            </div>

            <hr class="divider-light">

            <form action="{{ route('peserta.events.beli', $event->id) }}" method="POST" id="form-beli">
                @csrf

                {{-- ── 0. Tipe Tiket ── --}}
                <div class="mb-4">
                    <div class="section-label"><i class="bi bi-tags me-1"></i> Tipe Tiket</div>
                    <div class="d-flex flex-column gap-2">
                        <div class="ticket-type-item" onclick="selectTicketType('Reguler', {{ $event->harga_tiket }}, {{ $event->kuota_tiket }})">
                            <input class="d-none" type="radio" name="tipe_tiket" value="Reguler" id="tipe_Reguler" checked>
                            <label for="tipe_Reguler" class="w-100 d-flex justify-content-between align-items-center mb-0 p-3 rounded-3" style="border:1.5px solid #6366f1; background:#eef2ff; cursor:pointer;" id="label_Reguler">
                                <div>
                                    <div class="fw-bold" style="color:#4338ca;">Reguler</div>
                                    <div class="small text-muted" id="sisa_Reguler">Sisa {{ $event->kuota_tiket }} kursi</div>
                                </div>
                                <div class="fw-bold" style="color:#4f46e5;">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</div>
                            </label>
                        </div>
                        
                        @if($event->harga_tiket_vip)
                        <div class="ticket-type-item" onclick="selectTicketType('VIP', {{ $event->harga_tiket_vip }}, {{ $event->kuota_tiket_vip }})">
                            <input class="d-none" type="radio" name="tipe_tiket" value="VIP" id="tipe_VIP">
                            <label for="tipe_VIP" class="w-100 d-flex justify-content-between align-items-center mb-0 p-3 rounded-3" style="border:1.5px solid #e2e8f0; background:#f8fafc; cursor:pointer;" id="label_VIP">
                                <div>
                                    <div class="fw-bold" style="color:#334155;">VIP</div>
                                    <div class="small text-muted" id="sisa_VIP">Sisa {{ $event->kuota_tiket_vip }} kursi</div>
                                </div>
                                <div class="fw-bold" style="color:#64748b;">Rp {{ number_format($event->harga_tiket_vip, 0, ',', '.') }}</div>
                            </label>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- ── 1. Jumlah Tiket ── --}}
                <div class="mb-4">
                    <div class="section-label"><i class="bi bi-ticket-perforated me-1"></i> Jumlah Tiket</div>
                    <div class="qty-control">
                        <button type="button" class="qty-btn" id="btn-minus">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                        <input type="number"
                               class="qty-input form-control"
                               id="jumlah_tiket"
                               name="jumlah_tiket"
                               value="1"
                               min="1"
                               max="{{ min($event->kuota_tiket, 10) }}"
                               required>
                        <button type="button" class="qty-btn" id="btn-plus">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    <div class="mt-1" style="color:#94a3b8; font-size:0.78rem;">
                        Maks. 10 tiket · Sisa kuota tipe ini: <strong style="color:#334155;" id="dynamic_sisa">{{ $event->kuota_tiket }}</strong>
                    </div>
                    @error('jumlah_tiket')
                        <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- ── 2. Add-ons ── --}}
                @if(!empty($addonOptions))
                <div class="mb-4">
                    <div class="section-label"><i class="bi bi-gift me-1"></i> Opsi Tambahan (opsional)</div>
                    @foreach($addonOptions as $index => $addon)
                    <div class="addon-item" id="addon-wrapper-{{ $index }}"
                         onclick="toggleAddon('{{ $index }}', {{ $addon['harga'] }})">
                        <input class="d-none addon-checkbox"
                               type="checkbox"
                               name="opsi_tambahan[]"
                               value="{{ $addon['nama'] }}"
                               id="addon_{{ $index }}"
                               data-harga="{{ $addon['harga'] }}">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-circle addon-check" id="icon-addon-{{ $index }}"></i>
                            <span class="addon-name">{{ $addon['nama'] }}</span>
                        </div>
                        <span class="addon-price">+ Rp {{ number_format($addon['harga'], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- ── 3. Metode Pembayaran ── --}}
                <div class="mb-2">
                    <div class="section-label"><i class="bi bi-credit-card me-1"></i> Metode Pembayaran</div>
                    <div class="payment-grid">
                        @php
                            $paymentMethods = [
                                ['id' => 'bca',     'nama' => 'Transfer BCA',     'icon' => 'bi-bank',        'rek' => '1234567890',   'an' => 'Panitia 4TIA'],
                                ['id' => 'mandiri', 'nama' => 'Transfer Mandiri', 'icon' => 'bi-bank2',       'rek' => '0987654321',   'an' => 'Panitia 4TIA'],
                                ['id' => 'gopay',   'nama' => 'GoPay',            'icon' => 'bi-wallet2',     'rek' => '0812-3456-7890','an' => 'Panitia 4TIA'],
                                ['id' => 'ovo',     'nama' => 'OVO',              'icon' => 'bi-wallet',      'rek' => '0812-3456-7890','an' => 'Panitia 4TIA'],
                                ['id' => 'qris',    'nama' => 'QRIS',             'icon' => 'bi-qr-code-scan','rek' => 'Scan QR di kasir','an' => 'Panitia 4TIA'],
                            ];
                        @endphp
                        @foreach($paymentMethods as $method)
                        <div class="payment-option">
                            <input type="radio"
                                   name="metode_pembayaran"
                                   id="payment_{{ $method['id'] }}"
                                   value="{{ $method['nama'] }}"
                                   data-rek="{{ $method['rek'] }}"
                                   data-an="{{ $method['an'] }}"
                                   data-bank="{{ $method['nama'] }}"
                                   required>
                            <label class="payment-label" for="payment_{{ $method['id'] }}">
                                <i class="bi {{ $method['icon'] }}"></i>
                                {{ $method['nama'] }}
                            </label>
                        </div>
                        @endforeach
                    </div>

                    {{-- Kotak Instruksi Pembayaran --}}
                    <div class="payment-info-box" id="payment-info-box">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-info-circle-fill" style="color:#16a34a; font-size:1rem;"></i>
                            <span style="font-weight:700; color:#166534; font-size:0.9rem;">Instruksi Pembayaran</span>
                        </div>
                        <div style="color:#166534; font-size:0.85rem; margin-bottom:10px;">
                            Silakan transfer ke nomor rekening berikut:
                        </div>
                        <div class="bank-name" id="info-bank"></div>
                        <div class="account-number" id="info-rek"></div>
                        <div class="account-name">a/n <span id="info-an"></span></div>
                        <button type="button" class="copy-btn" id="btn-copy-rek" onclick="copyRek()">
                            <i class="bi bi-clipboard"></i> Salin Nomor
                        </button>
                        <div style="margin-top:12px; padding-top:10px; border-top:1px dashed #86efac; color:#166534; font-size:0.8rem; line-height:1.6;">
                            <i class="bi bi-exclamation-triangle-fill me-1" style="color:#f59e0b;"></i>
                            Setelah transfer, harap upload <strong>bukti pembayaran</strong> di halaman <em>Tiket Saya</em> agar panitia bisa mengkonfirmasi pembelian Anda.
                        </div>
                    </div>

                    @error('metode_pembayaran')
                        <div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                <hr class="divider-light">

                {{-- ── 4. Kode Voucher ── --}}
                <div class="mb-4">
                    <div class="section-label"><i class="bi bi-ticket-perforated me-1"></i> Kode Promo / Voucher <span style="color:#94a3b8; font-weight:400;">(opsional)</span></div>
                    <div class="d-flex gap-2">
                        <input type="text" id="voucher_input" class="form-control text-uppercase fw-bold"
                               placeholder="Masukkan kode voucher..."
                               style="border:1.5px solid #c7d2fe; border-radius:10px; padding:10px 14px; font-family:monospace; letter-spacing:1px; font-size:0.9rem; flex:1;">
                        <button type="button" onclick="cekVoucher()"
                                style="background:linear-gradient(135deg,#4f46e5,#6366f1); color:#fff; border:none; padding:10px 18px; border-radius:10px; font-weight:700; font-size:0.85rem; cursor:pointer; white-space:nowrap;">
                            <i class="bi bi-search me-1"></i> Pakai
                        </button>
                    </div>
                    <input type="hidden" id="voucher_kode" name="voucher_kode" value="">
                    <div id="voucher-result" class="mt-2" style="font-size:0.82rem; font-weight:600;"></div>
                </div>

                {{-- ── 5. Ringkasan Harga ── --}}
                <div class="price-summary mb-4">
                    <div class="price-row">
                        <span class="label">Harga Tiket (<span id="qty-label">1</span>x)</span>
                        <span class="value" id="subtotal-tiket">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-row">
                        <span class="label">Add-ons</span>
                        <span class="value" id="subtotal-addons">Rp 0</span>
                    </div>
                    <div class="price-row" id="row-diskon" style="display:none;">
                        <span class="label" style="color:#16a34a;"><i class="bi bi-tag-fill me-1"></i> Diskon Voucher</span>
                        <span class="value" id="subtotal-diskon" style="color:#16a34a;">- Rp 0</span>
                    </div>
                    <div class="price-row total">
                        <span class="label">Total Harga</span>
                        <span class="value" id="total-harga">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- ── 5. Tombol Beli ── --}}
                @if($event->kuota_tiket > 0)
                    <button type="submit" class="btn-buy" id="btn-submit">
                        <i class="bi bi-cart-check-fill"></i> Beli Tiket Sekarang
                    </button>
                @else
                    <button type="button" class="btn-buy" disabled>
                        <i class="bi bi-x-circle-fill"></i> Tiket Habis
                    </button>
                @endif

            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let basePrice   = {{ $event->harga_tiket }};
let maxQty      = {{ min($event->kuota_tiket, 10) }};

document.addEventListener('DOMContentLoaded', function () {
    const inputJumlah = document.getElementById('jumlah_tiket');
    const btnMinus    = document.getElementById('btn-minus');
    const btnPlus     = document.getElementById('btn-plus');

    const elSubTiket  = document.getElementById('subtotal-tiket');
    const elSubAddons = document.getElementById('subtotal-addons');
    const elTotal     = document.getElementById('total-harga');
    const elQtyLabel  = document.getElementById('qty-label');

    const fmt = n => 'Rp ' + n.toLocaleString('id-ID');

    // ── Hitung ulang total ──────────────────────────────────
    function recalculate() {
        const qty = parseInt(inputJumlah.value) || 1;
        let addonTotal = 0;
        document.querySelectorAll('.addon-checkbox').forEach(cb => {
            if (cb.checked) addonTotal += parseInt(cb.dataset.harga);
        });
        const subtotal = basePrice * qty + addonTotal;
        const diskon   = window.activeDiskon ? window.activeDiskon(subtotal) : 0;
        const total    = Math.max(0, subtotal - diskon);

        elQtyLabel.textContent  = qty;
        elSubTiket.textContent  = fmt(basePrice * qty);
        elSubAddons.textContent = fmt(addonTotal);

        const rowDiskon = document.getElementById('row-diskon');
        const elDiskon  = document.getElementById('subtotal-diskon');
        if (diskon > 0) {
            rowDiskon.style.display = '';
            elDiskon.textContent = '- ' + fmt(diskon);
        } else {
            rowDiskon.style.display = 'none';
        }

        elTotal.textContent = fmt(total);
        btnMinus.disabled = qty <= 1;
        btnPlus.disabled  = qty >= maxQty;
    }

    // ── Tombol – / + ───────────────────────────────────────
    btnMinus.addEventListener('click', () => {
        let v = parseInt(inputJumlah.value) || 1;
        if (v > 1) { inputJumlah.value = v - 1; recalculate(); }
    });
    btnPlus.addEventListener('click', () => {
        let v = parseInt(inputJumlah.value) || 1;
        if (v < maxQty) { inputJumlah.value = v + 1; recalculate(); }
    });
    inputJumlah.addEventListener('input', () => {
        let v = parseInt(inputJumlah.value);
        if (isNaN(v) || v < 1) v = 1;
        if (v > maxQty) v = maxQty;
        inputJumlah.value = v;
        recalculate();
    });

    // ── Metode Pembayaran → tampilkan instruksi ─────────────
    const infoBox = document.getElementById('payment-info-box');
    const infoBank = document.getElementById('info-bank');
    const infoRek  = document.getElementById('info-rek');
    const infoAn   = document.getElementById('info-an');

    document.querySelectorAll('input[name="metode_pembayaran"]').forEach(radio => {
        radio.addEventListener('change', function () {
            infoBank.textContent = this.dataset.bank;
            infoRek.textContent  = this.dataset.rek;
            infoAn.textContent   = this.dataset.an;
            infoBox.classList.add('show');
        });
    });

    // ── Form submit ─────────────────────────────────────────
    document.getElementById('form-beli').addEventListener('submit', function () {
        const btn = document.getElementById('btn-submit');
        if (!btn) return;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Memproses...';
        btn.disabled = true;
    });

    recalculate();
});

// ── Salin nomor rekening ─────────────────────────────────────
function toggleAddon(index, harga) {
    const cb      = document.getElementById('addon_' + index);
    const wrapper = document.getElementById('addon-wrapper-' + index);
    const icon    = document.getElementById('icon-addon-' + index);
    cb.checked = !cb.checked;
    if (cb.checked) {
        wrapper.classList.add('selected');
        icon.className = 'bi bi-check-circle-fill addon-check';
    } else {
        wrapper.classList.remove('selected');
        icon.className = 'bi bi-circle addon-check';
    }
    // recalculate via event
    let addonTotal = 0;
    document.querySelectorAll('.addon-checkbox').forEach(c => {
        if (c.checked) addonTotal += parseInt(c.dataset.harga);
    });
    const qty = parseInt(document.getElementById('jumlah_tiket').value) || 1;
    const fmt = n => 'Rp ' + n.toLocaleString('id-ID');
    const subtotal = basePrice * qty + addonTotal;
    const diskon   = window.activeDiskon ? window.activeDiskon(subtotal) : 0;
    document.getElementById('subtotal-addons').textContent = fmt(addonTotal);
    document.getElementById('total-harga').textContent = fmt(Math.max(0, subtotal - diskon));
    const rowD = document.getElementById('row-diskon');
    const elD  = document.getElementById('subtotal-diskon');
    if (diskon > 0) { rowD.style.display = ''; elD.textContent = '- ' + fmt(diskon); }
    else { rowD.style.display = 'none'; }
}

window.selectTicketType = function(type, price, quota) {
    basePrice = price;
    maxQty = Math.min(quota, 10);
    
    // Reset inputs
    document.getElementById('jumlah_tiket').value = 1;
    document.getElementById('dynamic_sisa').textContent = quota;
    
    // Style radio labels
    const isVip = (type === 'VIP');
    document.getElementById('tipe_Reguler').checked = !isVip;
    if(document.getElementById('tipe_VIP')) {
        document.getElementById('tipe_VIP').checked = isVip;
    }
    
    const labelR = document.getElementById('label_Reguler');
    if(!isVip) {
        labelR.style.border = '1.5px solid #6366f1'; labelR.style.background = '#eef2ff';
        labelR.querySelector('.fw-bold').style.color = '#4338ca';
        labelR.querySelectorAll('.fw-bold')[1].style.color = '#4f46e5';
    } else {
        labelR.style.border = '1.5px solid #e2e8f0'; labelR.style.background = '#f8fafc';
        labelR.querySelector('.fw-bold').style.color = '#334155';
        labelR.querySelectorAll('.fw-bold')[1].style.color = '#64748b';
    }
    
    const labelV = document.getElementById('label_VIP');
    if(labelV) {
        if(isVip) {
            labelV.style.border = '1.5px solid #f59e0b'; labelV.style.background = '#fef3c7';
            labelV.querySelector('.fw-bold').style.color = '#b45309';
            labelV.querySelectorAll('.fw-bold')[1].style.color = '#d97706';
        } else {
            labelV.style.border = '1.5px solid #e2e8f0'; labelV.style.background = '#f8fafc';
            labelV.querySelector('.fw-bold').style.color = '#334155';
            labelV.querySelectorAll('.fw-bold')[1].style.color = '#64748b';
        }
    }
    
    // Trigger input recalculate
    document.getElementById('jumlah_tiket').dispatchEvent(new Event('input'));
}

function copyRek() {
    const rek = document.getElementById('info-rek').textContent.trim();
    navigator.clipboard.writeText(rek).then(() => {
        const btn = document.getElementById('btn-copy-rek');
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Tersalin!';
        setTimeout(() => {
            btn.innerHTML = '<i class="bi bi-clipboard"></i> Salin Nomor';
        }, 2000);
    });
}

// ── Voucher AJAX ────────────────────────────────────────────
window.activeDiskon = null;

function cekVoucher() {
    const kode  = document.getElementById('voucher_input').value.trim();
    const res   = document.getElementById('voucher-result');
    const hidKode = document.getElementById('voucher_kode');
    if (!kode) { res.innerHTML = '<span style="color:#ef4444;">Masukkan kode voucher terlebih dahulu.</span>'; return; }
    res.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memeriksa...';
    fetch("{{ route('peserta.voucher.check') }}", {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({ kode: kode, event_id: {{ $event->id }} })
    })
    .then(r => r.json())
    .then(data => {
        if (data.valid) {
            hidKode.value = kode;
            const tipe  = data.tipe_diskon;
            const nilai = data.nilai_diskon;
            window.activeDiskon = function(subtotal) {
                if (tipe === 'persentase') return Math.round(subtotal * nilai / 100);
                return Math.min(nilai, subtotal);
            };
            res.innerHTML = '<span style="color:#16a34a;"><i class="bi bi-check-circle-fill me-1"></i>' + data.message + '</span>';
            // Trigger recalculate
            document.getElementById('jumlah_tiket').dispatchEvent(new Event('input'));
        } else {
            hidKode.value = '';
            window.activeDiskon = null;
            res.innerHTML = '<span style="color:#ef4444;"><i class="bi bi-x-circle-fill me-1"></i>' + data.message + '</span>';
            document.getElementById('jumlah_tiket').dispatchEvent(new Event('input'));
        }
    })
    .catch(() => {
        res.innerHTML = '<span style="color:#ef4444;">Gagal terhubung ke server.</span>';
    });
}
</script>
@endsection
