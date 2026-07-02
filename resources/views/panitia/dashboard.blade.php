@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- HEADER ROW --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 style="font-size:1.4rem;font-weight:800;color:#172b4d;margin:0;">Selamat datang, {{ Auth::user()->name }} 👋</h2>
        <p class="mb-0" style="color:#8898aa;font-size:0.88rem;margin-top:4px;">Pantau penjualan dan kelola event Anda dari sini.</p>
    </div>
    <a href="{{ route('panitia.events.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Tambah Event
    </a>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#5e72e4,#825ee4);color:#fff;box-shadow:0 6px 16px rgba(94,114,228,.35);">
                <i class="bi bi-calendar-event-fill"></i>
            </div>
            <div>
                <div class="stat-label">Total Event</div>
                <div class="stat-value">{{ $totalEvents }}</div>
                <div class="stat-change" style="color:#5e72e4;">
                    <i class="bi bi-arrow-up-right"></i> Event Aktif
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#2dce89,#20a374);color:#fff;box-shadow:0 6px 16px rgba(45,206,137,.35);">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-value" style="font-size:1.3rem;">Rp {{ number_format($totalPendapatan/1000, 0) }}K</div>
                <div class="stat-change" style="color:#2dce89;">
                    <i class="bi bi-arrow-up-right"></i> Pembayaran Lunas
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#fb6340,#e04a25);color:#fff;box-shadow:0 6px 16px rgba(251,99,64,.35);">
                <i class="bi bi-ticket-detailed-fill"></i>
            </div>
            <div>
                <div class="stat-label">Tiket Terjual</div>
                <div class="stat-value">{{ $totalOrders }}</div>
                <div class="stat-change" style="color:#fb6340;">
                    <i class="bi bi-ticket"></i> Total Pesanan
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#f5365c,#d01543);color:#fff;box-shadow:0 6px 16px rgba(245,54,92,.35);">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ $totalBelumBayar }}</div>
                <div class="stat-change" style="color:#f5365c;">
                    <i class="bi bi-clock"></i> Belum Dibayar
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CHART + RECENT TABLE --}}
<div class="row g-3">
    {{-- Chart --}}
    <div class="col-xl-8">
        <div class="card-modern">
            <div class="card-modern-header">
                <h5><i class="bi bi-bar-chart-fill me-2" style="color:#5e72e4;"></i> Grafik Pendapatan per Event</h5>
            </div>
            <div class="card-modern-body">
                <div style="position:relative;height:280px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="col-xl-4">
        <div class="card-modern h-100">
            <div class="card-modern-header">
                <h5><i class="bi bi-lightning-fill me-2" style="color:#fb6340;"></i> Aksi Cepat</h5>
            </div>
            <div class="card-modern-body d-flex flex-column gap-2">
                <a href="{{ route('panitia.events.create') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;background:#f4f5f7;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='#e8ebfc'" onmouseout="this.style.background='#f4f5f7'">
                    <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#5e72e4,#825ee4);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-plus-circle-fill text-white"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:700;color:#172b4d;">Buat Event Baru</div>
                        <div style="font-size:0.75rem;color:#8898aa;">Tambahkan event terbaru</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto" style="color:#c0c8d8;font-size:0.8rem;"></i>
                </a>
                <a href="{{ route('panitia.tickets.index') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;background:#f4f5f7;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='#d4f4e7'" onmouseout="this.style.background='#f4f5f7'">
                    <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#2dce89,#20a374);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-check2-square text-white"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:700;color:#172b4d;">Verifikasi Pembayaran</div>
                        <div style="font-size:0.75rem;color:#8898aa;">{{ $totalBelumBayar }} menunggu verifikasi</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto" style="color:#c0c8d8;font-size:0.8rem;"></i>
                </a>
                <a href="{{ route('panitia.scan.index') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;background:#f4f5f7;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='#fde8d8'" onmouseout="this.style.background='#f4f5f7'">
                    <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#fb6340,#e04a25);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-qr-code-scan text-white"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:700;color:#172b4d;">Scanner Tiket</div>
                        <div style="font-size:0.75rem;color:#8898aa;">Scan QR Code peserta</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto" style="color:#c0c8d8;font-size:0.8rem;"></i>
                </a>
                <a href="{{ route('panitia.vouchers.create') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;background:#f4f5f7;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='#fde3e8'" onmouseout="this.style.background='#f4f5f7'">
                    <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#f5365c,#d01543);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-tag-fill text-white"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:700;color:#172b4d;">Buat Voucher</div>
                        <div style="font-size:0.75rem;color:#8898aa;">Tambah kode promo baru</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto" style="color:#c0c8d8;font-size:0.8rem;"></i>
                </a>
                <a href="{{ route('panitia.tickets.exportPdf') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;background:#f4f5f7;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='#d8f5fb'" onmouseout="this.style.background='#f4f5f7'">
                    <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#11cdef,#0a9ab8);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-file-earmark-pdf-fill text-white"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:700;color:#172b4d;">Export Laporan PDF</div>
                        <div style="font-size:0.75rem;color:#8898aa;">Download laporan tiket</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto" style="color:#c0c8d8;font-size:0.8rem;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- RECENT TRANSACTIONS --}}
