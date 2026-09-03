<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Buku::with(['penulis', 'penerbit', 'jenis'])
            ->search($request->get('search'))
            ->byKategori($request->get('kategori'))
            ->paginate(12);

        return view('student.books.index', [
            'books'      => $books,
            'categories' => \App\Models\Jenis::all(),
            'activeKat'  => $request->get('kategori', 'semua'),
            'search'     => $request->get('search', ''),
        ]);
    }

    public function show(string $slug)
    {
        $book = Buku::with(['penulis', 'penerbit', 'jenis'])->where('slug', $slug)->firstOrFail();

        return view('student.books.show', compact('book'));
    }

    public function favorites()
    {
        $books = Buku::with(['penulis', 'jenis'])->get();

        return view('student.books.favorites', compact('books'));
    }
}