# E-Library - Dokumentasi Backend & Database

## 📋 1. Overview

**E-Library** adalah sistem perpustakaan digital berbasis web yang dibangun menggunakan **Laravel 12** dan **Blade** sebagai frontend template engine. Sistem ini dirancang untuk mengelola peminjaman buku di perpustakaan sekolah, dengan dua peran utama: **Siswa (Anggota)** dan **Petugas (Pegawai)**.

### Tech Stack

| Komponen | Teknologi |
|----------|-----------|
| Framework | Laravel 12.x |
| Template Engine | Blade + Livewire |
| Database | MySQL (SQLite untuk pengembangan) |
| PHP Version | ^8.2 |
| QR Code | SimpleSoftwareIO QRCode |
| Frontend | Vite + Alpine.js |
| Session | Database-driven |
| Queue | Database |

### Fitur-Fitur Utama

- 🔐 **Dual Authentication** - Login terpisah untuk Siswa (NIS) dan Petugas (ID Pegawai)
- 📚 **Manajemen Buku** - CRUD lengkap dengan filter pencarian dan kategori
- 📖 **Sistem Peminjaman** - Proses pinjam, kode verifikasi unik, dan pengembalian
- 🔍 **Pencarian & Filter** - Pencarian berdasarkan judul, ISBN, penulis, dan kategori
- 📊 **Dashboard Admin** - Statistik buku, anggota, dan peminjaman
- 📱 **QR Code** - Kode unik untuk verifikasi peminjaman
- 🖼️ **Upload Cover** - Konversi otomatis ke format WebP
- ⏰ **Manajemen Waktu** - Batas waktu peminjaman, deteksi keterlambatan

---

## 🗄️ 2. Database Schema

Secara keseluruhan proyek memiliki **12 tabel aktif** (termasuk tabel bawaan Laravel). Berikut penjelasan setiap tabel:

### 2.1 Tabel-tabel Utama Aplikasi

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Tabel pengguna Laravel default (autentikasi utama) |
| `anggota` | Data siswa/anggota perpustakaan |
| `pegawai` | Data petugas/staf perpustakaan |
| `jenis` | Kategori/jenis buku |
| `penulis` | Daftar penulis buku |
| `penerbit` | Daftar penerbit buku |
| `buku` | Data buku perpustakaan |
| `peminjaman` | Catatan peminjaman buku |
| `sessions` | Session authentication (Laravel default) |
| `password_reset_tokens` | Token reset password |
| `cache`, `cache_locks` | Cache system |
| `jobs`, `job_batches`, `failed_jobs` | Queue system |

### 2.2 Detail Field Setiap Tabel

#### 🔹 Tabel `users` (Tabel Default Laravel)

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | BIGINT (unsigned) | PK, Auto Increment | ID utama |
| `name` | VARCHAR(255) | NOT NULL | Nama lengkap pengguna |
| `email` | VARCHAR(255) | UNIQUE, NOT NULL | Email pengguna |
| `email_verified_at` | TIMESTAMP | NULLABLE | Tanggal verifikasi email |
| `password` | VARCHAR(255) | NOT NULL | Password terenkripsi (bcrypt) |
| `remember_token` | VARCHAR(100) | NULLABLE | Token remember-me |
| `created_at` | TIMESTAMP | NULLABLE | Waktu pembuatan |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu pembaruan |

#### 🔹 Tabel `anggota`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `nis` | VARCHAR(20) | PK | Nomor Induk Siswa |
| `nama_lengkap` | VARCHAR(150) | NOT NULL | Nama lengkap siswa |
| `kelas` | VARCHAR(20) | NOT NULL | Kelas siswa (contoh: "XII RPL 1") |
| `password` | VARCHAR(255) | NOT NULL | Password terenkripsi |
| `created_at` | TIMESTAMP | NULLABLE | Waktu pembuatan |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu pembaruan |

> **Catatan:** `nis` menggunakan primary key string (bukan auto-increment). Model menggunakan guard `anggota` untuk autentikasi.

#### 🔹 Tabel `pegawai`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id_pegawai` | VARCHAR(20) | PK | ID petugas (contoh: "PGW-001") |
| `nama` | VARCHAR(150) | NOT NULL | Nama lengkap petugas |
| `password` | VARCHAR(255) | NOT NULL | Password terenkripsi |
| `created_at` | TIMESTAMP | NULLABLE | Waktu pembuatan |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu pembaruan |

> **Catatan:** `id_pegawai` menggunakan primary key string. Model menggunakan guard `pegawai` untuk autentikasi.

#### 🔹 Tabel `jenis`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id_jenis` | VARCHAR(10) | PK | Kode jenis (contoh: "JNS-001") |
| `nama_jenis` | VARCHAR(100) | UNIQUE, NOT NULL | Nama kategori buku |

> **Catatan:** Tidak memiliki timestamp (`public $timestamps = false`).

#### 🔹 Tabel `penulis`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id_penulis` | VARCHAR(10) | PK | Kode penulis (contoh: "PNS-001") |
| `nama_penulis` | VARCHAR(150) | UNIQUE, NOT NULL | Nama penulis |

> **Catatan:** Tidak memiliki timestamp. Foreign key ke `buku` sudah dihapus pada migration `2026_09_04_070845`, digantikan field `penulis` (string) di tabel `buku`.

