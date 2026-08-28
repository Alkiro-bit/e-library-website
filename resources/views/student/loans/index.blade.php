{{-- resources/views/student/loans/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Status Peminjaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/loan-status.css') }}">
@endpush

@section('content')

<div class="loan-status-page">

  {{-- Page Heading SVG --}}
  <div class="svg-heading-placeholder" style="margin-bottom: 24px;">
    <img src="{{ asset('svg/heading_your_loan.svg') }}" alt="Your Loan" style="height: 48px;">
  </div>

  {{-- Loan table card --}}
  <div class="loan-table-card">
    {{-- Table header --}}
    <div class="loan-table-header">
      <div class="loan-col-book">Book</div>
      <div class="loan-col-period">Period</div>
      <div class="loan-col-status">Status</div>
    </div>

    {{-- Table rows --}}
    @forelse($loans as $loan)
      <div class="loan-table-row">
        {{-- Book column --}}
        <div class="loan-col-book loan-book-cell">
          <img src="{{ $loan->buku->cover }}" alt="{{ $loan->buku->judul }}" class="loan-book-thumb">
          <div>
            <div class="loan-book-info-title">{{ $loan->buku->judul }}</div>
            <div class="loan-book-info-author">{{ $loan->buku->penulis->nama_penulis }}</div>
          </div>
        </div>

        {{-- Period column --}}
        <div class="loan-col-period loan-period-cell">
          @if($loan->status === 'menunggu')
            <span style="color: var(--color-muted);">Menunggu persetujuan</span>
          @elseif($loan->batas_waktu)
            {{ \Carbon\Carbon::parse($loan->waktu_pengajuan)->format('d M Y') }} - {{ \Carbon\Carbon::parse($loan->batas_waktu)->format('d M Y') }}
          @else
            -
          @endif
        </div>

        {{-- Status column --}}
        <div class="loan-col-status loan-status-cell">
          @php
            $statusClass = match($loan->status) {
              'menunggu' => 'loan-badge--pending',
              'aktif' => 'loan-badge--loaning',
              'terlambat' => 'loan-badge--late',
              'dikembalikan' => 'loan-badge--returned',
              'ditolak' => 'loan-badge--rejected',
              default => 'loan-badge--pending'
            };
            $statusLabel = match($loan->status) {
              'menunggu' => 'Pending',
              'aktif' => 'Loaning',
              'terlambat' => 'Late',
              'dikembalikan' => 'Returned',
              'ditolak' => 'Rejected',
              default => ucfirst($loan->status)
            };
          @endphp
          <span class="loan-badge {{ $statusClass }}">{{ $statusLabel }}</span>
          <button type="button" class="loan-menu-btn" @click="$dispatch('toggle-qr-{{ $loan->id_transaksi }}')">≡</button>
        </div>
      </div>
    @empty
      <p class="loan-empty">Belum ada peminjaman</p>
    @endforelse
  </div>

</div>
@endsection

@push('scripts')
<script>
  // Dropdown menu for QR code
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.loan-menu-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const loanId = e.target.closest('.loan-table-row')?.querySelector('[data-loan-id]')?.dataset.loanId;
        // Simple alert for now - can be enhanced with dropdown
        alert('QR Code untuk transaksi ' + (loanId || 'unknown') + ' - fitur dropdown akan ditambahkan');
      });
    });
  });
</script>
@endpush