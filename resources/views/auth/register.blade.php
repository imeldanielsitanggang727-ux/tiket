<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — E-Ticketing Event</title>
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #0ea5e9;
            --dark: #0f172a;
            --text-main: #334155;
            --text-muted: #64748b;
        }

        * { font-family: 'Outfit', sans-serif; }

        body {
            background: #f8fafc;
            min-height: 100vh;
            margin: 0;
            display: flex;
        }

        /* ── Split Layout ── */
        .auth-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        .auth-left {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #ffffff;
            position: relative;
            z-index: 10;
        }

        .auth-right {
            flex: 1.2;
            background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 40px;
            color: #fff;
            text-align: center;
        }
        @media (min-width: 992px) {
            .auth-right { display: flex; }
        }

        /* Decorative blobs on right side */
        .auth-right::before {
            content: ''; position: absolute;
            top: -10%; left: -10%;
            width: 500px; height: 500px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .auth-right::after {
            content: ''; position: absolute;
            bottom: -20%; right: -10%;
            width: 600px; height: 600px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }

        /* ── Form Styling ── */
        .form-wrapper {
            width: 100%;
            max-width: 440px;
        }
        .form-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        .form-subtitle {
            color: var(--text-muted);
            margin-bottom: 32px;
            font-size: 1.05rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .input-group-custom {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s;
        }
        .input-group-custom:focus-within {
            border-color: var(--primary-light);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        .input-icon {
            padding: 12px 16px;
            color: #94a3b8;
            font-size: 1.1rem;
        }
        .input-group-custom:focus-within .input-icon {
            color: var(--primary);
        }
        .form-control-custom {
            border: none;
            background: transparent;
            padding: 14px 16px 14px 0;
            width: 100%;
            color: var(--dark);
            outline: none;
            font-family: 'Inter', sans-serif;
        }
        .form-control-custom::placeholder {
            color: #cbd5e1;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary), #6366f1);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 1.05rem;
            font-weight: 700;
            width: 100%;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
            margin-top: 24px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
        }
        .login-link a:hover {
            text-decoration: underline;
        }

        /* Errors */
        .invalid-feedback {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 4px;
            display: block;
        }
        .has-error {
            border-color: #fca5a5 !important;
            background: #fef2f2 !important;
        }
        .has-error .input-icon { color: #ef4444; }

    </style>
</head>
<body>

<div class="auth-container">
    
    <!-- LEFT SIDE: FORM -->
    <div class="auth-left">
        <div class="form-wrapper">
            
            <div class="d-flex align-items-center mb-4">
                <div style="width:40px; height:40px; background:var(--primary); color:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; margin-right:12px;">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </div>
                <span class="fw-bold fs-5 text-dark">E-Ticketing</span>
            </div>

            <h1 class="form-title">Daftar Akun Baru</h1>
            <p class="form-subtitle">Buat akun untuk mulai membeli tiket event favoritmu.</p>

            @if($errors->any())
                <div class="alert alert-danger" style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; border-radius:12px; font-size:0.9rem;">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <div class="input-group-custom @error('name') has-error @enderror">
                        <div class="input-icon"><i class="bi bi-person"></i></div>
                        <input type="text" class="form-control-custom" id="name" name="name" 
                               placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required autofocus>
                    </div>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-group-custom @error('email') has-error @enderror">
                        <div class="input-icon"><i class="bi bi-envelope"></i></div>
                        <input type="email" class="form-control-custom" id="email" name="email" 
                               placeholder="email@contoh.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group-custom @error('password') has-error @enderror">
                        <div class="input-icon"><i class="bi bi-lock"></i></div>
                        <input type="password" class="form-control-custom" id="password" name="password" 
                               placeholder="Minimal 8 karakter" required>
                    </div>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-group-custom">
                        <div class="input-icon"><i class="bi bi-check-circle"></i></div>
                        <input type="password" class="form-control-custom" id="password_confirmation" name="password_confirmation" 
                               placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    Daftar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>

        </div>
    </div>

    <!-- RIGHT SIDE: BRANDING -->
    <div class="auth-right">
        <div style="position:relative; z-index:2;">
            <i class="bi bi-stars" style="font-size:3rem; color:#c7d2fe; margin-bottom:16px; display:block;"></i>
            <h2 style="font-weight:800; font-size:2.5rem; margin-bottom:16px; letter-spacing:-1px;">Satu Akun<br>Ratusan Event</h2>
            <p style="font-size:1.1rem; color:rgba(255,255,255,0.8); max-width:400px; margin:0 auto; line-height:1.6;">
                Bergabunglah dengan ribuan peserta lain untuk merasakan pengalaman event terbaik dan eksklusif.
            </p>
            
            <div style="margin-top: 40px; display: flex; gap: 16px; justify-content: center;">
                <div style="background:rgba(255,255,255,0.1); backdrop-filter:blur(10px); padding:16px 24px; border-radius:16px; border:1px solid rgba(255,255,255,0.2);">
                    <div style="font-weight:800; font-size:1.5rem;">500+</div>
                    <div style="font-size:0.85rem; color:rgba(255,255,255,0.7); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">Event Tersedia</div>
                </div>
                <div style="background:rgba(255,255,255,0.1); backdrop-filter:blur(10px); padding:16px 24px; border-radius:16px; border:1px solid rgba(255,255,255,0.2);">
                    <div style="font-weight:800; font-size:1.5rem;">100k+</div>
                    <div style="font-size:0.85rem; color:rgba(255,255,255,0.7); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">Tiket Terjual</div>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
