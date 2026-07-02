@extends('layouts.app')

@section('title', 'Data Pembelian Tiket')

@section('extra_styles')
<style>
    .table-container {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.02);
        padding: 24px;
    }
    
    /* ── TABLES ── */
    .table-custom {
        width: 100%;
        margin-bottom: 0;
        color: #334155;
    }
    .table-custom th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 2px solid #e2e8f0;
        border-top: none;
    }
    .table-custom td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
    }
    .table-custom tbody tr:hover { background-color: #f8fafc; }

    /* ── BADGES & BUTTONS ── */
    .badge-lunas { background: #d1fae5; color: #059669; padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
    .badge-belum-bayar { background: #fef3c7; color: #d97706; padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
    .badge-konfirmasi { background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
    .badge-ditolak { background: #fef2f2; color: #dc2626; padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
    .badge-dibatalkan { background: #f1f5f9; color: #475569; padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }

    .btn-action-sm {
        display: inline-flex; align-items: center; justify-content: center; gap: 4px;
        padding: 6px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;
        transition: all 0.2s; border: none; cursor: pointer; text-decoration: none;
    }
    .btn-action-sm.success { background: #d1fae5; color: #059669; }
    .btn-action-sm.success:hover { background: #10b981; color: #fff; }
    .btn-action-sm.danger { background: #fef2f2; color: #ef4444; }
    .btn-action-sm.danger:hover { background: #ef4444; color: #fff; }
    .btn-action-sm.info { background: #eef2ff; color: #4f46e5; }
    .btn-action-sm.info:hover { background: #4f46e5; color: #fff; }

    /* Modal Styling */
    .modal-content-light {
        background: #ffffff;
        border: none;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    .modal-header-light {
        border-bottom: 1px solid #e2e8f0;
        padding: 20px 24px;
    }
    .modal-footer-light {
        border-top: 1px solid #e2e8f0;
        padding: 16px 24px;
        background: #f8fafc;
        border-radius: 0 0 20px 20px;
    }
</style>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold" style="color: #0f172a; font-size: 1.8rem; letter-spacing: -0.5px;">
            <i class="bi bi-ticket-fill me-2" style="color: #6366f1;"></i> Semua Pembelian Tiket
        </h1>
        <p class="mb-0" style="color: #64748b; font-size: 1.05rem;">Kelola dan verifikasi pembayaran tiket peserta</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('panitia.tickets.export') }}" class="btn-primary-custom" style="background: linear-gradient(135deg, #10b981, #059669); text-decoration: none; padding: 10px 24px; display: inline-flex; align-items: center;">
            <i class="bi bi-file-earmark-excel-fill me-2"></i> Export CSV
        </a>
        <a href="{{ route('panitia.tickets.exportPdf') }}" class="btn-primary-custom" style="background: linear-gradient(135deg, #ef4444, #dc2626); text-decoration: none; padding: 10px 24px; display: inline-flex; align-items: center;">
            <i class="bi bi-file-earmark-pdf-fill me-2"></i> Export PDF
        </a>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Pembeli</th>
                    <th>Event</th>
                    <th class="text-center">Jml Tiket</th>
                    <th>Tipe</th>
                    <th>Kehadiran</th>
                    <th>Add-ons</th>
                    <th>Total Harga</th>
                    <th>Tgl Beli</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>
                        <code style="color: #4f46e5; background: #eef2ff; padding: 4px 8px; border-radius: 6px; font-size: 0.8rem; font-weight: 700;">
                            {{ $order->kode_tiket }}
                        </code>
                    </td>
                    <td>
                        <div style="font-weight: 700; color: #0f172a;">{{ $order->user->name }}</div>
                        <div style="font-size: 0.8rem; color: #64748b;">{{ $order->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #334155; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $order->event->nama_event ?? 'Event Telah Dihapus' }}
                        </div>
                        <div style="font-size: 0.8rem; color: #64748b;">
                            <i class="bi bi-calendar3"></i> {{ $order->event ? $order->event->tanggal_event->format('d M Y') : '-' }}
                        </div>
                    </td>
                    <td style="color: #334155; text-align: center; font-weight: 600;">{{ $order->jumlah_tiket }}</td>
                    <td>
                        @if($order->tipe_tiket === 'VIP')
                            <span style="background:#fef3c7; color:#d97706; padding:4px 8px; border-radius:6px; font-size:0.75rem; font-weight:700;">VIP</span>
                        @else
                            <span style="background:#eef2ff; color:#4f46e5; padding:4px 8px; border-radius:6px; font-size:0.75rem; font-weight:700;">Reguler</span>
                        @endif
                    </td>
                    <td>
                        @if($order->status_kehadiran === 'Hadir')
                            <span style="background:#dcfce7; color:#166534; padding:4px 8px; border-radius:6px; font-size:0.75rem; font-weight:700;"><i class="bi bi-check-all"></i> Hadir</span>
                        @else
                            <span style="background:#f1f5f9; color:#64748b; padding:4px 8px; border-radius:6px; font-size:0.75rem; font-weight:700;"><i class="bi bi-dash"></i> Belum</span>
                        @endif
                    </td>
                    <td>
                        @if($order->opsi_tambahan)
                            @foreach($order->opsi_tambahan as $addon)
                                <div style="font-size: 0.8rem; color: #4f46e5; background: #eef2ff; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-bottom: 2px;">
                                    {{ $addon['nama'] }}
                                </div>
                            @endforeach
                        @else
                            <span style="color: #94a3b8; font-size: 0.8rem;">—</span>
                        @endif
                    </td>
                    <td style="font-weight: 800; color: #16a34a; white-space: nowrap;">
                        Rp {{ number_format($order->total_harga) }}
                    </td>
                    <td style="color: #64748b; font-size: 0.85rem; white-space: nowrap;">
                        {{ $order->created_at->format('d M Y') }}<br>
                        <span style="font-size: 0.75rem;">{{ $order->created_at->format('H:i') }} WIB</span>
                    </td>
                    <td>
                        @if($order->status_pembayaran === 'Lunas')
                            <span class="badge-lunas"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>
                        @elseif($order->status_pembayaran === 'Menunggu Konfirmasi')
                            <span class="badge-konfirmasi"><i class="bi bi-hourglass-split me-1"></i>Menunggu Konfirmasi</span>
                        @elseif($order->status_pembayaran === 'Ditolak')
                            <span class="badge-ditolak"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</span>
                        @elseif($order->status_pembayaran === 'Dibatalkan')
                            <span class="badge-dibatalkan"><i class="bi bi-slash-circle-fill me-1"></i>Dibatalkan</span>
                        @else
                            <span class="badge-belum-bayar"><i class="bi bi-clock me-1"></i>Belum Bayar</span>
                        @endif
                    </td>
                    <td>
                        @if($order->bukti_pembayaran)
                            <button type="button" class="btn-action-sm info mb-2" data-bs-toggle="modal" data-bs-target="#modalBukti-{{ $order->id }}">
                                <i class="bi bi-image me-1"></i> Lihat Bukti
                            </button>
                            
                            <!-- Modal Lihat Bukti -->
                            <div class="modal fade" id="modalBukti-{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content modal-content-light">
                                        <div class="modal-header modal-header-light">
                                            <h5 class="modal-title fw-bold" style="color: #0f172a;">Bukti Pembayaran #{{ $order->kode_tiket }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center p-4">
                                            <img src="{{ asset('storage/' . $order->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-fluid rounded" style="max-height: 400px; object-fit: contain; border: 1px solid #e2e8f0;">
                                        </div>
                                        <div class="modal-footer modal-footer-light d-flex justify-content-between">
                                            @if($order->status_pembayaran === 'Menunggu Konfirmasi')
                                                <form action="{{ route('panitia.tickets.tolak', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-danger fw-bold rounded-pill px-4" onclick="return confirm('Tolak bukti pembayaran ini?')">Tolak</button>
                                                </form>
                                                <form action="{{ route('panitia.tickets.lunas', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success fw-bold rounded-pill px-4" onclick="return confirm('Terima bukti pembayaran dan tandai LUNAS?')">Terima & Lunas</button>
                                                </form>
                                            @else
                                                <button type="button" class="btn btn-light fw-bold rounded-pill px-4 ms-auto" data-bs-dismiss="modal">Tutup</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if($order->status_pembayaran === 'Belum Bayar' || $order->status_pembayaran === 'Menunggu Konfirmasi')
                            <div class="d-flex gap-1">
                                <form action="{{ route('panitia.tickets.lunas', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-action-sm success"
                                            onclick="return confirm('Konfirmasi pembayaran {{ $order->kode_tiket }} sebagai LUNAS?')">
                                        <i class="bi bi-check2-circle"></i> Lunas
                                    </button>
                                </form>
                                @if($order->status_pembayaran === 'Menunggu Konfirmasi')
                                    <form action="{{ route('panitia.tickets.tolak', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action-sm danger"
                                                onclick="return confirm('Tolak pembayaran {{ $order->kode_tiket }}?')">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    </form>
                                @endif
                                @if($order->status_pembayaran === 'Belum Bayar' || $order->status_pembayaran === 'Ditolak')
                                    <form action="{{ route('panitia.tickets.cancel', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action-sm" style="background:#f1f5f9; color:#475569;"
                                                onclick="return confirm('VOID pesanan {{ $order->kode_tiket }} secara paksa dan kembalikan kuota?')">
                                            <i class="bi bi-trash"></i> Void
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @elseif($order->status_pembayaran === 'Lunas')
                            <span style="color: #10b981; font-size: 0.8rem; font-weight: 600; display: block; margin-top: 4px;">
                                <i class="bi bi-shield-check me-1"></i>Verifikasi Selesai
                            </span>
                        @elseif($order->status_pembayaran === 'Dibatalkan')
                            <span style="color: #64748b; font-size: 0.8rem; font-weight: 600; display: block; margin-top: 4px;">
                                <i class="bi bi-slash-circle me-1"></i>Pesanan Dibatalkan
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                        <div style="color: #64748b; font-weight: 500; font-size: 1.1rem;">Belum ada transaksi pembelian tiket.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
