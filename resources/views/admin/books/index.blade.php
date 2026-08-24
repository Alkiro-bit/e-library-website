{{-- resources/views/admin/books/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')

  {{-- TODO: bangun Book Management sesuai 07_SCREENS.md (DataTable + modal delete) --}}
  <h1>Kelola Buku</h1>
  <p>{{ count($books) }} buku terdaftar.</p>
  <a href="{{ route('admin.books.create') }}">+ Tambah Buku</a>

@endsection
