<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin E-Learning — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/elearning.css') }}">
</head>
<body class="elearning-shell">
  <header class="learning-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <nav class="learning-nav"><a class="active" href="{{ route('elearning.admin') }}">Admin overview</a><a href="{{ route('elearning.admin.alumni') }}">Alumni</a></nav>
    <div><span>{{ auth()->user()->name }}</span><small>Super admin</small></div>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Keluar</button></form>
  </header>
  <main class="admin-page">
    @if (session('status'))<div class="success">{{ session('status') }}</div>@endif
    <div class="admin-title-row"><div><p class="eyebrow">ADMIN OVERVIEW</p><h1>Pengelolaan E-Learning</h1></div><details class="account-creator"><summary class="primary-button">Buat akun</summary><form class="account-form" method="post" action="{{ route('elearning.accounts.store') }}">@csrf<label>Nama<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><label>Role<select name="role"><option value="mentor">Mentor</option><option value="student">Student</option></select></label><button class="primary-button" type="submit">Buat akun</button></form></details></div>
    <form class="admin-filter" method="get" action="{{ route('elearning.admin') }}"><label>Filter mentor<select name="mentor_id"><option value="">Semua mentor</option>@foreach($mentors as $mentor)<option value="{{ $mentor->id }}" @selected((string) $mentorId === (string) $mentor->id)>{{ $mentor->name }}</option>@endforeach</select></label><button class="outline-button" type="submit">Tampilkan</button></form>
    <div class="admin-stats"><div><strong>{{ $mentors->count() }}</strong><span>Mentor</span></div><div><strong>{{ $students->count() }}</strong><span>Student</span></div><div><strong>{{ $courses->count() }}</strong><span>Course</span></div><div><strong>{{ $assignments->count() }}</strong><span>Tugas</span></div></div>
    @if($pendingNames->isNotEmpty())
      <section class="dashboard-card"><h2>Persetujuan perubahan nama</h2>@foreach($pendingNames as $student)<div class="admin-row"><div><strong>{{ $student->name }} → {{ $student->pending_name }}</strong><small>{{ $student->email }}</small></div><div><form method="post" action="{{ route('elearning.admin.names.approve', $student) }}">@csrf<button class="outline-button" type="submit">Setujui</button></form><form method="post" action="{{ route('elearning.admin.names.reject', $student) }}">@csrf<button class="text-button" type="submit">Tolak</button></form></div></div>@endforeach</section>
    @endif
    <div class="admin-grid">
      <section class="dashboard-card"><h2>Daftar mentor</h2>@forelse($mentors as $mentor)<div class="admin-row"><div><strong>{{ $mentor->name }}</strong><small>{{ $mentor->email }}</small></div><span>{{ $mentor->courses_count }} course · {{ $mentor->mentor_slots_count }} slot</span></div>@empty<p class="muted">Belum ada mentor.</p>@endforelse</section>
      <section class="dashboard-card"><h2>Student aktif</h2>@forelse($students->where('student_status', 'active') as $student)<div class="admin-row"><div><strong>{{ $student->name }}</strong><small>{{ $student->email }}</small></div><div><a class="outline-button" href="{{ route('elearning.profiles.show', $student) }}">Profil</a><form method="post" action="{{ route('elearning.admin.students.status', $student) }}">@csrf<select name="student_status"><option value="active" selected>Aktif</option><option value="alumni">Nonaktif</option></select><button class="outline-button" type="submit">Simpan</button></form></div></div>@empty<p class="muted">Belum ada student aktif.</p>@endforelse</section>
    </div>
    <section class="dashboard-card"><h2>Course yang dipantau</h2>@forelse($courses as $course)<div class="admin-row"><div><strong>{{ $course->title }}</strong><small>Mentor: {{ $course->mentor->name }} · Periode {{ $course->intake_day }} · {{ $course->active_enrollments_count }}/{{ $course->capacity }} student</small></div><a class="outline-button" href="{{ route('elearning.courses.show', $course) }}">Buka detail</a></div>@empty<p class="muted">Belum ada course.</p>@endforelse</section>
    <section class="dashboard-card"><h2>Tugas yang diberikan mentor</h2>@forelse($assignments as $assignment)<div class="admin-row"><div><strong>{{ $assignment->title }}</strong><small>{{ $assignment->section->course->title }} · Mentor: {{ $assignment->section->course->mentor->name }}@if($assignment->deadline) · Deadline {{ $assignment->deadline->format('d/m/Y H:i') }}@endif</small></div><span>{{ $assignment->submissions_count }} pengumpulan</span><a class="outline-button" href="{{ route('elearning.courses.show', $assignment->section->course) }}">Buka detail</a></div>@empty<p class="muted">Belum ada tugas yang dibuat mentor.</p>@endforelse</section>
  </main>
</body>
</html>
