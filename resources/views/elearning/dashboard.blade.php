<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard E-Learning — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/elearning.css') }}">
</head>
<body class="elearning-shell">
  <header class="learning-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <div><span>{{ auth()->user()->name }}</span><small>{{ str_replace('_', ' ', ucfirst(auth()->user()->role)) }}</small></div>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Keluar</button></form>
  </header>
  <main class="learning-main">
    @if (session('status'))<div class="success">{{ session('status') }}</div>@endif
    <p class="eyebrow">DASHBOARD</p><h1>Selamat datang, {{ auth()->user()->name }}</h1>
    @if (auth()->user()->isRole('super_admin'))
      <section class="dashboard-card"><h2>Buat akun mentor atau student</h2><form class="account-form" method="post" action="{{ route('elearning.accounts.store') }}">@csrf<label>Nama<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><label>Role<select name="role" required><option value="student">Student</option><option value="mentor">Mentor</option></select></label><button class="primary-button" type="submit">Buat akun</button></form></section>
    @elseif (auth()->user()->isRole('mentor'))
      <section class="dashboard-card"><h2>Atur slot mentor</h2><p class="muted">Periode penerimaan berlangsung setiap tanggal 10 dan 25.</p><form class="account-form" method="post" action="{{ route('elearning.slots.store') }}">@csrf<label>Periode<select name="intake_day"><option value="10">Tanggal 10</option><option value="25">Tanggal 25</option></select></label><label>Hari (0 Minggu - 6 Sabtu)<input type="number" name="weekday" min="0" max="6"></label><label>Mulai<input type="time" name="starts_at" required></label><label>Selesai<input type="time" name="ends_at" required></label><label>Kapasitas<input type="number" name="capacity" min="1" value="1" required></label><button class="primary-button" type="submit">Tambah slot</button></form></section>
      <section class="dashboard-card"><h2>Request student</h2>@forelse($requests as $requestItem)<div class="list-row"><span>{{ $requestItem->student->name }} · periode {{ $requestItem->intake_day }}</span><form method="post" action="{{ route('elearning.requests.approve', $requestItem) }}">@csrf<button class="primary-button" type="submit">Setujui</button></form></div>@empty<p class="muted">Belum ada request student.</p>@endforelse</section>
      <section class="dashboard-card"><h2>Student aktif</h2>@forelse($approvedStudents as $requestItem)<div class="list-row"><span>{{ $requestItem->student->name }} · {{ ucfirst($requestItem->student->student_status) }}</span><form method="post" action="{{ route('elearning.students.status', $requestItem->student) }}">@csrf<select name="student_status"><option value="active" @selected($requestItem->student->student_status === 'active')>Aktif</option><option value="alumni" @selected($requestItem->student->student_status === 'alumni')>Alumni</option></select><button class="primary-button" type="submit">Simpan</button></form></div>@empty<p class="muted">Belum ada student yang disetujui.</p>@endforelse</section>
      <section class="dashboard-card"><h2>Tambah materi</h2><form method="post" enctype="multipart/form-data" action="{{ route('elearning.materials.store') }}">@csrf<label>Judul<input name="title" required></label><label>Isi materi<textarea name="body" rows="4"></textarea></label><label>Gambar/video<input type="file" name="file" accept="image/*,video/*"></label><button class="primary-button" type="submit">Simpan materi</button></form></section>
      <section class="dashboard-card"><h2>Buat assignment</h2><form method="post" action="{{ route('elearning.assignments.store') }}">@csrf<label>Judul<input name="title" required></label><label>Instruksi<textarea name="instructions" rows="4" required></textarea></label><label>Deadline<input type="datetime-local" name="deadline" required></label><label>Toleransi keterlambatan<input type="number" name="late_tolerance_value" min="0" value="0" required></label><label>Satuan<select name="late_tolerance_unit"><option value="seconds">Detik</option><option value="minutes">Menit</option><option value="hours">Jam</option><option value="days">Hari</option></select></label><button class="primary-button" type="submit">Buat assignment</button></form></section>
    @else
      <section class="dashboard-card"><h2>Pilih mentor dan periode</h2><form method="post" action="{{ route('elearning.mentor-requests.store') }}">@csrf<label>Mentor<select name="mentor_id" required>@foreach($mentors as $mentor)<option value="{{ $mentor->id }}">{{ $mentor->name }}</option>@endforeach</select></label><label>Periode<select name="intake_day"><option value="10">Tanggal 10</option><option value="25">Tanggal 25</option></select></label><button class="primary-button" type="submit">Kirim request</button></form></section>
      <section class="dashboard-card"><h2>Status request</h2>@forelse($requests as $requestItem)<div class="list-row">{{ $requestItem->mentor->name }} · periode {{ $requestItem->intake_day }} · {{ ucfirst($requestItem->status) }}</div>@empty<p class="muted">Belum ada request.</p>@endforelse</section>
      <section class="dashboard-card"><h2>Assignment</h2>@forelse($assignments as $assignment)<div class="list-row"><span>{{ $assignment->title }} · deadline {{ $assignment->deadline->format('d/m/Y H:i') }}</span><form method="post" enctype="multipart/form-data" action="{{ route('elearning.submissions.store', $assignment) }}">@csrf<input name="answer" placeholder="Jawaban teks"><input type="url" name="link" placeholder="Link jawaban"><input type="file" name="file"><button class="primary-button" type="submit">Kumpulkan</button></form></div>@empty<p class="muted">Belum ada assignment.</p>@endforelse</section>
    @endif
  </main>
</body>
</html>
