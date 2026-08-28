{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/admin-dashboard.css') }}">
@endpush

@section('content')

<div class="admin-dashboard">
  <div class="dashboard-header">
    <h1 class="dashboard-title">ADMIN BERHASIL LOGIN</h1>
    <p class="dashboard-subtitle">Selamat datang di panel administrasi e-LiBraRy</p>
  </div>

  <div class="dashboard-stats">
    <div class="stat-card">
      <div class="stat-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
      </div>
      <div class="stat-info">
        <p class="stat-value">{{ $totalDipinjam }}</p>
        <p class="stat-label">Total Dipinjam</p>
      </div>
    </div>

    <div class="stat-card warning">
      <div class="stat-icon warning">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
      </div>
      <div class="stat-info">
        <p class="stat-value">{{ $totalTerlambat }}</p>
        <p class="stat-label">Total Terlambat</p>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
      </div>
      <div class="stat-info">
        <p class="stat-value">{{ $totalBuku }}</p>
        <p class="stat-label">Total Buku</p>
      </div>
    </div>
  </div>

  <div class="loan-table-section">
    <div class="section-header">
      <h2>Pinjaman Aktif & Terlambat</h2>
    </div>

    <div class="loan-table-container">
      @if($loans->count() > 0)
        <table class="loan-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Kelas</th>
              <th>Judul Buku</th>
              <th>Batas Kembali</th>
              <th>Sisa Waktu</th>
              <th>Status</th>
            </thead>
          </thead>
          <tbody>
            @foreach($loans as $loan)
              <tr class="{{ $loan->is_terlambat ? 'overdue' : '' }}">
                <td>{{ $loan->anggota->nama_lengkap }}</td>
                <td>{{ $loan->anggota->kelas }}</td>
                <td>{{ $loan->buku->judul }}</td>
                <td>{{ $loan->batas_waktu ? \Carbon\Carbon::parse($loan->batas_waktu)->format('d M Y H:i') : '-' }}</td>
                <td>
                  <span class="countdown" data-deadline="{{ $loan->batas_waktu ? $loan->batas_waktu->toISOString() : '' }}">
                    {{ $loan->batas_waktu ? \Carbon\Carbon::parse($loan->batas_waktu)->diffForHumans() : '-' }}
                  </span>
                </td>
                <td>
                  <span class="status-badge {{ $loan->status === 'terlambat' ? 'late' : ($loan->status === 'aktif' ? 'active' : 'pending') }}">
                    {{ ucfirst($loan->status) }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <div class="empty-state">
          <p>Tidak ada pinjaman aktif atau terlambat</p>
        </div>
      @endif
    </div>
  </div>

  @push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Countdown timers for active loans
      document.querySelectorAll('.countdown[data-deadline]').forEach(el => {
        const deadline = new Date(el.dataset.deadline);
        if (isNaN(deadline.getTime())) return;
        
        const update = () => {
          const diff = deadline - new Date();
          if (diff <= 0) {
            el.textContent = 'Waktu habis';
            el.classList.add('expired');
            return;
          }
          const days = Math.floor(diff / 86400000);
          const hours = Math.floor((diff % 86400000) / 3600000);
          const mins = Math.floor((diff % 3600000) / 60000);
          el.textContent = days > 0 ? `${days}h ${hours}j ${mins}m` : `${hours}j ${mins}m`;
        };
        update();
        setInterval(update, 60000);
      });

      // Highlight overdue rows
      document.querySelectorAll('tr.overdue').forEach(row => {
        row.style.backgroundColor = '#fff5f5';
      });
    });
  </script>
  @endpush
@endsection