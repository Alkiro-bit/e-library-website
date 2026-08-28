{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin')</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages/admin-dashboard.css') }}">
  @stack('styles')
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="admin-layout">

  <div class="admin-wrapper">

    {{-- Header --}}
    <header class="admin-header">
      <div class="header-inner">
        <div class="header-left">
          <img src="{{ asset('assets/logo.svg') }}" alt="e-LiBraRy" width="120" height="36">
          <span class="header-title">Admin Panel</span>
        </div>
        <div class="header-right">
          <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="btn-logout">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
              </svg>
              <span>Logout</span>
            </button>
          </form>
        </div>
      </div>
    </header>

    <div class="admin-wrapper-inner">

      {{-- Sidebar --}}
      <aside class="admin-sidebar">
        <div class="sidebar-logo">
          <img src="{{ asset('assets/logo.svg') }}" alt="e-LiBraRy" width="120">
        </div>
        <nav class="sidebar-nav">
          <a href="{{ route('admin.dashboard') }}"
             class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
          </a>
          <a href="{{ route('admin.books.index') }}"
             class="sidebar-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
            Books
          </a>
          <a href="{{ route('admin.requests.index') }}"
             class="sidebar-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
            Requests
          </a>
        </nav>
      </aside>

      {{-- Main content --}}
      <div class="admin-main">
        @yield('content')
      </div>

    </div>

  </div>

  @stack('scripts')
</body>
</html>