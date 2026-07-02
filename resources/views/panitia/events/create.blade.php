@extends('layouts.app')

@section('title', 'Tambah Event Baru')

@section('extra_styles')
<style>
    .form-container {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.02);
        padding: 32px;
    }
    .form-label-custom {
        font-weight: 600;
        color: #334155;
        font-size: 0.95rem;
        margin-bottom: 8px;
        display: inline-block;
    }
    .form-control-custom {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
        border-radius: 12px !important;
        padding: 14px 16px !important;
        transition: all 0.2s;
    }
    .form-control-custom:focus {
        background: #ffffff !important;
        border-color: #818cf8 !important;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
    }
    .form-control-custom::placeholder {
        color: #94a3b8 !important;
    }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold" style="color: #0f172a; font-size: 1.8rem; letter-spacing: -0.5px;">
            <i class="bi bi-plus-circle-fill me-2" style="color: #6366f1;"></i> Tambah Event Baru
        </h1>
        <p class="mb-0" style="color: #64748b; font-size: 1.05rem;">Isi formulir di bawah untuk mempublikasikan event baru</p>
    </div>
    <a href="{{ route('panitia.events.index') }}"
       style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: all 0.2s;">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="form-container">
    @if($errors->any())
        <div class="alert alert-danger mb-4" style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; border-radius:12px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Perbaiki kesalahan berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('panitia.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Nama Event -->
            <div class="col-md-6">
                <label class="form-label-custom" for="nama_event">
                    <i class="bi bi-card-heading me-1 text-primary"></i> Nama Event <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" class="form-control-custom form-control @error('nama_event') is-invalid @enderror"
                       id="nama_event" name="nama_event"
                       placeholder="Contoh: Festival Musik Nusantara 2026"
                       value="{{ old('nama_event') }}" required>
                @error('nama_event')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kategori Event -->
            <div class="col-md-6">
                <label class="form-label-custom" for="kategori">
                    <i class="bi bi-tags-fill me-1 text-primary"></i> Kategori <span style="color: #ef4444;">*</span>
                </label>
                <select class="form-control-custom form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                    <option value="" disabled selected>Pilih kategori event...</option>
                    <option value="Konser" {{ old('kategori') == 'Konser' ? 'selected' : '' }}>Konser / Musik</option>
                    <option value="Seminar" {{ old('kategori') == 'Seminar' ? 'selected' : '' }}>Seminar / Workshop</option>
                    <option value="Olahraga" {{ old('kategori') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                    <option value="Pameran" {{ old('kategori') == 'Pameran' ? 'selected' : '' }}>Pameran / Expo</option>
                    <option value="Hiburan" {{ old('kategori') == 'Hiburan' ? 'selected' : '' }}>Hiburan / Stand Up</option>
                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('kategori')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal & Lokasi -->
            <div class="col-md-6">
                <label class="form-label-custom" for="tanggal_event">
                    <i class="bi bi-calendar3 me-1 text-primary"></i> Tanggal Event <span style="color: #ef4444;">*</span>
                </label>
                <input type="date" class="form-control-custom form-control @error('tanggal_event') is-invalid @enderror"
                       id="tanggal_event" name="tanggal_event"
                       value="{{ old('tanggal_event') }}" required>
                @error('tanggal_event')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label-custom" for="lokasi">
                    <i class="bi bi-geo-alt-fill me-1 text-success"></i> Lokasi <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" class="form-control-custom form-control @error('lokasi') is-invalid @enderror"
                       id="lokasi" name="lokasi"
                       placeholder="Contoh: Balai Kota Jakarta"
                       value="{{ old('lokasi') }}" required>
                @error('lokasi')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Harga & Kuota Reguler -->
            <div class="col-md-6">
                <label class="form-label-custom" for="harga_tiket">
                    <i class="bi bi-cash-stack me-1 text-success"></i> Harga Tiket Reguler (Rp) <span style="color: #ef4444;">*</span>
                </label>
                <input type="number" class="form-control-custom form-control @error('harga_tiket') is-invalid @enderror"
                       id="harga_tiket" name="harga_tiket"
                       placeholder="150000" min="0" step="1000"
                       value="{{ old('harga_tiket') }}" required>
                @error('harga_tiket')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label-custom" for="kuota_tiket">
                    <i class="bi bi-people-fill me-1 text-info"></i> Kuota Tiket Reguler <span style="color: #ef4444;">*</span>
                </label>
                <input type="number" class="form-control-custom form-control @error('kuota_tiket') is-invalid @enderror"
                       id="kuota_tiket" name="kuota_tiket"
                       placeholder="100" min="1"
                       value="{{ old('kuota_tiket') }}" required>
                @error('kuota_tiket')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Harga & Kuota VIP (Opsional) -->
            <div class="col-md-6">
                <label class="form-label-custom" for="harga_tiket_vip">
                    <i class="bi bi-star-fill me-1 text-warning"></i> Harga Tiket VIP (Rp) 
                    <span style="color: #64748b; font-weight: 400; font-size: 0.8rem;"> (Opsional)</span>
                </label>
                <input type="number" class="form-control-custom form-control @error('harga_tiket_vip') is-invalid @enderror"
                       id="harga_tiket_vip" name="harga_tiket_vip"
                       placeholder="300000" min="0" step="1000"
                       value="{{ old('harga_tiket_vip') }}">
                @error('harga_tiket_vip')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label-custom" for="kuota_tiket_vip">
                    <i class="bi bi-star-fill me-1 text-warning"></i> Kuota Tiket VIP 
                    <span style="color: #64748b; font-weight: 400; font-size: 0.8rem;"> (Opsional)</span>
                </label>
                <input type="number" class="form-control-custom form-control @error('kuota_tiket_vip') is-invalid @enderror"
                       id="kuota_tiket_vip" name="kuota_tiket_vip"
                       placeholder="20" min="1"
                       value="{{ old('kuota_tiket_vip') }}">
                @error('kuota_tiket_vip')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="col-12">
                <label class="form-label-custom" for="deskripsi">
                    <i class="bi bi-text-paragraph me-1 text-primary"></i> Deskripsi Event <span style="color: #ef4444;">*</span>
                </label>
                <textarea class="form-control-custom form-control @error('deskripsi') is-invalid @enderror"
                          id="deskripsi" name="deskripsi" rows="5"
                          placeholder="Jelaskan detail event, rundown acara, dan informasi penting lainnya..."
                          required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Dynamic Addons -->
            <div class="col-12">
                <label class="form-label-custom">
                    <i class="bi bi-gift me-1 text-primary"></i> Opsi Tambahan (Addons) 
                    <span style="color: #64748b; font-weight: 400; font-size: 0.8rem;">(Opsional - Contoh: Kaos, Merchandise)</span>
                </label>
                <div id="addons-container">
                    <!-- Default 1 empty addon row -->
                    <div class="row g-2 mb-2 addon-row">
                        <div class="col-md-5">
                            <input type="text" class="form-control-custom form-control" name="addons[0][nama]" placeholder="Nama Addon (contoh: Kaos Event)">
                        </div>
                        <div class="col-md-5">
                            <input type="number" class="form-control-custom form-control" name="addons[0][harga]" placeholder="Harga Addon (contoh: 50000)" min="0">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger w-100 btn-remove-addon" style="height: 100%; border-radius: 12px;">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="btn-add-addon" style="border-radius: 10px;">
                    <i class="bi bi-plus-lg"></i> Tambah Addon
                </button>
            </div>

            <!-- Upload Poster -->
            <div class="col-12">
                <label class="form-label-custom" for="poster_event">
                    <i class="bi bi-image-fill me-1 text-warning"></i> Poster Event <span style="color: #ef4444;">*</span>
                    <span style="color: #64748b; font-weight: 400; font-size: 0.8rem;"> (JPG, JPEG, PNG — Maks 2MB)</span>
                </label>
                <input type="file" class="form-control-custom form-control @error('poster_event') is-invalid @enderror"
                       id="poster_event" name="poster_event"
                       accept="image/jpg,image/jpeg,image/png"
                       onchange="previewPoster(this)" required>
                @error('poster_event')
                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                @enderror
                <!-- Poster Preview -->
                <div id="posterPreview" class="mt-3" style="display: none;">
                    <img id="posterImg" src="" alt="Preview Poster"
                         style="max-height: 250px; border-radius: 12px; border: 4px solid #f8fafc; box-shadow: 0 4px 12px rgba(0,0,0,0.1); object-fit: cover;">
                </div>
            </div>

            <!-- Submit -->
            <div class="col-12 d-flex gap-3 mt-4">
                <button type="submit" class="btn-primary-custom"
                        style="padding: 12px 30px; font-size: 1.05rem;">
                    <i class="bi bi-cloud-upload-fill me-2"></i> Publikasikan Event
                </button>
                <a href="{{ route('panitia.events.index') }}"
                   style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; padding: 12px 24px; border-radius: 999px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; transition: all 0.2s;">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
function previewPoster(input) {
    const preview = document.getElementById('posterPreview');
    const img = document.getElementById('posterImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    let addonIndex = 1;
    const container = document.getElementById('addons-container');
    const btnAdd = document.getElementById('btn-add-addon');

    btnAdd.addEventListener('click', function() {
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 addon-row';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" class="form-control-custom form-control" name="addons[${addonIndex}][nama]" placeholder="Nama Addon (contoh: Kaos Event)">
            </div>
            <div class="col-md-5">
                <input type="number" class="form-control-custom form-control" name="addons[${addonIndex}][harga]" placeholder="Harga Addon (contoh: 50000)" min="0">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger w-100 btn-remove-addon" style="height: 100%; border-radius: 12px;">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>
        `;
        container.appendChild(row);
        addonIndex++;
    });

    container.addEventListener('click', function(e) {
        if(e.target.closest('.btn-remove-addon')) {
            e.target.closest('.addon-row').remove();
        }
    });
});
</script>
@endsection
