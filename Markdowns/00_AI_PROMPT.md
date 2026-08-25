# AI Vibe Coding — Master Prompt (Laravel + Blade)

> **Baca file ini pertama sebelum menulis kode apapun.**

---

## Identitas Project
Kamu membangun web app **e-LiBraRy** untuk SMK Negeri 20 Jakarta menggunakan **Laravel 11 + Blade**.
Ini adalah sistem manajemen perpustakaan digital dengan dua role: **Siswa** dan **Petugas/Admin**.
Frontend adalah Blade murni. Tidak ada Vue, React, atau framework JS lain.
**Database belum ada** — semua data menggunakan dummy dari `DummyDataService`.

---

## Rules Yang Tidak Boleh Dilanggar

1. **Laravel + Blade only** — tidak ada komponen JS framework.
2. **Plain CSS only** — tidak ada Tailwind, tidak ada Bootstrap. Semua styling pakai CSS variables dari `app.css`.
3. **Alpine.js** untuk interaktivitas (carousel, filter, tab, modal). Load via CDN di layout.
4. **Semua warna** harus pakai CSS variable (`var(--color-primary)`, dll). Tidak boleh hardcode hex di CSS selain di `app.css`.
5. **Semua data** diambil dari `DummyDataService` — tidak ada query Eloquent dulu.
6. **Semua custom-font heading** (logo, "Book Recommendation", "All Collections", dll) dirender sebagai `<img src="{{ asset('svg/nama.svg') }}">` bukan `<h1>` atau `<p>`. Ini sudah by design.
7. **Background decorative lines** diimplementasikan sebagai `position: fixed` SVG dengan `opacity: 0.15`, bukan dicode ulang.
8. **Semua gambar buku** pakai `placehold.co` URL dari DummyDataService — jangan hardcode URL lain.
9. **Komponen Blade reusable** (`<x-header>`, `<x-book-grid-card>`, dll) harus dibuat sebagai file terpisah di `resources/views/components/`.
10. **Setiap form** harus ada `@csrf`. Setiap method selain GET/POST gunakan `@method('PATCH')` atau `@method('DELETE')`.

---

## Konvensi Penamaan

| Jenis | Format | Contoh |
|---|---|---|
| View files | kebab-case.blade.php | `book-grid-card.blade.php` |
| CSS files | kebab-case.css | `admin-dashboard.css` |
| Controller | PascalCase + Controller | `BookController.php` |
| Route names | snake.dot | `books.index`, `admin.books.create` |
| CSS classes | BEM kebab | `.book-grid-card__img` |

---

## Cara Build Per Fitur

### "Build halaman Home"
1. Baca `07_SCREENS.md` → Home Page section
2. Baca `06_LAYOUTS_AND_COMPONENTS.md` → carousel card + category folder
3. Buat `HomeController.php` — return view dengan data dari `DummyDataService`
4. Buat `student/home.blade.php` dengan Alpine.js carousel
5. Buat `public/css/pages/home.css`

### "Build halaman Books"
1. Baca `07_SCREENS.md` → Books Page section
2. Buat `BookController@index` dengan filter dari DummyDataService
3. Buat `student/books/index.blade.php` dengan search + chip filter + grid
4. Buat `public/css/pages/books.css`
5. Category chip active state: compare `$activeKat` dengan chip id

### "Build Header"
1. Baca `06_LAYOUTS_AND_COMPONENTS.md` → header section
2. Buat `components/header.blade.php`
3. Buat `public/css/components/header.css`
4. Active nav link: `request()->routeIs('home')` dll

### "Build Admin Dashboard"
1. Baca `07_SCREENS.md` → Admin Dashboard section
2. Gunakan `layouts/admin.blade.php`
3. Data dari `DummyDataService::loans()` untuk tabel
4. Countdown timer: JS `setInterval` per baris tabel, hitung dari `batas_waktu`

---

## Struktur Output Per File
Saat menggenerate kode:
1. Tulis **path file** sebagai komentar pertama
2. Tulis **file lengkap** — tidak boleh partial kecuali diminta
3. Setelah tiap file, jelaskan singkat apa yang dilakukan file tersebut (1–2 kalimat)
4. Jika ada file yang diimport tapi belum dibuat, tandai `{{-- TODO: buat file ini --}}`

---

## File Referensi

| File | Kapan Dibaca |
|---|---|
| `01_PROJECT_OVERVIEW.md` | Selalu — tech stack dan design tokens |
| `02_FOLDER_STRUCTURE.md` | Sebelum buat file baru — cek path yang benar |
| `03_DESIGN_SYSTEM.md` | Sebelum nulis CSS apapun |
| `04_ROUTES_AND_MIDDLEWARE.md` | Sebelum buat route atau controller |
| `05_DUMMY_DATA.md` | Sebelum nulis controller yang return data |
| `06_LAYOUTS_AND_COMPONENTS.md` | Sebelum buat layout atau komponen Blade |
| `07_SCREENS.md` | Sebelum buat view apapun |
