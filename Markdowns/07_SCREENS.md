# Screen Specifications (Blade Views)

---

## Login Page
**View:** `resources/views/auth/login.blade.php`
**Route:** `GET /login`
**Layout:** Standalone (no app.blade.php — no header needed)

```
Desktop layout — full-page centered card:
┌─────────────────────────────────────────────────────┐
│                    [white card]                     │
│  ┌──────────────────────┬──────────────────────┐   │
│  │   LEFT (55%)         │   RIGHT (45%)        │   │
│  │                      │                      │   │
│  │  [logo SVG]          │  [login_illustration │   │
│  │  "Login for          │   .svg — placeholder]│   │
│  │   experience"        │                      │   │
│  │                      │                      │   │
│  │  NIS field           │                      │   │
│  │  Password field      │                      │   │
│  │  [Masuk] button      │                      │   │
│  └──────────────────────┴──────────────────────┘   │
└─────────────────────────────────────────────────────┘

Mobile: right panel hidden, form is full-width
```

**Controller:** `LoginController@showForm` → passes nothing
**On POST:** validates NIS + password → sets session → redirects by role
**Error:** `@error('nis')` / `@error('password')` inline below each field

---

## Home Page (Student)
**View:** `resources/views/student/home.blade.php`
**Route:** `GET /`
**Layout:** `layouts/app.blade.php`
**Controller:** `HomeController@index`

```php
// HomeController@index
public function index()
{
    return view('student.home', [
        'recommendedBooks' => DummyDataService::books(),
        'homeCategories'   => DummyDataService::homeCategories(),
    ]);
}
```

**View structure:**
```blade
@extends('layouts.app')
@section('content')

{{-- Background SVG layer --}}
<div class="home-bg">
  <img src="{{ asset('svg/bg_lines.svg') }}" alt="" class="home-bg__svg">
</div>

<div class="home-content">

  {{-- Section 1: Book Recommendation --}}
  <section class="section-recommendation">
    <div class="svg-heading-placeholder">
      <img src="{{ asset('svg/heading_book_recommendation.svg') }}" alt="Book Recommendation">
    </div>

    {{-- Infinite Carousel --}}
    <div class="carousel-wrapper"
         x-data="bookCarousel()"
         x-init="init()"
         @mouseenter="pause()"
         @mouseleave="resume()">
      <div class="carousel-track" x-ref="track">
        {{-- Books duplicated 3× for seamless loop --}}
        @foreach(array_merge($recommendedBooks, $recommendedBooks, $recommendedBooks) as $book)
          <x-book-carousel-card :book="$book" />
        @endforeach
      </div>
    </div>
  </section>

  {{-- Section 2: Book Category --}}
  <section class="section-category">
    <div class="svg-heading-placeholder">
      <img src="{{ asset('svg/heading_book_category.svg') }}" alt="Book Category">
    </div>

    <div class="category-folder-row">
      @foreach($homeCategories as $cat)
        <x-category-folder-item :category="$cat" />
      @endforeach
    </div>
  </section>

</div>

@endsection

@push('scripts')
<script>
function bookCarousel() {
  return {
    timer: null,
    speed: 0.8,   // px per frame
    init() {
      this.resume();
    },
    step() {
      const track = this.$refs.track;
      track.scrollLeft += this.speed;
      // When scrolled past 1/3 of total width, jump back to start
      if (track.scrollLeft >= track.scrollWidth / 3) {
        track.scrollLeft = 0;
      }
    },
    pause()  { clearInterval(this.timer); },
    resume() { this.timer = setInterval(() => this.step(), 16); },
  }
}
</script>
@endpush
```

