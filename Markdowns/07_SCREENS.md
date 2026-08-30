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
**Layout:** `layouts/app.blade.php` — "Loan" nav link active
**Controller:** `LoanController@create` + `LoanController@store`
**CSS:** `public/css/pages/loan-form.css`

```php
// LoanController@create
public function create(string $isbn)
{
    $book = Buku::with(['penulis'])->findOrFail($isbn);
    $user = Auth::guard('anggota')->user();
    return view('student.loans.create', compact('book', 'user'));
}

// LoanController@store
public function store(Request $request)
{
    $request->validate(['isbn' => 'required', 'durasi_hari' => 'required|integer|min:1|max:30']);
    $user = Auth::guard('anggota')->user();

    $peminjaman = Peminjaman::create([
        'nis'         => $user->nis,
        'isbn'        => $request->isbn,
        'durasi_hari' => $request->durasi_hari,
        'status'      => 'menunggu',
    ]);
    // kode_unik dan id_transaksi di-generate otomatis di Model boot()

    // Generate QR Code
    $qr = QrCode::size(200)->generate($peminjaman->kode_unik);

    return view('student.loans.create', compact('peminjaman', 'qr'))
        ->with('showQr', true);
}
```

---

### Visual Layout — State 1: Form (Image 1)

```
Page padding: 40px horizontal, 32px top

[Page Heading SVG]
  Asset: assets/svg/heading_loan_information.svg
  Height: ~48px, margin-bottom: 32px

[Main card]
  Background: white
  Border-radius: var(--radius-lg) — 16px
  Box-shadow: var(--shadow-card)
  Padding: 40px
  Display: flex, gap: 48px

  ┌─────────────────────────────────┬──────────────────────────────┐
  │  LEFT — Form (flex 1)           │  RIGHT — Book Preview        │
  │                                 │  (fixed ~320px)              │
  │  Heading: "Borrower Information"│                              │
  │  Poppins Bold, 28px, #000       │  Book cover image            │
  │  margin-bottom: 28px            │  width: 300px                │
  │                                 │  height: ~420px              │
  │  [Name field]                   │  border-radius: 16px         │
  │    Label: "Name"                │  object-fit: cover           │
  │    Poppins Regular 14px #9E9E9E │  box-shadow: var(--shadow-   │
  │    Input: READONLY              │    carousel)                 │
  │    Value: user->nama_lengkap    │                              │
  │    Style: pill shape            │  Below cover:                │
  │    bg: #E8E8E8, border: none    │  Book title                  │
  │    border-radius: 30px          │    Poppins Bold 18px #000    │
  │    padding: 14px 20px           │  Author                      │
  │    font: Poppins Regular 14px   │    Poppins Regular 13px      │
  │    color: #555                  │    #9E9E9E                   │
  │                                 │                              │
  │  [Class + NIS row]              │                              │
  │    Two inputs side by side      │                              │
  │    gap: 16px                    │                              │
  │    Class: READONLY              │                              │
  │    NIS: READONLY                │                              │
  │    Same pill style as Name      │                              │
  │                                 │                              │
  │  [Loan Duration]                │                              │
  │    Label: "Loan Duration"       │                              │
  │    Poppins Bold 14px #000       │                              │
  │    margin-top: 24px             │                              │
  │                                 │                              │
  │    Select dropdown:             │                              │
  │    border-radius: 30px          │                              │
  │    border: 1px solid #E0E0E0    │                              │
  │    bg: white                    │                              │
  │    padding: 14px 20px           │                              │
  │    appearance: none             │                              │
  │    suffix: chevron up-down icon │                              │
  │    placeholder: "Return Date"   │                              │
  │                                 │                              │
  │    Options:                     │                              │
  │    - 3 hari  (value: 3)         │                              │
  │    - 7 hari  (value: 7) default │                              │
  │    - 14 hari (value: 14)        │                              │
  │                                 │                              │
  │    Helper text below select:    │                              │
  │    Poppins Regular 12px #9E9E9E │                              │
  │    e.g. "4 August 2026 -        │                              │
  │           12 August 2026"       │                              │
  │    Update dynamically via JS    │                              │
  │    saat user ganti option       │                              │
  │                                 │                              │
  │  [Borrow button]                │                              │
  │    Label: "Borrow"              │                              │
  │    Background: #141DFE          │                              │
  │    Color: white                 │                              │
  │    Poppins Bold 16px            │                              │
  │    Width: 100% (full left col)  │                              │
  │    Height: 52px                 │                              │
  │    Border-radius: 30px          │                              │
  │    margin-top: 28px             │                              │
  │    type: submit                 │                              │
  └─────────────────────────────────┴──────────────────────────────┘
```

**Loan Duration Date Preview (JS):**
```js
// Update helper text saat user ganti durasi
document.getElementById('durasi').addEventListener('change', function() {
  const days   = parseInt(this.value);
  const start  = new Date();
  const end    = new Date();
  end.setDate(end.getDate() + days);
  const fmt = d => d.toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'});
  document.getElementById('date-preview').textContent = fmt(start) + ' - ' + fmt(end);
});
```

---

### Visual Layout — State 2: QR Code Modal (Image 2)

Muncul sebagai **modal overlay** di atas form yang sama (form tidak diganti, cuma ditimpa modal).
Implementasi: setelah `POST /borrow` berhasil, return view yang sama dengan variable `$showQr = true`.
Alpine.js atau Blade `@if($showQr ?? false)` untuk show/hide modal.

