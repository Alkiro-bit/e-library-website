<?php

// app/Http/Controllers/Student/LoanController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\DummyDataService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function create(string $isbn)
    {
        $book = DummyDataService::findBook($isbn);
        abort_if(!$book, 404);

        return view('student.loans.create', [
            'book' => $book,
            'user' => session('user'),
        ]);
    }

    public function store(Request $request)
    {
        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan petugas.');
    }

    public function index()
    {
        $nis  = session('user.id');
        $mine = collect(DummyDataService::loans())->where('nis', $nis)->values();

        return view('student.loans.index', [
            'activeLoans'  => $mine->whereIn('status', ['aktif', 'menunggu', 'terlambat'])->values(),
            'historyLoans' => $mine->whereNotIn('status', ['aktif', 'menunggu', 'terlambat'])->values(),
        ]);
    }
}
