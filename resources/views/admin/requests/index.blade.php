{{-- resources/views/admin/requests/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Recent Loans')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/admin-requests.css') }}">
@endpush

@section('content')

<div class="admin-requests-page" x-data="verifyKode()">

  <div class="page-header">
    <div class="svg-heading-placeholder">
      <img src="{{ asset('svg/admin_icons/requests-page/Recent Loans.svg') }}" alt="Recent Loans" class="page-title-svg">
    </div>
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
          <th style="width: 25%;">User</th>
          <th style="width: 30%;">Book</th>
          <th style="width: 25%;">
            <div class="th-filter-wrapper" x-data="{ open: false }">
              <button type="button" class="th-filter-btn" @click="open = !open" @click.outside="open = false">
                <span>Period</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
              </button>
              <div class="th-filter-dropdown" x-show="open" x-cloak x-transition>
                <a href="{{ request()->fullUrlWithQuery(['period' => 'newest']) }}" class="th-filter-item {{ ($currentPeriod ?? 'newest') === 'newest' ? 'active' : '' }}">
                  Newest
                </a>
                <a href="{{ request()->fullUrlWithQuery(['period' => 'oldest']) }}" class="th-filter-item {{ ($currentPeriod ?? '') === 'oldest' ? 'active' : '' }}">
                  Oldest
                </a>
              </div>
            </div>
          </th>
          <th style="width: 15%;">
            <div class="th-filter-wrapper" x-data="{ open: false }">
              <button type="button" class="th-filter-btn" @click="open = !open" @click.outside="open = false">
                <span>Status</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
              </button>
              <div class="th-filter-dropdown" x-show="open" x-cloak x-transition>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}" class="th-filter-item {{ ($currentStatus ?? 'all') === 'all' ? 'active' : '' }}">
                  All Status
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu']) }}" class="th-filter-item {{ ($currentStatus ?? '') === 'menunggu' ? 'active' : '' }}">
                  Pending
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'aktif']) }}" class="th-filter-item {{ ($currentStatus ?? '') === 'aktif' ? 'active' : '' }}">
                  Loaning
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'terlambat']) }}" class="th-filter-item {{ ($currentStatus ?? '') === 'terlambat' ? 'active' : '' }}">
                  Overdue
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu_kembali']) }}" class="th-filter-item {{ ($currentStatus ?? '') === 'menunggu_kembali' ? 'active' : '' }}">
                  Return Requested
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'dikembalikan']) }}" class="th-filter-item {{ ($currentStatus ?? '') === 'dikembalikan' ? 'active' : '' }}">
                  Returned
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak']) }}" class="th-filter-item {{ ($currentStatus ?? '') === 'ditolak' ? 'active' : '' }}">
                  Rejected
                </a>
              </div>
            </div>
          </th>
          <th style="width: 50px;"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($requests as $request)
          @php
            $statusMap = [
              'menunggu' => ['label' => 'Pending', 'bg' => '#FFFBEB', 'color' => '#D97706'],
              'aktif' => ['label' => 'Loaning', 'bg' => '#FFF3E0', 'color' => '#FF8400'],
              'terlambat' => ['label' => 'Overdue', 'bg' => '#FFEBEE', 'color' => '#FF0034'],
              'menunggu_kembali' => ['label' => 'Return Requested', 'bg' => '#F3E5F5', 'color' => '#8B5CF6'],
              'dikembalikan' => ['label' => 'Returned', 'bg' => '#F3F4F6', 'color' => '#6B7280'],
              'ditolak' => ['label' => 'Rejected', 'bg' => '#FFEBEE', 'color' => '#B71C1C'],
              'disetujui' => ['label' => 'Approved', 'bg' => '#E8F5E9', 'color' => '#00C853'],
            ];
            $s = $statusMap[$request->status] ?? ['label' => ucfirst($request->status), 'bg' => '#F3F4F6', 'color' => '#6B7280'];
          @endphp
          <tr>
            <td>
              <div class="user-info">
                <div class="user-avatar">{{ $request->anggota->inisial }}</div>
                <div class="user-details">
                  <strong>{{ $request->anggota->nama_lengkap }}</strong>
                  <small>{{ $request->anggota->nis }}</small>
                </div>
              </div>
            </td>
            <td>
              <div class="book-info">
                <img src="{{ $request->buku->cover_url }}" alt="cover" class="book-cover">
                <div class="book-details">
                  <strong>{{ $request->buku->judul }}</strong>
                  <small>{{ $request->buku->penulis ?? '-' }}</small>
                </div>
              </div>
            </td>
            <td>
              <div class="period-info">
                <span>{{ $request->waktu_pengajuan->format('d M Y') }}</span>
                <span class="period-sep">-</span>
                <span>{{ $request->batas_waktu ? $request->batas_waktu->format('d M Y') : '-' }}</span>
              </div>
            </td>
            <td>
              <span class="status-badge" style="background: {{ $s['bg'] }}; color: {{ $s['color'] }};">{{ $s['label'] }}</span>
            </td>
            <td>
              <div class="menu-wrapper" x-data="{ open: false }">
                <button class="menu-btn" @click="open = !open" @click.outside="open = false">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="5" r="2"/>
                    <circle cx="12" cy="12" r="2"/>
                    <circle cx="12" cy="19" r="2"/>
                  </svg>
                </button>
                <div class="menu-dropdown" x-show="open" x-cloak x-transition>
                  <button class="menu-item" @click="verifyOpen = true; loadLoanByTransaksi('{{ $request->id_transaksi }}'); open = false">
                    View Detail
                  </button>
                </div>
              </div>
            </td>
          </tr>
        @empty
          <tr class="empty-row">
            <td colspan="5" class="text-center empty-state-cell">No loan requests found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <button class="floating-scan-btn" @click="verifyOpen = true; $nextTick(() => $refs.kodeInput?.focus())">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M3 7V5a2 2 0 0 1 2-2h2"/>
      <path d="M17 3h2a2 2 0 0 1 2 2v2"/>
      <path d="M21 17v2a2 2 0 0 1-2 2h-2"/>
      <path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
      <line x1="7" y1="12" x2="17" y2="12"/>
    </svg>
    Scan Book
  </button>

  {{-- Verifikasi Kode Modal --}}
  <div class="verify-overlay" x-show="verifyOpen" x-cloak @keydown.escape.window="if(verifyOpen) { verifyOpen = false; resetModal(); }">
    <div class="verify-modal" @click.outside="verifyOpen = false; resetModal()">

      {{-- Step 1: Input Kode --}}
      <div x-show="!loan" class="verify-step">
        <div class="verify-header">
          <h2>Verify Loan Code</h2>
          <p>Scan QR or type unique code</p>
        </div>
        <form @submit.prevent="submitKode()" class="verify-form">
          <input
            type="text"
            x-ref="kodeInput"
            x-model="kodeInput"
            placeholder="Type or scan code..."
            class="verify-input"
            maxlength="20"
            autocomplete="off"
            @input="error = ''"
          >
          <div x-show="error" class="verify-error" x-text="error"></div>
          <div class="verify-actions">
            <button type="button" class="btn btn-secondary" @click="verifyOpen = false; resetModal()">Cancel</button>
            <button type="submit" class="btn btn-primary" :disabled="loading || !kodeInput">
              <span x-show="!loading">Verify</span>
              <span x-show="loading">Loading...</span>
            </button>
          </div>
        </form>
      </div>

      {{-- Step 2: Detail Loan + Action --}}
      <div x-show="loan" class="verify-step" x-cloak>
        <div class="verify-header">
          <h2>Loan Details</h2>
          <p>Code: <strong x-text="loan?.kode_unik"></strong></p>
        </div>

        <div class="verify-details">
          <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value" x-text="loan?.status_label"></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Member</span>
            <span class="detail-value" x-text="loan?.anggota_nama + ' (' + loan?.anggota_nis + ')'"></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Book</span>
            <span class="detail-value" x-text="loan?.buku_judul"></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Duration</span>
            <span class="detail-value" x-text="loan?.durasi_hari + ' days'"></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Requested</span>
            <span class="detail-value" x-text="loan?.waktu_pengajuan"></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Due Date</span>
            <span class="detail-value" x-text="loan?.batas_waktu || '—'"></span>
          </div>
        </div>

        <div class="verify-actions">
          <button type="button" class="btn btn-secondary" @click="verifyOpen = false; resetModal()">Close</button>

          <button x-show="loan?.can_approve" type="button" class="btn btn-success" :disabled="actionLoading" @click="actionLoan('approve')">
            Approve
          </button>
          <button x-show="loan?.can_approve" type="button" class="btn btn-danger" :disabled="actionLoading" @click="actionLoan('reject')">
            Reject
          </button>
          <button x-show="loan?.can_return" type="button" class="btn btn-primary" :disabled="actionLoading" @click="actionLoan('return')">
            Confirm Return
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- Toast Error --}}
  <div class="toast toast-error" x-show="error && !verifyOpen" x-cloak x-text="error" x-transition></div>

  {{-- Pagination --}}
  <div class="pagination-wrapper">
    <nav class="pagination-nav">
      @if($requests->onFirstPage())
        <span class="page-btn page-btn--disabled">&laquo;</span>
      @else
        <a href="{{ $requests->previousPageUrl() }}" class="page-btn">&laquo;</a>
      @endif

      @for($i = 1; $i <= $requests->lastPage(); $i++)
        @if($i == $requests->currentPage())
          <span class="page-btn page-btn--active">{{ $i }}</span>
        @else
          <a href="{{ $requests->url($i) }}" class="page-btn">{{ $i }}</a>
        @endif
      @endfor

      @if($requests->hasMorePages())
        <a href="{{ $requests->nextPageUrl() }}" class="page-btn">&raquo;</a>
      @else
        <span class="page-btn page-btn--disabled">&raquo;</span>
      @endif
    </nav>
  </div>

