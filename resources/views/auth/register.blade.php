<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📝 Daftar Akun Member - PulsaKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #4361ee; --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%); --gray: #64748b; --danger: #ef4444; --dark: #1e293b; --success: #4ade80; --light: #f8fafc; }
        body { font-family: 'Poppins', sans-serif; background: var(--gradient); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .auth-container { background: white; border-radius: 24px; box-shadow: 0 25px 80px rgba(0,0,0,0.25); width: 100%; max-width: 450px; padding: 40px 35px; animation: slideUp 0.6s ease-out; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        .auth-header { text-align: center; margin-bottom: 20px; }
        .auth-logo { font-size: 1.8rem; font-weight: 700; background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 8px; }
        .auth-header p { color: var(--gray); font-size: 0.9rem; }
        .info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; font-size: 0.85rem; color: #1e40af; }
        .info-box strong { display: block; margin-bottom: 4px; }
        .info-box ol { padding-left: 20px; margin: 8px 0; }
        .info-box small { display: block; margin-top: 8px; color: #64748b; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 500; color: var(--dark); font-size: 0.9rem; }
        .form-control { width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: 0.3s; font-family: inherit; }
        .form-control:focus { outline: none; border-color: var(--primary); }
        .form-control.is-invalid { border-color: var(--danger); background: #fef2f2; }
        .invalid-feedback { color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: block; }
        .btn-submit { width: 100%; padding: 14px; background: var(--gradient); color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: 0.3s; margin-top: 8px; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 35px rgba(67,97,238,0.4); }
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
        .auth-footer { text-align: center; margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0; font-size: 0.9rem; color: var(--gray); }
        .auth-footer a { color: var(--primary); text-decoration: none; font-weight: 500; }
        .auth-footer a:hover { text-decoration: underline; }
        @media (max-width: 480px) { .auth-container { padding: 30px 20px; } }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="auth-logo">📝 Daftar Akun Member</div>
            <p>Buat akun untuk mengakses layanan PulsaKu</p>
        </div>

        {{-- Info Box: Alur Pendaftaran --}}
        <div class="info-box">
            <strong>📋 Alur Pendaftaran:</strong>
            <ol>
                <li>Isi form di bawah ini</li>
                <li>Akun Anda akan status <strong>"Menunggu Persetujuan"</strong></li>
                <li>Admin akan memverifikasi akun Anda (maks. 1x24 jam)</li>
                <li>Setelah disetujui, Anda bisa login dan mengakses semua layanan</li>
            </ol>
            <small>💡 Tip: Gunakan email & no. HP yang aktif untuk notifikasi</small>
        </div>

        {{-- Alert Messages --}}
        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>{{ session('info') }}</div>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name"><i class="fas fa-user"></i> Nama Lengkap *</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required autofocus>
                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" placeholder="contoh@email.com" required>
                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="phone"><i class="fas fa-phone"></i> No. HP <small style="color:var(--gray);">(*Wajib WA*)</small></label>
                <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                       value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password *</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Minimal 6 karakter" required>
                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation"><i class="fas fa-lock"></i> Konfirmasi Password *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" 
                       placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>
</body>
</html>