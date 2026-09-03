{{-- resources/views/student/books/favorites.blade.php --}}
@extends('layouts.app')

@section('title', 'Your Favorites')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/favorites.css') }}">
@endpush

@section('content')
<div class="favorites-page" x-data="{
  get favoriteCount() {
    return this.$store.favorites ? this.$store.favorites.items.length : 0;
  }
}">

  {{-- Page Heading SVG --}}
  <div class="svg-heading-placeholder svg-heading-placeholder--favorites">
    <img src="{{ asset('svg/Your Favorites.svg') }}" alt="Your Favorites">
  </div>

  {{-- Favorites table card --}}
  <div class="favorites-table-card">

    {{-- Table header --}}
    <div class="favorites-table-header" x-show="favoriteCount > 0">
      <div class="favorites-col-book">Book</div>
      <div class="favorites-col-author">Penulis</div>
      <div class="favorites-col-subject">Subject</div>
      <div class="favorites-col-action">Detail</div>
    </div>

    {{-- Table rows --}}
    @foreach($books as $book)
      <div class="favorites-table-row"
           x-show="$store.favorites.isFavorited('{{ $book->isbn }}')"
           x-cloak>
        {{-- Book column --}}
        <div class="favorites-col-book favorites-book-cell">
          <img src="{{ $book->cover ?? asset('images/book-placeholder.png') }}"
               alt="{{ $book->judul }}"
               class="favorites-book-thumb">
          <div>
            <div class="favorites-book-info-title">{{ $book->judul }}</div>
            <div class="favorites-book-info-author">{{ $book->penulis->nama_penulis ?? '-' }}</div>
          </div>
        </div>

        {{-- Author column --}}
        <div class="favorites-col-author favorites-author-cell">
          {{ $book->penulis->nama_penulis ?? '-' }}
        </div>

        {{-- Subject column --}}
        <div class="favorites-col-subject favorites-subject-cell">
          {{ $book->jenis->nama_jenis ?? '-' }}
        </div>

        {{-- Action column --}}
        <div class="favorites-col-action favorites-action-cell">
          <a href="{{ route('books.show', $book->slug ?? $book->isbn) }}" class="btn-view-book">
            View Book
          </a>
        </div>
      </div>
    @endforeach

    {{-- Empty State --}}
    <div class="favorites-empty" x-show="favoriteCount === 0" x-cloak>
      Belum ada buku favorit
    </div>

  </div>

</div>
@endsection
