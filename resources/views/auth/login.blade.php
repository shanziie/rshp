<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RSHP Unair</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f4; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .login-box img { width: 80px; margin-bottom: 20px; }
        h2 { margin-bottom: 20px; color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #004d99; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #003366; }
        .error { color: red; font-size: 14px; margin-bottom: 10px; }
        .back-link { display: block; margin-top: 15px; font-size: 14px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="login-box">
    <img src="{{ asset('img/img_logo_rshp.png') }}" alt="Logo RSHP">
    <h2>Login RSHP</h2>

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">MASUK</button>
    </form>

    <a href="{{ url('/') }}" class="back-link">← Kembali ke Halaman Utama</a>
</div>

</body>
</html>