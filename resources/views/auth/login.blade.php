<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — E-Ticketing Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4F46E5;
            --primary-hover: #4338CA;
            --surface: #ffffff;
            --background: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--background);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* Left Side: Image Banner */
        .banner-section {
            flex: 1.2;
            position: relative;
            background: url('https://images.unsplash.com/photo-1540039155732-d68a91313498?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
            display: none; /* Hide on mobile */
        }

        @media (min-width: 992px) {
            .banner-section {
                display: block;
            }
        }

        .banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 5rem;
            color: white;
            overflow: hidden;
        }

        .banner-content {
            position: relative;
            z-index: 2;
        }

        .banner-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            animation: fadeUp 1s ease-out;
            letter-spacing: -1px;
        }

        .banner-content p {
            font-size: 1.25rem;
            font-weight: 300;
            opacity: 0.9;
            max-width: 500px;
            line-height: 1.6;
            animation: fadeUp 1s ease-out 0.2s both;
        }

        /* Right Side: Login Form */
        .form-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem;
            background: var(--surface);
            position: relative;
        }

        @media (min-width: 992px) {
            .form-section {
                padding: 4rem;
                max-width: 600px;
                box-shadow: -20px 0 50px rgba(0,0,0,0.05);
                z-index: 10;
                border-radius: 40px 0 0 40px;
                margin-left: -40px;
            }
        }

        .form-container {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            animation: fadeIn 0.8s ease-out;
        }

        .logo-area {
            margin-bottom: 2.5rem;
        }

        .logo-icon {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            color: white;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
            transform: rotate(-5deg);
        }

        .logo-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .logo-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        .form-label {
            color: var(--text-main);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.6rem;
        }

        .form-control {
            background: var(--background);
            border: 1px solid var(--border);
            color: var(--text-main);
            border-radius: 14px;
            padding: 0.9rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            z-index: 10;
            font-size: 1.1rem;
        }

        .form-control.with-icon {
            padding-left: 3.2rem;
        }

        .btn-toggle-password {
            position: absolute;
            right: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            z-index: 10;
            cursor: pointer;
            padding: 0;
            transition: color 0.2s;
            font-size: 1.1rem;
        }

        .btn-toggle-password:hover {
            color: var(--primary);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border: none;
            color: white;
            font-weight: 700;
            padding: 1rem 1.5rem;
            border-radius: 14px;
            font-size: 1.05rem;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(79, 70, 229, 0.4);
            color: white;
        }

        .form-check-input {
            border-color: #cbd5e1;
            cursor: pointer;
            width: 1.1rem;
            height: 1.1rem;
            margin-top: 0.15rem;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            color: var(--text-muted);
            font-size: 0.95rem;
            cursor: pointer;
            user-select: none;
            padding-left: 0.2rem;
        }

        .forgot-password {
            color: var(--primary);
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-password:hover {
            color: var(--primary-hover);
        }

        .register-link {
            text-align: center;
            color: var(--text-muted);
            font-size: 1rem;
            margin-top: 2rem;
        }

        .register-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }

        .register-link a:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        .demo-info {
            margin-top: 3rem;
            background: var(--background);
            border: 1px dashed var(--border);
            border-radius: 16px;
            padding: 1.25rem;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .demo-info strong {
            color: var(--text-main);
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #ef4444;
            border-radius: 14px;
            padding: 1rem;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Floating abstract shapes for banner */
        .shape {
            position: absolute;
            filter: blur(60px);
            z-index: 1;
            opacity: 0.5;
            border-radius: 50%;
        }
        .shape-1 {
            top: -10%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: #a855f7;
            animation: float 12s infinite;
        }
        .shape-2 {
            bottom: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: #3b82f6;
            animation: float 15s infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(40px, -40px); }
        }

    </style>
</head>
<body>

    <div class="login-wrapper">
        <!-- Left Side Banner -->
        <div class="banner-section">
            <div class="banner-overlay">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="banner-content">
                    <h1>Temukan Event Impianmu.</h1>
                    <p>Platform e-ticketing terbaik untuk konser, seminar, dan acara eksklusif lainnya. Pesan tiketmu sekarang dan nikmati pengalaman tak terlupakan bersama kami.</p>
                </div>
            </div>
        </div>

        <!-- Right Side Form -->
        <div class="form-section">
            <div class="form-container">
                
                <div class="logo-area">
                    <div class="logo-icon">
                        <i class="bi bi-ticket-perforated-fill"></i>
                    </div>
                    <div class="logo-title">Selamat Datang</div>
                    <div class="logo-subtitle">Silakan masuk ke akun Anda untuk melanjutkan.</div>
                </div>

                @if($errors->any())
                    <div class="alert-error">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label" for="email">Alamat Email</label>
                        <div class="input-group">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" class="form-control with-icon @error('email') is-invalid @enderror"
                                   id="email" name="email" placeholder="contoh@email.com"
                                   value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" class="form-control with-icon" id="password"
                                   name="password" placeholder="••••••••" required>
                            <button type="button" class="btn-toggle-password" id="togglePassword">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        <a href="{{ route('password.request') }}" class="forgot-password">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn-login">
                        Masuk Sekarang <i class="bi bi-arrow-right ms-2 fs-5"></i>
                    </button>
                </form>

                <div class="register-link">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Peserta</a>
                </div>

                <!-- Demo Credentials -->
                <div class="demo-info">
                    <div class="mb-2"><strong><i class="bi bi-shield-check me-1"></i> Demo Akses Cepat</strong></div>
                    <div class="mb-1"><span class="text-muted">Panitia:</span> <strong>daniel@tokokita.com</strong> / daniel123</div>
                    <div><span class="text-muted">Peserta:</span> <strong>arum@tokokita.com</strong> / arum123</div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        });
    </script>
</body>
</html>