#### 🔹 Tabel `penerbit`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id_penerbit` | VARCHAR(10) | PK | Kode penerbit (contoh: "PNB-001") |
| `nama_penerbit` | VARCHAR(150) | UNIQUE, NOT NULL | Nama penerbit |

> **Catatan:** Tidak memiliki timestamp. Foreign key ke `buku` sudah dihapus pada migration yang sama, digantikan field `penerbit` (string) di tabel `buku`.

#### 🔹 Tabel `buku`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `isbn` | VARCHAR(30) | PK | International Standard Book Number |
| `judul` | VARCHAR(255) | NOT NULL | Judul buku |
| `slug` | VARCHAR(300) | UNIQUE, NULLABLE | URL-friendly slug (auto-generated) |
| `cover` | VARCHAR(500) | NULLABLE | Path ke gambar cover (WebP) |
| `edisi` | VARCHAR(100) | NULLABLE | Informasi edisi |
| `deskripsi_fisik` | VARCHAR(255) | NULLABLE | Deskripsi fisik buku |
| `bahasa` | VARCHAR(50) | NULLABLE | Bahasa buku |
| `tersedia` | BOOLEAN | DEFAULT true | Status ketersediaan buku |
| `id_jenis` | VARCHAR(10) | FK → `jenis.id_jenis` | Kode jenis buku |
| `penulis` | VARCHAR(255) | NULLABLE | Nama penulis (string) |
| `penerbit` | VARCHAR(255) | NULLABLE | Nama penerbit (string) |
| `created_at` | TIMESTAMP | NULLABLE | Waktu pembuatan |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu pembaruan |

> **Catatan:** `penulis` dan `penerbit` disimpan sebagai string (bukan FK) setelah migration `2026_09_04_070845`. `cover` menjadi nullable setelah migration `2026_09_04_110528`. `slug` auto-generated dari judul + ISBN.

#### 🔹 Tabel `peminjaman`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id_transaksi` | VARCHAR(20) | PK | ID transaksi (auto-generated: "TRX-XXXX") |
| `nis` | VARCHAR(20) | FK → `anggota.nis` | NIS anggota peminjam |
| `isbn` | VARCHAR(30) | FK → `buku.isbn` | ISBN buku yang dipinjam |
| `id_pegawai` | VARCHAR(20) | FK → `pegawai.id_pegawai`, NULLABLE | ID petugas yang menangani |
| `kode_unik` | VARCHAR(10) | UNIQUE | Kode verifikasi unik untuk peminjaman |
| `kode_unik_expires_at` | DATETIME | NULLABLE | Batas waktu berlaku kode unik (24 jam) |
| `waktu_pengajuan` | DATETIME | NOT NULL | Waktu pengajuan peminjaman |
| `batas_waktu` | DATETIME | NULLABLE | Batas waktu pengembalian |
| `durasi_hari` | INTEGER | DEFAULT 7 | Durasi peminjaman dalam hari |
| `tanggal_kembali` | DATETIME | NULLABLE | Tanggal buku dikembalikan |
| `status` | ENUM | DEFAULT 'menunggu' | Status peminjaman |
| `created_at` | TIMESTAMP | NULLABLE | Waktu pembuatan |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu pembaruan |

> **Status Enum:** `menunggu`, `aktif`, `menunggu_kembali`, `terlambat`, `dikembalikan`, `ditolak`

#### 🔹 Tabel `sessions`

| Field | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | VARCHAR(255) | PK | ID session |
| `user_id` | VARCHAR(255) | INDEX, NULLABLE | ID pengguna (versi string) |
| `ip_address` | VARCHAR(45) | NULLABLE | Alamat IP |
| `user_agent` | TEXT | NULLABLE | User agent browser |
| `payload` | LONGTEXT | NOT NULL | Data session |
| `last_activity` | INTEGER | INDEX | Timestamp aktivitas terakhir |

---

