<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Jenis;

class HomeController extends Controller
{
    public function index()
    {
        $categoryIds = ['JNS-005', 'JNS-007', 'JNS-008', 'JNS-003'];
        $categories = Jenis::query()
            ->whereIn('id_jenis', $categoryIds)
            ->get()
            ->keyBy('id_jenis');
        $booksByCategory = Buku::query()
            ->whereIn('id_jenis', $categoryIds)
            ->orderByDesc('tersedia')
            ->orderBy('judul')
            ->get()
            ->groupBy('id_jenis');

        $homeCategories = collect($categoryIds)
            ->map(function (string $categoryId) use ($categories, $booksByCategory) {
                $category = $categories->get($categoryId);
                $books = $booksByCategory->get($categoryId, collect());

                if (! $category || $books->isEmpty()) {
                    return null;
                }

                return [
                    'id' => $category->id_jenis,
                    'nama' => $category->nama_jenis,
                    'covers' => $books->take(3)
                        ->map(fn (Buku $book) => $book->cover_url)
                        ->values()
                        ->all(),
                ];
            })
            ->filter()
            ->values()
            ->all();

        return view('student.home', [
            'recommendedBooks' => Buku::tersedia()->get()->toArray(),
            'homeCategories'   => $homeCategories,
        ]);
    }
}