**CSS notes (`public/css/pages/home.css`):**
```css
/* Background */
.home-bg {
  position: fixed; inset: 0;
  z-index: 0; pointer-events: none; overflow: hidden;
}
.home-bg__svg { width: 100%; height: 100%; object-fit: cover; opacity: 0.15; }

.home-content { position: relative; z-index: 1; padding: var(--space-xl) var(--space-lg); }

/* SVG heading placeholder */
.svg-heading-placeholder { margin-bottom: var(--space-lg); }
.svg-heading-placeholder img { max-width: 340px; height: 48px; object-fit: contain; }

/* Carousel */
.carousel-wrapper { overflow: hidden; cursor: grab; }
.carousel-track {
  display: flex;
  gap: 20px;
  padding-left: var(--space-lg);
  overflow-x: scroll;
  scrollbar-width: none;   /* Firefox */
  scroll-behavior: auto;
}
.carousel-track::-webkit-scrollbar { display: none; }

/* Category row */
.section-category { margin-top: var(--space-xxl); }
.category-folder-row {
  display: flex;
  gap: var(--space-lg);
  flex-wrap: nowrap;
  overflow-x: auto;
  padding-bottom: var(--space-md);
}
```

---

## Books Page (All Collections)
**View:** `resources/views/student/books/index.blade.php`
**Route:** `GET /books?search=&kategori=`
**Layout:** `layouts/app.blade.php`
**Controller:** `BookController@index`

```php
public function index(Request $request)
{
    return view('student.books.index', [
        'books'      => DummyDataService::filterBooks(
                            $request->get('search'),
                            $request->get('kategori')
                        ),
        'categories' => DummyDataService::categories(),
        'activeKat'  => $request->get('kategori', 'semua'),
        'search'     => $request->get('search', ''),
    ]);
}
```

**View structure:**
```blade
@extends('layouts.app')
@section('content')

<div class="books-page" x-data="booksFilter()">

  {{-- Page heading --}}
  <div class="svg-heading-placeholder">
    <img src="{{ asset('svg/heading_all_collections.svg') }}" alt="All Collections">
  </div>

  {{-- Search bar --}}
  <div class="search-wrapper">
    <form method="GET" action="{{ route('books.index') }}" id="filter-form">
      <div class="search-bar">
        <svg class="search-icon"><!-- search icon --></svg>
        <input type="text"
               name="search"
               value="{{ $search }}"
               placeholder="Cari Judul/Pengarang/ISBN"
               class="search-input"
               oninput="debounceSubmit()">
      </div>

      {{-- Category filter chips --}}
      <div class="category-chips">
        <a href="{{ route('books.index', ['search' => $search]) }}"
           class="category-chip {{ $activeKat === 'semua' ? 'active' : '' }}">
          Semua
        </a>
        @foreach($categories as $cat)
          <a href="{{ route('books.index', ['search' => $search, 'kategori' => $cat['id']]) }}"
             class="category-chip {{ $activeKat === $cat['id'] ? 'active' : '' }}">
            {{ $cat['nama'] }}
          </a>
        @endforeach
      </div>
    </form>
  </div>

  {{-- Book grid --}}
  <div class="book-grid">
    @forelse($books as $book)
      <x-book-grid-card :book="$book" />
    @empty
      <p class="empty-state">Tidak ada buku ditemukan.</p>
    @endforelse
  </div>

</div>
@endsection

@push('scripts')
<script>
// Debounce search input so form submits 400ms after user stops typing
let debounceTimer;
function debounceSubmit() {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    document.getElementById('filter-form').submit();
  }, 400);
}
</script>
@endpush
```

**CSS (`public/css/pages/books.css`):**
```css
.books-page { padding: var(--space-xl) var(--space-lg); max-width: 1280px; margin: 0 auto; }

/* Search bar */
.search-wrapper { margin-bottom: var(--space-lg); }
.search-bar {
  display: flex; align-items: center; gap: 12px;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-pill);
  padding: 0 20px; height: 52px;
  background: var(--color-bg);
}
.search-icon { width: 20px; height: 20px; color: var(--color-muted); flex-shrink: 0; }
.search-input {
  flex: 1; border: none; outline: none; background: transparent;
  font-size: var(--text-md); font-family: var(--font-base);
  color: var(--color-text);
}
.search-input::placeholder { color: var(--color-muted); }

/* Category chips */
.category-chips {
  display: flex; gap: 8px; flex-wrap: wrap;
  margin-top: var(--space-md);
}
.category-chip {
  padding: 7px 16px;
  border-radius: var(--radius-pill);
  border: 1px solid var(--color-muted);
  font-size: var(--text-sm); font-weight: 400;
  color: var(--color-text);
  transition: background 0.15s, color 0.15s, border-color 0.15s;
  white-space: nowrap;
}
.category-chip.active,
.category-chip:hover {
  background: var(--color-primary);
  border-color: var(--color-primary);
  color: #fff;
  font-weight: 600;
}

/* Book grid */
.book-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px 16px;
  margin-top: var(--space-xl);
}
@media (max-width: 768px) {
  .book-grid { grid-template-columns: repeat(2, 1fr); }
}
```

