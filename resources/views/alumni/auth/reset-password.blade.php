<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Password Baru — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/alumni.css') }}">
</head>
<body class="alumni-shell">
  <main class="alumni-auth-card">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <p class="eyebrow">PORTAL ALUMNI</p>
    <h1>Buat password baru</h1>
    @if ($errors->any())<div class="alumni-alert">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('alumni.password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <label>Email<input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required></label>
      <label>Password baru<input type="password" name="password" autocomplete="new-password" minlength="8" required autofocus></label>
      <label>Konfirmasi password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required></label>
      <button class="alumni-button" type="submit">Simpan password baru</button>
    </form>
    <a class="alumni-back-link" href="{{ route('alumni.login') }}">Kembali ke login alumni</a>
  </main>
</body>
</html>