```
Overlay: rgba(0,0,0,0.35), full screen, z-index: 150

Modal card:
  Background: white
  Border-radius: var(--radius-lg) — 16px
  Padding: 40px
  Width: ~420px
  Centered (absolute, top 50%, left 50%, transform -50%)
  No close button — modal tetap terbuka sampai user lihat QR

  [Heading]
    "Your Code :"
    Poppins Bold, 18px, color: var(--color-primary) #141DFE
    text-align: center
    margin-bottom: 20px

  [QR Code area]
    Container: 200×200px
    Background: #F0F0F0
    Border-radius: var(--radius-md)
    Centered
    Content: {!! $qr !!}  ← SVG dari simplesoftwareio/simple-qrcode

  [Kode Unik]
    Text: $peminjaman->kode_unik  e.g. "KODEUNIK821"
    Poppins Bold, 20px, color: var(--color-primary) #141DFE
    text-align: center
    letter-spacing: 3px
    margin-top: 16px

  NOTE: Tidak ada tombol close di modal QR ini.
  User menutup modal dengan menekan tombol di modal Succeed (state 3).
```

---

### Visual Layout — State 3: Succeed Modal (Image 3)

Muncul **menggantikan** QR modal — bisa di-trigger dari sisi admin (webhook/polling)
ATAU untuk versi dummy: muncul otomatis setelah 3 detik QR modal ditampilkan (simulasi admin scan).

```
Overlay: sama dengan QR modal

Modal card:
  Background: white
  Border-radius: var(--radius-lg)
  Padding: 48px 40px
  Width: ~500px
  Centered

  [Checkmark icon]
    Large blue checkmark SVG
    Color: var(--color-primary) #141DFE
    Size: ~80px
    Centered, margin-bottom: 16px

  [Heading]
    "Succeed!"
    Poppins Bold, 28px, color: var(--color-primary) #141DFE
    text-align: center
    margin-bottom: 16px

  [Quote]
    italic, Poppins Regular 14px, color: #555
    text-align: center
    "A room without books is like a body without a soul."
    "- Marcus Tullius Cicero"
    margin-bottom: 28px

  [Close button]
    Label: "Close"
    Background: var(--color-primary) #141DFE
    Color: white
    Poppins Bold 15px
    Width: 100%
    Height: 52px
    Border-radius: 30px
    On click: redirect ke route('loans.index')
```

**Implementasi dummy (tanpa real-time):**
```blade
{{-- Di view, tampilkan QR dulu, lalu setelah 3 detik tampilkan succeed --}}
@if($showQr ?? false)
<div x-data="{ step: 'qr' }" x-init="setTimeout(() => step = 'succeed', 3000)">

  {{-- QR Modal --}}
  <div x-show="step === 'qr'" class="modal-overlay"> ... </div>

  {{-- Succeed Modal --}}
  <div x-show="step === 'succeed'" class="modal-overlay"> ... </div>

</div>
@endif
```

---

### CSS (`public/css/pages/loan-form.css`)
```css
.loan-form-page {
  padding: var(--space-xl) var(--space-lg);
  max-width: 1280px;
  margin: 0 auto;
}

/* Main card */
.loan-card {
  background: var(--color-bg);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-card);
  padding: 40px;
  display: flex;
  gap: 48px;
  align-items: flex-start;
}

/* Form side */
.loan-form-side { flex: 1; }
.loan-form-title { font-size: var(--text-xl); font-weight: 700; margin-bottom: 28px; }

.loan-field { margin-bottom: var(--space-md); }
.loan-label { font-size: var(--text-md); color: var(--color-muted); margin-bottom: 6px; display: block; }

.loan-input-readonly {
  width: 100%;
  background: #E8E8E8;
  border: none;
  border-radius: var(--radius-pill);
  padding: 14px 20px;
  font-size: var(--text-md);
  font-family: var(--font-base);
  color: #555;
  cursor: default;
}

.loan-row { display: flex; gap: 16px; }
.loan-row .loan-field { flex: 1; }

.loan-duration-label { font-size: var(--text-md); font-weight: 700; margin-bottom: 8px; display: block; margin-top: 24px; }

.loan-select-wrapper { position: relative; }
.loan-select {
  width: 100%;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-pill);
  padding: 14px 44px 14px 20px;
  font-size: var(--text-md);
  font-family: var(--font-base);
  background: white;
  appearance: none;
  cursor: pointer;
}
.loan-select-chevron {
  position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
  pointer-events: none; color: var(--color-muted);
}
.loan-date-preview { font-size: var(--text-xs); color: var(--color-muted); margin-top: 6px; }

.btn-borrow {
  width: 100%; height: 52px; margin-top: 28px;
  background: var(--color-primary); color: white;
  border: none; border-radius: var(--radius-pill);
  font-size: var(--text-base); font-weight: 700;
  font-family: var(--font-base); cursor: pointer;
  transition: opacity 0.15s;
}
.btn-borrow:hover { opacity: 0.88; }

/* Book preview side */
.loan-book-side { flex-shrink: 0; width: 300px; text-align: center; }
.loan-book-cover {
  width: 100%; height: 420px;
  object-fit: cover; border-radius: var(--radius-lg);
  box-shadow: var(--shadow-carousel);
  margin-bottom: 16px;
}
.loan-book-title  { font-size: 18px; font-weight: 700; margin-bottom: 4px; }
.loan-book-author { font-size: var(--text-sm); color: var(--color-muted); }

/* Modal overlay */
.modal-overlay {
  position: fixed; inset: 0;
  background: rgba(0,0,0,0.35);
  z-index: 150;
  display: flex; align-items: center; justify-content: center;
}
.modal-card {
  background: white;
  border-radius: var(--radius-lg);
  padding: 40px;
  width: 420px;
  text-align: center;
}

/* QR modal */
.modal-heading-qr { font-size: 18px; font-weight: 700; color: var(--color-primary); margin-bottom: 20px; }
.modal-qr-box {
  width: 200px; height: 200px;
  background: #F0F0F0; border-radius: var(--radius-md);
  margin: 0 auto; display: flex; align-items: center; justify-content: center;
}
.modal-kode-unik {
  font-size: 20px; font-weight: 700;
  color: var(--color-primary); letter-spacing: 3px; margin-top: 16px;
}

/* Succeed modal */
.modal-checkmark { font-size: 80px; color: var(--color-primary); margin-bottom: 16px; }
.modal-succeed-title { font-size: 28px; font-weight: 700; color: var(--color-primary); margin-bottom: 16px; }
.modal-quote { font-style: italic; font-size: var(--text-md); color: #555; margin-bottom: 28px; }
.btn-modal-close {
  width: 100%; height: 52px;
  background: var(--color-primary); color: white;
  border: none; border-radius: var(--radius-pill);
  font-size: var(--text-base); font-weight: 700;
  font-family: var(--font-base); cursor: pointer;
}

/* Mobile */
@media (max-width: 768px) {
  .loan-card { flex-direction: column; }
  .loan-book-side { width: 100%; }
  .modal-card { width: 90vw; padding: 28px; }
}
```

