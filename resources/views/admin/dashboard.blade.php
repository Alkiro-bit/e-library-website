@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/pages/admin-dashboard.css') }}">
@endpush

@section('content')
<div class="admin-dashboard">
  {{-- SVG Heading: Dashboard --}}
  <div class="svg-heading-placeholder" style="width: 220px; height: 80px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
    <img src="{{ asset('svg/admin_icons/Dashboard.svg') }}" alt="Dashboard" style="width: 100%; height: 100%; object-fit: contain;">
  </div>

  {{-- Stats Row --}}
  <div class="stats-row">
    {{-- Card 1: Total Books --}}
    <div class="stat-card stat-card--primary">
      <div class="stat-card__icon">
        <img src="{{ asset('svg/admin_icons/stats/books.svg') }}" alt="Books">
      </div>
      <div class="stat-card__label">Total Books</div>
      <div class="stat-card__number">{{ $totalBooks ?? 0 }}</div>
      <div class="stat-card__subtext">{{ $newBooksMonth ?? 0 }} new books this month</div>
    </div>

    {{-- Card 2: Active User --}}
    <div class="stat-card stat-card--default">
      <div class="stat-card__icon">
        <img src="{{ asset('svg/admin_icons/stats/user.svg') }}" alt="User">
      </div>
      <div class="stat-card__label">Active User</div>
      <div class="stat-card__number">{{ $activeUsers ?? 0 }}</div>
      <div class="stat-card__subtext">{{ $newUsersMonth ?? 0 }} new user this month</div>
    </div>

    {{-- Card 3: Overdue Books --}}
    <div class="stat-card stat-card--default">
      <div class="stat-card__icon">
        <img src="{{ asset('svg/admin_icons/stats/overdue.svg') }}" alt="Overdue">
      </div>
      <div class="stat-card__label">Overdue Books</div>
      <div class="stat-card__number stat-card__number--highlight">{{ $overdueCount ?? 0 }}</div>
      <div class="stat-card__subtext">{{ $overdueMonth ?? 0 }} overdue books this month</div>
    </div>
  </div>

  {{-- SVG Heading: Recent Loaner --}}
  <div class="svg-heading-placeholder" style="width: 220px; height: 80px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
    <img src="{{ asset('svg/admin_icons/Recent Loaner.svg') }}" alt="Recent Loaner" style="width: 100%; height: 100%; object-fit: contain;">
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
            @php
              $coverUrl = str_starts_with($loan->buku->cover, 'http') ? $loan->buku->cover : asset('storage/' . $loan->buku->cover);
            @endphp
            <img src="{{ $coverUrl }}" alt="{{ $loan->buku->judul }}" class="book-thumb" onerror="this.src='{{ asset('images/book-placeholder.png') }}'">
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
