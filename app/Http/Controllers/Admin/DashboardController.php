<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalDipinjam'  => Peminjaman::where('status', 'aktif')->count(),
            'totalTerlambat' => Peminjaman::where('status', 'terlambat')->count(),
            'totalBuku'      => Buku::count(),
            'loans'          => Peminjaman::with(['anggota', 'buku'])
                ->whereIn('status', ['aktif', 'terlambat'])
                ->orderBy('batas_waktu')
                ->get(),
        ]);
    }
}