---

## Loan Status Page (Your Loan)
**View:** `resources/views/student/loans/index.blade.php`
**Route:** `GET /loans`
**Layout:** `layouts/app.blade.php` — "Loan" nav link active
**Controller:** `LoanController@index`
**CSS:** `public/css/pages/loan-status.css`

```php
// LoanController@index
public function index()
{
    $user  = Auth::guard('anggota')->user();
    $loans = Peminjaman::with(['buku.penulis'])
        ->where('nis', $user->nis)
        ->orderByDesc('waktu_pengajuan')
        ->get();

    return view('student.loans.index', compact('loans'));
}
```

---

### Visual Layout (Image 4)

```
Page padding: 40px horizontal, 32px top

[Page Heading SVG]
  Asset: assets/svg/heading_your_loan.svg
  Height: ~48px, margin-bottom: 24px

[Loan table card]
  Background: white
  Border-radius: var(--radius-lg)
  Box-shadow: var(--shadow-card)
  Overflow: hidden
  Width: 100%

  [Table header row]
    Background: white
    Border-bottom: 1px solid var(--color-border)
    Padding: 16px 24px
    Three columns:
      "Book"   → left-aligned, flex ~50% width
      "Period" → left-aligned, flex ~35% width
      "Status" → right-aligned, flex ~15% width
    Font: Poppins Regular 14px, color: var(--color-muted) #9E9E9E

  [Table data rows]
    Each row: one loan record
    Border-bottom: 1px solid var(--color-border)
    Last row: no border-bottom
    Padding: 20px 24px
    Hover: background #FAFAFA

    Book column:
      Display: flex, align-items: center, gap: 12px
      [Thumbnail] 48×64px, border-radius: 6px, object-fit: cover
      [Text column]
        Title: Poppins Bold 14px #000
        Author: Poppins Regular 13px #9E9E9E

    Period column:
      Format: "08 Aug 2026 - 15 Aug 2026"
      Font: Poppins Regular 14px #000
      If status == 'menunggu': tampilkan "Menunggu persetujuan"
        color: var(--color-muted)

    Status column:
      [Status badge] pill shape
        'menunggu'     → bg: #FFF3E0, color: #FF8400, label: "Pending"
        'aktif'        → bg: #FFF8E1, color: #FF8400, label: "Loaning"
                         (sesuai design — warna orange muda)
        'terlambat'    → bg: #FFEBEE, color: #FF0034, label: "Late"
        'dikembalikan' → bg: #F5F5F5, color: #9E9E9E, label: "Returned"
        'ditolak'      → bg: #FFEBEE, color: #FF0034, label: "Rejected"

      [Hamburger icon ≡]
        Di sebelah kanan badge
        Color: #9E9E9E
        On click: dropdown menu kecil (Alpine.js)
          - "Lihat QR Code" → buka kembali QR modal untuk loan ini
          - (Fitur lain bisa ditambah nanti)

  [Empty state]
    Jika $loans kosong:
    Centered text: "Belum ada peminjaman"
    Font: Poppins Regular 14px var(--color-muted)
    Padding: 60px 0
```

---

