{{-- resources/views/admin/books/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Manage Books')

@section('content')

  {{-- TODO: bangun Book Management sesuai 07_SCREENS.md (DataTable + modal delete) --}}
  <h1>Manage Books</h1>
  <p>{{ count($books) }} books registered.</p>
  <a href="{{ route('admin.books.create') }}">+ Add Book</a>

@endsection
