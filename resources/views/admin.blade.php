<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin - Codon Craft</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Rubik+One&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh; display: flex; justify-content: center; align-items: center;
      background-color: #070709;
      background-image: url("{{ asset('images/Texturelabs_Sky_168M 1.png') }}");
      background-size: 420px auto; background-position: top center;
      font-family: 'Plus Jakarta Sans', sans-serif; color: #ffffff; padding: 20px;
    }
    .login-card {
      width: 100%; max-width: 380px; border: 8px solid #dcdcdc;
      background-color: #19191b; padding: 26px 20px;
    }
    .brand-title { font-family: 'Rubik One', sans-serif; font-size: 22px; color: #8ECBF2; margin-bottom: 6px; }
    .subtitle { font-size: 12.5px; color: #9ca3af; margin-bottom: 20px; }
    .error-box {
      background-color: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.45);
      color: #fca5a5; border-radius: 10px; padding: 10px 12px; font-size: 12px; margin-bottom: 14px;
    }
    .form-label { display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 8px; }
    .input-box {
      width: 100%; background-color: #27272a; border: 1px solid #48484d; border-radius: 11px;
      padding: 12px; font-family: inherit; font-size: 13px; color: #ffffff; outline: none; margin-bottom: 16px;
    }
    .input-box:focus { border-color: #6eb5e5; }
    .btn-login {
      width: 100%; background-color: #6eb5e5; color: #111113; border: none; border-radius: 11px;
      padding: 13px; font-family: inherit; font-size: 13.5px; font-weight: 800; cursor: pointer;
    }
    .back-link {
      display: block; text-align: center; margin-top: 14px; font-size: 12px;
      font-weight: 600; color: #a1a1aa; text-decoration: none;
    }
    .back-link:hover { color: #ffffff; }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="brand-title">ADMIN PANEL</div>
    <p class="subtitle">Masukkan password developer untuk mengelola Codon Craft.</p>

    @if(session('error'))
      <div class="error-box">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST">
      @csrf
      <label for="password" class="form-label">Password Admin</label>
      <input type="password" id="password" name="password" class="input-box" required autofocus placeholder="••••••••••••" />
      <button type="submit" class="btn-login">Masuk ke Dashboard</button>
    </form>

    <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>
  </div>
</body>
</html>