---

## Book Detail Page
**View:** `resources/views/student/books/show.blade.php`
**Route:** `GET /books/{isbn}`
**Layout:** `layouts/app.blade.php` — "Books" nav link active
**Controller:** `BookController@show`

```php
public function show(string $isbn)
{
    $book = DummyDataService::findBook($isbn);
    abort_if(!$book, 404);
    return view('student.books.show', compact('book'));
}
```

---

### Visual Layout

```
Page padding: 40px horizontal, 32px top

[Page Heading]
  SVG placeholder: assets/svg/heading_book_detail.svg
  Width: ~220px, height: ~48px
  Margin bottom: 32px

[Two-column row — gap: 40px]
┌──────────────────────┬──────────────────────────────────────────┐
│  LEFT (fixed ~320px) │  RIGHT (flex 1)                          │
│                      │                                          │
│  Book cover image    │  [Info card — white, rounded, bordered]  │
│  width: 300px        │  padding: 32px                           │
│  height: ~430px      │  border: 1px solid var(--color-border)   │
│  border-radius: 16px │  border-radius: 16px                     │
│  object-fit: cover   │                                          │
│  box-shadow:         │  Judul                                   │
│    var(--shadow-     │    Poppins Bold, 28px, #000              │
│    carousel)         │    e.g. "Perempuan di Titik Nol"         │
│                      │                                          │
│                      │  Penulis (subtitle)                      │
│                      │    Poppins Regular, 14px, #9E9E9E        │
│                      │    e.g. "Nawal el - Saadawi"             │
│                      │    margin-bottom: 16px                   │
│                      │                                          │
│                      │  [Subjek chip]                           │
│                      │    Pill badge: bg #141DFE, text white    │
│                      │    Poppins SemiBold 13px                 │
│                      │    padding: 6px 20px, radius 30px        │
│                      │    e.g. "Fiksi Arab"                     │
│                      │    margin-bottom: 24px                   │
│                      │                                          │
│                      │  [Metadata table]                        │
│                      │    border: 1px solid var(--color-border) │
│                      │    border-radius: 8px                    │
│                      │    Each row: label LEFT, value RIGHT     │
│                      │    border-bottom between rows            │
│                      │    padding per row: 14px 20px            │
│                      │    label: Poppins Regular 14px #000      │
│                      │    value: Poppins Regular 14px #000      │
│                      │    align: label left, value right        │
│                      │                                          │
│                      │    Rows (in order):                      │
│                      │    • Edisi                               │
│                      │    • Penerbit                            │
│                      │    • Deskripsi Fisik                     │
│                      │    • ISBN                                │
│                      │    • Subjek                              │
│                      │    • Bahasa                              │
└──────────────────────┴──────────────────────────────────────────┘

[Quote section — centered, below the two columns]
  margin-top: 48px
  Text: italic, Poppins Regular, 15px, #555
  "A room without books is like a body without a soul."
  Attribution below: "- Marcus Tullius Cicero"
  Poppins Regular, 13px, #9E9E9E
  NOTE: This quote is hardcoded — it is a design decoration, not dynamic data.

[Action bar — centered row of 3 buttons, margin-top: 32px, margin-bottom: 48px]
  Gap between buttons: 16px

  Button 1: "Bagikan buku ini"
    Style: outlined pill
    Border: 1px solid var(--color-border)
    Background: white
    Text: Poppins Regular 14px #000
    Prefix icon: share icon (SVG inline or icon font)
    Padding: 12px 28px, border-radius: 30px

  Button 2: "Tambahkan ke favorit"
    Style: outlined pill (same as Button 1)
    Prefix icon: bookmark icon
    Padding: 12px 28px, border-radius: 30px

  Button 3: "Pinjam buku ini"  ← PRIMARY CTA
    Style: filled pill
    Background: var(--color-primary) #141DFE
    Text: white, Poppins SemiBold 14px
    Prefix icon: "+" plus icon
    Padding: 12px 32px, border-radius: 30px
    On click: redirect to route('loans.create', $book['isbn'])
    If $book['tersedia'] === false:
      Background: var(--color-border) #E0E0E0
      Text: #9E9E9E
      cursor: not-allowed
      pointer-events: none
      Label changes to: "Tidak Tersedia"
```

