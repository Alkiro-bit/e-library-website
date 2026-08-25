{{-- resources/views/admin/books/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Add Book')

@section('content')

  {{-- TODO: bangun form tambah buku sesuai 07_SCREENS.md --}}
  <h1>Add Book</h1>
  <form method="POST" action="{{ route('admin.books.store') }}">
    @csrf
    <button type="submit">Save</button>
  </form>

@endsection
