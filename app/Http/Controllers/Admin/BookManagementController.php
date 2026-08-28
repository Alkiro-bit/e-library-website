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
            'books' => Buku::with(['penulis', 'penerbit', 'jenis'])->paginate(12),
        ]);
    }

    public function create()
    {
        return view('admin.books.create', [
            'categories' => Jenis::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn'             => ['required', 'string', 'max:30', 'unique:buku,isbn'],
            'judul'            => ['required', 'string', 'max:255'],
            'cover'            => ['required', 'string', 'max:500'],
            'edisi'            => ['nullable', 'string', 'max:100'],
            'deskripsi_fisik'  => ['nullable', 'string', 'max:255'],
            'bahasa'           => ['nullable', 'string', 'max:50'],
            'id_jenis'         => ['required', 'exists:jenis,id_jenis'],
            'id_penulis'       => ['required', 'exists:penulis,id_penulis'],
            'id_penerbit'      => ['required', 'exists:penerbit,id_penerbit'],
        ]);

        Buku::create($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(string $isbn)
    {
        $book = Buku::findOrFail($isbn);

        return view('admin.books.edit', [
            'book'       => $book,
            'categories' => Jenis::all(),
        ]);
    }

    public function update(Request $request, string $isbn)
    {
        $book = Buku::findOrFail($isbn);

        $validated = $request->validate([
            'judul'            => ['required', 'string', 'max:255'],
            'cover'            => ['required', 'string', 'max:500'],
            'edisi'            => ['nullable', 'string', 'max:100'],
            'deskripsi_fisik'  => ['nullable', 'string', 'max:255'],
            'bahasa'           => ['nullable', 'string', 'max:50'],
            'id_jenis'         => ['required', 'exists:jenis,id_jenis'],
            'id_penulis'       => ['required', 'exists:penulis,id_penulis'],
            'id_penerbit'      => ['required', 'exists:penerbit,id_penerbit'],
            'tersedia'         => ['boolean'],
        ]);

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(string $isbn)
    {
        $book = Buku::findOrFail($isbn);
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}