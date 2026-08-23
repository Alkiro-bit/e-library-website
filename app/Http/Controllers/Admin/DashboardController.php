<?php

// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DummyDataService;

class DashboardController extends Controller
{
    public function index()
    {
        $loans = DummyDataService::loans();

        return view('admin.dashboard', [
            'totalDipinjam'  => count(array_filter($loans, fn($l) => $l['status'] === 'aktif')),
            'totalTerlambat' => count(array_filter($loans, fn($l) => $l['status'] === 'terlambat')),
            'totalBuku'      => count(DummyDataService::books()),
            'loans'          => $loans,
        ]);
    }
}