## 🔗 3. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ sessions : "has"
    users ||--o{ password_reset_tokens : "has"
    
    anggota ||--o{ peminjaman : "has many"
    pegawai ||--o{ peminjaman : "has many"
    
    jenis ||--o{ buku : "has many"
    penulis ||--o{ buku : "has many (string)"
    penerbit ||--o{ buku : "has many (string)"
    
    buku ||--o{ peminjaman : "has many"
    
    peminjaman }o--|| anggota : "belongs to"
    peminjaman }o--|| buku : "belongs to"
    peminjaman }o--|| pegawai : "belongs to"
```

### Penjelasan Relasi:

- **users → sessions**: Satu user bisa memiliki banyak session login
- **anggota → peminjaman**: Satu anggota bisa memiliki banyak peminjaman (1:N)
- **pegawai → peminjaman**: Satu pegawai bisa menangani banyak peminjaman (1:N)
- **jenis → buku**: Satu jenis berisi banyak buku (1:N)
- **penulis → buku**: Satu penulis menulis banyak buku (1:N) - relasi string
- **penerbit → buku**: Satu penerbit menerbitkan banyak buku (1:N) - relasi string
- **buku → peminjaman**: Satu buku bisa dipinjam berkali-kali (1:N)
- **peminjaman ↔ anggota**: Banyak peminjaman milik satu anggota (N:1)
- **peminjaman ↔ buku**: Banyak peminjaman untuk satu buku (N:1)
- **peminjaman ↔ pegawai**: Banyak peminjaman ditangani satu pegawai (N:1)

---

## 📊 4. Data Model & Relasi

### 4.1 Model `User` (Laravel Default)

```php
// Model dasar, menggunakan guard 'web'
// Fillable: name, email, password
// Auth guard: web (default)
```

**Relasi:** Tidak memiliki relasi khusus ke model aplikasi. Digunakan sebagai autentikasi utama.

### 4.2 Model `Anggota` (Siswa)

```php
class Anggota extends Authenticatable
{
    protected $guard = 'anggota';
    protected $primaryKey = 'nis'; // String PK
    
    // Relasi
    public function peminjaman(): HasMany
    // 1 Anggota → N Peminjaman
}
```

**Penjelasan:** `Anggota` meng-extend `Authenticatable` menggunakan guard `anggota`. Primary key adalah `nis` (string). Setiap anggota bisa memiliki banyak catatan peminjaman.

**Accessor:** `getInisialAttribute()` - Mengambil inisial nama (2 huruf pertama dari nama depan dan belakang).

### 4.3 Model `Pegawai` (Petugas)

```php
class Pegawai extends Authenticatable
{
    protected $guard = 'pegawai';
    protected $primaryKey = 'id_pegawai'; // String PK
    
    // Relasi
    public function peminjaman(): HasMany
    // 1 Pegawai → N Peminjaman
}
```

**Penjelasan:** `Pegawai` meng-extend `Authenticatable` menggunakan guard `pegawai`. Setiap pegawai bisa menangani banyak peminjaman.

### 4.4 Model `Jenis`

```php
class Jenis extends Model
{
    protected $primaryKey = 'id_jenis'; // String PK
    public $timestamps = false;
    
    // Relasi
    public function buku(): HasMany
    // 1 Jenis → N Buku
}
```

**Penjelasan:** `Jenis` tidak memiliki timestamp. Satu jenis buku berisi banyak buku.

### 4.5 Model `Penulis`

```php
class Penulis extends Model
{
    protected $primaryKey = 'id_penulis'; // String PK
    public $timestamps = false;
    
    // Relasi
    public function buku(): HasMany
    // 1 Penulis → N Buku (relasi FK sudah dihapus)
}
```

**Penjelasan:** Relasi FK ke `buku` sudah dihapus. `Penulis` sekarang hanya menyimpan data referensi, hubungan ke `buku` disimpan sebagai string di field `penulis`.

### 4.6 Model `Penerbit`

```php
class Penerbit extends Model
{
    protected $primaryKey = 'id_penerbit'; // String PK
    public $timestamps = false;
    
    // Relasi
    public function buku(): HasMany
    // 1 Penerbit → N Buku (relasi FK sudah dihapus)
}
```

**Penjelasan:** Sama seperti `Penulis`, relasi FK sudah dihapus. Penyimpanan nama sebagai string di field `penerbit`.

### 4.7 Model `Buku`

```php
class Buku extends Model
{
    protected $primaryKey = 'isbn'; // String PK
    
    // Relasi
    public function jenis(): BelongsTo
    // Buku → 1 Jenis
    
    public function peminjaman(): HasMany
    // Buku → N Peminjaman
    
    // Scopes
    scopeTersedia() - Filter buku yang tersedia
    scopeByKategori() - Filter berdasarkan jenis
    scopeSearch() - Pencarian judul/ISBN/penulis
}
```

**Boot Events:**
- `creating`: Auto-generate `slug` dari judul + ISBN jika kosong
- `updating`: Auto-generate `slug` jika judul berubah dan slug masih kosong

**Accessors:** `getCoverUrlAttribute()` - Mengembalikan URL cover lengkap (placeholder jika kosong, absolute URL jika dimulai dengan http, atau storage path).

### 4.8 Model `Peminjaman`

```php
class Peminjaman extends Model
{
    protected $primaryKey = 'id_transaksi'; // String PK
    
    // Relasi
    public function anggota(): BelongsTo
    // Peminjaman → 1 Anggota
    
    public function buku(): BelongsTo
    // Peminjaman → 1 Buku
    
    public function pegawai(): BelongsTo
    // Peminjaman → 1 Pegawai
    
    // Accessors
    getSisaWaktuAttribute() - Sisa waktu dalam format human-readable
    getIsTerlambatAttribute() - Deteksi apakah pinjaman terlambat
    
    // Methods
    isKodeExpired() - Cek apakah kode unik expired (>24 jam)
    isKodeUsable() - Cek apakah kode masih bisa digunakan
    canBeApproved() - Cek apakah bisa disetujui (status menunggu + kode belum expired)
    canBeReturned() - Cek apakah bisa dikembalikan (status aktif/terlambat/menunggu_kembali)
    
    // Boot Events
    creating: Auto-generate id_transaksi, kode_unik, kode_unik_expires_at, waktu_pengajuan
}
```

**Boot Events:**
- `creating`: Auto-generate `id_transaksi` (TRX-XXXXXXXX), `kode_unik` (8 karakter random), `kode_unik_expires_at` (+24 jam), `waktu_pengajuan` (sekarang)

**Business Rules:**
- `canBeApproved()`: Hanya peminjaman dengan status `menunggu` dan kode belum expired yang bisa disetujui
- `canBeReturned()`: Hanya peminjaman dengan status `aktif`, `terlambat`, atau `menunggu_kembali` dan kode belum expired yang bisa dikembalikan
- `isKodeExpired()`: Kode unik berlaku selama 24 jam sejak pembuatan

---

## 🔄 5. Activity Diagram & User Flow

### 5.1 Flow Login

```mermaid
flowchart TD
    A[Mulai: Halaman Login] --> B[Pengguna memasukkan identifier, password, role]
    B --> C{Validasi Input}
    C -->|Gagal| D[Tampilkan error]
    C -->|Berhasil| E{Role = siswa?}
    E -->|Ya| F[Coba autentikasi dengan guard anggota<br>NIS + Password]
    E -->|Tidak| G{Role = petugas?}
    G -->|Ya| H[Coba autentikasi dengan guard pegawai<br>ID Pegawai + Password]
    F --> I{Autentikasi Berhasil?}
    H --> I
    I -->|Ya| J[Regenerate Session]
    J --> K{Role = siswa?}
    K -->|Ya| L[Redirect ke Home]
    K -->|Tidak| M[Redirect ke Admin Dashboard]
    I -->|Tidak| N[Tampilkan error login]
```

### 5.2 Flow Peminjaman Buku (Siswa)

```mermaid
flowchart TD
    A[Mulai: Siswa memilih buku] --> B{Buku tersedia?}
    B -->|Tidak| C[Tampilkan error: Buku tidak tersedia]
    B -->|Ya| D[Isi form: durasi peminjaman]
    D --> E[Validasi input]
    E -->|Gagal| F[Tampilkan error validasi]
    E -->|Berhasil| G[Buat record peminjaman<br>status: menunggu]
    G --> H[Update buku: tersedia = false]
    H --> I[Generate QR Code dari kode_unik]
    I --> J[Tampilkan QR Code ke siswa]
    J --> K[Petugas verifikasi kode unik]
    K --> L{Kode valid & belum expired?}
    L -->|Tidak| M[Tolak peminjaman]
    L -->|Ya| N{Status menunggu?}
    N -->|Ya| O[Approve: status → aktif]
    O --> P[Tetapkan batas_waktu = sekarang + durasi_hari]
    P --> Q[Peminjaman aktif]
```

### 5.3 Flow Pengembalian Buku

```mermaid
flowchart TD
    A[Mulai: Siswa ajukan pengembalian] --> B{Cek status peminjaman}
    B -->|Aktif/Terlambat| C[Update status → menunggu_kembali]
    B -->|Bukan status yang valid| D[Tampilkan error]
    C --> E[Petugas verifikasi via kode]
    E --> F{canBeReturned?}
    F -->|Tidak| G[Tampilkan error]
    F -->|Ya| H[Update status → dikembalikan]
    H --> I[Tanggal_kembali = sekarang]
    I --> J[Update buku: tersedia = true]
    J --> K[Pengembalian selesai]
```

### 5.4 Flow Admin: Approval/Penyitaan Pinjaman

```mermaid
flowchart TD
    A[Mulai: Petugas lihat daftar request] --> B[Filter berdasarkan status/period]
    B --> C[Petugas klik approve/reject/return]
    C --> D{Verifikasi via kode_unik?}
    D -->|Ya| E[Cari peminjaman berdasarkan kode]
    D -->|Tidak| F[Gagal]
    E --> G{Loan.canBeApproved?}
    G -->|Ya| H[Update status → aktif<br>Tetapkan batas_waktu<br>Tetapkan id_pegawai]
    G -->|Tidak| I[Tolak dengan pesan error]
    H --> J[Selesai]
```

### 5.5 Flow Manajemen Buku (Admin)

```mermaid
flowchart TD
    A[Mulai: Admin menu buku] --> B{Pilih aksi}
    B -->|Create| C[Isi form buku<br>termasuk cover]
    C --> D[Validasi input<br>termasuk gambar]
    D --> E[Convert cover ke WebP]
    E --> F[Simpan ke database]
    F --> G[Redirect ke edit page]
    
    B -->|Edit| H[Pilih buku]
    H --> I[Isi form perubahan]
    I --> J{Ada cover baru?}
    J -->|Ya| K[Hapus cover lama<br>Convert baru ke WebP]
    J -->|Tidak| L[Simpan perubahan]
    K --> L
    L --> M[Redirect ke edit page]
    
    B -->|Delete| N[Pilih buku]
    N --> O[Hapus cover file]
    O --> P[Hapus record database]
    P --> Q[Redirect ke daftar buku]
```

---

## 🛣️ 6. Routes & Endpoints

### 6.1 Autentikasi

| Route | Method | Controller | Keterangan |
|-------|--------|------------|------------|
| `/login` | GET | `LoginController@showForm` | Tampilkan form login |
| `/login` | POST | `LoginController@login` | Proses autentikasi |
| `/logout` | POST | `LoginController@logout` | Proses logout |

### 6.2 Public Routes (Tanpa Autentikasi)

| Route | Method | Controller | Keterangan |
|-------|--------|------------|------------|
| `/` | GET | `HomeController@index` | Halaman beranda |
| `/books` | GET | `BookController@index` | Daftar buku dengan filter |
| `/books/{slug}` | GET | `BookController@show` | Detail buku berdasarkan slug |

### 6.3 Student Routes (Middleware: `auth.role:siswa`)

| Route | Method | Controller | Keterangan |
|-------|--------|------------|------------|
| `/favorites` | GET | `BookController@favorites` | Buku favorit |
| `/borrow/{isbn}` | GET | `LoanController@create` | Form peminjaman |
| `/borrow` | POST | `LoanController@store` | Proses peminjaman |
| `/loans` | GET | `LoanController@index` | Daftar peminjaman saya |
| `/loans/{id}/return` | PATCH | `LoanController@requestReturn` | Ajukan pengembalian |
| `/loans/{id}/cancel` | DELETE | `LoanController@cancel` | Batalkan peminjaman |

### 6.4 Admin Routes (Middleware: `auth.role:petugas`, Prefix: `admin`)

| Route | Method | Controller | Keterangan |
|-------|--------|------------|------------|
| `/dashboard` | GET | `DashboardController@index` | Dashboard admin |
| `/loans` | GET | `LoanController@index` | Daftar semua peminjaman |
| `/books` | GET | `BookManagementController@index` | Daftar buku admin |
| `/books/create` | GET | `BookManagementController@create` | Form tambah buku |
| `/books` | POST | `BookManagementController@store` | Proses tambah buku |
| `/books/{isbn}/edit` | GET | `BookManagementController@edit` | Form edit buku |
| `/books/{isbn}` | PUT | `BookManagementController@update` | Proses edit buku |
| `/books/{isbn}` | DELETE | `BookManagementController@destroy` | Hapus buku |
| `/requests` | GET | `RequestController@index` | Daftar request peminjaman |
| `/requests/{id}/approve` | PATCH | `RequestController@approve` | Setujui peminjaman |
| `/requests/{id}/reject` | PATCH | `RequestController@reject` | Tolak peminjaman |
| `/requests/{id}/return` | PATCH | `RequestController@return` | Konfirmasi pengembalian |
| `/loans/verify-kode` | POST | `LoanVerificationController@verify` | Verifikasi kode unik |
| `/loans/by-transaksi/{id}` | GET | `LoanVerificationController@byTransaksi` | Cari peminjaman oleh ID transaksi |
| `/loans/{id}/approve-via-kode` | POST | `LoanVerificationController@approve` | Approve via kode |
| `/loans/{id}/reject-via-kode` | POST | `LoanVerificationController@reject` | Reject via kode |
| `/loans/{id}/return-via-kode` | POST | `LoanVerificationController@confirmReturn` | Confirm return via kode |

### 6.5 Parameter & Response

**Login (`POST /login`):**
- Parameter: `identifier` (string), `password` (string), `role` (enum: `siswa`, `petugas`)
- Response: Redirect ke halaman tujuan atau error validation

**Peminjaman (`POST /borrow`):**
- Parameter: `isbn` (required, exists:buku), `durasi_hari` (required, integer 1-30)
- Response: QR code view atau error

**Verifikasi Kode (`POST /loans/verify-kode`):**
- Parameter: `kode_unik` (required, string, max 20)
- Response: JSON `{success, loan: {...}}` atau error message

---

## 🎯 7. Business Logic Explanation

### 7.1 Login Controller (`LoginController`)

**Dual Guard Authentication:**
- Sistem menggunakan dua guard authentication terpisah: `anggota` (siswa) dan `pegawai` (petugas)
- Berdasarkan parameter `role` yang dipilih, sistem akan mencoba autentikasi menggunakan guard yang sesuai
- Untuk `siswa`: autentikasi menggunakan `nis` sebagai identifier pada guard `anggota`
- Untuk `petugas`: autentikasi menggunakan `id_pegawai` sebagai identifier pada guard `pegawai`

**Session Security:**
- Setelah login berhasil, session di-regenerate (`$request->session()->regenerate()`) untuk mencegah session fixation
- Logout akan meng-out kedua guard sekaligus dan men-invalidate session

### 7.2 Book Management Controller (`BookManagementController`)

**Image Handling dengan `ImageService`:**
- Cover buku di-upload sebagai file gambar (JPG, PNG, WebP)
- `ImageService::storeAsWebp()` mengkonversi semua format ke WebP dengan kualitas 80%
- File disimpan di folder `covers` pada public disk
- Saat update, cover lama otomatis dihapus sebelum menyimpan yang baru
- Saat delete, cover file juga dihapus dari storage

**Slug Auto-Generation:**
- Slug dibuat otomatis dari judul buku + ISBN saat creating
- Jika judul berubah saat update dan slug masih kosong, slug akan diperbarui

### 7.3 Loan Controller (`LoanController`)

**Proses Peminjaman:**
1. Validasi input (ISBN harus ada di database, durasi 1-30 hari)
2. Cek ketersediaan buku (`tersedia` harus true)
3. Buat record `Peminjaman` dengan status `menunggu`
4. Update buku: `tersedia` menjadi `false`
5. Generate QR Code dari `kode_unik` yang sudah auto-dibuat
6. Tampilkan QR Code ke siswa sebagai bukti pengajuan

**Proses Pembatalan:**
- Hanya peminjaman dengan status `menunggu` yang bisa dibatalkan
- Saat dibatalkan, buku dikembalikan ke ketersediaan (`tersedia` = true)
- Record peminjaman dihapus dari database

**Proses Pengembalian (Request):**
- Hanya peminjaman dengan status `aktif` atau `terlambat` yang bisa diajukan pengembalian
- Status berubah menjadi `menunggu_kembali` (menunggu konfirmasi petugas)

### 7.4 Loan Verification Service (`LoanVerificationService`)

**Core Business Logic:**

`approve()`:
- Cek `canBeApproved()`: status harus `menunggu` dan kode belum expired
- Dalam transaction: update status → `aktif`, tetapkan `batas_waktu` dan `id_pegawai`

`reject()`:
- Cek status harus `menunggu`
- Kembalikan buku ke `tersedia = true`
- Update status → `ditolak`

`confirmReturn()`:
- Cek `canBeReturned()`: status harus `aktif`, `terlambat`, atau `menunggu_kembali` dan kode belum expired
- Kembalikan buku ke `tersedia = true`
- Update status → `dikembalikan`, tetapkan `tanggal_kembali`

**Kode Unik:**
- Kode unik berlaku selama 24 jam (`kode_unik_expires_at`)
- Kode di-generate otomatis saat peminjaman dibuat (8 karakter random uppercase)

### 7.5 Request Controller (`RequestController`)

**Flow Manajemen Request:**
- Menampilkan daftar peminjaman dengan filter berdasarkan status dan period (newest/oldest)
- Memanggil `LoanVerificationService` untuk approve, reject, dan return
- Menggunakan try-catch untuk menangani error dan menampilkan pesan yang sesuai

### 7.6 Dashboard Controller (`DashboardController`)

**Statistik:**
- `totalBooks`: Total buku dalam koleksi
- `activeUsers`: Total anggota aktif
- `newUsersMonth`: Anggota baru bulan ini
- `overdueCount`: Peminjaman yang terlambat
- `newBooksMonth`: Buku baru bulan ini
- `overdueMonth`: Peminjaman terlambat bulan ini
- `loans`: Daftar peminjaman aktif dan terlambat, diurutkan berdasarkan batas waktu

### 7.7 Livewire `BooksFilter`

**Search & Filter:**
- `search`: Pencarian berdasarkan judul, ISBN, atau penulis (menggunakan scope `scopeSearch`)
- `kategori`: Filter berdasarkan jenis buku
- Reset page saat search atau kategori berubah
- Paginasi 8 item per halaman dengan query string

---

## 🔐 8. Authentication & Authorization

### 8.1 Struktur Authentication

Sistem menggunakan **dual authentication guards** yang didefinisikan di `config/auth.php`:

| Guard | Provider | Model | Identifier |
|-------|----------|-------|------------|
| `web` | `users` | `User` | email (default Laravel) |
| `anggota` | `anggota` | `Anggota` | `nis` |
| `pegawai` | `pegawai` | `Pegawai` | `id_pegawai` |

### 8.2 Flow Login Detail

```
1. User memilih role (siswa atau petugas)
2. Sistem validasi input (identifier, password, role)
3. Berdasarkan role:
   a. 'siswa' → Auth::guard('anggota')->attempt(['nis' => ..., 'password' => ...])
   b. 'petugas' → Auth::guard('pegawai')->attempt(['id_pegawai' => ..., 'password' => ...])
4. Jika berhasil:
   - Session di-regenerate
   - Redirect ke halaman tujuan (intended)
5. Jika gagal:
   - Redirect kembali dengan error message
```

### 8.3 Middleware `CheckRole`

Didefinisikan di `bootstrap/app.php`:

```php
$middleware->alias([
    'auth.role' => \App\Http\Middleware\CheckRole::class,
]);
```

**Logika:**
- `auth.role:siswa` → Periksa apakah guard `anggota` sudah authenticate
- `auth.role:petugas` → Periksa apakah guard `pegawai` sudah authenticate
- Jika belum, redirect ke halaman login

### 8.4 Role-Based Access Control

| Role | Guard | Akses Routes |
|------|-------|-------------|
| **Siswa** | `anggota` | `/favorites`, `/borrow`, `/loans`, return, cancel |
| **Petugas** | `pegawai` | `/admin/dashboard`, `/admin/books/*`, `/admin/requests/*`, `/admin/loans/*` |

### 8.5 Logout

- Logout akan men-clear kedua guard (`anggota` dan `pegawai`)
- Session di-invalidate dan token di-regenerate
- Redirect ke halaman beranda (`/`)

### 8.6 Session Configuration

```env
SESSION_DRIVER=database    # Sessions disimpan di database
SESSION_LIFETIME=120       # 120 menit (2 jam)
SESSION_ENCRYPT=false
SESSION_EXPIRE_ON_CLOSE=true  # Session expired saat browser ditutup
```

---

## ✅ 9. Validation Rules

### 9.1 Login Validation (`LoginController@login`)

| Field | Rule | Keterangan |
|-------|------|------------|
| `identifier` | `required` | NIS (siswa) atau ID Pegawai (petugas) |
| `password` | `required` | Password |
| `role` | `required`, `in:siswa,petugas` | Harus pilih role terlebih dahulu |

### 9.2 Peminjaman Buku (`LoanController@store`)

| Field | Rule | Keterangan |
|-------|------|------------|
| `isbn` | `required`, `exists:buku,isbn` | ISBN harus ada di tabel buku |
| `durasi_hari` | `required`, `integer`, `min:1`, `max:30` | Durasi 1-30 hari |

### 9.3 Tambah Buku (`BookManagementController@store`)

| Field | Rule | Keterangan |
|-------|------|------------|
| `isbn` | `required`, `string`, `max:30`, `unique:buku,isbn` | ISBN unik |
| `judul` | `required`, `string`, `max:255` | Judul buku |
| `cover_file` | `nullable`, `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` | Max 2MB |
| `edisi` | `nullable`, `string`, `max:100` | Informasi edisi |
| `deskripsi_fisik` | `nullable`, `string`, `max:255` | Deskripsi fisik |
| `bahasa` | `nullable`, `string`, `max:50` | Bahasa buku |
| `id_jenis` | `required`, `exists:jenis,id_jenis` | Kode jenis harus ada |
| `penulis` | `required`, `string`, `max:255` | Nama penulis |
| `penerbit` | `required`, `string`, `max:255` | Nama penerbit |

### 9.4 Edit Buku (`BookManagementController@update`)

| Field | Rule | Keterangan |
|-------|------|------------|
| `judul` | `required`, `string`, `max:255` | Judul buku |
| `cover_file` | `nullable`, `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` | Opsional |
| `edisi` | `nullable`, `string`, `max:100` | |
| `deskripsi_fisik` | `nullable`, `string`, `max:255` | |
| `bahasa` | `nullable`, `string`, `max:50` | |
| `id_jenis` | `required`, `exists:jenis,id_jenis` | |
| `penulis` | `required`, `string`, `max:255` | |
| `penerbit` | `required`, `string`, `max:255` | |
| `tersedia` | `boolean` | Status ketersediaan |

### 9.5 Verifikasi Kode (`LoanVerificationController@verify`)

| Field | Rule | Keterangan |
|-------|------|------------|
| `kode_unik` | `required`, `string`, `max:20` | Kode verifikasi unik |

### 9.6 Model-Level Validation

**Model `Peminjaman`:**
- `kode_unik`: Auto-generated 8 karakter random uppercase saat creating
- `id_transaksi`: Auto-generated format `TRX-XXXXXXXX` saat creating
- `kode_unik_expires_at`: Auto-set 24 jam dari waktu pembuatan
- `waktu_pengajuan`: Auto-set ke sekarang
- `durasi_hari`: Default 7 hari
- `status`: Default `menunggu`
- `id_pegawai`: Default NULL (dipelajari saat approval)

**Model `Buku`:**
- `slug`: Auto-generated dari `Str::slug($judul) . '-' . $isbn` saat creating/updating
- `tersedia`: Default `true` (boolean)

**Model `Buku` Scopes:**
- `scopeTersedia()`: Filter `where('tersedia', true)`
- `scopeByKategori($query, $idJenis)`: Filter berdasarkan `id_jenis`
- `scopeSearch($query, $keyword)`: Search di `judul`, `isbn`, `penulis` dengan LIKE

---

## 🛠️ 10. Setup & Instalasi

### 10.1 Prasyarat

- **PHP**: ^8.2
- **Web Server**: Apache/Nginx atau Laravel Dev Server
- **Database**: MySQL 8.0+ (atau SQLite untuk pengembangan)
- **Composer**: Latest version
- **Node.js**: Untuk Vite frontend build

### 10.2 Instruksi Instalasi

```bash
# 1. Clone repository
git clone <repository-url>
cd e-library

# 2. Install dependency PHP
composer install

# 3. Install dependency Node.js
npm install

# 4. Copy environment file
cp .env.example .env
# Atau gunakan .env yang sudah ada

# 5. Konfigurasi .env
# Edit file .env sesuai lingkungan:
# - DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
# - APP_URL, APP_KEY

# 6. Generate application key
php artisan key:generate

# 7. Jalankan migration
php artisan migrate

# 8. Jalankan seeder
php artisan db:seed
# Atau seeder individual:
php artisan db:seed --class=JenisSeeder
php artisan db:seed --class=PenulisSeeder
php artisan db:seed --class=PenerbitSeeder
php artisan db:seed --class=BukuSeeder
php artisan db:seed --class=AnggotaSeeder
php artisan db:seed --class=PegawaiSeeder
php artisan db:seed --class=PeminjamanSeeder

# 9. Build frontend
npm run dev
# Atau untuk production:
npm run build

# 10. Jalankan server
php artisan serve
```

### 10.3 Environment Variables (`config/.env`)

| Variable | Default | Keterangan |
|----------|---------|------------|
| `APP_NAME` | `Laravel` | Nama aplikasi |
| `APP_ENV` | `local` | Environment (local/production) |
| `APP_DEBUG` | `true` | Mode debug |
| `APP_URL` | `http://127.0.0.1:8000` | URL aplikasi |
| `DB_CONNECTION` | `mysql` | Driver database |
| `DB_HOST` | `127.0.0.1` | Host database |
| `DB_PORT` | `3306` | Port database |
| `DB_DATABASE` | `e-library` | Nama database |
| `DB_USERNAME` | `root` | Username database |
| `DB_PASSWORD` | `` | Password database |
| `SESSION_DRIVER` | `database` | Driver session |
| `SESSION_LIFETIME` | `120` | Lifetime session (menit) |
| `QUEUE_CONNECTION` | `database` | Driver queue |
| `CACHE_STORE` | `database` | Driver cache |
| `BCRYPT_ROUNDS` | `12` | Round bcrypt hashing |
| `AUTH_GUARD` | `web` | Default auth guard |

### 10.4 Database yang Diperlukan

**MySQL (Production):**
```sql
CREATE DATABASE e-library;
```

**Tabel yang Dibutuhkan (12 tabel):**
- `users`, `sessions`, `password_reset_tokens` (Laravel default)
- `cache`, `cache_locks` (Laravel cache)
- `jobs`, `job_batches`, `failed_jobs` (Laravel queue)
- `jenis`, `penulis`, `penerbit`, `buku`, `anggota`, `pegawai`, `peminjaman` (Aplikasi)

### 10.5 Seed Data Default

Setelah menjalankan seeder, data berikut tersedia:

**Anggota (5 siswa):**
| NIS | Nama | Kelas | Password |
|-----|------|-------|----------|
| 14146 | Altaf Azka Aviantara | XII RPL 1 | password |
| 14156 | Gazhy Arkana Pramudito | XII RPL 1 | password |
| 14144 | Ahmad Aliffansyah | XII RPL 1 | password |
| 14145 | Aidhil Fahim Mubarraq | XII RPL 1 | password |
| 14169 | Neina Khairani | XII RPL 1 | password |

**Pegawai (2 petugas):**
| ID | Nama | Password |
|----|------|----------|
| PGW-001 | Admin Perpustakaan | admin123 |
| PGW-002 | Petugas 1 | admin123 |

**Jenis (8 kategori):** JNS-001 hingga JNS-008 (Administrasi, Agama, Ekonomi, Ensiklopedia, Fiksi, Humor, Inspirasi, Sejarah)

**Penulis (8 penulis):** PNS-001 hingga PNS-008 (Nawal el-Saadawi, Alexacakes, Tere Liye, Ireen Chau, Paulo Coelho, Sally Rooney, Anne Frank, Mitch Albom)

**Penerbit (5 penerbit):** PNB-001 hingga PNB-005 (Yayasan Pustaka Obor, Self Published, Gramedia, HarperOne, Faber & Faber)

**Buku (12 buku):** Beragam judul termasuk "Perempuan di Titik Nol", "The Alchemist", "Atomic Habits", dll.

**Peminjaman (3 data contoh):** Status menunggu, aktif, dan terlambat.

### 10.6 Komposer Dependencies

```json
{
    "require": {
        "php": "^8.2",
        "laravel/framework": "^12.0",
        "laravel/tinker": "^2.10.1",
        "livewire/livewire": "^4.4",
        "simplesoftwareio/simple-qrcode": "*"
    }
}
```

- **Livewire**: Untuk komponen interactif di frontend (filter buku)
- **SimpleSoftwareIO QRCode**: Untuk generate QR Code verifikasi peminjaman

### 10.7 Service Providers

- `QrCodeServiceProvider` - Didaftarkan di `bootstrap/app.php` untuk dukungan QR Code

### 10.8 Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Database connection failed | Pastikan DB service running, cek .env credentials |
| Migration error | Jalankan `php artisan migrate:fresh --seed` |
| Class not found | Jalankan `composer dump-autoload` |
| Page not loading | Pastikan `npm run dev` sudah dijalankan |
| QR Code tidak muncul | Pastikan `simplesoftwareio/simple-qrcode` terinstall |
| Session issues | Pastikan `SESSION_DRIVER=database` dan migration sudah dijalankan |

---

## 📝 Catatan Tambahan

### Migration History

| Migration | Deskripsi |
|-----------|-----------|
| `2026_08_28_042424` | Change `user_id` on sessions dari FK ke string |
| `2026_08_28_075041` | Tambah field `slug` di tabel `buku` |
| `2026_09_03_150214` | Tambah status `menunggu_kembali` ke enum `peminjaman.status` |
| `2026_09_04_070845` | Hapus FK `id_penulis` dan `id_penerbit` dari `buku`, ganti dengan string |
| `2026_09_04_110528` | Buat field `cover` nullable di tabel `buku` |
| `2026_09_07_145638` | Tambah `kode_unik_expires_at` dan `tanggal_kembali` ke `peminjaman` |

### Service Layer

Proyek menggunakan dua service class untuk pemisahan concern:

1. **`App\Services\ImageService`**: Menangani upload dan konversi gambar ke WebP
2. **`App\Services\LoanVerificationService`**: Menangani logika bisnis approval, rejection, dan return pinjaman dengan database transactions

### Livewire Component

**`App\Livewire\BooksFilter`**: Komponen Livewire untuk filter dan pencarian buku dengan:
- URL sync untuk search dan kategori
- Auto-reset page saat filter berubah
- Paginasi 8 item per halaman
- Eager loading relasi `jenis`
