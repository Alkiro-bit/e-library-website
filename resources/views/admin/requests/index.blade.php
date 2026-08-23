{{-- resources/views/admin/requests/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Pengajuan — e-LiBraRy')

@section('content')

  {{-- TODO: bangun Borrow Requests sesuai 07_SCREENS.md (kartu + Setujui/Tolak) --}}
  <h1>Pengajuan Peminjaman</h1>
  <p>{{ count($requests) }} pengajuan menunggu.</p>
  @if(session('success'))
    <p>{{ session('success') }}</p>
  @endif

@endsection
