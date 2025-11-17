<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - RSHP Universitas Airlangga</title>
    <link rel="stylesheet" href="{{ asset('css_style/homepage.css') }}">

    <style>
        body {
            background: #f6f9ff;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.15);
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #003478;
            font-weight: bold;
        }

        .login-input {
            width: 100%;
            padding: 12px 14px;
            margin-top: 8px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 18px;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #004d99;
        }

        .link {
            text-align: center;
            margin-top: 12px;
            font-size: 14px;
        }

        .link a {
            color: #0066cc;
            text-decoration: none;
        }

        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h2>Login RSHP</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <label>Email</label>
        <input type="email" name="email" class="login-input" required value="{{ old('email') }}">
        @error('email') <p style="color:red; font-size:13px;">{{ $message }}</p> @enderror

        {{-- Password --}}
        <label style="margin-top: 12px;">Password</label>
        <input type="password" name="password" class="login-input" required>
        @error('password') <p style="color:red; font-size:13px;">{{ $message }}</p> @enderror

        {{-- Remember --}}
        <div style="margin-top: 10px;">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">Ingat Saya</label>
        </div>

        {{-- Submit --}}
        <button class="login-btn" type="submit">Login</button>

        {{-- Forgot --}}
        @if (Route::has('password.request'))
            <div class="link">
                <a href="{{ route('password.request') }}">Lupa password?</a>
            </div>
        @endif

        {{-- Register --}}
        @if (Route::has('register'))
            <div class="link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
            </div>
        @endif

    </form>
</div>

</body>
</html>
