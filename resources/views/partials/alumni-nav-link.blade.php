<a class="nav-contact alumni-nav-action" href="{{ auth('alumni')->check() ? route('alumni.documents') : route('alumni.login') }}">
  {{ auth('alumni')->check() ? 'DOKUMEN ALUMNI' : 'LOGIN ALUMNI' }}
</a>
