{{-- resources/views/admin/requests/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Pengajuan Peminjaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/admin-requests.css') }}">
@endpush

@section('content')

<div class="admin-requests-page">
  <div class="page-header">
    <h1 class="page-title">Pengajuan Peminjaman</h1>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
  @endif

  <div class="table-wrapper">
    <table class="requests-table">
      <thead>
        <tr>
          <th>ID Transaksi</th>
          <th>Anggota</th>
          <th>Buku</th>
          <th>Tanggal Pengajuan</th>
          <th>Batas Waktu</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($requests as $request)
          <tr>
            <td>{{ $request->id_transaksi }}</td>
            <td>
              <div class="anggota-info">
                <strong>{{ $request->anggota->nama_lengkap }}</strong>
                <small>{{ $request->anggota->nis }}</small>
              </div>
            </td>
            <td>
              <div class="buku-info">
                <strong>{{ $request->buku->judul }}</strong>
                <small>ISBN: {{ $request->buku->isbn }}</small>
              </div>
            </td>
            <td>{{ $request->waktu_pengajuan->format('d M Y H:i') }}</td>
            <td>{{ $request->batas_waktu ? $request->batas_waktu->format('d M Y') : '-' }}</td>
            <td>
              <x-status-badge :status="$request->status" />
            </td>
            <td>
              <div class="action-buttons">
                @if($request->status === 'menunggu')
                  <form action="{{ route('admin.requests.approve', $request->id_transaksi) }}" method="POST" class="inline-form">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui pengajuan ini?')">Setujui</button>
                  </form>
                  <form action="{{ route('admin.requests.reject', $request->id_transaksi) }}" method="POST" class="inline-form">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak pengajuan ini?')">Tolak</button>
                  </form>
                @elseif(in_array($request->status, ['menunggu_kembali', 'aktif', 'terlambat']))
                  <form action="{{ route('admin.requests.return', $request->id_transaksi) }}" method="POST" class="inline-form">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Tandai buku ini sebagai dikembalikan?')">Konfirmasi Kembali</button>
                  </form>
                @else
                  <span class="text-muted">—</span>
                @endif
              </div>
            </td          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center">Belum ada pengajuan peminjaman.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  {{ $requests->links() }}

</div>
@endsection