<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alumni — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/elearning.css') }}">
</head>
<body class="elearning-shell">
  <header class="learning-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <nav class="learning-nav">@if(auth()->user()->isRole('super_admin'))<a href="{{ route('elearning.admin') }}">Admin overview</a><a class="active" href="{{ route('elearning.admin.alumni') }}">Alumni</a>@else<a href="{{ route('elearning.courses') }}">My courses</a><a class="active" href="{{ route('elearning.alumni') }}">Alumni</a><a href="{{ route('elearning.profile.edit') }}">Profil</a>@endif</nav>
    <div><span>{{ auth()->user()->name }}</span><small>{{ auth()->user()->isRole('super_admin') ? 'Super admin' : str_replace('_', ' ', ucfirst(auth()->user()->role)) }}</small></div>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Keluar</button></form>
  </header>
  <main class="admin-page">
  <p class="eyebrow">ALUMNI</p><h1>Daftar Alumni</h1>
  <form class="admin-filter" method="get" action="{{ auth()->user()->isRole('super_admin') ? route('elearning.admin.alumni') : route('elearning.alumni') }}"><label>Cari alumni<input type="search" name="q" value="{{ $search }}" placeholder="Nama atau email alumni"></label><button class="outline-button" type="submit">Cari</button></form>
    <section class="dashboard-card">
      @forelse($alumni as $student)
        <div class="admin-row"><div><strong>{{ $student->name }}</strong><small>{{ $student->email }}</small></div>@if(auth()->user()->isRole('super_admin'))<form method="post" action="{{ route('elearning.admin.students.status', $student) }}">@csrf<input type="hidden" name="student_status" value="active"><span>{{ $student->course_enrollments_count }} course · Nonaktif</span><button class="outline-button" type="submit">Aktifkan kembali</button></form>@else<a class="outline-button" href="{{ route('elearning.profiles.show', $student) }}">Lihat profil</a>@endif</div>
      @empty
        <p class="muted">Belum ada student yang masuk ke alumni.</p>
      @endforelse
    </section>
  </main>
</body>
</html>
