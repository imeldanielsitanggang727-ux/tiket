@extends('layouts.app')

@section('title', 'Detail Event')

@section('extra_styles')
<style>
    .detail-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.02);
        overflow: hidden;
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

    .badge-lunas { background: #d1fae5; color: #059669; padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
    .badge-belum-bayar { background: #fef3c7; color: #d97706; padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
</style>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold" style="color: #0f172a; font-size: 1.8rem; letter-spacing: -0.5px;">
            <i class="bi bi-calendar-check me-2" style="color: #6366f1;"></i> Detail Event
        </h1>
        <p class="mb-0" style="color: #64748b; font-size: 1.05rem;">{{ $event->nama_event }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('panitia.events.edit', $event->id) }}"
           style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a; padding: 8px 18px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: all 0.2s;">
            <i class="bi bi-pencil-fill me-1"></i> Edit
        </a>
        <a href="{{ route('panitia.events.index') }}"
           style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; padding: 8px 18px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: all 0.2s;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Info Event -->
    <div class="col-lg-4">
        <div class="detail-card p-4">
            @if($event->poster_event)
                <img src="{{ asset('storage/' . $event->poster_event) }}"
                     alt="Poster {{ $event->nama_event }}"
                     class="w-100" style="border-radius: 12px; object-fit: cover; max-height: 280px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            @else
                <div style="height: 200px; background: #f1f5f9; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #94a3b8; border: 1px solid #e2e8f0;">
                    <i class="bi bi-image" style="font-size: 3rem;"></i>
                </div>
            @endif

            <div class="mt-4">
                <h4 style="color: #0f172a; font-weight: 800;">{{ $event->nama_event }}</h4>
                <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6;">{{ $event->deskripsi }}</p>

                <hr style="border-color: #e2e8f0; margin: 20px 0;">

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="bi bi-calendar3"></i>
                        </div>
                        <div>
                            <div style="color: #64748b; font-size: 0.8rem; font-weight: 600;">Tanggal</div>
                            <div style="color: #334155; font-weight: 700; font-size: 0.95rem;">{{ $event->tanggal_event->format('d F Y') }}</div>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: #f0fdf4; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <div style="color: #64748b; font-size: 0.8rem; font-weight: 600;">Lokasi</div>
                            <div style="color: #334155; font-weight: 700; font-size: 0.95rem;">{{ $event->lokasi }}</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: #fdf2f8; color: #db2777; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div>
                            <div style="color: #64748b; font-size: 0.8rem; font-weight: 600;">Harga Tiket</div>
                            <div style="color: #db2777; font-weight: 800; font-size: 1.1rem;">Rp {{ number_format($event->harga_tiket) }}</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <div style="color: #64748b; font-size: 0.8rem; font-weight: 600;">Sisa Kuota</div>
                            <div style="color: {{ $event->kuota_tiket > 0 ? '#16a34a' : '#ef4444' }}; font-weight: 800; font-size: 1.1rem;">
                                {{ $event->kuota_tiket }} tiket tersisa
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pembelian -->
    <div class="col-lg-8">
        <div class="detail-card p-4">
            <h5 style="color: #0f172a; font-weight: 800; margin-bottom: 24px; font-size: 1.2rem;">
                <i class="bi bi-receipt me-2" style="color: #6366f1;"></i>
                Riwayat Pembelian Tiket <span class="badge bg-primary bg-opacity-10 text-primary ms-2 rounded-pill">{{ $orders->count() }}</span>
            </h5>

            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Pembeli</th>
                            <th class="text-center">Jml Tiket</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>
                                <span style="background: #eef2ff; color: #4f46e5; font-weight: 700; padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-family: monospace;">
                                    {{ $order->kode_tiket }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">{{ $order->user->name }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">{{ $order->created_at->format('d M Y') }}</div>
                            </td>
                            <td style="color: #334155; text-align: center; font-weight: 600;">{{ $order->jumlah_tiket }}</td>
                            <td style="font-weight: 800; color: #16a34a;">Rp {{ number_format($order->total_harga) }}</td>
                            <td>
                                @if($order->status_pembayaran === 'Lunas')
                                    <span class="badge-lunas"><i class="bi bi-check-circle-fill me-1"></i> Lunas</span>
                                @else
                                    <span class="badge-belum-bayar"><i class="bi bi-clock me-1"></i> Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                <div style="color: #64748b; font-weight: 500;">Belum ada pembelian untuk event ini.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
