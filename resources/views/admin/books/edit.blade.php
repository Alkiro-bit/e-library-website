{{-- resources/views/admin/books/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit Buku — e-LiBraRy')

@section('content')

  {{-- TODO: bangun form edit buku sesuai 07_SCREENS.md --}}
  <h1>Edit Buku</h1>
  <p>{{ $book['judul'] }}</p>
  <form method="POST" action="{{ route('admin.books.update', $book['isbn']) }}">
    @csrf
    @method('PUT')
    <button type="submit">Simpan Perubahan</button>
  </form>

@endsection