### CSS (`public/css/pages/loan-status.css`)
```css
.loan-status-page {
  padding: var(--space-xl) var(--space-lg);
  max-width: 1280px; margin: 0 auto;
}

.loan-table-card {
  background: white;
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-card);
  overflow: hidden;
}

/* Header */
.loan-table-header {
  display: flex; align-items: center;
  padding: 16px 24px;
  border-bottom: 1px solid var(--color-border);
}
.loan-col-book   { flex: 5; font-size: var(--text-md); color: var(--color-muted); }
.loan-col-period { flex: 4; font-size: var(--text-md); color: var(--color-muted); }
.loan-col-status { flex: 2; font-size: var(--text-md); color: var(--color-muted); text-align: right; }

/* Rows */
.loan-table-row {
  display: flex; align-items: center;
  padding: 20px 24px;
  border-bottom: 1px solid var(--color-border);
  transition: background 0.1s;
}
.loan-table-row:last-child { border-bottom: none; }
.loan-table-row:hover { background: #FAFAFA; }

/* Book cell */
.loan-book-cell { display: flex; align-items: center; gap: 12px; flex: 5; }
.loan-book-thumb {
  width: 48px; height: 64px;
  object-fit: cover; border-radius: 6px; flex-shrink: 0;
}
.loan-book-info-title  { font-size: var(--text-md); font-weight: 700; }
.loan-book-info-author { font-size: var(--text-sm); color: var(--color-muted); }

/* Period cell */
.loan-period-cell { flex: 4; font-size: var(--text-md); }

/* Status cell */
.loan-status-cell {
  flex: 2; display: flex;
  align-items: center; justify-content: flex-end; gap: 12px;
}

/* Status badges — loan page specific colors */
.loan-badge {
  display: inline-block;
  padding: 5px 16px;
  border-radius: var(--radius-pill);
  font-size: var(--text-sm);
  font-weight: 600;
  white-space: nowrap;
}
.loan-badge--loaning  { background: #FFF3E0; color: #FF8400; }
.loan-badge--pending  { background: #FFF3E0; color: #FF8400; }
.loan-badge--late     { background: #FFEBEE; color: #FF0034; }
.loan-badge--returned { background: #F5F5F5; color: #9E9E9E; }
.loan-badge--rejected { background: #FFEBEE; color: #FF0034; }

/* Hamburger menu */
.loan-menu-btn {
  background: none; border: none;
  color: var(--color-muted); cursor: pointer;
  font-size: 18px; padding: 4px;
}

/* Empty state */
.loan-empty {
  text-align: center;
  padding: 60px 0;
  color: var(--color-muted);
  font-size: var(--text-md);
}

/* Mobile */
@media (max-width: 768px) {
  .loan-table-header { display: none; }
  .loan-table-row { flex-direction: column; align-items: flex-start; gap: 12px; }
  .loan-status-cell { width: 100%; justify-content: flex-start; }
}
```

---

## Admin Dashboard
**View:** `resources/views/admin/dashboard.blade.php`
**Route:** `GET /admin/dashboard`
**Layout:** `layouts/admin.blade.php`

### Header (Admin)
Same `components.header` structure but admin nav links:
- Dashboard | Books | Requests
- Right: Logout form (POST `/logout`)
- No greeting text

### Visual Layout

```
Page padding: 40px horizontal, 32px top
Background SVG pattern fixed z-index:0

[SVG Heading]
  Asset: heading_dashboard.svg
  Height: 48px, margin-bottom: 32px

[Stats Row — 3 cards, gap 24px]
  
  Card 1 (Total Books):
    Bg: #141DFE, Color: white
    Padding: 24px, Radius: 16px
    Icon: books-stack.svg (top-right, opacity 0.3)
    Label: "Total Books" (14px, rgba(255,255,255,0.8))
    Number: "456" (48px Bold)
    Subtext: "15 new books this month" (12px, rgba(255,255,255,0.7))

  Card 2 (Active User):
    Bg: white, Border: 1px solid #E0E0E0
    Same dimensions as Card 1
    Icon: user-icon.svg
    Label: "Active User" (14px, #9E9E9E)
    Number: "28" (48px Bold, #000)
    Subtext: "8 new user this month" (12px, #9E9E9E)

  Card 3 (Overdue Books):
    Bg: white, Border: 1px solid #E0E0E0
    Same dimensions
    Icon: alert-icon.svg
    Label: "Overdue Books" (14px, #9E9E9E)
    Number: "7" (48px Bold, #141DFE)
    Subtext: "2 overdue books this month" (12px, #9E9E9E)

[Recent Loaner Section]
  [SVG Heading: heading_recent_loaner.svg, margin-bottom: 24px]

  [Table Card]
    Bg: white, Radius: 16px, Shadow: var(--shadow-card)
    
    Header Row:
      Padding: 16px 24px, Border-bottom: 1px solid #E0E0E0
      Columns: NIS(1) | Name(2) | Class(1.5) | Books(3) | Status(1.5) | Menu(0.5)
      Font: 14px Regular, #9E9E9E

    Data Rows:
      Padding: 20px 24px, Border-bottom: 1px solid #E0E0E0
      Hover: #FAFAFA
      
      Books Cell: flex gap 12px
        Thumb: 40×56px, radius 4px
        Title: 14px Bold, Author: 13px Regular #9E9E9E
      
      Status Badges:
        Loaning: bg #FFF3E0, text #FF8400
        Loaned:  bg #E8F5E9, text #00C853
        Late:    bg #FFEBEE, text #FF0034
        Pill shape, 13px SemiBold, padding 6px 16px
      
      Menu: Hamburger , Alpine dropdown
```

### Controller
```php
public function index()
{
    return view('admin.dashboard', [
        'totalBooks'       => Buku::count(),
        'newBooksMonth'    => Buku::whereMonth('created_at', now()->month)->count(),
        'activeUsers'      => Anggota::where('status','aktif')->count(),
        'newUsersMonth'    => Anggota::whereMonth('created_at', now()->month)->count(),
        'overdueBooks'     => Peminjaman::where('status','terlambat')->whereMonth('updated_at', now()->month)->count(),
        'overdueMonth'     => Peminjaman::where('status','terlambat')->whereMonth('updated_at', now()->month)->count(),
        'recentLoans'      => Peminjaman::with(['anggota','buku'])->orderByDesc('waktu_pengajuan')->limit(10)->get(),
    ]);
}
```

