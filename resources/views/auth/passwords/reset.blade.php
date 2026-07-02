<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Tiket App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .reset-card { background: #ffffff; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; width: 100%; max-width: 450px; }
        .reset-header { padding: 40px 40px 20px; text-align: center; }
        .reset-header h3 { font-weight: 800; color: #0f172a; margin-bottom: 10px; }
        .reset-header p { color: #64748b; font-size: 0.95rem; }
        .reset-body { padding: 0 40px 40px; }
        .form-control-custom { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; transition: all 0.2s; }
        .form-control-custom:focus { background: #ffffff; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.1); }
        .btn-custom { background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff; border: none; border-radius: 12px; padding: 14px; font-weight: 700; width: 100%; transition: all 0.2s; }
        .btn-custom:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99,102,241,0.3); }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="reset-header">
            <h3>Buat Password Baru</h3>
            <p>Silakan masukkan password baru Anda.</p>
        </div>
        <div class="reset-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                
                <div class="mb-3">
                    <label class="form-label text-secondary fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-4"><i class="bi bi-envelope text-secondary"></i></span>
                        <input type="email" class="form-control form-control-custom border-start-0 ps-0 @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required readonly>
                    </div>
                    @error('email')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary fw-semibold">Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-4"><i class="bi bi-lock text-secondary"></i></span>
                        <input type="password" class="form-control form-control-custom border-start-0 ps-0 @error('password') is-invalid @enderror" name="password" required autofocus>
                    </div>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary fw-semibold">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-4"><i class="bi bi-check-circle text-secondary"></i></span>
                        <input type="password" class="form-control form-control-custom border-start-0 ps-0" name="password_confirmation" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-custom">Reset Password</button>
            </form>
        </div>
    </div>
</body>
</html>
