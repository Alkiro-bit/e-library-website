# Layouts & Blade Components

---

## `resources/views/layouts/app.blade.php`
Student-facing layout. Includes AppHeader, Alpine.js, and CSS.

```blade
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'e-LiBraRy')</title>

  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  {{-- Global CSS --}}
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  {{-- Page-specific CSS --}}
  @stack('styles')

  {{-- Alpine.js --}}
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>

  {{-- Reusable Header --}}
  @include('components.header')

  {{-- Page Content --}}
  <main>
    @yield('content')
  </main>

  @stack('scripts')
</body>
</html>
```

---

## `resources/views/layouts/admin.blade.php`
Admin layout with left sidebar navigation.

```blade
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin — e-LiBraRy')</title>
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
        <img src="{{ asset('svg/logo.svg') }}" alt="e-LiBraRy" width="120">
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
```

---

## `resources/views/components/header.blade.php`
Reusable top nav for all student pages. Included via `@include('components.header')`.

```blade
<header class="app-header">
  <div class="header-inner">

    {{-- Logo --}}
    <a href="{{ route('home') }}" class="header-logo">
      <img src="{{ asset('svg/logo.svg') }}" alt="e-LiBraRy" width="120" height="36">
    </a>

    {{-- Nav links --}}
    <nav class="header-nav">
      <a href="{{ route('home') }}"
         class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
        Home
      </a>
      <a href="{{ route('books.index') }}"
         class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
        Books
      </a>
      <a href="{{ route('loans.index') }}"
         class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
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
```

### `public/css/components/header.css`
```css
.app-header {
  width: 100%;
  background: var(--color-bg);
  border-bottom: 1px solid var(--color-border);
  position: sticky;
  top: 0;
  z-index: 100;
}

.header-inner {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 var(--space-lg);
  height: 64px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.header-logo img { display: block; }

.header-nav {
  display: flex;
  gap: 40px;
}

.nav-link {
  font-size: var(--text-base);
  font-weight: 400;
  color: var(--color-muted);
  transition: color 0.15s;
}
.nav-link:hover,
.nav-link.active {
  color: var(--color-text);
  font-weight: 700;
}

/* Login CTA button */
.btn-login-cta {
  display: inline-block;
  padding: 8px 24px;
  border: 1.5px solid var(--color-primary);
  border-radius: var(--radius-pill);
  color: var(--color-primary);
  font-size: var(--text-md);
  font-weight: 600;
  transition: background 0.15s, color 0.15s;
}
.btn-login-cta:hover {
  background: var(--color-primary);
  color: #fff;
}

/* Greeting */
.header-greeting {
  font-size: 15px;
  font-weight: 600;
}
.header-greeting em {
  font-style: italic;
  font-family: 'Georgia', serif; /* close to Instrument Serif until SVG ready */
}

/* Mobile: hide nav, show hamburger (Alpine toggle) */
@media (max-width: 768px) {
  .header-nav { display: none; }
}
```

---

## `resources/views/components/status-badge.blade.php`

```blade
@props(['status'])

@php
$map = [
    'aktif'        => ['bg' => '#00F700', 'text' => '#000', 'label' => 'Aktif'],
    'menunggu'     => ['bg' => '#FF8400', 'text' => '#fff', 'label' => 'Menunggu'],
    'terlambat'    => ['bg' => '#FF0034', 'text' => '#fff', 'label' => 'Terlambat'],
    'dikembalikan' => ['bg' => '#E0E0E0', 'text' => '#666', 'label' => 'Dikembalikan'],
    'ditolak'      => ['bg' => '#FF0034', 'text' => '#fff', 'label' => 'Ditolak'],
];
$s = $map[$status] ?? $map['menunggu'];
@endphp

<span class="status-badge"
      style="background:{{ $s['bg'] }}; color:{{ $s['text'] }};">
  {{ $s['label'] }}
</span>
```

```css
/* public/css/components/badge.css */
.status-badge {
  display: inline-block;
  padding: 3px 12px;
  border-radius: var(--radius-pill);
  font-size: var(--text-xs);
  font-weight: 600;
  white-space: nowrap;
}
```

---

## `resources/views/components/book-carousel-card.blade.php`

```blade
@props(['book'])

<a href="{{ route('books.show', $book['isbn']) }}" class="carousel-card">
  <img src="{{ $book['cover'] }}"
       alt="{{ $book['judul'] }}"
       class="carousel-card__img"
       loading="lazy">
</a>
```

```css
/* public/css/components/carousel.css */
.carousel-card {
  flex-shrink: 0;
  width: 220px;
  height: 340px;
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-carousel);
  display: block;
  transition: transform 0.2s;
}
.carousel-card:hover { transform: translateY(-4px); }
.carousel-card__img  { width: 100%; height: 100%; object-fit: cover; }
```

---

## `resources/views/components/book-grid-card.blade.php`

```blade
@props(['book'])

<a href="{{ route('books.show', $book['isbn']) }}" class="book-grid-card">
  <img src="{{ $book['cover'] }}"
       alt="{{ $book['judul'] }}"
       class="book-grid-card__img"
       loading="lazy">
</a>
```

```css
/* inside public/css/pages/books.css */
.book-grid-card {
  display: block;
  border-radius: var(--radius-md);
  overflow: hidden;
  box-shadow: var(--shadow-card);
  aspect-ratio: 2/3;
  transition: transform 0.2s;
}
.book-grid-card:hover { transform: translateY(-4px); }
.book-grid-card__img  { width: 100%; height: 100%; object-fit: cover; }
```

---

## `resources/views/components/category-folder-item.blade.php`

```blade
@props(['category'])

<a href="{{ route('books.index', ['kategori' => $category['id']]) }}"
   class="category-folder">

  {{-- Folder visual: SVG base + 3 rotated book covers --}}
  <div class="category-folder__visual">
    <img src="{{ asset('svg/folder_icon.svg') }}"
         alt=""
         class="category-folder__bg">
    <div class="category-folder__covers">
      @foreach(array_slice($category['covers'], 0, 3) as $i => $cover)
        <img src="{{ $cover }}"
             alt=""
             class="category-folder__cover category-folder__cover--{{ $i }}">
      @endforeach
    </div>
  </div>

  <span class="category-folder__name">{{ $category['nama'] }}</span>
</a>
```

```css
/* inside public/css/pages/home.css */
.category-folder {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 180px;
  cursor: pointer;
  text-decoration: none;
}
.category-folder__visual {
  position: relative;
  width: 160px;
  height: 140px;
}
.category-folder__bg {
  width: 100%;
  height: 100%;
  object-fit: contain;
}
.category-folder__covers {
  position: absolute;
  top: 16px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 4px;
}
.category-folder__cover {
  width: 44px;
  height: 66px;
  border-radius: 4px;
  object-fit: cover;
}
.category-folder__cover--0 { transform: rotate(-8deg) translateY(4px); }
.category-folder__cover--1 { transform: rotate(0deg); }
.category-folder__cover--2 { transform: rotate(8deg) translateY(4px); }

.category-folder__name {
  margin-top: 10px;
  font-size: var(--text-md);
  font-weight: 400;
  color: var(--color-text);
  text-align: center;
}
```
