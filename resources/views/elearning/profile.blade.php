<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/elearning.css') }}">
</head>
<body class="elearning-shell">
  <header class="learning-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <nav class="learning-nav"><a href="{{ route('elearning.courses') }}">My courses</a>@if(auth()->user()->isRole('student') || auth()->user()->isRole('mentor'))<a href="{{ route('elearning.alumni') }}">Alumni</a><a class="active" href="{{ route('elearning.profile.edit') }}">Profil</a>@endif</nav>
    <div><span>{{ auth()->user()->name }}</span><small>{{ str_replace('_', ' ', ucfirst(auth()->user()->role)) }}</small></div>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Keluar</button></form>
  </header>
  <main class="profile-page">
    @if(session('status'))<div class="success">{{ session('status') }}</div>@endif
    @if(!($viewOnly ?? false))
      <form class="profile-card" method="post" action="{{ route('elearning.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="profile-avatar">
          @if($profileUser->avatar_path)<img src="{{ asset('storage/' . $profileUser->avatar_path) }}" alt="{{ $profileUser->name }}">@else<div>{{ strtoupper(substr($profileUser->name, 0, 1)) }}</div>@endif
          <label>Foto profil<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"></label>
        </div>
        <div class="profile-fields">
          <h1>{{ auth()->user()->isRole('mentor') ? 'Profil Mentor' : 'Profil Student' }}</h1>
          @if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
          <label>Nama<input name="name" value="{{ $profileUser->name }}" required>
            @if(auth()->user()->isRole('student'))<small>Perubahan nama memerlukan persetujuan Super Admin.</small>@endif
          </label>
          @if(auth()->user()->isRole('student') && $profileUser->pending_name)<div class="pending-name">Nama baru menunggu persetujuan: <b>{{ $profileUser->pending_name }}</b></div>@endif
          <label class="wide">Domisili<input name="location" value="{{ $profileUser->location }}" placeholder="Contoh: Jakarta"></label>
          <label class="wide">Bio<textarea name="bio" rows="4" placeholder="Ceritakan singkat tentang Anda">{{ $profileUser->bio }}</textarea></label>
          <label>Instagram<input type="url" name="instagram" value="{{ $profileUser->instagram }}" placeholder="https://instagram.com/username"></label>
          <label>Facebook<input type="url" name="facebook" value="{{ $profileUser->facebook }}" placeholder="https://facebook.com/username"></label>
          <label>LinkedIn<input type="url" name="linkedin" value="{{ $profileUser->linkedin }}" placeholder="https://linkedin.com/in/username"></label>
          <label>TikTok<input type="url" name="tiktok" value="{{ $profileUser->tiktok }}" placeholder="https://tiktok.com/@username"></label>
          <label>YouTube<input type="url" name="youtube" value="{{ $profileUser->youtube }}" placeholder="https://youtube.com/@username"></label>
          <button class="primary-button" type="submit">Simpan profil</button>
        </div>
      </form>
    @else
      <article class="profile-card profile-view">
        <div class="profile-avatar">
          @if($profileUser->avatar_path)
            <img src="{{ asset('storage/' . $profileUser->avatar_path) }}" alt="{{ $profileUser->name }}">
          @else
            <div>{{ strtoupper(substr($profileUser->name, 0, 1)) }}</div>
          @endif
        </div>
        <div class="profile-fields">
          <h1>{{ $profileUser->name }}</h1>
          <p>{{ $profileUser->location ?: 'Domisili belum diisi' }}</p>
          <p>{{ $profileUser->bio ?: 'Bio belum diisi.' }}</p>
          <div class="social-links">
            @foreach(['instagram', 'facebook', 'linkedin', 'tiktok', 'youtube'] as $social)
              @if($profileUser->$social)
                <a class="outline-button" href="{{ $profileUser->$social }}" target="_blank" rel="noopener">{{ ucfirst($social) }}</a>
              @endif
            @endforeach
          </div>
        </div>
      </article>
    @endif
  </main>
</body>
</html>