### CSS (`public/css/pages/admin-dashboard.css`)
```css
.admin-dashboard { padding: var(--space-xl) var(--space-lg); max-width: 1280px; margin: 0 auto; position: relative; z-index: 1; }
.stats-row { display: flex; gap: 24px; margin-bottom: var(--space-xxl); flex-wrap: wrap; }
.stat-card { flex: 1; min-width: 260px; padding: 24px; border-radius: var(--radius-lg); position: relative; }
.stat-card--primary { background: var(--color-primary); color: white; }
.stat-card--default { background: white; border: 1px solid var(--color-border); }
.stat-card__icon { position: absolute; top: 16px; right: 16px; width: 48px; height: 48px; opacity: 0.3; }
.stat-card__label { font-size: var(--text-md); margin-bottom: 8px; }
.stat-card--primary .stat-card__label { color: rgba(255,255,255,0.8); }
.stat-card--default .stat-card__label { color: var(--color-muted); }
.stat-card__number { font-size: 48px; font-weight: 700; line-height: 1; margin-bottom: 8px; }
.stat-card__subtext { font-size: var(--text-xs); opacity: 0.7; }
.recent-loaner-table { background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-card); overflow: hidden; }
.recent-loaner-header { display: flex; padding: 16px 24px; border-bottom: 1px solid var(--color-border); }
.recent-loaner-row { display: flex; padding: 20px 24px; border-bottom: 1px solid var(--color-border); }
.recent-loaner-row:hover { background: #FAFAFA; }
.badge-loaning { background: #FFF3E0; color: #FF8400; }
.badge-loaned { background: #E8F5E9; color: #00C853; }
.badge-late { background: #FFEBEE; color: #FF0034; }
@media (max-width: 768px) { .stats-row { flex-direction: column; } .recent-loaner-header { display: none; } }
```

### Blade Skeleton
```blade
@extends('layouts.admin')
@section('title', 'Dashboard')
@push('styles') <link rel="stylesheet" href="{{ asset('css/pages/admin-dashboard.css') }}"> @endpush

@section('content')
<div class="admin-dashboard">
  <div class="svg-heading-placeholder" style="margin-bottom: 32px;">
    <img src="{{ asset('svg/heading_dashboard.svg') }}" alt="Dashboard">
  </div>

  <div class="stats-row">
    <div class="stat-card stat-card--primary">
      <img src="{{ asset('svg/icon_books.svg') }}" class="stat-card__icon">
      <div class="stat-card__label">Total Books</div>
      <div class="stat-card__number">{{ $totalBooks }}</div>
      <div class="stat-card__subtext">{{ $newBooksMonth }} new books this month</div>
    </div>
    <div class="stat-card stat-card--default">
      <img src="{{ asset('svg/icon_user.svg') }}" class="stat-card__icon">
      <div class="stat-card__label">Active User</div>
      <div class="stat-card__number">{{ $activeUsers }}</div>
      <div class="stat-card__subtext">{{ $newUsersMonth }} new user this month</div>
    </div>
    <div class="stat-card stat-card--default">
      <img src="{{ asset('svg/icon_alert.svg') }}" class="stat-card__icon">
      <div class="stat-card__label">Overdue Books</div>
      <div class="stat-card__number">{{ $overdueBooks }}</div>
      <div class="stat-card__subtext">{{ $overdueMonth }} overdue books this month</div>
    </div>
  </div>

  <div class="svg-heading-placeholder" style="margin-bottom: 24px;">
    <img src="{{ asset('svg/heading_recent_loaner.svg') }}" alt="Recent Loaner">
  </div>

  <div class="recent-loaner-table">
    <div class="recent-loaner-header">
      <div class="recent-loaner-col-nis">NIS</div>
      <div class="recent-loaner-col-name">Name</div>
      <div class="recent-loaner-col-class">Class</div>
      <div class="recent-loaner-col-books">Books</div>
      <div class="recent-loaner-col-status">Status</div>
      <div class="recent-loaner-col-menu"></div>
    </div>
    @forelse($recentLoans as $loan)
    <div class="recent-loaner-row">
      <div class="recent-loaner-col-nis">{{ $loan->anggota->nis }}</div>
      <div class="recent-loaner-col-name">{{ $loan->anggota->nama_lengkap }}</div>
      <div class="recent-loaner-col-class">{{ $loan->anggota->kelas }}</div>
      <div class="recent-loaner-col-books">
        <img src="{{ $loan->buku->cover }}" class="book-thumb">
        <div><div class="book-title">{{ $loan->buku->judul }}</div><div class="book-author">{{ $loan->buku->penulis->nama }}</div></div>
      </div>
      <div class="recent-loaner-col-status"><span class="badge badge-{{ $loan->status }}">{{ ucfirst($loan->status) }}</span></div>
      <div class="recent-loaner-col-menu"><button x-data="{open:false}" @click="open=!open">≡</button></div>
    </div>
    @empty
    <div class="empty-state">No recent loans</div>
    @endforelse
  </div>
</div>
@endsection
```

---

