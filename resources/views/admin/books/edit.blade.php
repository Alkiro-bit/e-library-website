{{-- resources/views/admin/books/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit Book')

@section('content')

  {{-- TODO: bangun form edit buku sesuai 07_SCREENS.md --}}
  <h1>Edit Book</h1>
  <p>{{ $book['judul'] }}</p>
  <form method="POST" action="{{ route('admin.books.update', $book['isbn']) }}">
    @csrf
    @method('PUT')
    <button type="submit">Save Changes</button>
  </form>

@endsection
