<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Password — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/alumni.css') }}">
</head>
<body class="alumni-shell">
  <main class="alumni-auth-card">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <p class="eyebrow">PORTAL ALUMNI</p>
    <h1>Atur ulang password</h1>
    <p class="muted">Masukkan email akun Anda. Jika terdaftar, tautan reset akan dikirim melalui email.</p>
    @if (session('status'))<div class="alumni-success">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alumni-alert">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('alumni.password.email') }}">
      @csrf
      <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
      <button class="alumni-button" type="submit">Kirim tautan reset</button>
    </form>
    <a class="alumni-back-link" href="{{ route('alumni.login') }}">Kembali ke login alumni</a>
  </main>
</body>
</html>
