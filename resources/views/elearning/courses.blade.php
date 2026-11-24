<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Courses — Golden Goals</title><link rel="stylesheet" href="{{ asset('css/elearning.css') }}"></head>
<body class="elearning-shell">
  <header class="learning-header"><a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a><nav class="learning-nav"><a class="active" href="{{ route('elearning.courses') }}">My courses</a>@if(auth()->user()->isRole('student') || auth()->user()->isRole('mentor'))<a href="{{ route('elearning.alumni') }}">Alumni</a><a href="{{ route('elearning.profile.edit') }}">Profil</a>@endif</nav><div><span>{{ auth()->user()->name }}</span><small>{{ str_replace('_', ' ', ucfirst(auth()->user()->role)) }}</small></div><form method="post" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Keluar</button></form></header>
  <main class="course-list-page">
    <p class="eyebrow">MY COURSES</p><h1>My courses</h1><h2>Course overview</h2>
    @if (auth()->user()->isRole('mentor'))<details class="course-creator"><summary class="primary-button">Buat course baru</summary><section class="dashboard-card"><h2>Buat course baru</h2><p class="muted">Mentor dapat membuat banyak course untuk periode 10 maupun periode 25.</p><form class="account-form" method="post" action="{{ route('elearning.courses.store') }}">@csrf<label>Nama course<input name="title" placeholder="Contoh: PTE WHV Online" required></label><label>Periode<select name="intake_day"><option value="10">Periode 10</option><option value="25">Periode 25</option></select></label><label>Kapasitas student<input type="number" name="capacity" min="1" max="1000" value="1" required></label><label class="wide">Deskripsi<textarea name="description" rows="2"></textarea></label><button class="primary-button" type="submit">Buat course</button></form></section></details>@endif
    @if (auth()->user()->isRole('student'))
      <details class="mentor-picker">
        <summary class="primary-button">Pengambilan Course</summary>
        <div class="mentor-picker-body">
          <h2>Pilih course yang ingin diambil</h2>
          <p class="muted">Setiap pengajuan akan disetujui oleh mentor pemilik course.</p>
          @forelse($availableCourses as $course)
            <form class="mentor-slot-row" method="post" action="{{ route('elearning.course-requests.store') }}">
              @csrf<input type="hidden" name="course_id" value="{{ $course->id }}">
              <div><strong>{{ $course->title }}</strong><span>Mentor: {{ $course->mentor->name }} · Periode {{ $course->intake_day }}</span><small>{{ max(0, $course->capacity - $course->active_enrollments_count) }} dari {{ $course->capacity }} slot tersedia</small></div>
              <button class="outline-button" type="submit">Ajukan</button>
            </form>
          @empty
            <div class="empty-state">Belum ada course yang tersedia untuk pengajuan.</div>
          @endforelse
        </div>
      </details>
    @endif
    @if (auth()->user()->isRole('mentor') && $mentorStudents->isNotEmpty())
      <section class="dashboard-card"><h2>Student pada course</h2><p class="muted">Aktif atau nonaktifkan akses student. Student nonaktif tidak memakai kapasitas course.</p>
        @foreach($mentorStudents as $requestItem)
          <div class="mentor-slot-row"><div><strong>{{ $requestItem->student->name }}</strong><span>{{ $requestItem->student->email }}</span></div><a class="outline-button" href="{{ route('elearning.profiles.show', $requestItem->student) }}">Profil</a><form method="post" action="{{ route('elearning.students.status', $requestItem->student) }}">@csrf<select name="student_status"><option value="active" @selected($requestItem->student->student_status === 'active')>Aktif</option><option value="alumni" @selected($requestItem->student->student_status === 'alumni')>Nonaktif</option></select><button class="outline-button" type="submit">Simpan</button></form></div>
        @endforeach
      </section>
    @endif
    @if (auth()->user()->isRole('mentor'))
      @if($mentorRequests->isNotEmpty())
        <section class="dashboard-card mentor-requests-card">
          <h2>Pengajuan student</h2>
          <p class="muted">Tinjau dan setujui pengajuan course dari student.</p>
          @foreach($mentorRequests as $requestItem)
            <div class="mentor-slot-row">
              <div>
                <strong>{{ $requestItem->student->name }}</strong>
                <span>
                  @if($requestItem->course)
                    {{ $requestItem->course->title }} ·
                  @endif
                  Periode {{ $requestItem->intake_day }}
                  @if($requestItem->slot)
                    · {{ substr($requestItem->slot->starts_at, 0, 5) }}–{{ substr($requestItem->slot->ends_at, 0, 5) }}
                  @endif
                </span>
                <small>{{ $requestItem->student->email }}</small>
              </div>
              <form method="post" action="{{ route('elearning.requests.approve', $requestItem) }}">@csrf<button class="primary-button" type="submit">Setujui</button></form>
            </div>
          @endforeach
        </section>
      @endif
    @endif
    <div class="course-toolbar"><span>{{ $courses->count() }} course</span><input placeholder="Search course" aria-label="Search course"></div>
    <section class="course-cards">
      @forelse($courses as $course)
        <article class="course-card">
          <div class="course-cover"><span>GOLDEN GOALS</span></div>
          <div class="course-card-body">
            <small>PERIODE {{ $course->intake_day }}</small>
            <h3>{{ $course->title }}</h3>
            <p>{{ $course->description ?: 'Ruang belajar Golden Goals untuk materi, aktivitas, dan pengumpulan tugas.' }}</p>
            <div class="course-meta">
              <span>{{ $course->sections->sum(fn ($section) => $section->activities->count()) }} activities</span>
              @if(auth()->user()->isRole('mentor'))
                <span>{{ $course->active_enrollments_count }}/{{ $course->capacity }} student</span>
              @else
                <span>Mentor: {{ $course->mentor->name }}</span>
              @endif
            </div>
            @if(auth()->user()->isRole('mentor'))
              <details class="course-edit">
                <summary class="outline-button">Edit course</summary>
                <form method="post" action="{{ route('elearning.courses.update', $course) }}">
                  @csrf @method('PUT')
                  <label>Nama course<input name="title" value="{{ $course->title }}" required></label>
                  <label>Kapasitas<input type="number" name="capacity" min="1" max="1000" value="{{ $course->capacity }}" required></label>
                  <label>Deskripsi<textarea name="description" rows="2">{{ $course->description }}</textarea></label>
                  <label>Status<select name="is_active"><option value="1" @selected($course->is_active)>Aktif</option><option value="0" @selected(!$course->is_active)>Nonaktif</option></select></label>
                  <button class="primary-button" type="submit">Simpan perubahan</button>
                </form>
              </details>
              <form class="course-delete-form" method="post" action="{{ route('elearning.courses.destroy', $course) }}" onsubmit="return confirm('Yakin ingin menghapus course ini beserta seluruh konten dan enrollmennya?')">
                @csrf @method('DELETE')
                <button class="delete-button" type="submit">Hapus course</button>
              </form>
            @endif
            <a class="outline-button" href="{{ route('elearning.courses.show', $course) }}">View Course</a>
          </div>
        </article>
      @empty
        <div class="empty-state">Belum ada course yang tersedia untuk akun ini.</div>
      @endforelse
    </section>
  </main>
</body>
</html>
