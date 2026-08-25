{{-- resources/views/student/loans/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Loan Status')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/loan.css') }}">
@endpush

@section('content')

  {{-- TODO: bangun Loan Status sesuai 07_SCREENS.md (tab Aktif/Riwayat + countdown) --}}
  <h1>Loan Status</h1>
  <p>{{ count($activeLoans) }} active loans, {{ count($historyLoans) }} history.</p>

@endsection
