@extends('layouts.app')

@section('title', 'Profil Saya')

@section('extra_styles')
<style>
    /* ── Header ── */
    .profile-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 24px;
        padding: 40px;
        margin-bottom: -60px; /* Overlap effect */
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .profile-hero::before {
        content: '';
        position: absolute;
        top: -50%; right: -20%;
        width: 300px; height: 300px;
        background: rgba(255,255,255,0.07);
        border-radius: 50%;
    }
    .profile-hero::after {
        content: '';
        position: absolute;
        bottom: -60%; left: -10%;
        width: 250px; height: 250px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .hero-btn-back {
        position: absolute;
        top: 24px;
        left: 24px;
        background: rgba(255,255,255,0.2);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.3);
        padding: 8px 16px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        backdrop-filter: blur(4px);
        transition: all 0.2s;
        z-index: 2;
    }
    .hero-btn-back:hover {
        background: #fff;
        color: #4f46e5;
    }

    /* ── Profile Card ── */
    .profile-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        padding: 40px;
        position: relative;
        z-index: 10;
        margin-bottom: 24px;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        border: 4px solid #fff;
        box-shadow: 0 8px 24px rgba(99,102,241,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        font-weight: 800;
        color: #4f46e5;
        margin: -80px auto 20px; /* Pulls avatar up into hero */
    }
    .profile-name {
        color: #0f172a;
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 8px;
        text-align: center;
    }
    .profile-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        margin: 0 auto 24px;
    }
    .role-panitia {
        background: #eef2ff;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
    }
    .role-peserta {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #86efac;
    }

    /* ── Info Groups ── */
    .info-group {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .info-icon {
        width: 48px;
        height: 48px;
        background: #fff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #6366f1;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        flex-shrink: 0;
    }
    .info-content { flex: 1; }
    .info-label {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 1.05rem;
        color: #0f172a;
        font-weight: 600;
    }

    .form-label-custom {
        font-weight: 600;
        color: #334155;
        font-size: 0.95rem;
        margin-bottom: 8px;
        display: inline-block;
    }
    
    .nav-pills-custom .nav-link {
        color: #64748b;
        font-weight: 600;
        border-radius: 12px;
        padding: 12px 20px;
        transition: all 0.2s;
    }
    .nav-pills-custom .nav-link.active {
        background: #eef2ff;
        color: #4f46e5;
    }
</style>
@endsection

@section('content')
<div class="container pb-5">

    {{-- Hero Section --}}
    <div class="profile-hero">
        <a href="{{ $user->isPanitia() ? route('panitia.dashboard') : route('peserta.dashboard') }}" class="hero-btn-back">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div style="height: 60px;"></div> {{-- Spacer for the avatar overlap --}}
    </div>

    <div class="row">
        <!-- Sidebar / Info Profile -->
        <div class="col-lg-4">
            <div class="profile-card text-center" style="padding: 40px 24px;">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                
                <div class="profile-name">{{ $user->name }}</div>
                
                <div class="profile-role-badge {{ $user->isPanitia() ? 'role-panitia' : 'role-peserta' }}">
                    <i class="bi {{ $user->isPanitia() ? 'bi-shield-check' : 'bi-person-check-fill' }}"></i>
                    Peran: {{ ucfirst($user->role) }}
                </div>

                <div class="info-group text-start">
                    <div class="info-icon">
                        <i class="bi bi-calendar-event-fill" style="color: #10b981;"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Bergabung Sejak</div>
                        <div class="info-value">{{ $user->created_at->translatedFormat('d F Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Edit & Password -->
        <div class="col-lg-8">
            <div class="profile-card" style="margin-top: 0; padding: 32px;">
                
                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-pills-custom mb-4" id="profileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit" type="button" role="tab" aria-controls="edit" aria-selected="true">
                            <i class="bi bi-person-lines-fill me-2"></i> Edit Profil
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab" aria-controls="password" aria-selected="false">
                            <i class="bi bi-shield-lock-fill me-2"></i> Ganti Password
                        </button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content" id="profileTabsContent">
                    <!-- Tab Edit Profil -->
                    <div class="tab-pane fade show active" id="edit" role="tabpanel" aria-labelledby="edit-tab">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label class="form-label-custom" for="name">Nama Lengkap</label>
                                <input type="text" class="form-control-custom form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label-custom" for="email">Alamat Email</label>
                                <input type="email" class="form-control-custom form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn-primary-custom w-100 py-2">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan Profil
                            </button>
                        </form>
                    </div>

                    <!-- Tab Ganti Password -->
                    <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
                        <form action="{{ route('profile.password') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label-custom" for="current_password">Password Saat Ini</label>
                                <input type="password" class="form-control-custom form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                                @error('current_password')
                                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom" for="password">Password Baru</label>
                                <input type="password" class="form-control-custom form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback" style="color: #ef4444;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label-custom" for="password_confirmation">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control-custom form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>

                            <button type="submit" class="btn-primary-custom w-100 py-2" style="background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">
                                <i class="bi bi-key-fill me-2"></i> Update Password
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
