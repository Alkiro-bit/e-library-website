{{-- resources/views/admin/books/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Buku — e-LiBraRy')

@section('content')

  {{-- TODO: bangun form tambah buku sesuai 07_SCREENS.md --}}
  <h1>Tambah Buku</h1>
  <form method="POST" action="{{ route('admin.books.store') }}">
    @csrf
    <button type="submit">Simpan</button>
  </form>

@endsection
