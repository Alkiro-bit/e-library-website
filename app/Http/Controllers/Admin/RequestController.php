<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\LoanVerificationService;

class RequestController extends Controller
{
    public function __construct(private LoanVerificationService $service) {}

    public function index()
    {
        $requests = Peminjaman::with(['anggota', 'buku'])
            ->orderByDesc('waktu_pengajuan')
            ->paginate(10);

        return view('admin.requests.index', [
            'requests' => $requests,
        ]);
    }

    public function approve(string $id)
    {
        try {
            $this->service->approve($id);
            return redirect()->route('admin.requests.index')
                ->with('success', 'Pengajuan disetujui.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(string $id)
    {
        try {
            $this->service->reject($id);
            return redirect()->route('admin.requests.index')
                ->with('success', 'Pengajuan ditolak.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function return(string $id)
    {
        try {
            $this->service->confirmReturn($id);
            return redirect()->route('admin.requests.index')
                ->with('success', 'Buku berhasil dikembalikan.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}