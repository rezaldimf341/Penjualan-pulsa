<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>🔐 Login Admin - PulsaKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #4361ee; --secondary: #3f37c9; --accent: #4cc9f0;
            --success: #4ade80; --warning: #f59e0b; --danger: #ef4444;
            --dark: #1e293b; --light: #f8fafc; --gray: #64748b;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: ''; position: absolute; width: 800px; height: 800px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%; top: -300px; right: -300px;
            animation: float 10s ease-in-out infinite; z-index: 0;
        }
        body::after {
            content: ''; position: absolute; width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            border-radius: 50%; bottom: -200px; left: -200px;
            animation: float 12s ease-in-out infinite reverse; z-index: 0;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }
        .login-container {
            background: white; border-radius: 24px; box-shadow: var(--shadow);
            width: 100%; max-width: 420px; padding: 40px 35px;
            position: relative; z-index: 1; animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-logo {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 1.8rem; font-weight: 700;
            background: var(--gradient); -webkit-background-clip: text;
            -webkit-text-fill-color: transparent; margin-bottom: 8px;
        }
        .login-header p { color: var(--gray); font-size: 0.95rem; }
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label {
            display: block; margin-bottom: 8px; font-weight: 500;
            color: var(--dark); font-size: 0.95rem;
        }
        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 15px; top: 50%;
            transform: translateY(-50%); color: var(--gray);
            font-size: 1.1rem; transition: color 0.3s;
        }
        .form-control {
            width: 100%; padding: 14px 15px 14px 45px;
            border: 2px solid #e2e8f0; border-radius: 12px;
            font-size: 1rem; font-family: inherit;
            transition: all 0.3s; background: #f8fafc;
        }
        .form-control:focus {
            outline: none; border-color: var(--primary);
            background: white; box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }
        .form-control:focus + i, .input-wrapper:focus-within i { color: var(--primary); }
        .toggle-password {
            position: absolute; right: 15px; top: 50%;
            transform: translateY(-50%); background: none; border: none;
            color: var(--gray); cursor: pointer; padding: 5px;
            font-size: 1.1rem; transition: color 0.3s;
        }
        .toggle-password:hover { color: var(--primary); }
        .form-options {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px; flex-wrap: wrap; gap: 10px;
        }
        .remember-me { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .remember-me input {
            width: 18px; height: 18px; accent-color: var(--primary); cursor: pointer;
        }
        .remember-me span { font-size: 0.9rem; color: var(--dark); }
        .forgot-link {
            color: var(--primary); text-decoration: none;
            font-size: 0.9rem; font-weight: 500; transition: color 0.3s;
        }
        .forgot-link:hover { color: var(--secondary); text-decoration: underline; }
        .btn-login {
            width: 100%; padding: 15px; background: var(--gradient);
            color: white; border: none; border-radius: 12px;
            font-size: 1.05rem; font-weight: 600; cursor: pointer;
            transition: all 0.3s; display: flex; align-items: center;
            justify-content: center; gap: 10px; position: relative; overflow: hidden;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(67, 97, 238, 0.4);
        }
        .btn-login:active { transform: translateY(0); }
        .btn-login:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
        .btn-login .spinner {
            display: none; width: 20px; height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white; border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        .btn-login.loading .spinner { display: block; }
        .btn-login.loading .btn-text { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .divider {
            display: flex; align-items: center; margin: 25px 0;
            color: var(--gray); font-size: 0.9rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #e2e8f0;
        }
        .divider span { padding: 0 15px; }
        .social-login { display: flex; gap: 12px; margin-bottom: 25px; }
        .social-btn {
            flex: 1; padding: 12px; border: 2px solid #e2e8f0;
            border-radius: 12px; background: white;
            display: flex; align-items: center; justify-content: center;
            gap: 8px; font-weight: 500; color: var(--dark);
            text-decoration: none; transition: all 0.3s; cursor: pointer;
        }
        .social-btn:hover {
            border-color: var(--primary); transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .social-btn.google { color: #ea4335; }
        .social-btn.github { color: #333; }
        
        /* Laravel Alert Styles */
        .alert {
            padding: 12px 18px; border-radius: 12px; margin-bottom: 20px;
            font-size: 0.95rem; display: flex; align-items: center; gap: 10px;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-error {
            background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;
        }
        .alert-success {
            background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0;
        }
        .alert i { font-size: 1.2rem; }
        
        /* Laravel Validation Error */
        .form-control.is-invalid {
            border-color: var(--danger); background: #fef2f2;
        }
        .invalid-feedback {
            color: var(--danger); font-size: 0.85rem; margin-top: 5px;
            display: block; animation: shake 0.5s;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .login-footer {
            text-align: center; margin-top: 25px;
            padding-top: 20px; border-top: 1px solid #e2e8f0;
        }
        .login-footer a {
            color: var(--primary); text-decoration: none;
            font-weight: 500; display: inline-flex;
            align-items: center; gap: 5px; transition: color 0.3s;
        }
        .login-footer a:hover { color: var(--secondary); }
        
        /* ✅ NEW: Member Register Section */
        .member-register {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px dashed var(--gray-light);
            text-align: center;
        }
        .member-register p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .btn-register-member {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-register-member:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67,97,238,0.3);
        }
        
        .security-badge {
            display: flex; align-items: center; justify-content: center;
            gap: 6px; margin-top: 20px; padding: 10px;
            background: #f1f5f9; border-radius: 10px;
            font-size: 0.85rem; color: var(--gray);
        }
        .security-badge i { color: var(--success); }
        
        @media (max-width: 480px) {
            .login-container { padding: 30px 25px; margin: 10px; }
            .social-login { flex-direction: column; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-bolt"></i> PulsaKu Admin
            </div>
            <p>Masuk untuk mengelola dashboard</p>
        </div>

        {{-- ✅ TAMPILKAN ERROR DARI LARAVEL --}}
        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- ✅ TAMPILKAN SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- ✅ FORM LOGIN DENGAN CSRF & ROUTE LARAVEL --}}
        <form id="loginForm" action="{{ route('login.submit') }}" method="POST">
            @csrf

            {{-- Email Input --}}
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email Admin</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="admin@pulsaku.com" 
                           value="{{ old('email') }}" 
                           required autocomplete="email" autofocus>
                    <i class="fas fa-user"></i>
                </div>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password Input --}}
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                           placeholder="••••••••" required autocomplete="current-password">
                    <i class="fas fa-key"></i>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Toggle password visibility">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Options --}}
            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            {{-- Login Button --}}
            <button type="submit" class="btn-login" id="loginBtn">
                <span class="btn-text"><i class="fas fa-sign-in-alt"></i> Masuk Dashboard</span>
                <span class="spinner"></span>
            </button>
        </form>

        {{-- Divider --}}
        <div class="divider"><span>atau masuk dengan</span></div>

        {{-- Social Login (Demo Only) --}}
        <div class="social-login">
            <button class="social-btn google" type="button" onclick="socialLogin('Google')">
                <i class="fab fa-google"></i> Google
            </button>
            <button class="social-btn github" type="button" onclick="socialLogin('GitHub')">
                <i class="fab fa-github"></i> GitHub
            </button>
        </div>

        {{-- Security Badge --}}
        <div class="security-badge">
            <i class="fas fa-shield-alt"></i>
            <span>Koneksi terenkripsi & aman</span>
        </div>

        {{-- Footer --}}
        <div class="login-footer">
            <a href="{{ url('/') }}"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>

        {{-- ✅ NEW: Member Register Section --}}
        <div class="member-register">
            <p>Belum punya akun member?</p>
            <a href="{{ route('register') }}" class="btn-register-member">
                <i class="fas fa-user-plus"></i> Daftar sebagai Member
            </a>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        togglePassword?.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        });

        // Form submit loading state
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        loginForm?.addEventListener('submit', function() {
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
        });

        // Social login demo
        function socialLogin(provider) {
            alert(`🔐 Login dengan ${provider} belum diaktifkan.\n\nGunakan credential berikut:\n📧 admin@pulsaku.com\n🔑 admin123`);
        }

        // Auto-focus & enter key support
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email')?.focus();
        });
        passwordInput?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); loginForm?.requestSubmit(); }
        });
    </script>
</body>
</html>