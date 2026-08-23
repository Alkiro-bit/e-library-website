<?php

// app/Http/Controllers/Admin/RequestController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DummyDataService;

class RequestController extends Controller
{
    public function index()
    {
        $pending = array_filter(
            DummyDataService::loans(),
            fn($l) => $l['status'] === 'menunggu'
        );

        return view('admin.requests.index', [
            'requests' => array_values($pending),
        ]);
    }

    public function approve(string $id)
    {
        return redirect()
            ->route('admin.requests.index')
            ->with('success', "Pengajuan {$id} disetujui.");
    }

    public function reject(string $id)
    {
        return redirect()
            ->route('admin.requests.index')
            ->with('success', "Pengajuan {$id} ditolak.");
    }
}
