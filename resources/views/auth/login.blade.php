<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - FotoBooth System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f3ff 0%, #eddfe7 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-card {
            background: white;
            max-width: 420px;
            width: 100%;
            padding: 45px 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(109, 74, 255, 0.08);
            border: 1px solid rgba(109, 74, 255, 0.1);
        }

        .brand-section {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-title {
            font-size: 28px;
            font-weight: 800;
            color: #6D4AFF;
            letter-spacing: -0.5px;
        }

        .logo-sub {
            font-size: 14px;
            color: #6b7280;
            margin-top: 5px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            outline: none;
            font-size: 15px;
            color: #111827;
            font-weight: 500;
            background: #fafafa;
            transition: all 0.2s ease;
        }

        .form-group input:focus {
            background: white;
            border-color: #6D4AFF;
            box-shadow: 0 0 0 4px rgba(109, 74, 255, 0.1);
        }

        .btn-login {
            background: #6D4AFF;
            color: white;
            border: none;
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(109, 74, 255, 0.25);
            margin-top: 10px;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background: #5b3be6;
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(109, 74, 255, 0.35);
        }

        /* Notifikasi Alert Error */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>

<div class="login-card">
    
    <div class="brand-section">
        <div class="logo-title">📸 Memoria Co.</div>
        <div class="logo-sub">Dashboard Keamanan Sistem Manajemen</div>
    </div>

    @if($errors->any() || session('error'))
    <div class="alert-error">
        ⚠ Email atau password yang Anda masukkan tidak valid.
    </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        <div class="form-group">
            <label>Alamat Email Admin</label>
            <input type="email" name="email" placeholder="nama@photobooth.com" required autocomplete="off">
        </div>

        <div class="form-group">
            <label>Kata Sandi Keamanan</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-login">
            Masuk Ke Dashboard
        </button>
    </form>

</div>

</body>
</html>