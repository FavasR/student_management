<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — School Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a2f4e 0%, #1e5fa8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-box {
            background: #fff;
            border-radius: 16px;
            padding: 44px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
        }
        .login-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #1a2f4e, #1e5fa8);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            color: #fff; font-size: 1.6rem;
        }
        .login-box h4 { text-align: center; font-weight: 700; color: #1a2f4e; }
        .login-box p  { text-align: center; color: #64748b; font-size: 0.9rem; margin-bottom: 28px; }
        .form-label   { font-weight: 600; font-size: 0.85rem; color: #374151; }
        .form-control { border-radius: 8px; padding: 10px 14px; border: 1.5px solid #e2e8f0; }
        .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
        .btn-login {
            background: linear-gradient(135deg, #1a2f4e, #1e5fa8);
            border: none; border-radius: 8px; padding: 12px;
            font-size: 0.95rem; font-weight: 600; color: #fff; width: 100%;
            margin-top: 8px; transition: opacity 0.2s;
        }
        .btn-login:hover { opacity: 0.9; color: #fff; }
        .input-icon { position: relative; }
        .input-icon i {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%); color: #94a3b8; font-size: 0.9rem;
        }
        .input-icon .form-control { padding-left: 36px; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-icon">
        <i class="fas fa-school"></i>
    </div>
    <h4>School Management</h4>
    <p>Sign in to your admin account</p>

    @if($errors->any())
        <div class="alert alert-danger py-2 mb-3">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-icon">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email') }}" placeholder="admin@school.com" required autofocus>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-icon">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-control"
                    placeholder="••••••••" required>
            </div>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label text-muted" for="remember" style="font-size:0.85rem;">Remember me</label>
        </div>
        <button type="submit" class="btn-login">
            <i class="fas fa-right-to-bracket me-2"></i>Sign In
        </button>
    </form>
</div>
</body>
</html>