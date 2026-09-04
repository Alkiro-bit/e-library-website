<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Jenis;
use Illuminate\Http\Request;

class BookManagementController extends Controller
{
    public function index()
    {
        return view('admin.books.index', [
            'newBooks'   => Buku::orderByDesc('created_at')->limit(8)->get(),
            'recentAdds' => Buku::with(['jenis'])->orderByDesc('created_at')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.books.create', [
            'jenisList' => Jenis::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn'             => ['required', 'string', 'max:30', 'unique:buku,isbn'],
            'judul'            => ['required', 'string', 'max:255'],
            'cover'            => ['nullable', 'string', 'max:500'],
            'edisi'            => ['nullable', 'string', 'max:100'],
            'deskripsi_fisik'  => ['nullable', 'string', 'max:255'],
            'bahasa'           => ['nullable', 'string', 'max:50'],
            'id_jenis'         => ['required', 'exists:jenis,id_jenis'],
            'penulis'          => ['required', 'string', 'max:255'],
            'penerbit'         => ['required', 'string', 'max:255'],
        ]);

        Buku::create($validated);

        return redirect()->route('admin.books.index')->with('success', true);
    }

    public function edit(string $isbn)
    {
        $book = Buku::findOrFail($isbn);

        return view('admin.books.edit', [
            'book'      => $book,
            'jenisList' => Jenis::all(),
        ]);
    }

    public function update(Request $request, string $isbn)
    {
        $book = Buku::findOrFail($isbn);

        $validated = $request->validate([
            'judul'            => ['required', 'string', 'max:255'],
            'cover'            => ['nullable', 'string', 'max:500'],
            'edisi'            => ['nullable', 'string', 'max:100'],
            'deskripsi_fisik'  => ['nullable', 'string', 'max:255'],
            'bahasa'           => ['nullable', 'string', 'max:50'],
            'id_jenis'         => ['required', 'exists:jenis,id_jenis'],
            'penulis'          => ['required', 'string', 'max:255'],
            'penerbit'         => ['required', 'string', 'max:255'],
            'tersedia'         => ['boolean'],
        ]);

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('success', true);
    }

    public function destroy(string $isbn)
    {
        $book = Buku::findOrFail($isbn);
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', true);
    }
}
