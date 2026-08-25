# Dummy Data & Seeders

All data is hardcoded in seeders as static PHP arrays.
Controllers load data from a `DummyDataService` — when real DB is ready, just swap the service implementation, no view or controller logic changes needed.

---

## `app/Services/DummyDataService.php`

```php
<?php

namespace App\Services;

class DummyDataService
{
    // ── BOOKS ──────────────────────────────────────────────────────────
    public static function books(): array
    {
        return [
            [
                'isbn'             => '978-602-0000-01-1',
                'judul'            => 'Perempuan di Titik Nol',
                'penulis'          => 'Nawal el-Saadawi',
                'penerbit'         => 'Yayasan Pustaka Obor',
                'edisi'            => '1',
                'deskripsi_fisik'  => '184 hlm; 21 cm',
                'subjek'           => 'Fiksi',
                'bahasa'           => 'Indonesia',
                'cover'            => 'https://placehold.co/220x340/cc0000/white?text=Perempuan',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-02-2',
                'judul'            => 'Butterflies',
                'penulis'          => 'Alexacakes',
                'penerbit'         => 'Self Published',
                'edisi'            => '1',
                'deskripsi_fisik'  => '210 hlm; 21 cm',
                'subjek'           => 'Fiksi',
                'bahasa'           => 'Indonesia',
                'cover'            => 'https://placehold.co/220x340/6a0dad/white?text=Butterflies',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-03-3',
                'judul'            => 'Hana Tara Hata',
                'penulis'          => 'Tere Liye',
                'penerbit'         => 'Gramedia',
                'edisi'            => '2',
                'deskripsi_fisik'  => '320 hlm; 23 cm',
                'subjek'           => 'Fiksi',
                'bahasa'           => 'Indonesia',
                'cover'            => 'https://placehold.co/220x340/4a7c59/white?text=Hana+Tara',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-04-4',
                'judul'            => 'The Herbwitch\'s Apprentice',
                'penulis'          => 'Ireen Chau',
                'penerbit'         => 'Illustrated Edition',
                'edisi'            => '1',
                'deskripsi_fisik'  => '290 hlm; 22 cm',
                'subjek'           => 'Fiksi',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/3a3a8c/white?text=Herbwitch',
                'tersedia'         => false,
            ],
            [
                'isbn'             => '978-602-0000-05-5',
                'judul'            => 'The Alchemist',
                'penulis'          => 'Paulo Coelho',
                'penerbit'         => 'HarperOne',
                'edisi'            => '25th Anniversary',
                'deskripsi_fisik'  => '197 hlm; 21 cm',
                'subjek'           => 'Inspirasi',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/8b7355/white?text=Alchemist',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-06-6',
                'judul'            => 'Normal People',
                'penulis'          => 'Sally Rooney',
                'penerbit'         => 'Faber & Faber',
                'edisi'            => '1',
                'deskripsi_fisik'  => '266 hlm; 21 cm',
                'subjek'           => 'Fiksi',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/e05c2a/white?text=Normal+People',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-07-7',
                'judul'            => 'The Diary of a Young Girl',
                'penulis'          => 'Anne Frank',
                'penerbit'         => 'Doubleday',
                'edisi'            => 'Definitive Edition',
                'deskripsi_fisik'  => '340 hlm; 21 cm',
                'subjek'           => 'Sejarah',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/1a1a1a/white?text=Anne+Frank',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-08-8',
                'judul'            => 'Tuesdays with Morrie',
                'penulis'          => 'Mitch Albom',
                'penerbit'         => 'Doubleday',
                'edisi'            => '1',
                'deskripsi_fisik'  => '192 hlm; 21 cm',
                'subjek'           => 'Inspirasi',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/f5e6c8/333?text=Tuesdays',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-09-9',
                'judul'            => 'The Great Gatsby',
                'penulis'          => 'F. Scott Fitzgerald',
                'penerbit'         => 'Scribner',
                'edisi'            => '1',
                'deskripsi_fisik'  => '180 hlm; 21 cm',
                'subjek'           => 'Fiksi',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/1a3a5c/white?text=Gatsby',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-10-5',
                'judul'            => 'The Kite Runner',
                'penulis'          => 'Khaled Hosseini',
                'penerbit'         => 'Riverhead Books',
                'edisi'            => '1',
                'deskripsi_fisik'  => '371 hlm; 21 cm',
                'subjek'           => 'Fiksi',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/2c2c2c/white?text=Kite+Runner',
                'tersedia'         => false,
            ],
            [
                'isbn'             => '978-602-0000-11-2',
                'judul'            => 'Atomic Habits',
                'penulis'          => 'James Clear',
                'penerbit'         => 'Avery',
                'edisi'            => '1',
                'deskripsi_fisik'  => '320 hlm; 23 cm',
                'subjek'           => 'Self Improvement',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/000000/white?text=Atomic+Habits',
                'tersedia'         => true,
            ],
            [
                'isbn'             => '978-602-0000-12-9',
                'judul'            => 'Rich Dad Poor Dad',
                'penulis'          => 'Robert Kiyosaki',
                'penerbit'         => 'Plata Publishing',
                'edisi'            => '20th Anniversary',
                'deskripsi_fisik'  => '336 hlm; 23 cm',
                'subjek'           => 'Ekonomi',
                'bahasa'           => 'English',
                'cover'            => 'https://placehold.co/220x340/f5c518/333?text=Rich+Dad',
                'tersedia'         => true,
            ],
        ];
    }

    // ── CATEGORIES ─────────────────────────────────────────────────────
    public static function categories(): array
    {
        return [
            ['id' => 'administrasi',  'nama' => 'Administrasi'],
            ['id' => 'agama',         'nama' => 'Agama'],
            ['id' => 'ekonomi',       'nama' => 'Ekonomi'],
            ['id' => 'ensiklopedia',  'nama' => 'Ensiklopedia'],
            ['id' => 'fiksi',         'nama' => 'Fiksi'],
            ['id' => 'humor',         'nama' => 'Humor'],
            ['id' => 'inspirasi',     'nama' => 'Inspirasi'],
            ['id' => 'sejarah',       'nama' => 'Sejarah'],
            ['id' => 'self-improvement', 'nama' => 'Self Improvement'],
            ['id' => 'design',        'nama' => 'Design'],
            ['id' => 'bisnis',        'nama' => 'Business'],
        ];
    }

    // ── HOME CATEGORIES (with cover previews for folder icon) ──────────
    public static function homeCategories(): array
    {
        return [
            [
                'id'     => 'self-improvement',
                'nama'   => 'Self Improvement',
                'covers' => [
                    'https://placehold.co/60x90/000000/white?text=A',
                    'https://placehold.co/60x90/333333/white?text=B',
                    'https://placehold.co/60x90/555555/white?text=C',
                ],
            ],
            [
                'id'     => 'design',
                'nama'   => 'Design',
                'covers' => [
                    'https://placehold.co/60x90/4a90d9/white?text=D',
                    'https://placehold.co/60x90/2c6fad/white?text=E',
                    'https://placehold.co/60x90/1a4f8a/white?text=F',
                ],
            ],
            [
                'id'     => 'bisnis',
                'nama'   => 'Business',
                'covers' => [
                    'https://placehold.co/60x90/1a1a1a/white?text=G',
                    'https://placehold.co/60x90/2d2d2d/white?text=H',
                    'https://placehold.co/60x90/404040/white?text=I',
                ],
            ],
            [
                'id'     => 'ekonomi',
                'nama'   => 'Money/Investing',
                'covers' => [
                    'https://placehold.co/60x90/f5c518/333?text=J',
                    'https://placehold.co/60x90/d4a017/333?text=K',
                    'https://placehold.co/60x90/b8860b/white?text=L',
                ],
            ],
            [
                'id'     => 'fiksi',
                'nama'   => 'Fiction',
                'covers' => [
                    'https://placehold.co/60x90/cc0000/white?text=M',
                    'https://placehold.co/60x90/8b0000/white?text=N',
                    'https://placehold.co/60x90/6a0dad/white?text=O',
                ],
            ],
        ];
    }

    // ── LOANS ──────────────────────────────────────────────────────────
    public static function loans(): array
    {
        return [
            [
                'id'           => 'TRX-001',
                'nis'          => '14146',
                'nama_siswa'   => 'Altaf Azka Aviantara',
                'kelas'        => 'XII RPL 1',
                'isbn'         => '978-602-0000-01-1',
                'judul_buku'   => 'Perempuan di Titik Nol',
                'cover_buku'   => 'https://placehold.co/60x90/cc0000/white?text=P',
                'waktu_pinjam' => '2026-08-10 08:00:00',
                'batas_waktu'  => '2026-08-24 08:00:00',
                'status'       => 'aktif',
            ],
            [
                'id'           => 'TRX-002',
                'nis'          => '14156',
                'nama_siswa'   => 'Gazhy Arkana Pramudito',
                'kelas'        => 'XII RPL 1',
                'isbn'         => '978-602-0000-05-5',
                'judul_buku'   => 'The Alchemist',
                'cover_buku'   => 'https://placehold.co/60x90/8b7355/white?text=A',
                'waktu_pinjam' => '2026-08-01 09:00:00',
                'batas_waktu'  => '2026-08-15 09:00:00',
                'status'       => 'terlambat',
            ],
        ];
    }

    // ── HELPER: find book by ISBN ───────────────────────────────────────
    public static function findBook(string $isbn): ?array
    {
        return collect(self::books())->firstWhere('isbn', $isbn);
    }

    // ── HELPER: filter books by category ───────────────────────────────
    public static function filterBooks(?string $search, ?string $kategori): array
    {
        return collect(self::books())
            ->when($search, fn($c) => $c->filter(
                fn($b) => str_contains(strtolower($b['judul']), strtolower($search))
                       || str_contains(strtolower($b['penulis']), strtolower($search))
                       || str_contains($b['isbn'], $search)
            ))
            ->when($kategori && $kategori !== 'semua', fn($c) => $c->filter(
                fn($b) => strtolower($b['subjek']) === strtolower($kategori)
            ))
            ->values()
            ->all();
    }
}
```