---

### Controller
```php
public function show(string $isbn)
{
    $book = DummyDataService::findBook($isbn);
    abort_if(!$book, 404);
    return view('student.books.show', compact('book'));
}
```

---

### CSS (`public/css/pages/book-detail.css`)
```css
.book-detail-page {
  padding: var(--space-xl) var(--space-lg);
  max-width: 1280px;
  margin: 0 auto;
}

/* Two-column layout */
.book-detail-body {
  display: flex;
  gap: 40px;
  align-items: flex-start;
}

/* Cover */
.book-detail-cover {
  flex-shrink: 0;
  width: 300px;
}
.book-detail-cover img {
  width: 100%;
  height: 430px;
  object-fit: cover;
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-carousel);
}

/* Info card */
.book-detail-info {
  flex: 1;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  padding: 32px;
}
.book-detail-title  { font-size: var(--text-xl); font-weight: 700; margin-bottom: 6px; }
.book-detail-author { font-size: var(--text-md); color: var(--color-muted); margin-bottom: 16px; }

/* Subjek chip */
.book-detail-chip {
  display: inline-block;
  background: var(--color-primary);
  color: #fff;
  font-size: var(--text-sm);
  font-weight: 600;
  padding: 6px 20px;
  border-radius: var(--radius-pill);
  margin-bottom: 24px;
}

/* Metadata table */
.book-meta-table {
  width: 100%;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-sm);
  overflow: hidden;
  border-collapse: collapse;
}
.book-meta-table tr { border-bottom: 1px solid var(--color-border); }
.book-meta-table tr:last-child { border-bottom: none; }
.book-meta-table td {
  padding: 14px 20px;
  font-size: var(--text-md);
  vertical-align: top;
}
.book-meta-table td:first-child { color: var(--color-text); white-space: nowrap; }
.book-meta-table td:last-child  { color: var(--color-text); text-align: right; }

/* Quote */
.book-detail-quote {
  text-align: center;
  margin-top: var(--space-xxl);
}
.book-detail-quote p  { font-style: italic; font-size: 15px; color: #555; }
.book-detail-quote small { font-size: var(--text-sm); color: var(--color-muted); }

/* Action bar */
.book-detail-actions {
  display: flex;
  justify-content: center;
  gap: 16px;
  margin-top: var(--space-xl);
  margin-bottom: var(--space-xxl);
  flex-wrap: wrap;
}
.btn-action-outline {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 12px 28px;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-pill);
  background: white;
  font-size: var(--text-md);
  font-family: var(--font-base);
  cursor: pointer;
  transition: border-color 0.15s;
}
.btn-action-outline:hover { border-color: var(--color-primary); color: var(--color-primary); }

.btn-action-primary {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 12px 32px;
  border: none;
  border-radius: var(--radius-pill);
  background: var(--color-primary);
  color: #fff;
  font-size: var(--text-md);
  font-weight: 600;
  font-family: var(--font-base);
  cursor: pointer;
  transition: opacity 0.15s;
}
.btn-action-primary:hover   { opacity: 0.88; }
.btn-action-primary.disabled {
  background: var(--color-border);
  color: var(--color-muted);
  cursor: not-allowed;
  pointer-events: none;
}

/* Mobile */
@media (max-width: 768px) {
  .book-detail-body { flex-direction: column; }
  .book-detail-cover { width: 100%; }
  .book-detail-cover img { height: 320px; }
}
```

---

