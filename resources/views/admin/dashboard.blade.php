{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

  {{-- TODO: bangun Admin Dashboard sesuai 07_SCREENS.md (stats cards + tabel + countdown) --}}
  <h1>Dashboard</h1>
  <p>Dipinjam: {{ $totalDipinjam }} | Terlambat: {{ $totalTerlambat }} | Total Buku: {{ $totalBuku }}</p>

@endsection
