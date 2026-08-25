{{-- resources/views/admin/requests/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Requests')

@section('content')

  {{-- TODO: bangun Borrow Requests sesuai 07_SCREENS.md (kartu + Setujui/Tolak) --}}
  <h1>Borrow Requests</h1>
  <p>{{ count($requests) }} requests pending.</p>
  @if(session('success'))
    <p>{{ session('success') }}</p>
  @endif

@endsection