## Admin Books (CRUD)
**Views:** `resources/views/admin/books/index.blade.php`, `create.blade.php`, `edit.blade.php`
**Routes:** 
- `GET /admin/books` → index
- `GET /admin/books/create` → create form
- `POST /admin/books` → store
- `GET /admin/books/{isbn}/edit` → edit form (pre-filled)
- `PUT /admin/books/{isbn}` → update
- `DELETE /admin/books/{isbn}` → destroy

### Index Page Layout

```
Page padding: 40px horizontal, 32px top
Background SVG pattern fixed z-index:0

[SVG Heading: heading_new_books_added.svg]
  Height: 48px, margin-bottom: 32px

[New Books Carousel]
  Display: flex, gap: 24px, overflow-x: auto
  Padding-bottom: 24px
  
  Book cover cards:
    Width: 180px, height: 270px
    Border-radius: 12px
    Box-shadow: var(--shadow-carousel)
    Object-fit: cover
    Sorted by created_at DESC

[Recently Added Table]
  [SVG Heading: heading_recently_added.svg, margin-bottom: 24px]
  
  Card: bg white, radius 16px, shadow var(--shadow-card)
  
  Header row:
    Padding: 16px 24px, border-bottom: 1px solid #E0E0E0
    Columns: Buku(3) | By(1.5) | Time(1.5) | Menu(0.5)
    Font: 14px Regular, #9E9E9E
  
  Data rows:
    Padding: 20px 24px, border-bottom: 1px solid #E0E0E0
    
    Buku cell: flex gap 12px
      Thumb: 40×56px, radius 4px
      Title: 14px Bold, Author: 13px Regular #9E9E9E
    
    By cell: admin name from session, 14px Regular
    Time cell: "3 August 2026, 08.32", 14px Regular
    
    Menu: hamburger ≡, Alpine dropdown
      - Edit (link to /admin/books/{isbn}/edit)
      - Delete (triggers confirm modal)

[FAB Button]
  Position: fixed, bottom: 32px, right: 32px
  Size: 64×64px, border-radius: 50%
  Background: var(--color-primary) #141DFE
  Icon: "+" white, 32px
  Shadow: var(--shadow-carousel)
  Link: /admin/books/create
```

### Create/Edit Form Layout

```
Route: GET /admin/books/create (or /admin/books/{isbn}/edit)
Layout: admin.blade.php

[SVG Heading: heading_add_new_book.svg]
  Height: 48px, margin-bottom: 32px

[Form Card]
  Background: white, radius: 16px, shadow: var(--shadow-card)
  Padding: 40px
  Display: flex, gap: 48px
  
  LEFT COLUMN (Cover Upload):
    Width: 320px, flex-shrink: 0
    
    Upload area:
      Background: #E8E8E8
      Border-radius: 12px
      Min-height: 400px
      Display: flex, flex-direction: column
      Align-items: center, justify-content: center
      
      Icon: image icon (gray)
      Text: "Add Book Cover"
        Font: Poppins SemiBold 16px, #555
      Subtext: "Drop an image or browse it from your computer"
        Font: Poppins Regular 13px, #9E9E9E
      
      Hidden file input: accept="image/*"
      
      After upload: preview image fills area
      
  RIGHT COLUMN (Form Fields):
    Flex: 1
    
    Heading: "Book Detail"
      Font: Poppins Bold 28px, #000
      Margin-bottom: 24px
    
    Field layout:
      Label: Poppins Regular 14px, #000, margin-bottom: 6px
      Input: pill shape, border: 1px solid #E0E0E0, padding: 14px 20px
        Font: Poppins Regular 14px, #000
        Placeholder: "Insert"
      
      Row 1: Title (full width)
      Row 2: Author (50%) | Genre (50%), gap: 16px
      Row 3: Edition (50%) | Publisher (50%), gap: 16px
      Row 4: Physical Description (50%) | ISBN (50%), gap: 16px
      Row 5: Subject (50%) | Language (50%), gap: 16px
    
    Submit button:
      Width: 100%, height: 52px
      Background: var(--color-primary) #141DFE
      Color: white, font: Poppins Bold 16px
      Border-radius: 12px
      Margin-top: 24px
      Label: "Add Book" (or "Save Changes" for edit)
```

### Success Modal

```
Trigger: POST/PUT success → redirect with $success flag

Overlay: rgba(0,0,0,0.35), full screen, z-index: 150

Modal card:
  Background: white
  Radius: 16px
  Padding: 48px 40px
  Width: 420px
  Centered
  
  Checkmark icon:
    SVG check, color: var(--color-primary)
    Size: 80px
    Margin-bottom: 16px
  
  Heading: "Succeed!"
    Font: Poppins Bold 28px, var(--color-primary)
    Text-align: center
    Margin-bottom: 16px
  
  Quote:
    Italic, Poppins Regular 15px, #555
    "A room without books is like a body without a soul."
    "- Marcus Tullius Cicero"
    Text-align: center
    Margin-bottom: 28px
  
  Close button:
    Width: 100%, height: 52px
    Background: var(--color-primary)
    Color: white, font: Poppins Bold 15px
    Border-radius: 12px
    Redirects to /admin/books
```

