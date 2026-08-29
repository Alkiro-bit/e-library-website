@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/pages/admin-dashboard.css') }}">
@endpush

@section('content')
<div class="admin-dashboard">
  {{-- SVG Heading: Dashboard --}}
  <div class="svg-heading-placeholder" style="margin-bottom: 32px;">
    <img src="{{ asset('svg/admin_icons/Dashboard.svg') }}" alt="Dashboard" height="48">
  </div>

  {{-- Stats Row --}}
  <div class="stats-row">
    {{-- Card 1: Total Books --}}
    <div class="stat-card stat-card--primary">
      <div class="stat-card__icon">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
      </div>
      <div class="stat-card__label">Total Books</div>
      <div class="stat-card__number">{{ $totalBooks ?? 0 }}</div>
      <div class="stat-card__subtext">{{ $newBooksMonth ?? 0 }} new books this month</div>
    </div>

    {{-- Card 2: Active User --}}
    <div class="stat-card stat-card--default">
      <div class="stat-card__icon">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
      </div>
      <div class="stat-card__label">Active User</div>
      <div class="stat-card__number">{{ $activeUsers ?? 0 }}</div>
      <div class="stat-card__subtext">{{ $newUsersMonth ?? 0 }} new user this month</div>
    </div>

    {{-- Card 3: Overdue Books --}}
    <div class="stat-card stat-card--default">
      <div class="stat-card__icon">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#141DFE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
      </div>
      <div class="stat-card__label">Overdue Books</div>
      <div class="stat-card__number stat-card__number--highlight">{{ $overdueCount ?? 0 }}</div>
      <div class="stat-card__subtext">{{ $overdueMonth ?? 0 }} overdue books this month</div>
    </div>
  </div>

  {{-- SVG Heading: Recent Loaner --}}
  <div class="svg-heading-placeholder" style="margin-bottom: 24px;">
    <img src="{{ asset('svg/admin_icons/Recent Loaner.svg') }}" alt="Recent Loaner" height="48">
  </div>

  {{-- Recent Loaner Table --}}
  <div class="recent-loaner-table">
    <div class="recent-loaner-header">
      <div class="recent-loaner-col-nis">NIS</div>
      <div class="recent-loaner-col-name">Name</div>
      <div class="recent-loaner-col-class">Class</div>
      <div class="recent-loaner-col-books">Books</div>
      <div class="recent-loaner-col-status">Status</div>
      <div class="recent-loaner-col-menu">Action</div>
    </div>

    @forelse($loans ?? [] as $loan)
      @php
        $badgeClass = match($loan->status) {
          'aktif' => 'badge-loaning',
          'dikembalikan' => 'badge-loaned',
          'terlambat' => 'badge-late',
          default => 'badge-loaning'
        };
      @endphp
      <div class="recent-loaner-row">
        <div class="recent-loaner-col-nis">{{ $loan->anggota->nis ?? '-' }}</div>
        <div class="recent-loaner-col-name">{{ $loan->anggota->nama_lengkap ?? '-' }}</div>
        <div class="recent-loaner-col-class">{{ $loan->anggota->kelas ?? '-' }}</div>
        <div class="recent-loaner-col-books">
          @if($loan->buku && $loan->buku->cover)
            <img src="{{ asset('storage/' . $loan->buku->cover) }}" alt="{{ $loan->buku->judul }}" class="book-thumb" onerror="this.src='{{ asset('images/book-placeholder.png') }}'">
          @else
            <div class="book-thumb-placeholder">📖</div>
          @endif
          <div>
            <div class="book-title">{{ $loan->buku->judul ?? '-' }}</div>
            <div class="book-author">{{ $loan->buku->penulis->nama_penulis ?? ($loan->buku->penulis->nama ?? '-') }}</div>
          </div>
        </div>
        <div class="recent-loaner-col-status">
          <span class="badge {{ $badgeClass }}">{{ ucfirst($loan->status) }}</span>
        </div>
        <div class="recent-loaner-col-menu" x-data="{ open: false }" @click.outside="open = false">
          <button type="button" class="btn-menu-trigger" @click="open = !open">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
              <circle cx="12" cy="5" r="2"></circle>
              <circle cx="12" cy="12" r="2"></circle>
              <circle cx="12" cy="19" r="2"></circle>
            </svg>
          </button>
          <div x-show="open" x-transition class="dropdown-menu" style="display: none;">
            <a href="{{ route('admin.loans.index') }}" class="dropdown-item">View Details</a>
          </div>
        </div>
      </div>
    @empty
      <div class="empty-state">No recent loans found.</div>
    @endforelse
  </div>
</div>
@endsection