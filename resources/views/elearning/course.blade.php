<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $course->title }} — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/elearning.css') }}">
</head>
<body class="elearning-shell">
  <header class="learning-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <nav class="learning-nav"><a href="{{ route('elearning.courses') }}">My courses</a></nav>
    <div><span>{{ auth()->user()->name }}</span><small>{{ ucfirst(auth()->user()->role) }}</small></div>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Keluar</button></form>
  </header>
  <div class="course-workspace">
    <aside class="course-sidebar">
      <h2>Course Menu</h2>
      @foreach($course->sections as $section)
        <div class="sidebar-section"><strong>{{ strtoupper($section->title) }}</strong>
          @foreach($section->activities as $activity)<a href="#activity-{{ $activity->id }}">{{ $activity->title }}</a>@endforeach
        </div>
      @endforeach
    </aside>
    <main class="course-content">
      <div class="course-hero"><small>PERIODE {{ $course->intake_day }}</small><h1>{{ $course->title }}</h1><p>{{ $course->mentor->name }}</p></div>
      <div class="course-tabs"><a class="{{ request('tab') !== 'participants' ? 'active' : '' }}" href="{{ route('elearning.courses.show', $course) }}">Course</a><a class="{{ request('tab') === 'participants' ? 'active' : '' }}" href="{{ route('elearning.courses.show', [$course, 'tab' => 'participants']) }}">Participants</a></div>
      @if(session('status'))<div class="success">{{ session('status') }}</div>@endif
      @if(request('tab') === 'participants')
        <section class="dashboard-card participant-list"><h2>Participants</h2><p class="muted">{{ $course->enrollments->where('status', 'active')->count() }} student aktif dari kapasitas {{ $course->capacity }}.</p>
          <div class="admin-row"><div><strong>{{ $course->mentor->name }}</strong><small>{{ $course->mentor->email }}</small></div><span>Mentor</span><a class="outline-button" href="{{ route('elearning.profiles.show', $course->mentor) }}">Lihat profil</a></div>
          @forelse($course->enrollments->where('status', 'active') as $enrollment)
            <div class="admin-row"><div><strong>{{ $enrollment->student->name }}</strong><small>{{ $enrollment->student->email }}</small></div><span>{{ $enrollment->status === 'active' ? 'Student aktif' : 'Nonaktif' }}</span><a class="outline-button" href="{{ route('elearning.profiles.show', $enrollment->student) }}">Lihat profil</a></div>
          @empty
            <p class="muted">Belum ada student aktif di course ini.</p>
          @endforelse
        </section>
      @else
      @if(auth()->user()->isRole('mentor'))
        <section class="dashboard-card"><h2>Tambah bagian course</h2><p class="muted">Buat nama custom seperti “Day 1” atau “Day 2”. Konten dapat ditambahkan kemudian secara opsional.</p><form class="inline-form" method="post" action="{{ route('elearning.sections.store', $course) }}">@csrf<input name="title" placeholder="Contoh: Day 1" required><button class="primary-button" type="submit">Tambah bagian</button></form></section>
      @endif
      @forelse($course->sections as $section)
        <details class="activity-section">
          <summary class="section-heading"><h2>{{ $section->title }}</h2><span>{{ $section->activities->count() }} konten　⌄</span></summary>
          @if(auth()->user()->isRole('mentor'))
            <div class="section-actions"><details class="content-editor"><summary class="primary-button">Tambah konten</summary><form class="activity-form" method="post" enctype="multipart/form-data" action="{{ route('elearning.activities.store', $section) }}">
              @csrf<h3>Tambah konten ke {{ $section->title }}</h3><p class="muted">Tambahkan satu atau beberapa konten. Mentor bebas memilih kombinasi URL/video, file, teks, jadwal, dan pengumpulan tugas.</p>
              <div class="form-grid">
                <label>Jenis<select name="type"><option value="video">Video</option><option value="file">File</option><option value="text">Materi teks</option><option value="assignment">Pengumpulan tugas</option><option value="schedule">Jadwal</option></select></label>
                <label>Judul<input name="title" placeholder="Contoh: Materi Berpikir Analitis" required></label>
                <label class="wide">Deskripsi / materi teks<textarea name="body" rows="4" placeholder="Tulis materi, instruksi, atau deskripsi konten di sini"></textarea></label>
                <label>URL video YouTube / referensi<input type="url" name="url" placeholder="https://youtube.com/watch?v=..."></label><label>File materi<input type="file" name="file" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,.mp4,.mov"></label>
                <label>Deadline<input type="datetime-local" name="deadline"></label><label>Toleransi<input type="number" name="late_tolerance_value" min="0" value="0"></label>
                <label>Satuan<select name="late_tolerance_unit"><option value="seconds">Detik</option><option value="minutes">Menit</option><option value="hours">Jam</option><option value="days">Hari</option></select></label>
              </div>
              <button class="primary-button" type="submit">Publikasikan konten</button>
            </form></details><form method="post" action="{{ route('elearning.sections.destroy', $section) }}" onsubmit="return confirm('Yakin ingin menghapus bagian {{ addslashes($section->title) }} beserta seluruh kontennya?')">@csrf @method('DELETE')<button class="delete-button" type="submit">Hapus</button></form></div>
          @endif
          @forelse($section->activities as $activity)
            <article class="activity-card" id="activity-{{ $activity->id }}">
              <div class="activity-icon">{{ strtoupper(substr($activity->type, 0, 1)) }}</div>
              <div class="activity-main"><small>{{ strtoupper($activity->type) }}</small><h3>{{ $activity->title }}</h3>
                @if($activity->body)<p>{!! nl2br(e($activity->body)) !!}</p>@endif
                @if($activity->url)<a href="{{ $activity->url }}" target="_blank" rel="noopener">Buka link materi</a>@endif
                @if($activity->file_name)<p>File: {{ $activity->file_name }}</p>@endif
                @if($activity->deadline)<p class="deadline">Deadline: {{ $activity->deadline->format('d/m/Y H:i') }} · Toleransi {{ $activity->late_tolerance_seconds }} detik</p>@endif
              </div>
              @if(auth()->user()->isRole('student'))
                <div class="activity-action">
                  @if($activity->type === 'assignment')
                    <details class="submission-box"><summary class="outline-button">Kumpulkan tugas</summary><form method="post" enctype="multipart/form-data" action="{{ route('elearning.activities.submit', $activity) }}">@csrf<label>Deskripsi / jawaban<textarea name="answer" placeholder="Tulis deskripsi atau jawaban tugas" required></textarea></label><label>File pendukung<input type="file" name="file" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,.mp4,.mov"></label><label>Link (opsional)<input type="url" name="url" placeholder="https://..."></label><button class="primary-button" type="submit">Kirim pengumpulan</button></form></details>
                  @else
                    <form method="post" action="{{ route('elearning.activities.complete', $activity) }}">@csrf<button class="done-button" type="submit">{{ $progress->has($activity->id) ? 'Done' : 'Tandai selesai' }}</button></form>
                  @endif
                  @if($submissions->has($activity->id))
                    <small class="{{ $submissions[$activity->id]->is_late ? 'late' : 'on-time' }}">{{ $submissions[$activity->id]->is_late ? 'Terlambat' : 'Tepat waktu' }} · {{ $submissions[$activity->id]->formattedDeadlineDelta() }}</small>
                  @endif
                </div>
              @elseif((auth()->user()->isRole('mentor') || auth()->user()->isRole('super_admin')) && $activity->type === 'assignment')
                <div class="submission-list"><strong>{{ $activity->submissions->count() }} pengumpulan</strong>@forelse($activity->submissions as $submission)<div class="submission-row"><div><b>{{ $submission->student->name }}</b><small>{{ $submission->student->email }} · {{ $submission->submitted_at->format('d/m/Y H:i') }}</small><span class="{{ $submission->is_late ? 'late' : 'on-time' }}">{{ $submission->is_late ? 'Terlambat' : 'Tepat waktu' }} · {{ $submission->formattedDeadlineDelta() }}</span></div>@if($submission->file_path)<a class="outline-button" href="{{ route('elearning.submissions.download', $submission) }}">Download file</a>@endif</div>@empty<p class="muted">Belum ada student yang mengumpulkan.</p>@endforelse</div>
              @endif
            </article>
          @empty
            <p class="muted">Belum ada konten pada section ini.</p>
          @endforelse
        </details>
      @empty
        <div class="empty-state">Belum ada section.</div>
      @endforelse
      @endif
    </main>
  </div>
</body>
</html>
