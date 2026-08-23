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
            request()->routeIs('home')                 => 'home',
            request()->routeIs('books.index', 'books.show') => 'books',
            request()->routeIs('loans.index', 'loans.create') => 'loans',
            default                                    => null,
        };
    @endphp

    <a href="{{ route('home') }}"
       class="nav-link {{ $activeSection === 'home' ? 'active' : '' }}">
      Home
    </a>
    <a href="{{ route('books.index') }}"
       class="nav-link {{ $activeSection === 'books' ? 'active' : '' }}">
      Books
    </a>
    <a href="{{ route('loans.index') }}"
       class="nav-link {{ $activeSection === 'loans' ? 'active' : '' }}">
      Loan
    </a>
  </nav>

    {{-- Right: Login CTA or user greeting --}}
    <div class="header-right">
      @if(session('user'))
        <span class="header-greeting">
          hi, <em>{{ session('user.nama') }}</em>
        </span>
      @else
        <a href="{{ route('login') }}" class="btn-login-cta">Login</a>
      @endif
    </div>

  </div>
</header>
