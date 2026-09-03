{{-- resources/views/components/header.blade.php --}}
<header class="app-header">
  <div class="header-inner">

    {{-- Logo --}}
    <a href="{{ route('home') }}" class="header-logo">
      <img src="{{ asset('assets/logo.svg') }}" alt="e-LiBraRy" width="120" height="36">
    </a>

    {{-- Nav links --}}
    <nav class="header-nav">
      @php
        $activeSection = match(true) {
            request()->routeIs('home')                      => 'home',
            request()->routeIs('books.favorites')           => 'favorites',
            request()->routeIs('books.index', 'books.show') => 'books',
            request()->routeIs('loans.index', 'loans.create') => 'loans',
            default                                         => null,
        };
        $isSiswa = Auth::guard('anggota')->check();
        $isPetugas = Auth::guard('pegawai')->check();
      @endphp

      <a href="{{ route('home') }}"
         class="nav-link {{ $activeSection === 'home' ? 'active' : '' }}">
        Home
      </a>
      <a href="{{ route('books.index') }}"
         class="nav-link {{ $activeSection === 'books' ? 'active' : '' }}">
        Books
      </a>
      @if(!$isPetugas)
        <a href="{{ route('books.favorites') }}"
           class="nav-link {{ $activeSection === 'favorites' ? 'active' : '' }}">
          Favorites
        </a>
      @endif
      <a href="{{ route('loans.index') }}"
         class="nav-link {{ $activeSection === 'loans' ? 'active' : '' }}">
        Loan
      </a>
    </nav>

    {{-- Right: Login CTA or user greeting/logout --}}
    <div class="header-right">
      @if($isSiswa || $isPetugas)
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn-logout">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn-login-cta">Login</a>
      @endif
    </div>

  </div>
</header>