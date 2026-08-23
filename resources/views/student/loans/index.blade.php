{{-- resources/views/student/loans/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Loan Status — e-LiBraRy')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/loan.css') }}">
@endpush

@section('content')

  {{-- TODO: bangun Loan Status sesuai 07_SCREENS.md (tab Aktif/Riwayat + countdown) --}}
  <h1>Status Pinjaman</h1>
  <p>{{ count($activeLoans) }} pinjaman aktif, {{ count($historyLoans) }} riwayat.</p>

@endsection
