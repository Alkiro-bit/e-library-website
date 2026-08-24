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
          Buku
        </a>
        <a href="{{ route('admin.requests.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
          Pengajuan
        </a>
      </nav>
    </aside>

    {{-- Main content --}}
    <div class="admin-main">
      @yield('content')
    </div>

  </div>

  @stack('scripts')
</body>
</html>
