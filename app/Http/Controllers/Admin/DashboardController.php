<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Anggota;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBooks'    => Buku::count(),
            'activeUsers'   => Anggota::count(), // assuming all members active
            'newUsersMonth' => Anggota::whereMonth('created_at', now()->month)->count(),
            'overdueCount'  => Peminjaman::where('status', 'terlambat')->count(),
            'newBooksMonth' => Buku::whereMonth('created_at', now()->month)->count(),
            'overdueMonth'  => Peminjaman::where('status', 'terlambat')->whereMonth('updated_at', now()->month)->count(),
            'loans'         => Peminjaman::with(['anggota', 'buku.penulis'])
                ->whereIn('status', ['aktif', 'terlambat'])
                ->orderBy('batas_waktu')
                ->get(),
        ]);
    }
}