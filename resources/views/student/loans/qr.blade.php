{{-- resources/views/student/loans/qr.blade.php --}}
@extends('layouts.app')

@section('title', 'QR Code Peminjaman')

@push('styles')
<style>
.qr-page { max-width: 480px; margin: 0 auto; padding: var(--space-xl); text-align: center; }
.qr-code { margin: var(--space-xl) 0; }
.qr-code svg { max-width: 200px; height: auto; }
.qr-kode { font-family: monospace; font-size: var(--text-lg); font-weight: 600; color: var(--color-text); margin-bottom: var(--space-lg); }
.qr-info { background: var(--color-surface); padding: var(--space-lg); border-radius: var(--radius-md); margin-bottom: var(--space-lg); text-align: left; }
.qr-info p { margin: var(--space-sm) 0; }
.qr-info strong { color: var(--color-text); }
.qr-instruction { color: var(--color-muted); font-size: var(--text-sm); margin-bottom: var(--space-xl); }
.btn-back { display: inline-block; padding: var(--space-sm) var(--space-xl); background: var(--color-primary); color: #fff; border-radius: var(--radius-pill); font-weight: 600; }
.btn-back:hover { opacity: 0.9; }
</style>
@endpush

@section('content')
<div class="qr-page">
  <h1 style="margin-bottom: var(--space-sm);">Pengajuan Berhasil</h1>
  <p style="color: var(--color-muted); margin-bottom: var(--space-xl);">Kode peminjaman Anda telah dibuat</p>

  <div class="qr-code">
    {!! $qr !!}
  </div>

  <p class="qr-kode">{{ $peminjaman->kode_unik }}</p>

  <div class="qr-info">
    <p><strong>Judul Buku:</strong> {{ $peminjaman->buku->judul }}</p>
    <p><strong>Durasi Pinjam:</strong> {{ $peminjaman->durasi_hari }} hari</p>
    <p><strong>Status:</strong> {{ ucfirst($peminjaman->status) }}</p>
    <p><strong>Waktu Pengajuan:</strong> {{ $peminjaman->waktu_pengajuan->format('d/m/Y H:i') }}</p>
  </div>

  <p class="qr-instruction">Tunjukkan kode ini ke petugas perpustakaan saat mengambil buku.</p>

  <a href="{{ route('loans.index') }}" class="btn-back">Lihat Status Peminjaman</a>
</div>
@endsection