{{-- resources/views/student/loans/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Pinjam Buku — e-LiBraRy')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/loan.css') }}">
@endpush

@section('content')

  {{-- TODO: bangun Borrow Form sesuai 07_SCREENS.md --}}
  <h1>Form Peminjaman</h1>
  <p>Buku: {{ $book['judul'] }}</p>
  <form method="POST" action="{{ route('loans.store') }}">
    @csrf
    <button type="submit">Kirim Pengajuan</button>
  </form>

@endsection