### Blade View Skeleton
```blade
@extends('layouts.app')
@push('styles')
  <link rel="stylesheet" href="{{ asset('css/pages/book-detail.css') }}">
@endpush

@section('content')
<div class="book-detail-page">

  {{-- Page heading --}}
  <div class="svg-heading-placeholder" style="margin-bottom: 32px;">
    <img src="{{ asset('svg/heading_book_detail.svg') }}" alt="Book Detail" style="height:48px;">
  </div>

  <div class="book-detail-body">

    {{-- Cover --}}
    <div class="book-detail-cover">
      <img src="{{ $book['cover'] }}" alt="{{ $book['judul'] }}">
    </div>

    {{-- Info card --}}
    <div class="book-detail-info">
      <h1 class="book-detail-title">{{ $book['judul'] }}</h1>
      <p class="book-detail-author">{{ $book['penulis'] }}</p>

      <span class="book-detail-chip">{{ $book['subjek'] }}</span>

      <table class="book-meta-table">
        <tr><td>Edisi</td><td>{{ $book['edisi'] }}</td></tr>
        <tr><td>Penerbit</td><td>{{ $book['penerbit'] }}</td></tr>
        <tr><td>Deskripsi Fisik</td><td>{{ $book['deskripsi_fisik'] }}</td></tr>
        <tr><td>ISBN</td><td>{{ $book['isbn'] }}</td></tr>
        <tr><td>Subjek</td><td>{{ $book['subjek'] }}</td></tr>
        <tr><td>Bahasa</td><td>{{ $book['bahasa'] }}</td></tr>
      </table>
    </div>

  </div>

  {{-- Quote --}}
  <div class="book-detail-quote">
    <p>"A room without books is like a body without a soul."</p>
    <small>- Marcus Tullius Cicero</small>
  </div>

  {{-- Action bar --}}
  <div class="book-detail-actions">
    <button class="btn-action-outline">
      {{-- share icon --}} Bagikan buku ini
    </button>
    <button class="btn-action-outline">
      {{-- bookmark icon --}} Tambahkan ke favorit
    </button>
    <a href="{{ $book['tersedia'] ? route('loans.create', $book['isbn']) : '#' }}"
       class="btn-action-primary {{ !$book['tersedia'] ? 'disabled' : '' }}">
      + {{ $book['tersedia'] ? 'Pinjam buku ini' : 'Tidak Tersedia' }}
    </a>
  </div>

</div>
@endsection
```

---

## Borrow Form Page
**View:** `resources/views/student/loans/create.blade.php`
**Route:** `GET /borrow/{isbn}`
**Controller:** `LoanController@create`

Fields: NIS (readonly, from session), Nama Lengkap (readonly), Kelas (readonly), book preview
CTA: **Kirim Pengajuan** → `POST /borrow`
On success: redirect to `/loans` with session flash message

---

## Loan Status Page
**View:** `resources/views/student/loans/index.blade.php`
**Route:** `GET /loans`

Tab bar: **Aktif** | **Riwayat** (Alpine.js tab toggle)
Active loan card: shows countdown timer using JS `setInterval`
Overdue card: red background, "TERLAMBAT" label

---

## Admin Dashboard
**View:** `resources/views/admin/dashboard.blade.php`
**Layout:** `layouts/admin.blade.php`

- Stats cards row: Total Dipinjam, Total Terlambat, Total Buku
- Active loans table: Nama, Kelas, Judul, Batas Kembali, Sisa Waktu, Status
- Sisa Waktu column: JS countdown per row
- Overdue rows: highlighted red background

---

## Admin Books (CRUD)
**Views:** `admin/books/index.blade.php`, `create.blade.php`, `edit.blade.php`

index: DataTable — ISBN, Judul, Penulis, Tersedia, [Edit] [Delete]
Delete: confirmation via Alpine.js modal (no page reload)
create/edit: form with all book fields + cover URL input (real upload later)

---

## Admin Requests
**View:** `resources/views/admin/requests/index.blade.php`

List of pending loans. Each card: student info + book info + [Setujui] [Tolak] buttons
Buttons submit a PATCH form with `@method('PATCH')` and `@csrf`
