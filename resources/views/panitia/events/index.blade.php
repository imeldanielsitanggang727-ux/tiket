@extends('layouts.app')

@section('title', 'Daftar Event')

@section('extra_styles')
<style>
    /* ── TABLES ── */
    .table-container {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.02);
        padding: 24px;
    }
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

    .btn-action-sm {
        display: inline-flex; align-items: center; justify-content: center;
        width: 32px; height: 32px; border-radius: 8px;
        font-size: 0.9rem; transition: all 0.2s; border: none;
        text-decoration: none;
    }
    .btn-action-sm.primary { background: #eef2ff; color: #4f46e5; }
    .btn-action-sm.primary:hover { background: #4f46e5; color: #fff; }
    .btn-action-sm.warning { background: #fffbeb; color: #d97706; }
    .btn-action-sm.warning:hover { background: #f59e0b; color: #fff; }
    .btn-action-sm.danger { background: #fef2f2; color: #ef4444; }
    .btn-action-sm.danger:hover { background: #ef4444; color: #fff; }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold" style="color: #0f172a; font-size: 1.8rem; letter-spacing: -0.5px;">
            <i class="bi bi-calendar-event me-2" style="color: #6366f1;"></i> Manajemen Event
        </h1>
        <p class="mb-0" style="color: #64748b; font-size: 1.05rem;">Total {{ $events->total() }} event terdaftar</p>
    </div>
    <a href="{{ route('panitia.events.create') }}" class="btn-primary-custom" style="text-decoration:none;">
        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Event Baru
    </a>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table table-custom table-hover">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">#</th>
                    <th>Poster</th>
                    <th>Nama Event</th>
                    <th>Tanggal & Lokasi</th>
                    <th>Harga Tiket</th>
                    <th>Kuota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $index => $event)
                <tr>
                    <td style="color: #94a3b8; font-weight: 600; text-align: center;">
                        {{ $events->firstItem() + $index }}
                    </td>
                    <td>
                        @if($event->poster_event)
                            <img src="{{ asset('storage/' . $event->poster_event) }}"
                                 alt="Poster {{ $event->nama_event }}"
                                 style="width: 64px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.05);"
                                 onerror="this.onerror=null; this.src='https://placehold.co/600x400/e2e8f0/64748b?text=No+Image';">
                        @else
                            <div style="width: 64px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 700; color: #0f172a;">{{ $event->nama_event }}</div>
                        <div style="font-size: 0.8rem; color: #64748b; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ Str::limit($event->deskripsi, 50) }}
                        </div>
                    </td>
                    <td>
                        <div style="color: #334155; font-size: 0.85rem; font-weight: 600;">
                            <i class="bi bi-calendar3 me-1" style="color: #6366f1;"></i>
                            {{ $event->tanggal_event->format('d M Y') }}
                        </div>
                        <div style="color: #64748b; font-size: 0.8rem; margin-top: 4px;">
                            <i class="bi bi-geo-alt-fill me-1" style="color: #10b981;"></i>
                            {{ $event->lokasi }}
                        </div>
                    </td>
                    <td style="font-weight: 800; color: #16a34a;">
                        Rp {{ number_format($event->harga_tiket) }}
                    </td>
                    <td>
                        @if($event->kuota_tiket > 0)
                            <span style="background: #ecfdf5; color: #059669; padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 700;">
                                {{ $event->kuota_tiket }} sisa
                            </span>
                        @else
                            <span style="background: #fef2f2; color: #dc2626; padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 700;">
                                Habis
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('panitia.events.show', $event->id) }}" class="btn-action-sm primary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('panitia.events.edit', $event->id) }}" class="btn-action-sm warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('panitia.events.destroy', $event->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-sm danger" title="Hapus"
                                        onclick="return confirm('Hapus event {{ $event->nama_event }}? Semua data tiket terkait juga akan terhapus!')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-calendar-x" style="font-size: 3rem; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                        <div style="color: #64748b; font-weight: 500; font-size: 1.1rem;">Belum ada event yang dibuat.</div>
                        <a href="{{ route('panitia.events.create') }}" class="btn-primary-custom mt-3 d-inline-block" style="text-decoration: none;">
                            Buat Event Sekarang
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $events->links() }}
    </div>
</div>
@endsection
