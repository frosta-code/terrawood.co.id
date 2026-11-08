<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Terrawood.co.id</title>
    <link href="{{ asset('uploads/branding/terrawood-icon.png') }}" rel="icon" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #161615;
            color: #1c1b19;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 14px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }
        .form-group { margin-bottom: 1.15rem; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 0.4rem; }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 0.7rem 0.9rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .btn {
            width: 100%;
            padding: 0.8rem;
            background: #161615;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }
        .btn:hover { background: #2d2c29; }
        .error { background: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: 8px; font-size: 13px; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="margin-bottom: 1.75rem; text-align:center;">
            <div style="font-size: 1.25rem; font-weight: 700; letter-spacing: -0.02em;">TERRAWOOD.CO.ID</div>
            <div style="font-size: 13px; color: #6e6c67; margin-top: 4px;">Headless / Dynamic CMS Admin Panel</div>
        </div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.authenticate') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email Admin</label>
                <input type="email" name="email" value="{{ old('email', 'admin@terrawood.co.id') }}" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" value="admin123" required>
            </div>
            <button type="submit" class="btn">Masuk ke Panel Admin</button>
        </form>
        <div style="text-align:center; margin-top: 1.25rem;">
            <a href="{{ url('/') }}" style="font-size:12px; color:#6e6c67; text-decoration:none;">&larr; Kembali ke Website Publik</a>
        </div>
    </div>
</body>
</html>
