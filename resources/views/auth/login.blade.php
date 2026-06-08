<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KazuInvent</title>
    <meta name="description" content="Masuk ke sistem inventaris KazuInvent">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles */
        body::before {
            content: '';
            position: fixed;
            top: -150px; left: -150px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px; right: -100px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
        }

        .login-container {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 1;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,.25);
            border: 1px solid rgba(255,255,255,.5);
        }

        .login-logo {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #4f46e5, #764ba2);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: #fff;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 24px rgba(79,70,229,.35);
        }

        .login-title {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #4f46e5, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.25rem;
        }

        .login-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1.75rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.7rem 1rem;
            border: 1.5px solid #e2e8f0;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,.15);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }

        .input-group:focus-within .input-group-text {
            border-color: #4f46e5;
        }

        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #764ba2);
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            width: 100%;
            color: #fff;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(79,70,229,.35);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(79,70,229,.45);
        }

        .btn-login:active { transform: translateY(0); }

        .demo-accounts {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1.25rem;
            border: 1px solid #e2e8f0;
        }

        .demo-title { font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 0.5rem; }
        .demo-item { font-size: 0.8rem; color: #475569; padding: 0.2rem 0; cursor: pointer; }
        .demo-item:hover { color: #4f46e5; }
        .demo-item code { background: #e2e8f0; border-radius: 4px; padding: 0.1rem 0.3rem; font-size: .75rem; }

        .alert { border-radius: 10px; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="text-center mb-1">
            <div class="login-logo">
                <i class="bi bi-box2-heart-fill"></i>
            </div>
            <h1 class="login-title">KazuInvent</h1>
            <p class="login-subtitle">Sistem Informasi Inventaris Modern</p>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger py-2 mb-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success py-2 mb-3">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" id="loginForm">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    <button type="button" class="btn btn-outline-secondary border-start-0" id="togglePass" style="border-radius:0 10px 10px 0;border:1.5px solid #e2e8f0;border-left:none">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <span id="loginText"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</span>
                <span id="loginSpinner" class="d-none">
                    <span class="spinner-border spinner-border-sm me-2"></span>Memproses...
                </span>
            </button>
        </form>

        <!-- Demo accounts -->
        <div class="demo-accounts">
            <div class="demo-title">Akun Demo</div>
            <div class="demo-item" onclick="fillLogin('superadmin@kazuinvent.test')">
                🔴 Super Admin &nbsp;<code>superadmin@kazuinvent.test</code>
            </div>
            <div class="demo-item" onclick="fillLogin('admin@kazuinvent.test')">
                🔵 Admin Inventaris &nbsp;<code>admin@kazuinvent.test</code>
            </div>
            <div class="demo-item" onclick="fillLogin('petugas@kazuinvent.test')">
                🟡 Petugas Gudang &nbsp;<code>petugas@kazuinvent.test</code>
            </div>
            <div class="demo-item" onclick="fillLogin('pimpinan@kazuinvent.test')">
                🟢 Pimpinan &nbsp;<code>pimpinan@kazuinvent.test</code>
            </div>
            <div class="demo-item" onclick="fillLogin('user@kazuinvent.test')">
                ⚪ User/Peminjam &nbsp;<code>user@kazuinvent.test</code>
            </div>
            <div class="text-muted mt-1" style="font-size:.75rem">Password: <code>password</code></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password visibility
document.getElementById('togglePass').addEventListener('click', function() {
    const passInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (passInput.type === 'password') {
        passInput.type = 'text';
        eyeIcon.className = 'bi bi-eye-slash';
    } else {
        passInput.type = 'password';
        eyeIcon.className = 'bi bi-eye';
    }
});

// Fill demo login
function fillLogin(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
}

// Loading state on submit
document.getElementById('loginForm').addEventListener('submit', function() {
    document.getElementById('loginText').classList.add('d-none');
    document.getElementById('loginSpinner').classList.remove('d-none');
    document.getElementById('loginBtn').disabled = true;
});
</script>
</body>
</html>
