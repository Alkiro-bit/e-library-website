<?php

// app/Http/Controllers/Student/BookController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\DummyDataService;

class BookController extends Controller
{
    public function index()
    {
        return view('student.books.index');
    }

    public function show(string $isbn)
    {
        $book = DummyDataService::findBook($isbn);
        abort_if(!$book, 404);

        return view('student.books.show', compact('book'));
    }
}