<div class="card-modern mt-3">
    <div class="card-modern-header">
        <h5><i class="bi bi-list-check me-2" style="color:#2dce89;"></i> Transaksi Terbaru</h5>
        <a href="{{ route('panitia.tickets.index') }}" style="font-size:0.82rem;font-weight:700;color:#5e72e4;text-decoration:none;">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Pembeli</th>
                    <th>Event</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td>
                        <span style="background:#e8ebfc;color:#3749b8;font-weight:700;padding:4px 10px;border-radius:7px;font-size:0.78rem;font-family:monospace;">
                            {{ $order->kode_tiket }}
                        </span>
                    </td>
                    <td>
                        <div style="font-weight:700;color:#172b4d;font-size:0.88rem;">{{ $order->user->name }}</div>
                        <div style="font-size:0.77rem;color:#8898aa;">{{ $order->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-weight:600;color:#172b4d;font-size:0.88rem;">{{ $order->event->nama_event ?? 'Event Dihapus' }}</div>
                        <div style="font-size:0.77rem;color:#8898aa;">{{ $order->jumlah_tiket }} tiket</div>
                    </td>
                    <td>
                        <span style="font-weight:800;color:#0a7a4e;font-size:0.9rem;">Rp {{ number_format($order->total_harga) }}</span>
                    </td>
                    <td>
                        @if($order->status_pembayaran === 'Lunas')
                            <span class="badge-success"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>
                        @elseif($order->status_pembayaran === 'Menunggu Konfirmasi')
                            <span class="badge-info"><i class="bi bi-hourglass-split me-1"></i>Konfirmasi</span>
                        @elseif($order->status_pembayaran === 'Ditolak')
                            <span class="badge-danger"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</span>
                        @else
                            <span class="badge-warning"><i class="bi bi-clock me-1"></i>Belum Bayar</span>
                        @endif
                    </td>
                    <td>
                        @if(in_array($order->status_pembayaran, ['Belum Bayar', 'Menunggu Konfirmasi']))
                            <form action="{{ route('panitia.tickets.lunas', $order->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" onclick="return confirm('Tandai Lunas?')"
                                    style="background:#d4f4e7;color:#0a5c3a;border:none;padding:6px 12px;border-radius:8px;font-size:0.78rem;font-weight:700;cursor:pointer;transition:all 0.2s;"
                                    onmouseover="this.style.background='#2dce89';this.style.color='#fff'"
                                    onmouseout="this.style.background='#d4f4e7';this.style.color='#0a5c3a'">
                                    <i class="bi bi-check2-circle me-1"></i>Lunas
                                </button>
                            </form>
                        @else
                            <span style="color:#c0c8d8;font-size:0.8rem;font-weight:600;"><i class="bi bi-shield-check me-1"></i>Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div style="width:60px;height:60px;background:#f4f5f7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                            <i class="bi bi-inbox" style="font-size:1.6rem;color:#c0c8d8;"></i>
                        </div>
                        <div style="color:#8898aa;font-weight:600;font-size:0.9rem;">Belum ada transaksi.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart');
        if (!ctx) return;
        const salesData = @json($salesData);
        const labels = salesData.map(item => item.label);
        const data = salesData.map(item => item.data);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: data,
                    backgroundColor: 'rgba(94,114,228,0.85)',
                    hoverBackgroundColor: 'rgba(94,114,228,1)',
                    borderRadius: 8,
                    barPercentage: 0.55,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#8898aa', font: { family: "'Plus Jakarta Sans',sans-serif", size: 11, weight: 600 },
                            callback: v => 'Rp ' + (v/1000) + 'K' },
                        grid: { color: '#f4f5f7' }, border: { display: false }
                    },
                    x: {
                        ticks: { color: '#8898aa', font: { family: "'Plus Jakarta Sans',sans-serif", size: 11, weight: 600 } },
                        grid: { display: false }, border: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f1535', titleColor: '#fff', bodyColor: '#a0aec0',
                        padding: 12, cornerRadius: 10, displayColors: false,
                        callbacks: { label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') }
                    }
                }
            }
        });
    });
</script>
@endsection
