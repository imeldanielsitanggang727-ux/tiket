@extends('layouts.app')

@section('title', 'Daftar Event')

@section('extra_styles')
<style>
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 28px;
        margin-top: 10px;
    }
    
    .event-card-modern {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        display: flex;
        flex-direction: column;
        position: relative;
    }
    
    .event-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.15);
        border-color: rgba(99, 102, 241, 0.3);
    }
    
    .event-card-header {
        position: relative;
        height: 190px;
        width: 100%;
        background: #f8fafc;
    }
    
    .event-poster-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .event-poster-fallback {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 3rem;
    }
    
    .event-status-badge {
        position: absolute;
        top: 16px;
        right: 16px;
        padding: 6px 14px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 800;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        z-index: 10;
        letter-spacing: 0.5px;
    }
    
    .status-available { background: rgba(16, 185, 129, 0.95); color: #fff; }
    .status-soldout { background: rgba(239, 68, 68, 0.95); color: #fff; }
    
    .event-price-tag {
        position: absolute;
        bottom: -16px;
        left: 20px;
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
        padding: 8px 16px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1rem;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        border: 2px solid #fff;
        z-index: 10;
    }
    
    .event-card-body {
        padding: 36px 20px 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .event-card-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    
    .event-card-desc {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 20px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .event-meta-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 20px;
        padding: 16px;
        background: #f8fafc;
        border-radius: 14px;
        border: 1px dashed #e2e8f0;
    }
    
    .event-meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.85rem;
        color: #475569;
        font-weight: 600;
    }
    
    .event-meta-item i {
        color: #6366f1;
        font-size: 1.1rem;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        border-radius: 6px;
    }
    
    .event-card-footer {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        gap: 10px;
    }
    
    .btn-action-modern {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        transition: all 0.2s;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }
    
    .btn-view { background: #eef2ff; color: #4f46e5; }
    .btn-view:hover { background: #4f46e5; color: #fff; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2); }
    
    .btn-edit { background: #fffbeb; color: #d97706; }
    .btn-edit:hover { background: #f59e0b; color: #fff; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(245, 158, 11, 0.2); }
    
    .btn-delete { background: #fef2f2; color: #ef4444; width: 100%; }
    .btn-delete:hover { background: #ef4444; color: #fff; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2); }
    
    .empty-state-modern {
        background: #fff;
        border-radius: 24px;
        border: 2px dashed #e2e8f0;
        padding: 60px 20px;
        text-align: center;
        grid-column: 1 / -1;
    }
    
    .empty-icon-modern {
        font-size: 4rem;
        color: #c7d2fe;
        margin-bottom: 16px;
        display: block;
    }
    
    .pagination-wrapper {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }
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

<div class="events-grid">
    @forelse($events as $event)
        <div class="event-card-modern">
            {{-- Header Image & Badges --}}
            <div class="event-card-header">
                @if($event->kuota_tiket > 0)
                    <div class="event-status-badge status-available">Sisa {{ $event->kuota_tiket }} Tiket</div>
                @else
                    <div class="event-status-badge status-soldout">Tiket Habis</div>
                @endif
                
                @if($event->poster_event)
                    <img src="{{ asset('storage/' . $event->poster_event) }}" class="event-poster-img" alt="Poster {{ $event->nama_event }}" onerror="this.onerror=null; this.src='https://placehold.co/600x400/e2e8f0/64748b?text=No+Image';">
                @else
                    <div class="event-poster-fallback">
                        <i class="bi bi-image"></i>
                    </div>
                @endif
                
                <div class="event-price-tag">
                    Rp{{ number_format($event->harga_tiket, 0, ',', '.') }}
                </div>
            </div>
            
            {{-- Body --}}
            <div class="event-card-body">
                <h3 class="event-card-title">{{ $event->nama_event }}</h3>
                <p class="event-card-desc">{{ Str::limit($event->deskripsi, 80) }}</p>
                
                <div class="event-meta-list">
                    <div class="event-meta-item">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y') }}</span>
                    </div>
                    <div class="event-meta-item">
                        <i class="bi bi-geo-alt-fill" style="color: #10b981; background: #ecfdf5;"></i>
                        <span>{{ Str::limit($event->lokasi, 35) }}</span>
                    </div>
                </div>
                
                {{-- Actions --}}
                <div class="event-card-footer">
                    <a href="{{ route('panitia.events.show', $event->id) }}" class="btn-action-modern btn-view" title="Lihat Detail">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    <a href="{{ route('panitia.events.edit', $event->id) }}" class="btn-action-modern btn-edit" title="Edit Event">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('panitia.events.destroy', $event->id) }}" method="POST" style="flex: 1; display: flex;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action-modern btn-delete" title="Hapus Event" onclick="return confirm('Hapus event {{ addslashes($event->nama_event) }}? Semua data tiket terkait juga akan terhapus!')">
                            <i class="bi bi-trash3"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state-modern">
            <i class="bi bi-calendar-x empty-icon-modern"></i>
            <h3 style="color: #0f172a; font-weight: 800; font-size: 1.5rem; margin-bottom: 8px;">Belum Ada Event</h3>
            <p style="color: #64748b; font-size: 1.05rem; max-width: 400px; margin: 0 auto 24px;">Anda belum membuat event apapun. Mulai kelola event Anda sekarang!</p>
            <a href="{{ route('panitia.events.create') }}" class="btn-primary-custom" style="padding: 12px 28px; font-size: 1rem;">
                <i class="bi bi-plus-circle me-1"></i> Buat Event Pertama
            </a>
        </div>
    @endforelse
</div>

<div class="pagination-wrapper">
    {{ $events->links() }}
</div>
@endsection
