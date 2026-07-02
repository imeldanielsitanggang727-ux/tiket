@extends('layouts.app')

@section('title', 'Buat Voucher Baru')

@section('extra_styles')
<style>
    .form-card {
        background:#fff; border-radius:20px; border:1px solid #e2e8f0;
        box-shadow:0 4px 16px rgba(0,0,0,0.03); padding:36px;
        max-width:700px; margin:0 auto;
    }
    .form-section-title {
        font-size:0.72rem; font-weight:800; color:#94a3b8;
        text-transform:uppercase; letter-spacing:1px;
        margin-bottom:16px; padding-bottom:10px;
        border-bottom:1px dashed #e2e8f0;
    }
    .form-label { font-weight:700; font-size:0.88rem; color:#334155; margin-bottom:6px; }
    .form-control, .form-select {
        border:1.5px solid #e2e8f0; border-radius:10px; padding:11px 14px;
        font-size:0.9rem; transition:all 0.2s; background:#fff;
    }
    .form-control:focus, .form-select:focus {
        border-color:#818cf8; box-shadow:0 0 0 4px rgba(99,102,241,0.1); outline:none;
    }
    .form-hint { font-size:0.78rem; color:#94a3b8; margin-top:5px; }
    .preview-badge {
        display:inline-block; background:#eef2ff; color:#4f46e5;
        padding:6px 16px; border-radius:8px; font-size:1rem; font-weight:800;
        font-family:monospace; letter-spacing:2px; min-width:120px; text-align:center;
        border:2px dashed #c7d2fe;
    }
</style>
@endsection

@section('content')
<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('panitia.vouchers.index') }}" style="color:#64748b; text-decoration:none; font-weight:600;">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h1 class="fw-bold mb-0" style="color:#0f172a; font-size:1.6rem;">
        <i class="bi bi-plus-circle-fill me-2" style="color:#6366f1;"></i> Buat Voucher Baru
    </h1>
</div>

<div class="form-card">
    @if($errors->any())
    <div class="alert alert-danger rounded-3 mb-4">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('panitia.vouchers.store') }}" method="POST">
        @csrf

        <div class="form-section-title">Identitas Voucher</div>
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Kode Voucher <span class="text-danger">*</span></label>
                <input type="text" name="kode" class="form-control text-uppercase fw-bold"
                       placeholder="cth: EARLYBIRD20" value="{{ old('kode') }}"
                       style="letter-spacing:1.5px; font-family:monospace;"
                       oninput="document.getElementById('kode-preview').textContent = this.value.toUpperCase() || 'PREVIEW'">
                <div class="form-hint">Tulis kapital, tanpa spasi.</div>
            </div>
            <div class="col-md-7">
                <label class="form-label">Preview Kode</label>
                <div class="pt-2">
                    <span class="preview-badge" id="kode-preview">PREVIEW</span>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">Nama / Deskripsi Voucher <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control"
                       placeholder="cth: Diskon Early Bird 20%" value="{{ old('nama') }}">
            </div>
            <div class="col-12">
                <label class="form-label">Berlaku Untuk Event (Opsional)</label>
                <select name="event_id" class="form-select">
                    <option value="">-- Semua Event --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->nama_event }}
                        </option>
                    @endforeach
                </select>
                <div class="form-hint">Kosongkan jika voucher berlaku untuk semua event.</div>
            </div>
        </div>

        <div class="form-section-title">Besaran Diskon</div>
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Tipe Diskon <span class="text-danger">*</span></label>
                <select name="tipe_diskon" class="form-select">
                    <option value="persentase" {{ old('tipe_diskon') === 'persentase' ? 'selected' : '' }}>Persentase (%)</option>
                    <option value="nominal"    {{ old('tipe_diskon') === 'nominal'    ? 'selected' : '' }}>Nominal (Rp)</option>
                </select>
            </div>
            <div class="col-md-7">
                <label class="form-label">Nilai Diskon <span class="text-danger">*</span></label>
                <input type="number" name="nilai_diskon" class="form-control"
                       placeholder="cth: 20 (untuk 20%) atau 50000 (untuk Rp 50.000)"
                       value="{{ old('nilai_diskon') }}" min="1">
                <div class="form-hint">Jika persentase, max 100. Jika nominal, masukkan angka Rupiah.</div>
            </div>
        </div>

        <div class="form-section-title">Batas & Masa Berlaku</div>
        <div class="row g-3 mb-5">
            <div class="col-md-6">
                <label class="form-label">Maksimal Penggunaan <span class="text-danger">*</span></label>
                <input type="number" name="maks_penggunaan" class="form-control"
                       value="{{ old('maks_penggunaan', 100) }}" min="1">
                <div class="form-hint">Berapa kali voucher ini bisa dipakai secara total.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Berlaku Hingga</label>
                <input type="date" name="berlaku_hingga" class="form-control"
                       value="{{ old('berlaku_hingga') }}">
                <div class="form-hint">Kosongkan jika tidak ada batas waktu.</div>
            </div>
            <div class="col-12">
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="aktif" id="aktifSwitch" value="1" checked>
                    <label class="form-check-label fw-bold" for="aktifSwitch" style="color:#334155;">
                        Aktifkan Voucher Sekarang
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn-primary-custom" style="text-decoration:none;">
                <i class="bi bi-check-circle-fill me-1"></i> Simpan Voucher
            </button>
            <a href="{{ route('panitia.vouchers.index') }}"
               style="background:#f1f5f9; color:#64748b; padding:10px 24px; border-radius:999px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center;">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
