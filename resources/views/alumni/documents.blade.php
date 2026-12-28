<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dokumen Alumni — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/alumni.css') }}">
</head>
<body class="alumni-portal">
  <header class="alumni-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <nav aria-label="Navigasi portal">
      <a class="active" href="{{ route('alumni.documents') }}">Dokumen</a>
      @if (auth('alumni')->user()->isRole('admin'))<a href="{{ route('alumni.admin.documents') }}">Kelola PDF</a>@endif
    </nav>
    <div class="alumni-user"><span>{{ auth('alumni')->user()->name }}</span><small>{{ auth('alumni')->user()->isRole('admin') ? 'Admin alumni' : 'Alumni' }}</small></div>
    <form method="post" action="{{ route('alumni.logout') }}">@csrf<button class="alumni-logout" type="submit">Keluar</button></form>
  </header>
  <main class="alumni-page">
    @if (session('status'))<div class="alumni-success">{{ session('status') }}</div>@endif
    <p class="eyebrow">PUSAT INFORMASI ALUMNI</p>
    <h1>Panduan dan dokumen</h1>
    <p class="muted">Unduh panduan yang dibagikan Golden Goals untuk membantu langkah Anda selanjutnya.</p>
    <section class="alumni-document-list" aria-label="Daftar dokumen">
      @forelse ($documents as $document)
        <article class="alumni-document">
          <div><h2>{{ $document->title }}</h2>@if($document->description)<p>{{ $document->description }}</p>@endif<small>PDF · {{ $document->created_at->format('d/m/Y') }}</small></div>
          <a class="alumni-button alumni-download" href="{{ route('alumni.documents.download', $document) }}">Unduh PDF</a>
        </article>
      @empty
        <p class="alumni-empty">Belum ada dokumen yang tersedia. Silakan kembali lagi nanti.</p>
      @endforelse
    </section>
  </main>
</body>
</html>
