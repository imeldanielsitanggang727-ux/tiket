@extends('layouts.app')

@section('title', 'Jelajah Event')

@section('extra_styles')
<style>
    /* ── Hero Section ── */
    .events-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 24px;
        padding: 48px 40px;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .events-hero::before {
        content: '';
        position: absolute;
        top: -50%; right: -20%;
        width: 400px; height: 400px;
        background: rgba(255,255,255,0.07);
        border-radius: 50%;
    }
    .events-hero::after {
        content: '';
        position: absolute;
        bottom: -60%; left: -10%;
        width: 350px; height: 350px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .events-hero h1 {
        color: #ffffff;
        font-size: 2.2rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        position: relative;
        z-index: 1;
    }
    .events-hero p {
        color: rgba(255,255,255,0.85);
        font-size: 1.05rem;
        position: relative;
        z-index: 1;
    }

    /* ── Search Bar ── */
    .search-bar-wrapper {
        position: relative;
        z-index: 1;
        margin-top: 24px;
    }
    .search-bar-wrapper .search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #6366f1;
        font-size: 1.1rem;
        pointer-events: none;
    }
    .search-input {
        width: 100%;
        max-width: 540px;
        background: #ffffff !important;
        border: 2px solid transparent !important;
        border-radius: 999px !important;
        padding: 14px 20px 14px 50px !important;
        font-size: 1rem !important;
        color: #0f172a !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15) !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .search-input:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 8px 32px rgba(99,102,241,0.25) !important;
        outline: none;
    }
    .search-input::placeholder { color: #94a3b8 !important; }

    /* ── Event Card ── */
    .event-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .event-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(79,70,229,0.12);
        border-color: #c7d2fe;
    }
    .event-poster {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }
    .event-poster-placeholder {
        height: 200px;
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .event-body {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .event-name {
        color: #0f172a;
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 12px;
        line-height: 1.4;
    }
    .event-meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 6px;
        font-weight: 500;
    }
    .event-meta-item i {
        width: 18px;
        text-align: center;
        flex-shrink: 0;
    }
    .event-footer {
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .event-price {
        font-size: 1.25rem;
        font-weight: 800;
        color: #4f46e5;
    }
    .event-price-label {
        font-size: 0.72rem;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 2px;
    }
    .btn-beli {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
        border: none;
        border-radius: 999px;
        padding: 8px 20px;
        font-size: 0.875rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(99,102,241,0.25);
        white-space: nowrap;
    }
    .btn-beli:hover {
        color: #fff;
        transform: scale(1.05);
        box-shadow: 0 6px 18px rgba(99,102,241,0.35);
    }
    .quota-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #f0fdf4;
        border: 1px solid #86efac;
        border-radius: 999px;
        padding: 2px 10px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #16a34a;
    }

    /* ── Empty & No Result ── */
    .empty-state {
        background: #ffffff;
        border: 1.5px dashed #e2e8f0;
        border-radius: 20px;
        padding: 60px 20px;
        text-align: center;
    }
    .empty-state i { color: #c7d2fe; font-size: 4rem; display: block; margin-bottom: 16px; }
    .empty-state h5 { color: #334155; font-weight: 700; }
    .empty-state p  { color: #94a3b8; font-size: 0.9rem; }

    /* ── Pagination ── */
    .page-link { color: #4f46e5; border-color: #e2e8f0; }
    .page-link:hover { background: #eef2ff; color: #4f46e5; }
    .page-item.active .page-link { background: #4f46e5; border-color: #4f46e5; }
    .page-item.disabled .page-link { color: #cbd5e1; }

    /* ── Hidden for search ── */
    .event-col { transition: opacity 0.2s; }
    .event-col.hidden { display: none !important; }
</style>
@endsection

@section('content')

{{-- Hero + Search --}}
<div class="events-hero mb-4">
    <h1><i class="bi bi-stars me-2"></i> Eksplorasi Event Menarik</h1>
    <p class="mb-0">Temukan konser, seminar, dan event favoritmu — pesan tiketnya sekarang!</p>

    <div class="search-bar-wrapper d-flex justify-content-center">
        <div style="position:relative; width:100%; max-width:540px;">
            <i class="bi bi-search search-icon"></i>
            <input type="text"
                   id="searchInput"
                   class="search-input form-control"
                   placeholder="Cari nama event, lokasi..."
                   autocomplete="off">
        </div>
    </div>
</div>

{{-- Hasil Search Info --}}
<div id="search-result-info" class="mb-3" style="display:none; color:#64748b; font-size:0.9rem;">
    Menampilkan hasil untuk: <strong id="search-keyword" style="color:#4f46e5;"></strong>
    &nbsp; <span id="result-count" class="badge rounded-pill" style="background:#eef2ff; color:#4f46e5;"></span>
    &mdash; <a href="#" onclick="clearSearch()" style="color:#ef4444; text-decoration:none; font-weight:600;">Hapus pencarian</a>
</div>

{{-- Category Filter --}}
<div class="mb-4 d-flex flex-wrap gap-2">
    @php
        $categories = ['Konser', 'Seminar', 'Olahraga', 'Pameran', 'Hiburan', 'Lainnya'];
    @endphp
    <a href="{{ route('peserta.events') }}" class="btn rounded-pill px-4 {{ $kategoriAktif == '' ? 'btn-primary' : 'btn-outline-primary' }}" style="{{ $kategoriAktif == '' ? 'background: linear-gradient(135deg, #4f46e5, #6366f1); border: none;' : '' }}">Semua</a>
    @foreach($categories as $kat)
        <a href="{{ route('peserta.events', ['kategori' => $kat]) }}" class="btn rounded-pill px-4 {{ $kategoriAktif == $kat ? 'btn-primary' : 'btn-outline-primary' }}" style="{{ $kategoriAktif == $kat ? 'background: linear-gradient(135deg, #4f46e5, #6366f1); border: none;' : '' }}">{{ $kat }}</a>
    @endforeach
</div>

@if($events->count() > 0)
    <div class="row g-4 mb-5" id="events-container">
        @foreach($events as $event)
        <div class="col-sm-6 col-lg-4 event-col" data-name="{{ strtolower($event->nama_event) }}" data-lokasi="{{ strtolower($event->lokasi) }}">
            <div class="event-card">
                {{-- Poster --}}
                @if($event->poster_event)
                    <img src="{{ asset('storage/' . $event->poster_event) }}"
                         class="event-poster"
                         alt="{{ $event->nama_event }}"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="event-poster-placeholder" style="display:none;">
                        <i class="bi bi-image" style="font-size:3rem; color:#a5b4fc;"></i>
                    </div>
                @else
                    <div class="event-poster-placeholder">
                        <i class="bi bi-calendar-event" style="font-size:3rem; color:#a5b4fc;"></i>
                    </div>
                @endif

                {{-- Body --}}
                <div class="event-body">
                    <div class="event-name">{{ $event->nama_event }}</div>

                    <div class="event-meta-item">
                        <i class="bi bi-calendar3" style="color:#6366f1;"></i>
                        {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y, H:i') }} WIB
                    </div>
                    <div class="event-meta-item">
                        <i class="bi bi-geo-alt-fill" style="color:#ef4444;"></i>
                        {{ Str::limit($event->lokasi, 45) }}
                    </div>
                    <div class="event-meta-item">
                        <span class="quota-badge">
                            <i class="bi bi-person-fill"></i>
                            {{ $event->kuota_tiket }} Kursi Tersisa
                        </span>
                    </div>

                    <div class="event-footer">
                        <div>
                            <div class="event-price-label">Harga Tiket</div>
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

    {{-- No results from search --}}
    <div id="no-search-result" class="empty-state" style="display:none;">
        <i class="bi bi-search"></i>
        <h5>Event Tidak Ditemukan</h5>
        <p>Tidak ada event yang cocok dengan kata kunci Anda.<br>Coba kata kunci lain.</p>
        <button onclick="clearSearch()" class="btn btn-sm mt-2" style="background:#eef2ff; color:#4f46e5; border-radius:999px; padding:8px 24px; font-weight:700; border:none;">
            Tampilkan Semua Event
        </button>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4" id="pagination-wrapper">
        {{ $events->links('pagination::bootstrap-5') }}
    </div>

@else
    <div class="empty-state">
        <i class="bi bi-calendar-x"></i>
        <h5>Belum Ada Event Tersedia</h5>
        <p>Nantikan event-event spektakuler yang akan datang. Pantau terus halaman ini!</p>
    </div>
@endif

@endsection

@section('scripts')
<script>
const searchInput     = document.getElementById('searchInput');
const eventsContainer = document.getElementById('events-container');
const resultInfo      = document.getElementById('search-result-info');
const keywordEl       = document.getElementById('search-keyword');
const countEl         = document.getElementById('result-count');
const noResult        = document.getElementById('no-search-result');
const pagination      = document.getElementById('pagination-wrapper');

function clearSearch() {
    searchInput.value = '';
    doSearch();
    searchInput.focus();
}

function doSearch() {
    const keyword = searchInput.value.trim().toLowerCase();
    const cols    = document.querySelectorAll('.event-col');
    let visible   = 0;

    cols.forEach(col => {
        const name   = col.dataset.name   || '';
        const lokasi = col.dataset.lokasi || '';
        const match  = name.includes(keyword) || lokasi.includes(keyword);
        col.classList.toggle('hidden', !match);
        if (match) visible++;
    });

    if (keyword.length > 0) {
        resultInfo.style.display = 'block';
        keywordEl.textContent    = searchInput.value.trim();
        countEl.textContent      = visible + ' event';
        noResult.style.display   = visible === 0 ? 'block' : 'none';
        if (pagination) pagination.style.display = 'none';
    } else {
        resultInfo.style.display = 'none';
        noResult.style.display   = 'none';
        if (pagination) pagination.style.display = '';
    }
}

if (searchInput) {
    searchInput.addEventListener('input', doSearch);
    searchInput.addEventListener('keydown', e => {
        if (e.key === 'Escape') clearSearch();
    });
}
</script>
@endsection
