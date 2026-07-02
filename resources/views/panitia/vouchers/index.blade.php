@extends('layouts.app')

@section('title', 'Kelola Voucher')

@section('extra_styles')
<style>
    .page-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 24px;
        padding: 32px 36px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: ''; position: absolute;
        top: -40%; right: -5%;
        width: 260px; height: 260px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .page-hero h1 { color:#fff; font-size:1.8rem; font-weight:800; margin:0 0 4px; position:relative; }
    .page-hero p  { color:rgba(255,255,255,0.8); margin:0; position:relative; }

    .table-container {
        background:#fff; border-radius:20px; border:1px solid #e2e8f0;
        box-shadow:0 4px 16px rgba(0,0,0,0.02); padding:24px;
    }
    .table-custom { width:100%; margin-bottom:0; color:#334155; }
    .table-custom th {
        background:#f8fafc; color:#64748b; font-size:0.73rem; font-weight:700;
        text-transform:uppercase; letter-spacing:0.5px; padding:13px 16px;
        border-bottom:2px solid #e2e8f0; border-top:none; white-space:nowrap;
    }
    .table-custom td { padding:14px 16px; vertical-align:middle; border-bottom:1px solid #f1f5f9; font-size:0.9rem; }
    .table-custom tbody tr:hover { background:#f8fafc; }

    .badge-aktif    { background:#d1fae5; color:#059669; padding:4px 12px; border-radius:999px; font-size:0.75rem; font-weight:700; }
    .badge-nonaktif { background:#fef2f2; color:#dc2626; padding:4px 12px; border-radius:999px; font-size:0.75rem; font-weight:700; }
    .badge-kode     { background:#eef2ff; color:#4f46e5; padding:5px 12px; border-radius:8px; font-size:0.85rem; font-weight:800; font-family:monospace; letter-spacing:1px; }

    .btn-sm-action { display:inline-flex; align-items:center; gap:4px; padding:6px 12px; border-radius:8px; font-size:0.8rem; font-weight:600; transition:all 0.2s; border:none; cursor:pointer; text-decoration:none; }
    .btn-sm-edit   { background:#eef2ff; color:#4f46e5; } .btn-sm-edit:hover   { background:#4f46e5; color:#fff; }
    .btn-sm-delete { background:#fef2f2; color:#ef4444; } .btn-sm-delete:hover { background:#ef4444; color:#fff; }
</style>
@endsection

@section('content')
<div class="page-hero">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-ticket-perforated me-2"></i> Kelola Voucher</h1>
            <p>Buat dan atur kode diskon untuk peserta event.</p>
        </div>
        <a href="{{ route('panitia.vouchers.create') }}" class="btn-primary-custom" style="text-decoration:none;">
            <i class="bi bi-plus-circle-fill me-1"></i> Buat Voucher Baru
        </a>
    </div>
</div>

@if($vouchers->count())
<div class="table-container">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama / Deskripsi</th>
                    <th>Tipe Diskon</th>
                    <th>Nilai</th>
                    <th class="text-center">Pemakaian</th>
                    <th>Berlaku Hingga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vouchers as $voucher)
                <tr>
                    <td><span class="badge-kode">{{ $voucher->kode }}</span></td>
                    <td style="font-weight:600; color:#0f172a;">{{ $voucher->nama }}</td>
                    <td style="color:#64748b; font-size:0.85rem; text-transform:capitalize;">{{ $voucher->tipe_diskon }}</td>
                    <td style="font-weight:700; color:#16a34a;">
                        @if($voucher->tipe_diskon === 'persentase')
                            {{ $voucher->nilai_diskon }}%
                        @else
                            Rp {{ number_format($voucher->nilai_diskon, 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="text-center">
                        <span style="font-weight:700; color:#334155;">{{ $voucher->jumlah_digunakan }}</span>
                        <span style="color:#94a3b8;">/{{ $voucher->maks_penggunaan }}</span>
                    </td>
                    <td style="font-size:0.85rem; color:#64748b;">
                        {{ $voucher->berlaku_hingga ? $voucher->berlaku_hingga->format('d M Y') : '♾️ Tanpa batas' }}
                    </td>
                    <td>
                        @if($voucher->aktif && $voucher->isValid())
                            <span class="badge-aktif"><i class="bi bi-check-circle-fill me-1"></i>Aktif</span>
                        @else
                            <span class="badge-nonaktif"><i class="bi bi-x-circle-fill me-1"></i>Non-aktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('panitia.vouchers.edit', $voucher) }}" class="btn-sm-action btn-sm-edit">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form action="{{ route('panitia.vouchers.destroy', $voucher) }}" method="POST" onsubmit="return confirm('Hapus voucher {{ $voucher->kode }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-sm-action btn-sm-delete">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $vouchers->links('pagination::bootstrap-5') }}
    </div>
</div>
@else
<div style="background:#fff; border:1.5px dashed #e2e8f0; border-radius:20px; padding:70px 24px; text-align:center;">
    <i class="bi bi-ticket-perforated" style="font-size:4rem; color:#c7d2fe; display:block; margin-bottom:18px;"></i>
    <h5 style="color:#334155; font-weight:700;">Belum Ada Voucher</h5>
    <p style="color:#94a3b8; font-size:0.9rem;">Klik tombol "Buat Voucher Baru" untuk membuat kode promo pertama Anda.</p>
    <a href="{{ route('panitia.vouchers.create') }}" class="btn-primary-custom mt-3" style="text-decoration:none; display:inline-block;">
        <i class="bi bi-plus-circle-fill me-1"></i> Buat Voucher
    </a>
</div>
@endif
@endsection