</div>

<script>
function verifyKode() {
  return {
    verifyOpen: false,
    kodeInput: '',
    loan: null,
    error: '',
    loading: false,
    actionLoading: false,
    action: null,

    submitKode() {
      if (!this.kodeInput.trim()) return;
      this.loading = true;
      this.error = '';

      fetch('{{ route("admin.loans.verify") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json',
        },
        body: JSON.stringify({ kode_unik: this.kodeInput.trim() })
      })
      .then(res => res.json().then(data => ({ status: res.status, data })))
      .then(({ status, data }) => {
        if (data.success) {
          this.loan = data.loan;
        } else {
          this.error = data.message || 'Invalid code.';
        }
      })
      .catch(() => { this.error = 'Error occurred. Try again.'; })
      .finally(() => { this.loading = false; });
    },

    loadLoanByTransaksi(id) {
      this.loading = true;
      this.error = '';
      this.loan = null;

      fetch('{{ url("admin/loans") }}/by-transaksi/' + id, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
      })
      .then(res => res.json().then(data => ({ status: res.status, data })))
      .then(({ status, data }) => {
        if (data.success) {
          this.loan = data.loan;
        } else {
          this.error = data.message || 'Could not load details.';
        }
      })
      .catch(() => { this.error = 'Error occurred.'; })
      .finally(() => { this.loading = false; });
    },

    actionLoan(type) {
      if (!this.loan) return;
      if (!confirm(this.confirmMessage(type))) return;

      this.actionLoading = true;
      this.action = type;
      this.error = '';

      const url = type === 'approve'
        ? `{{ url('admin/loans') }}/${this.loan.id_transaksi}/approve-via-kode`
        : type === 'reject'
        ? `{{ url('admin/loans') }}/${this.loan.id_transaksi}/reject-via-kode`
        : `{{ url('admin/loans') }}/${this.loan.id_transaksi}/return-via-kode`;

      fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json',
        },
      })
      .then(res => res.json().then(data => ({ status: res.status, data })))
      .then(({ status, data }) => {
        if (data.success) {
          window.location.reload();
        } else {
          this.error = data.message || 'Processing failed.';
        }
      })
      .catch(() => { this.error = 'Error occurred.'; })
      .finally(() => { this.actionLoading = false; this.action = null; });
    },

    confirmMessage(type) {
      if (type === 'approve') return 'Approve this loan?';
      if (type === 'reject')  return 'Reject this loan?';
      return 'Confirm book return?';
    },

    resetModal() {
      this.kodeInput = '';
      this.loan = null;
      this.error = '';
      this.loading = false;
      this.actionLoading = false;
    }
  };
}
</script>

@endsection