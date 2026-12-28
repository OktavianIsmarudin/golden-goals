<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Alumni — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/alumni.css') }}">
</head>
<body class="alumni-shell">
  <main class="alumni-auth-card">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <p class="eyebrow">PORTAL ALUMNI</p>

    @if (session('status'))<div class="alumni-success">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alumni-alert">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('alumni.login.store') }}">
      @csrf
      <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
      <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
      <label class="alumni-check"><input type="checkbox" name="remember"> Ingat saya</label>
      <button class="alumni-button" type="submit">Masuk</button>
    </form>
    <a class="alumni-text-link" href="{{ route('alumni.password.request') }}">Lupa password?</a>
    <p class="alumni-form-note">Belum punya akun? <a href="{{ route('alumni.register') }}">Daftar</a></p>
    <a class="alumni-back-link" href="{{ route('home') }}">Kembali ke website</a>
  </main>
</body>
</html>
