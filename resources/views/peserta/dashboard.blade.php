@extends('layouts.app')

@section('title', 'Dashboard')

@section('extra_styles')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);
        border-radius: 18px;
        padding: 28px 32px;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .welcome-banner::before {
        content: ''; position: absolute;
        top: -50%; right: -5%;
        width: 280px; height: 280px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .welcome-banner::after {
        content: ''; position: absolute;
        bottom: -40%; right: 10%;
        width: 180px; height: 180px;
        background: rgba(255,255,255,0.04);
        border-radius: 50%;
    }
    .welcome-banner h1 { color: #fff; font-size: 1.5rem; font-weight: 800; margin-bottom: 4px; position:relative;z-index:1; }
    .welcome-banner p  { color: rgba(255,255,255,0.75); margin: 0; font-size: 0.88rem; position:relative;z-index:1; }

    .alert-tagihan {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 10px;
        padding: 10px 16px;
        color: #fff;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
        z-index: 1;
    }
    .alert-tagihan a { color: #ffe082; font-weight: 700; }

    .tab-pills-wrapper {
        background: #f4f5f7;
        border-radius: 12px;
        padding: 5px;
        display: inline-flex;
        margin-bottom: 1.25rem;
    }
    .tab-pills-wrapper .nav-link {
        border-radius: 9px;
        padding: 8px 20px;
        font-weight: 700;
        font-size: 0.85rem;
        color: #8898aa;
        border: none;
        transition: all 0.2s;
    }
    .tab-pills-wrapper .nav-link.active {
        background: #fff !important;
        color: #5e72e4 !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }

    .event-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 4px 12px rgba(50,50,93,.07), 0 2px 6px rgba(0,0,0,.04);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: transform 0.25s, box-shadow 0.25s;
    }
    .event-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(94,114,228,.15);
    }
    .event-poster { height: 170px; object-fit: cover; width: 100%; }
    .event-poster-placeholder {
        height: 170px;
        background: linear-gradient(135deg, #e8ebfc, #d6dbf7);
        display: flex; align-items: center; justify-content: center;
    }
    .event-body { padding: 16px; flex-grow: 1; display: flex; flex-direction: column; }
    .event-name { color: #172b4d; font-weight: 700; font-size: 0.95rem; margin-bottom: 10px; line-height: 1.4; }
    .event-meta-row {
        display: flex; align-items: center; gap: 7px;
        font-size: 0.8rem; color: #8898aa; font-weight: 500; margin-bottom: 5px;
    }
    .event-footer {
        margin-top: auto; padding-top: 12px;
        border-top: 1px solid #f4f5f7;
        display: flex; justify-content: space-between; align-items: center;
    }
    .event-price { font-size: 1.1rem; font-weight: 800; color: #5e72e4; }
    .event-price-lbl { font-size: 0.68rem; color: #c0c8d8; font-weight: 600; text-transform: uppercase; margin-bottom: 2px; }
    .btn-beli {
        background: linear-gradient(135deg, #5e72e4, #825ee4);
        color: #fff; border: none; border-radius: 9px;
        padding: 7px 16px; font-size: 0.82rem; font-weight: 700;
        text-decoration: none; transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(94,114,228,.3);
    }
    .btn-beli:hover { color:#fff; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(94,114,228,.4); }

    .ticket-card {
        background: #fff; border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 4px 12px rgba(50,50,93,.07), 0 2px 6px rgba(0,0,0,.04);
        overflow: hidden; transition: box-shadow 0.2s;
    }
    .ticket-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,.08); }
    .ticket-card-inner { display: flex; align-items: stretch; min-height: 100px; }
    .ticket-strip { width: 5px; flex-shrink: 0; }
    .strip-lunas   { background: linear-gradient(180deg, #2dce89, #20a374); }
    .strip-menunggu{ background: linear-gradient(180deg, #11cdef, #0a9ab8); }
    .strip-ditolak { background: linear-gradient(180deg, #f5365c, #d01543); }
    .strip-belum   { background: linear-gradient(180deg, #fb6340, #e04a25); }
    .strip-dibatalkan { background: linear-gradient(180deg, #94a3b8, #64748b); }
    .ticket-icon-area {
        width: 74px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        background: #f8f9fe; border-right: 1px dashed #eef0f5;
    }
    .ticket-icon-circle {
        width: 46px; height: 46px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
    }
    .icon-lunas    { background: #d4f4e7; color: #0a7a4e; }
    .icon-menunggu { background: #d8f5fb; color: #0c6b85; }
    .icon-ditolak  { background: #fde3e8; color: #991b2e; }
    .icon-belum    { background: #fde8d8; color: #b84a16; }
    .ticket-content { flex: 1; padding: 14px 18px; display: flex; flex-direction: column; justify-content: center; }
    .ticket-event-name { font-weight: 700; font-size: 0.92rem; color: #172b4d; margin-bottom: 6px; line-height: 1.3; }
    .ticket-meta { display: flex; flex-wrap: wrap; gap: 10px; }
    .ticket-meta-item { display: flex; align-items: center; gap: 5px; font-size: 0.77rem; color: #8898aa; font-weight: 500; }
    .ticket-right {
        padding: 14px 18px; display: flex; flex-direction: column;
        align-items: flex-end; justify-content: space-between;
        flex-shrink: 0; min-width: 170px; border-left: 1px solid #f4f5f7;
    }
    .ticket-total-lbl { font-size: 0.68rem; color: #c0c8d8; font-weight: 600; text-transform: uppercase; }
    .ticket-total-val { font-size: 1rem; font-weight: 800; color: #172b4d; }
    .ticket-qty       { font-size: 0.75rem; color: #c0c8d8; }
    .badge-status { display: inline-flex; align-items: center; gap: 4px; border-radius: 8px; padding: 4px 10px; font-size: 0.72rem; font-weight: 700; }
    .badge-lunas    { background: #d4f4e7; color: #0a5c3a; }
    .badge-menunggu { background: #d8f5fb; color: #0c6b85; }
    .badge-ditolak  { background: #fde3e8; color: #7d1124; }
    .badge-belum    { background: #fde8d8; color: #b84a16; }
    .btn-eticket {
        display: inline-flex; align-items: center; gap: 5px;
        border-radius: 8px; padding: 5px 12px;
        font-size: 0.77rem; font-weight: 700; text-decoration: none;
        transition: all 0.2s; border: 1.5px solid #c7d2fc;
        color: #5e72e4; background: #e8ebfc;
    }
    .btn-eticket:hover { background: #5e72e4; color: #fff; border-color: #5e72e4; }
    .btn-eticket-disabled {
        display: inline-flex; align-items: center; gap: 5px;
        border-radius: 8px; padding: 5px 12px;
        font-size: 0.77rem; font-weight: 700;
        border: 1.5px solid #eef0f5; color: #c0c8d8; background: #f8f9fe; cursor: not-allowed;
    }
    .empty-state-box {
        background: #fff; border: 1.5px dashed #eef0f5;
        border-radius: 14px; padding: 50px 24px; text-align: center;
    }
    .empty-state-box .empty-icon { font-size: 3rem; color: #c7d2fc; display: block; margin-bottom: 14px; }
    .empty-state-box h5 { color: #172b4d; font-weight: 700; }
    .empty-state-box p  { color: #8898aa; font-size: 0.88rem; }
    @media (max-width: 576px) {
        .ticket-card-inner { flex-wrap: wrap; }
        .ticket-right { min-width: auto; width: 100%; flex-direction: row; align-items: center; border-left: none; border-top: 1px solid #f4f5f7; }
        .ticket-icon-area { width: 60px; }
    }
    .btn-hapus-tiket {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border-radius: 8px;
        padding: 4px 11px;
        font-size: 0.75rem;
        font-weight: 700;
        background: #fff0f0;
        color: #ef4444;
        border: 1.5px solid #fca5a5;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-hapus-tiket:hover {
        background: #ef4444;
        color: #fff;
        border-color: #ef4444;
    }
</style>
@endsection

@section('content')

{{-- Flash Messages --}}
@if(session('success'))
    <div class="alert alert-dismissible fade show rounded-4 border-0 mb-3 d-flex align-items-center gap-3"
         style="background:#f0fdf4; border:1.5px solid #86efac !important; color:#166534;" role="alert">
        <i class="bi bi-check-circle-fill fs-5" style="color:#16a34a;"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-dismissible fade show rounded-4 border-0 mb-3 d-flex align-items-center gap-3"
         style="background:#fef2f2; border:1.5px solid #fecaca !important; color:#991b1b;" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5" style="color:#ef4444;"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Welcome Banner --}}
<div class="welcome-banner">
    <div style="position:relative; z-index:1;">
        <h1>Halo, {{ Auth::user()->name }}! 👋</h1>
        <p>Temukan event menarik dan kelola tiket Anda di sini.</p>
    </div>
    @if($totalBelumBayar > 0)
    <div class="alert-tagihan">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            Anda punya <strong>{{ $totalBelumBayar }}</strong> tagihan tiket yang belum dibayar.
            <a href="{{ route('peserta.history') }}" style="color:#b45309; font-weight:700; margin-left:6px;">Bayar Sekarang →</a>
        </div>
    </div>
    @endif
</div>

{{-- Tabs --}}
<div class="tab-pills-wrapper">
    <ul class="nav" id="pills-tab" role="tablist" style="gap:0; margin:0; padding:0; list-style:none; display:flex;">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-events-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-events"
                    type="button" role="tab">
                <i class="bi bi-calendar2-event"></i> Event Tersedia
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-tickets-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-tickets"
                    type="button" role="tab">
                <i class="bi bi-ticket-perforated"></i> Tiket Saya
                @if($myOrders->count() > 0)
                    <span class="badge rounded-pill ms-1"
                          style="background:#eef2ff; color:#4f46e5; font-size:0.7rem;">
                        {{ $myOrders->count() }}
                    </span>
                @endif
            </button>
        </li>
    </ul>
</div>

{{-- Tab Content --}}
<div class="tab-content" id="pills-tabContent">

    {{-- ── Tab: Event Tersedia ── --}}
    <div class="tab-pane fade show active" id="pills-events" role="tabpanel">
        @if($events->count() > 0)
            <div class="row g-4">
                @foreach($events as $event)
                <div class="col-sm-6 col-lg-4">
                    <div class="event-card">
                        @if($event->poster_event)
                            <img src="{{ asset('storage/' . $event->poster_event) }}"
                                 class="event-poster" alt="{{ $event->nama_event }}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="event-poster-placeholder" style="display:none;">
                                <i class="bi bi-image" style="font-size:2.5rem; color:#a5b4fc;"></i>
                            </div>
                        @else
                            <div class="event-poster-placeholder">
                                <i class="bi bi-calendar-event" style="font-size:2.5rem; color:#a5b4fc;"></i>
                            </div>
                        @endif
                        <div class="event-body">
                            <div class="event-name">{{ $event->nama_event }}</div>
                            <div class="event-meta-row">
                                <i class="bi bi-calendar3" style="color:#6366f1;"></i>
                                {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y, H:i') }} WIB
                            </div>
                            <div class="event-meta-row">
                                <i class="bi bi-geo-alt-fill" style="color:#ef4444;"></i>
                                {{ Str::limit($event->lokasi, 40) }}
                            </div>
                            <div class="event-meta-row">
                                <i class="bi bi-people-fill" style="color:#10b981;"></i>
                                <span style="background:#f0fdf4; color:#16a34a; border:1px solid #86efac; border-radius:999px; padding:1px 10px; font-size:0.75rem; font-weight:700;">
                                    {{ $event->kuota_tiket }} Kursi
                                </span>
                            </div>
                            <div class="event-footer">
                                <div>
                                    <div class="event-price-lbl">Harga Tiket</div>
                                    <div class="event-price">Rp{{ number_format($event->harga_tiket, 0, ',', '.') }}</div>
                                </div>
                                <a href="{{ route('peserta.events.show', $event->id) }}" class="btn-beli">
                                    <i class="bi bi-cart-plus me-1"></i> Beli
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('peserta.events') }}" class="btn-beli" style="padding:10px 28px; font-size:0.95rem;">
                    Jelajahi Semua Event <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        @else
            <div class="empty-state-box">
                <i class="bi bi-calendar-x empty-icon"></i>
                <h5>Belum Ada Event Tersedia</h5>
                <p>Nantikan event-event menarik yang akan datang segera!</p>
            </div>
        @endif
    </div>

    {{-- ── Tab: Tiket Saya ── --}}
    <div class="tab-pane fade" id="pills-tickets" role="tabpanel">
        @if($myOrders->count() > 0)
            <div class="d-flex flex-column gap-3">
                @foreach($myOrders as $order)
                @php
                    $status = $order->status_pembayaran;
                    if ($status === 'Lunas') {
                        $strip = 'strip-lunas'; $iconCls = 'icon-lunas'; $badgeCls = 'badge-lunas';
                        $icon = 'bi-check-circle-fill'; $badgeText = 'Lunas';
                    } elseif ($status === 'Menunggu Konfirmasi') {
                        $strip = 'strip-menunggu'; $iconCls = 'icon-menunggu'; $badgeCls = 'badge-menunggu';
                        $icon = 'bi-hourglass-split'; $badgeText = 'Direview';
                    } elseif ($status === 'Ditolak') {
                        $strip = 'strip-ditolak'; $iconCls = 'icon-ditolak'; $badgeCls = 'badge-ditolak';
                        $icon = 'bi-x-circle-fill'; $badgeText = 'Ditolak';
                    } else {
                        $strip = 'strip-belum'; $iconCls = 'icon-belum'; $badgeCls = 'badge-belum';
                        $icon = 'bi-clock-history'; $badgeText = 'Belum Bayar';
                    }
                @endphp
                <div class="ticket-card">
                    <div class="ticket-card-inner">
                        {{-- Colored Strip --}}
                        <div class="ticket-strip {{ $strip }}"></div>

                        {{-- Icon Area --}}
                        <div class="ticket-icon-area">
                            <div class="ticket-icon-circle {{ $iconCls }}">
                                <i class="bi bi-ticket-perforated-fill"></i>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="ticket-content">
                            <div class="ticket-event-name">
                                {{ $order->event->nama_event ?? 'Event Telah Dihapus' }}
                            </div>
                            <div class="ticket-meta">
                                <div class="ticket-meta-item">
                                    <i class="bi bi-tag-fill"></i>
                                    Order #{{ $order->id }}
                                </div>
                                <div class="ticket-meta-item">
                                    <i class="bi bi-calendar2-check"></i>
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </div>
                                <div class="ticket-meta-item">
                                    <i class="bi bi-people-fill"></i>
                                    {{ $order->jumlah_tiket }} tiket · {{ $order->tipe_tiket ?? 'Reguler' }}
                                </div>
                            </div>
                        </div>

                        {{-- Right: Total + Status + Action --}}
                        <div class="ticket-right">
                            <div class="text-end mb-2">
                                <div class="ticket-total-lbl">Total</div>
                                <div class="ticket-total-val">
                                    Rp{{ number_format($order->total_harga ?? 0, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="text-end d-flex flex-column align-items-end gap-2">
                                <span class="badge-status {{ $badgeCls }}">
                                    <i class="bi {{ $icon }}"></i> {{ $badgeText }}
                                </span>

                                @if($status === 'Lunas')
                                    <a href="{{ route('peserta.ticket.download', $order->id) }}" class="btn-eticket">
                                        <i class="bi bi-download"></i> E-Ticket
                                    </a>
                                @else
                                    <span class="btn-eticket-disabled">
                                        <i class="bi bi-lock"></i> E-Ticket
                                    </span>
                                @endif

                                {{-- Tombol Hapus: muncul untuk semua status kecuali Menunggu Konfirmasi --}}
                                @if(in_array($status, ['Lunas', 'Dibatalkan', 'Belum Bayar', 'Ditolak']))
                                <form action="{{ route('peserta.ticket.delete', $order->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus tiket ini dari daftar Anda? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus-tiket">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4 text-center">
                <a href="{{ route('peserta.history') }}" class="btn-beli" style="padding:10px 28px; font-size:0.95rem;">
                    Lihat Semua Riwayat <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

        @else
            <div class="empty-state-box">
                <i class="bi bi-ticket-perforated empty-icon"></i>
                <h5>Belum Ada Tiket</h5>
                <p>Anda belum membeli tiket apapun. Cek event yang tersedia!</p>
                <button onclick="document.getElementById('pills-events-tab').click()"
                        class="btn-beli mt-3" style="padding:10px 24px;">
                    Lihat Event
                </button>
            </div>
        @endif
    </div>

</div>
@endsection
