<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Dokumen Alumni — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/alumni.css') }}">
</head>
<body class="alumni-portal">
  <header class="alumni-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <nav aria-label="Navigasi portal">
      <a href="{{ route('alumni.documents') }}">Dokumen</a>
      <a class="active" href="{{ route('alumni.admin.documents') }}">Kelola PDF</a>
    </nav>
    <div class="alumni-user"><span>{{ auth('alumni')->user()->name }}</span><small>Admin alumni</small></div>
    <form method="post" action="{{ route('alumni.logout') }}">@csrf<button class="alumni-logout" type="submit">Keluar</button></form>
  </header>
  <main class="alumni-page">
    @if (session('status'))<div class="alumni-success">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alumni-alert">{{ $errors->first() }}</div>@endif
    <p class="eyebrow">ADMIN PORTAL ALUMNI</p>
    <h1>Kelola dokumen PDF</h1>
    <section class="alumni-admin-card">
      <h2>Unggah dokumen</h2>
      <form method="post" action="{{ route('alumni.admin.documents.store') }}" enctype="multipart/form-data">
        @csrf
        <label>Judul<input type="text" name="title" value="{{ old('title') }}" maxlength="120" required></label>
        <label>Deskripsi<textarea name="description" rows="3" maxlength="2000">{{ old('description') }}</textarea></label>
        <label>File PDF<input type="file" name="file" accept="application/pdf,.pdf" required><small>PDF saja, maksimal 20 MB.</small></label>
        <button class="alumni-button" type="submit">Unggah PDF</button>
      </form>
    </section>
    <section class="alumni-document-list" aria-label="Dokumen yang sudah diunggah">
      <h2>Dokumen tersedia</h2>
      @forelse ($documents as $document)
        <article class="alumni-document">
          <div><h3>{{ $document->title }}</h3>@if($document->description)<p>{{ $document->description }}</p>@endif<small>{{ $document->original_name }} · {{ $document->created_at->format('d/m/Y') }}</small></div>
          <div class="alumni-document-actions">
            <a class="alumni-button alumni-download" href="{{ route('alumni.documents.download', $document) }}">Unduh</a>
            <form method="post" action="{{ route('alumni.admin.documents.destroy', $document) }}" onsubmit="return confirm('Hapus dokumen ini?')">
              @csrf @method('delete')
              <button class="alumni-delete" type="submit">Hapus</button>
            </form>
          </div>
        </article>
      @empty
        <p class="alumni-empty">Belum ada dokumen yang diunggah.</p>
      @endforelse
    </section>
  </main>
</body>
</html>
