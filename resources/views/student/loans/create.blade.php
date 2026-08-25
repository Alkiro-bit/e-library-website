{{-- resources/views/student/loans/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Borrow Book')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/loan.css') }}">
@endpush

@section('content')

  {{-- TODO: bangun Borrow Form sesuai 07_SCREENS.md --}}
  <h1>Borrow Form</h1>
  <p>Book: {{ $book['judul'] }}</p>
  <form method="POST" action="{{ route('loans.store') }}">
    @csrf
    <button type="submit">Submit Request</button>
  </form>

@endsection
