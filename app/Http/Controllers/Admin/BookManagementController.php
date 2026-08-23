<?php

// app/Http/Controllers/Admin/BookManagementController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DummyDataService;
use Illuminate\Http\Request;

class BookManagementController extends Controller
{
    public function index()
    {
        return view('admin.books.index', [
            'books' => DummyDataService::books(),
        ]);
    }

    public function create()
    {
        return view('admin.books.create', [
            'categories' => DummyDataService::categories(),
        ]);
    }

    public function store(Request $request)
    {
        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(string $isbn)
    {
        $book = DummyDataService::findBook($isbn);
        abort_if(!$book, 404);

        return view('admin.books.edit', [
            'book'       => $book,
            'categories' => DummyDataService::categories(),
        ]);
    }

    public function update(Request $request, string $isbn)
    {
        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(string $isbn)
    {
        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
