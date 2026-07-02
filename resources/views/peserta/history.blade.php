@extends('layouts.app')

@section('title', 'Riwayat Pembelian')

@section('extra_styles')
<style>
    /* ── Page Hero ── */
    .history-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 24px;
        padding: 36px 36px 32px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .history-hero::before {
        content: '';
        position: absolute;
        top: -50%; right: -10%;
        width: 320px; height: 320px;
        background: rgba(255,255,255,0.07);
        border-radius: 50%;
    }
    .history-hero h1 { color: #fff; font-size: 1.9rem; font-weight: 800; margin-bottom: 4px; position: relative; }
    .history-hero p  { color: rgba(255,255,255,0.8); margin: 0; font-size: 0.95rem; position: relative; }

    /* ── Ticket Card ── */
    .ticket-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        overflow: hidden;
        transition: box-shadow 0.2s, border-color 0.2s;
        margin-bottom: 16px;
    }
    .ticket-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,0.09); border-color: #c7d2fe; }

    .ticket-card-inner {
        display: flex;
        align-items: stretch;
        min-height: 120px;
    }

    /* Left color strip */
    .ticket-strip { width: 7px; flex-shrink: 0; }
    .strip-lunas    { background: linear-gradient(180deg, #10b981, #059669); }
    .strip-menunggu { background: linear-gradient(180deg, #0ea5e9, #0284c7); }
    .strip-ditolak  { background: linear-gradient(180deg, #ef4444, #dc2626); }
    .strip-belum    { background: linear-gradient(180deg, #f59e0b, #d97706); }
    .strip-dibatalkan { background: linear-gradient(180deg, #64748b, #475569); }

    /* Icon column */
    .ticket-icon-col {
        width: 88px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        border-right: 1px dashed #e2e8f0;
    }
    .ticket-icon-wrap {
        width: 54px; height: 54px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .icon-lunas    { background: #d1fae5; color: #059669; }
    .icon-menunggu { background: #e0f2fe; color: #0284c7; }
    .icon-ditolak  { background: #fee2e2; color: #dc2626; }
    .icon-belum    { background: #fef3c7; color: #d97706; }
    .icon-dibatalkan { background: #f1f5f9; color: #475569; }

    /* Main content */
    .ticket-body {
        flex: 1;
        padding: 18px 22px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }
    .ticket-event-name {
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ticket-kode {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 999px;
        padding: 2px 10px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .ticket-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }
    .ticket-meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 500;
    }
    .ticket-meta-item i { color: #94a3b8; }

    /* Add-ons section */
    .addon-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        margin-top: 12px;
        font-size: 0.82rem;
        color: #64748b;
    }
    .addon-box .addon-label {
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
        font-size: 0.8rem;
    }
    .addon-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #eef2ff;
        color: #4338ca;
        border-radius: 999px;
        padding: 2px 10px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-right: 4px;
        margin-bottom: 4px;
    }

    /* Right panel */
    .ticket-right {
        flex-shrink: 0;
        min-width: 200px;
        padding: 18px 22px;
        border-left: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-end;
    }
    .ticket-total-lbl { font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
    .ticket-total-val { font-size: 1.2rem; font-weight: 800; color: #0f172a; }
    .ticket-via       { font-size: 0.78rem; color: #94a3b8; margin-top: 2px; }

    /* Status badges */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 999px;
        padding: 5px 14px;
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .bs-lunas    { background: #d1fae5; color: #059669; }
    .bs-menunggu { background: #e0f2fe; color: #0284c7; }
    .bs-ditolak  { background: #fee2e2; color: #dc2626; }
    .bs-belum    { background: #fef3c7; color: #d97706; }
    .bs-dibatalkan { background: #f1f5f9; color: #475569; }

    /* Action buttons */
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 7px 18px;
        font-size: 0.82rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
        text-decoration: none;
    }
    .btn-download {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
        box-shadow: 0 4px 12px rgba(99,102,241,0.25);
    }
    .btn-download:hover { color: #fff; transform: scale(1.04); }
    .btn-upload {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #fff;
        box-shadow: 0 4px 12px rgba(245,158,11,0.25);
    }
    .btn-upload:hover { color: #fff; transform: scale(1.04); }
    .btn-locked {
        background: #f1f5f9;
        color: #94a3b8;
        cursor: not-allowed;
    }
    .btn-cancel-order {
        background: #fff;
        color: #ef4444;
        border: 1px solid #fca5a5;
    }
    .btn-cancel-order:hover {
        background: #fef2f2;
        color: #dc2626;
        border-color: #ef4444;
    }

    /* ── Empty State ── */
    .empty-state {
        background: #fff;
        border: 1.5px dashed #e2e8f0;
        border-radius: 20px;
        padding: 70px 24px;
        text-align: center;
    }
    .empty-state .empty-icon { font-size: 4rem; color: #c7d2fe; display: block; margin-bottom: 18px; }
    .empty-state h5 { color: #334155; font-weight: 700; }
    .empty-state p  { color: #94a3b8; font-size: 0.9rem; }
    .btn-explore {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
        border: none;
        border-radius: 999px;
        padding: 11px 28px;
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-block;
        margin-top: 12px;
        transition: all 0.2s;
    }
    .btn-explore:hover { color: #fff; transform: translateY(-2px); }

    /* ── Pagination ── */
    .page-link { color: #4f46e5; border-color: #e2e8f0; }
    .page-link:hover { background: #eef2ff; color: #4f46e5; }
    .page-item.active .page-link { background: #4f46e5; border-color: #4f46e5; }
    .page-item.disabled .page-link { color: #cbd5e1; }

    /* ── Modal (light) ── */
    .modal-content { border-radius: 20px; border: none; overflow: hidden; }
    .modal-header { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 20px 24px; }
    .modal-header .modal-title { color: #0f172a; font-weight: 700; }
    .modal-body   { padding: 24px; background: #fff; }
    .modal-footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 16px 24px; }

    .upload-area {
        border: 2px dashed #c7d2fe;
        border-radius: 14px;
        padding: 24px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.2s;
    }
    .upload-area:hover { border-color: #6366f1; background: #eef2ff; }
    .upload-area i { font-size: 2rem; color: #6366f1; display: block; margin-bottom: 8px; }
    .upload-area p { color: #64748b; font-size: 0.85rem; margin: 0; }

    @media (max-width: 640px) {
        .ticket-card-inner { flex-wrap: wrap; }
        .ticket-right { min-width: auto; width: 100%; border-left: none; border-top: 1px solid #f1f5f9; flex-direction: row; align-items: center; }
        .ticket-icon-col { width: 64px; }
    }
</style>
@endsection

@section('content')

{{-- Hero --}}
<div class="history-hero">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-receipt-cutoff me-2"></i> Riwayat Pembelian</h1>
            <p>Pantau status pembayaran dan unduh E-Ticket Anda di sini.</p>
        </div>
        <a href="{{ route('peserta.events') }}"
           style="background:rgba(255,255,255,0.2); color:#fff; border:1.5px solid rgba(255,255,255,0.4); border-radius:999px; padding:10px 22px; font-weight:700; font-size:0.9rem; text-decoration:none; position:relative; z-index:1; backdrop-filter:blur(6px);">
            <i class="bi bi-calendar2-event me-1"></i> Cari Event
        </a>
    </div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="alert alert-dismissible fade show rounded-4 border-0 mb-4 d-flex align-items-center gap-3"
         style="background:#f0fdf4; border:1.5px solid #86efac !important; color:#166534;" role="alert">
        <i class="bi bi-check-circle-fill fs-4" style="color:#16a34a;"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($orders->count() > 0)

    @foreach($orders as $order)
    @php
        $status = $order->status_pembayaran;
        if ($status === 'Lunas') {
            $strip='strip-lunas'; $iconCls='icon-lunas'; $badgeCls='bs-lunas';
            $icon='bi-check-circle-fill'; $badgeText='Lunas';
        } elseif ($status === 'Menunggu Konfirmasi') {
            $strip='strip-menunggu'; $iconCls='icon-menunggu'; $badgeCls='bs-menunggu';
            $icon='bi-hourglass-split'; $badgeText='Menunggu Konfirmasi';
        } elseif ($status === 'Ditolak') {
            $strip='strip-ditolak'; $iconCls='icon-ditolak'; $badgeCls='bs-ditolak';
            $icon='bi-x-circle-fill'; $badgeText='Ditolak';
        } elseif ($status === 'Dibatalkan') {
            $strip='strip-dibatalkan'; $iconCls='icon-dibatalkan'; $badgeCls='bs-dibatalkan';
            $icon='bi-slash-circle-fill'; $badgeText='Dibatalkan';
        } else {
            $strip='strip-belum'; $iconCls='icon-belum'; $badgeCls='bs-belum';
            $icon='bi-clock-history'; $badgeText='Belum Bayar';
        }
    @endphp

    <div class="ticket-card">
        <div class="ticket-card-inner">

            {{-- Color Strip --}}
            <div class="ticket-strip {{ $strip }}"></div>

            {{-- Icon --}}
            <div class="ticket-icon-col">
                <div class="ticket-icon-wrap {{ $iconCls }}">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </div>
            </div>

            {{-- Main Info --}}
            <div class="ticket-body">
                <div class="ticket-event-name">
                    {{ $order->event->nama_event ?? 'Event Telah Dihapus' }}
                </div>
                <div class="ticket-kode">
                    <i class="bi bi-tag-fill"></i> Order ID: #{{ $order->id }}
                </div>
                <div class="ticket-meta-row">
                    <div class="ticket-meta-item">
                        <i class="bi bi-calendar2-check"></i>
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </div>
                    <div class="ticket-meta-item">
                        <i class="bi bi-ticket-fill"></i>
                        {{ $order->jumlah_tiket }} Tiket
                    </div>
                    <div class="ticket-meta-item">
                        <i class="bi bi-tags-fill"></i>
                        @if($order->tipe_tiket === 'VIP')
                            <span style="color:#d97706; font-weight:700;">VIP</span>
                        @else
                            <span style="color:#4f46e5; font-weight:700;">Reguler</span>
                        @endif
                    </div>
                    <div class="ticket-meta-item">
                        <i class="bi bi-credit-card-fill"></i>
                        {{ $order->metode_pembayaran ?? '-' }}
                    </div>
                </div>

                {{-- Add-ons --}}
                @if(!empty($order->opsi_tambahan))
                <div class="addon-box">
                    <div class="addon-label"><i class="bi bi-gift-fill me-1"></i> Add-ons:</div>
                    @foreach($order->opsi_tambahan as $addon)
                        <span class="addon-tag">
                            <i class="bi bi-check-circle-fill" style="font-size:0.65rem;"></i>
                            {{ $addon['nama'] ?? $addon }}
                        </span>
                    @endforeach
                </div>
                @endif

                {{-- List Tiket Individu --}}
                @if($status === 'Lunas' && $order->tickets->count() > 0)
                <div class="mt-3">
                    <div style="font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        <i class="bi bi-ticket-detailed me-1"></i> Tiket Anda:
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($order->tickets as $ticket)
                            <span class="badge {{ $ticket->status_kehadiran === 'Hadir' ? 'bg-success' : 'bg-secondary' }}" style="font-size: 0.75rem; padding: 6px 10px; border-radius: 6px;">
                                <i class="bi bi-qr-code me-1"></i> {{ $ticket->kode_tiket }}
                                @if($ticket->status_kehadiran === 'Hadir')
                                    (Hadir)
                                @endif
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Right: Total + Status + Action --}}
            <div class="ticket-right">
                <div class="text-end">
                    <div class="ticket-total-lbl">Total Tagihan</div>
                    <div class="ticket-total-val">
                        Rp{{ number_format($order->total_harga ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="ticket-via">Via {{ $order->metode_pembayaran ?? '-' }}</div>
                </div>

                <div class="text-end d-flex flex-column align-items-end gap-2 mt-3">
                    <span class="badge-status {{ $badgeCls }}">
                        <i class="bi {{ $icon }}"></i> {{ $badgeText }}
                    </span>

                    @if($status === 'Lunas')
                        <a href="{{ route('peserta.ticket.download', $order->id) }}" class="btn-action btn-download">
                            <i class="bi bi-download"></i> E-Ticket
                        </a>

                    @elseif($status === 'Menunggu Konfirmasi')
                        <span class="btn-action btn-locked">
                            <i class="bi bi-hourglass-split"></i> Sedang Direview
                        </span>

                    @elseif($status === 'Dibatalkan')
                        {{-- Tombol Hapus dari Riwayat --}}
                        <form action="{{ route('peserta.ticket.delete', $order->id) }}" method="POST"
                              onsubmit="return confirm('Hapus pesanan ini dari riwayat Anda? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-cancel-order"
                                    style="border-color:#fca5a5;">
                                <i class="bi bi-trash3"></i> Hapus dari Riwayat
                            </button>
                        </form>

                    @elseif($status === 'Belum Bayar' || $status === 'Ditolak')
                        @if($order->snap_token)
                            <button class="btn-action" style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.25);" onclick="payWithMidtrans('{{ $order->snap_token }}')">
                                <i class="bi bi-wallet2"></i> Bayar Sekarang
                            </button>
                        @endif
                        <button type="button" class="btn-action btn-upload mt-1"
                                data-bs-toggle="modal"
                                data-bs-target="#modalUpload-{{ $order->id }}">
                            <i class="bi bi-upload"></i>
                            {{ $status === 'Ditolak' ? 'Upload Ulang Bukti (Manual)' : 'Upload Bukti (Manual)' }}
                        </button>
                        
                        {{-- Tombol Batalkan Pesanan --}}
                        <form action="{{ route('peserta.ticket.cancel', $order->id) }}" method="POST" class="mt-1" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Kuota akan dikembalikan dan pesanan tidak bisa dilanjutkan.')">
                            @csrf
                            <button type="submit" class="btn-action btn-cancel-order w-100 justify-content-center">
                                <i class="bi bi-x-circle"></i> Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>


    {{-- Modal Upload Bukti --}}
    @if($status === 'Belum Bayar' || $status === 'Ditolak')
    <div class="modal fade" id="modalUpload-{{ $order->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">Upload Bukti Pembayaran</h5>
                        <div style="font-size:0.8rem; color:#64748b; margin-top:2px;">
                            {{ $order->event->nama_event ?? '-' }} · Order #{{ $order->id }}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('peserta.ticket.upload-payment', $order->id) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        {{-- Alert jika ditolak --}}
                        @if($status === 'Ditolak')
                        <div class="d-flex align-items-start gap-3 p-3 mb-4 rounded-3"
                             style="background:#fef2f2; border:1.5px solid #fecaca;">
                            <i class="bi bi-exclamation-triangle-fill" style="color:#ef4444; font-size:1.2rem; flex-shrink:0;"></i>
                            <div style="color:#dc2626; font-size:0.85rem;">
                                <strong>Bukti sebelumnya ditolak.</strong><br>
                                Silakan upload ulang bukti transfer yang valid dan jelas.
                            </div>
                        </div>
                        @endif

                        {{-- Total --}}
                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-4"
                             style="background:#f8fafc; border:1px solid #e2e8f0;">
                            <div>
                                <div style="font-size:0.75rem; color:#94a3b8; font-weight:700; text-transform:uppercase;">Total Tagihan</div>
                                <div style="font-size:1.3rem; font-weight:800; color:#0f172a;">
                                    Rp{{ number_format($order->total_harga ?? 0, 0, ',', '.') }}
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-size:0.75rem; color:#94a3b8; font-weight:700; text-transform:uppercase;">Metode</div>
                                <div style="font-size:0.9rem; font-weight:700; color:#4f46e5;">{{ $order->metode_pembayaran ?? '-' }}</div>
                            </div>
                        </div>

                        {{-- Upload Area --}}
                        <label for="bukti_{{ $order->id }}" class="upload-area d-block mb-1">
                            <i class="bi bi-cloud-upload"></i>
                            <strong style="color:#334155; display:block; font-size:0.9rem;">Klik untuk pilih file</strong>
                            <p>JPG, PNG — Maks. 2MB</p>
                            <input type="file"
                                   class="d-none"
                                   id="bukti_{{ $order->id }}"
                                   name="bukti_pembayaran"
                                   accept="image/jpeg,image/png,image/jpg"
                                   required
                                   onchange="showFileName(this, 'fname-{{ $order->id }}')">
                        </label>
                        <div id="fname-{{ $order->id }}"
                             style="font-size:0.8rem; color:#6366f1; font-weight:600; min-height:20px; text-align:center;"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-action btn-locked" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-action btn-download">
                            <i class="bi bi-upload"></i> Upload & Kirim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @endforeach

    {{-- Pagination --}}
    <div class="d-flex justify-content: center mt-4">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>

@else
    <div class="empty-state">
        <i class="bi bi-receipt empty-icon"></i>
        <h5>Belum Ada Riwayat Pembelian</h5>
        <p>Riwayat pembelian tiket Anda akan muncul di sini setelah Anda membeli tiket event.</p>
        <a href="{{ route('peserta.events') }}" class="btn-explore">
            <i class="bi bi-compass me-1"></i> Cari Event Sekarang
        </a>
    </div>
@endif

@endsection

@section('scripts')
<!-- Midtrans Snap JS -->
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<script>
function showFileName(input, targetId) {
    const el = document.getElementById(targetId);
    if (input.files && input.files[0]) {
        el.innerHTML = '<i class="bi bi-file-earmark-image me-1"></i>' + input.files[0].name;
    }
}

function payWithMidtrans(snapToken) {
    window.snap.pay(snapToken, {
        onSuccess: function(result){
            alert("Pembayaran berhasil!");
            location.reload();
        },
        onPending: function(result){
            alert("Menunggu pembayaran Anda!");
            location.reload();
        },
        onError: function(result){
            alert("Pembayaran gagal!");
        },
        onClose: function(){
            console.log('User closed the popup without finishing the payment');
        }
    });
}
</script>
@endsection
