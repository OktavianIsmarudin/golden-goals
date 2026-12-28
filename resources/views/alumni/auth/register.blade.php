<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Alumni — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/alumni.css') }}">
</head>
<body class="alumni-shell">
  <main class="alumni-auth-card">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <p class="eyebrow">PORTAL ALUMNI</p>
    <h1>Buat akun alumni</h1>
    <p class="muted">Gunakan alamat email dengan domain aktif. Setelah daftar, Anda bisa langsung mengakses dokumen alumni.</p>
    @if ($errors->any())<div class="alumni-alert">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('alumni.register.store') }}">
      @csrf
      <label>Nama<input type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120" required autofocus></label>
      <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
      <label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" required></label>
      <label>Konfirmasi password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required></label>
      <button class="alumni-button" type="submit">Daftar</button>
    </form>
    <p class="alumni-form-note">Sudah punya akun? <a href="{{ route('alumni.login') }}">Masuk</a></p>
    <a class="alumni-back-link" href="{{ route('home') }}">Kembali ke website</a>
  </main>
</body>
</html>