### Controller
```php
// Admin/BookManagementController@index
public function index()
{
    $newBooks = Buku::with('penulis')->orderByDesc('created_at')->limit(10)->get();
    $recentAdds = Buku::with(['penulis', 'admin'])->orderByDesc('created_at')->limit(10)->get();
    
    return view('admin.books.index', compact('newBooks', 'recentAdds'));
}

// Admin/BookManagementController@create
public function create()
{
    return view('admin.books.create');
}

// Admin/BookManagementController@store
public function store(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'penulis_id' => 'required|exists:penulis,id',
        'genre_id' => 'required|exists:genres,id',
        'edisi' => 'nullable|string',
        'penerbit' => 'nullable|string',
        'deskripsi_fisik' => 'nullable|string',
        'isbn' => 'required|string|unique:buku,isbn',
        'subjek_id' => 'required|exists:subjeks,id',
        'bahasa' => 'required|string',
        'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);
    
    // ponytail: file upload temp, integrate DB + proper storage path later
    $coverPath = null;
    if ($request->hasFile('cover')) {
        $coverPath = $request->file('cover')->store('covers', 'public');
    }
    
    Buku::create(array_merge($validated, [
        'cover' => $coverPath,
        'admin_nis' => session('user.id'),
    ]));
    
    return redirect()->route('admin.books.index')->with('success', true);
}

// Admin/BookManagementController@edit
public function edit(string $isbn)
{
    $book = Buku::with('penulis')->findOrFail($isbn);
    return view('admin.books.edit', compact('book'));
}

// Admin/BookManagementController@update
public function update(Request $request, string $isbn)
{
    $book = Buku::findOrFail($isbn);
    // similar validation + update logic
    $book->update($validated);
    return redirect()->route('admin.books.index')->with('success', true);
}

// Admin/BookManagementController@destroy
public function destroy(string $isbn)
{
    Buku::destroy($isbn);
    return back()->with('deleted', true);
}
```

### CSS (`public/css/pages/admin-books.css`)
```css
.admin-books-page { padding: var(--space-xl) var(--space-lg); max-width: 1280px; margin: 0 auto; position: relative; z-index: 1; }
.new-books-carousel { display: flex; gap: 24px; overflow-x: auto; padding-bottom: 24px; }
.new-books-carousel img { width: 180px; height: 270px; object-fit: cover; border-radius: var(--radius-md); box-shadow: var(--shadow-carousel); flex-shrink: 0; }
.recently-added-table { background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-card); overflow: hidden; margin-top: 32px; }
.recently-added-header { display: flex; padding: 16px 24px; border-bottom: 1px solid var(--color-border); }
.recently-added-row { display: flex; padding: 20px 24px; border-bottom: 1px solid var(--color-border); }
.recently-added-row:hover { background: #FAFAFA; }
.fab-add { position: fixed; bottom: 32px; right: 32px; width: 64px; height: 64px; border-radius: 50%; background: var(--color-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; box-shadow: var(--shadow-carousel); text-decoration: none; }
.book-form-card { background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-card); padding: 40px; display: flex; gap: 48px; margin-top: 32px; }
.cover-upload-area { width: 320px; min-height: 400px; background: #E8E8E8; border-radius: var(--radius-md); display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; }
.cover-upload-area img { width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius-md); }
.form-input-pill { border: 1px solid var(--color-border); border-radius: var(--radius-pill); padding: 14px 20px; font-size: var(--text-md); font-family: var(--font-base); width: 100%; }
.btn-submit-book { width: 100%; height: 52px; background: var(--color-primary); color: white; border: none; border-radius: var(--radius-md); font-size: var(--text-base); font-weight: 700; font-family: var(--font-base); cursor: pointer; margin-top: 24px; }
.success-modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.35); z-index: 150; display: flex; align-items: center; justify-content: center; }
.success-modal-card { background: white; border-radius: var(--radius-lg); padding: 48px 40px; width: 420px; text-align: center; }
.success-modal-card .checkmark { width: 80px; height: 80px; color: var(--color-primary); margin-bottom: 16px; }
.success-modal-card h2 { font-size: 28px; font-weight: 700; color: var(--color-primary); margin-bottom: 16px; }
.success-modal-card .quote { font-style: italic; font-size: 15px; color: #555; margin-bottom: 28px; line-height: 1.6; }
.success-modal-card .btn-close { display: block; width: 100%; height: 52px; line-height: 52px; background: var(--color-primary); color: white; border: none; border-radius: var(--radius-md); font-size: var(--text-base); font-weight: 700; font-family: var(--font-base); text-decoration: none; transition: opacity 0.15s; }
.success-modal-card .btn-close:hover { opacity: 0.88; }
.cover-upload-area img { width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius-md); }
@media (max-width: 768px) { .book-form-card { flex-direction: column; } .cover-upload-area { width: 100%; min-height: 300px; } }
```

