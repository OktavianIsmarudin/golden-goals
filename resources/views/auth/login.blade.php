<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login E-Learning — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/elearning.css') }}">
</head>
<body class="elearning-shell">
  <main class="auth-card">
    <img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals">
    <p class="eyebrow">E-LEARNING</p>
    <h1>Masuk ke ruang belajar</h1>
    <p class="muted">Gunakan email dan password akun Golden Goals Anda.</p>
    @if ($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('login.store') }}">
      @csrf
      <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
      <label>Password<input type="password" name="password" required></label>
      <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>
      <button class="primary-button" type="submit">Masuk</button>
    </form>
    <a class="back-link" href="{{ route('home') }}">Kembali ke website</a>
  </main>
</body>
</html>
