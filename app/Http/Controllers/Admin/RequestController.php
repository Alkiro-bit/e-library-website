<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RequestController extends Controller
{
    public function index()
    {
        $requests = Peminjaman::with(['anggota', 'buku'])
            ->orderByDesc('waktu_pengajuan')
            ->paginate(15);

        return view('admin.requests.index', [
            'requests' => $requests,
        ]);
    }

    public function approve(string $id)
    {
        $loan = Peminjaman::findOrFail($id);

        if ($loan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan tidak bisa disetujui.');
        }

        $loan->update([
            'status'      => 'aktif',
            'id_pegawai'  => Auth::guard('pegawai')->user()->id_pegawai,
            'batas_waktu' => Carbon::now()->addDays($loan->durasi_hari),
        ]);

        $loan->buku->update(['tersedia' => false]);

        return redirect()->route('admin.requests.index')
            ->with('success', 'Pengajuan disetujui.');
    }

    public function reject(string $id)
    {
        $loan = Peminjaman::findOrFail($id);

        if ($loan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan tidak bisa ditolak.');
        }

        $loan->update(['status' => 'ditolak']);

        return redirect()->route('admin.requests.index')
            ->with('success', 'Pengajuan ditolak.');
    }

    public function return(string $id)
    {
        $loan = Peminjaman::findOrFail($id);

        if (!in_array($loan->status, ['menunggu_kembali', 'aktif', 'terlambat'])) {
            return back()->with('error', 'Buku tidak bisa dikembalikan.');
        }

        $loan->update(['status' => 'dikembalikan']);

        $loan->buku->update(['tersedia' => true]);

        return redirect()->route('admin.requests.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}