### Blade Skeletons
```blade
{{-- index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manage Books')
@push('styles') <link rel="stylesheet" href="{{ asset('css/pages/admin-books.css') }}"> @endpush

@section('content')
<div class="admin-books-page">
  <div class="svg-heading-placeholder" style="margin-bottom: 32px;">
    <img src="{{ asset('svg/heading_new_books_added.svg') }}" alt="New Books Added">
  </div>

  <div class="new-books-carousel">
    @foreach($newBooks as $book)
      <img src="{{ $book->cover ? Storage::url($book->cover) : asset('img/default-cover.jpg') }}" alt="{{ $book->judul }}">
    @endforeach
  </div>

  <div class="svg-heading-placeholder" style="margin-bottom: 24px;">
    <img src="{{ asset('svg/heading_recently_added.svg') }}" alt="Recently Added">
  </div>

  <div class="recently-added-table">
    <div class="recently-added-header">
      <div class="col-buku">Buku</div>
      <div class="col-by">By</div>
      <div class="col-time">Time</div>
      <div class="col-menu"></div>
    </div>
    @forelse($recentAdds as $book)
    <div class="recently-added-row">
      <div class="col-buku">
        <img src="{{ $book->cover ? Storage::url($book->cover) : asset('img/default-cover.jpg') }}" class="book-thumb">
        <div><div class="book-title">{{ $book->judul }}</div><div class="book-author">{{ $book->penulis->nama }}</div></div>
      </div>
      <div class="col-by">{{ $book->admin->nama ?? 'Admin' }}</div>
      <div class="col-time">{{ $book->created_at->format('j F Y, H.i') }}</div>
      <div class="col-menu">
        <button x-data="{open:false}" @click="open=!open" class="menu-btn">≡
          <div x-show="open" class="dropdown">
            <a href="{{ route('admin.books.edit', $book->isbn) }}">Edit</a>
            <form method="POST" action="{{ route('admin.books.destroy', $book->isbn) }}" @submit.prevent="$confirm('Delete this book?') && this.submit()">
              @csrf @method('DELETE')
              <button type="submit">Delete</button>
            </form>
          </div>
        </button>
      </div>
    </div>
    @empty
    <div class="empty-state">No books added yet</div>
    @endforelse
  </div>

  <a href="{{ route('admin.books.create') }}" class="fab-add">+</a>
</div>

{{-- Success modal --}}
@if(session('success'))
<div class="success-modal-overlay" x-data="{show:true}" x-show="show">
  <div class="success-modal-card">
    <svg class="checkmark" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
    <h2>Succeed!</h2>
    <p class="quote">"A room without books is like a body without a soul."<br>- Marcus Tullius Cicero</p>
    <a href="{{ route('admin.books.index') }}" class="btn-close">Close</a>
  </div>
</div>
@endif
@endsection

{{-- create.blade.php / edit.blade.php --}}
@extends('layouts.admin')
@section('title', $book ? 'Edit Book' : 'Add New Book')
@push('styles') <link rel="stylesheet" href="{{ asset('css/pages/admin-books.css') }}"> @endpush

@section('content')
<div class="admin-books-page">
  <div class="svg-heading-placeholder" style="margin-bottom: 32px;">
    <img src="{{ asset('svg/heading_add_new_book.svg') }}" alt="Add New Book">
  </div>

  <div class="book-form-card">
    <div class="cover-upload-area" x-data="{preview:null}" @click="$refs.file.click()" @drop.prevent="handleDrop($event)" @dragover.prevent>
      <template x-if="!preview">
        <div>
          <svg class="icon" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          <div>Add Book Cover</div>
          <small>Drop an image or browse it from your computer</small>
        </div>
      </template>
      <img x-show="preview" :src="preview">
      <input type="file" x-ref="file" class="hidden" accept="image/*" @change="preview=URL.createObjectURL($event.target.files[0])">
    </div>

    <form method="POST" action="{{ $book ? route('admin.books.update', $book->isbn) : route('admin.books.store') }}" enctype="multipart/form-data" class="form-fields">
      @csrf
      @if($book) @method('PUT') @endif

      <h2>Book Detail</h2>

      <label>Title</label>
      <input class="form-input-pill" name="judul" value="{{ old('judul', $book->judul ?? '') }}" placeholder="Insert">

      <div class="row-2">
        <div>
          <label>Author</label>
          <select class="form-input-pill" name="penulis_id">
            @foreach(Penulis::all() as $p)
              <option value="{{ $p->id }}" {{ ($book->penulis_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label>Genre</label>
          <select class="form-input-pill" name="genre_id">
            @foreach(Genre::all() as $g)
              <option value="{{ $g->id }}" {{ ($book->genre_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="row-2">
        <div>
          <label>Edition</label>
          <input class="form-input-pill" name="edisi" value="{{ old('edisi', $book->edisi ?? '') }}" placeholder="Insert">
        </div>
        <div>
          <label>Publisher</label>
          <input class="form-input-pill" name="penerbit" value="{{ old('penerbit', $book->penerbit ?? '') }}" placeholder="Insert">
        </div>
      </div>

      <div class="row-2">
        <div>
          <label>Physical Description</label>
          <input class="form-input-pill" name="deskripsi_fisik" value="{{ old('deskripsi_fisik', $book->deskripsi_fisik ?? '') }}" placeholder="Insert">
        </div>
        <div>
          <label>ISBN</label>
          <input class="form-input-pill" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" placeholder="Insert" {{ $book ? 'readonly' : '' }}>
        </div>
      </div>

      <div class="row-2">
        <div>
          <label>Subject</label>
          <select class="form-input-pill" name="subjek_id">
            @foreach(Subjek::all() as $s)
              <option value="{{ $s->id }}" {{ ($book->subjek_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label>Language</label>
          <input class="form-input-pill" name="bahasa" value="{{ old('bahasa', $book->bahasa ?? '') }}" placeholder="Insert">
        </div>
      </div>

      <button type="submit" class="btn-submit-book">{{ $book ? 'Save Changes' : 'Add Book' }}</button>
    </form>
  </div>
</div>
@endsection
```

---

## Admin Requests
**View:** `resources/views/admin/requests/index.blade.php`

List of pending loans. Each card: student info + book info + [Setujui] [Tolak] buttons
Buttons submit a PATCH form with `@method('PATCH')` and `@csrf`
