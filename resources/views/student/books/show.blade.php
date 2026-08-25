{{-- resources/views/student/books/show.blade.php --}}
@extends('layouts.app')

@section('title', $book['judul'])

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/book-detail.css') }}">
@endpush

@section('content')

<div class="book-detail-page">

  {{-- Page heading --}}
  <div class="svg-heading-placeholder">
    <img src="{{ asset('svg/Book Detail.svg') }}" alt="Book Detail">
  </div>

  <div class="book-detail-body">

    {{-- Cover --}}
    <div class="book-detail-cover">
      <img src="{{ $book['cover'] }}" alt="{{ $book['judul'] }}">
    </div>

    {{-- Info card --}}
    <div class="book-detail-info">
      <h1 class="book-detail-title">{{ $book['judul'] }}</h1>
      <p class="book-detail-author">{{ $book['penulis'] }}</p>

      <span class="book-detail-chip">{{ $book['subjek'] }}</span>

      <table class="book-meta-table">
        <tr><td>Edition</td><td>{{ $book['edisi'] }}</td></tr>
        <tr><td>Publisher</td><td>{{ $book['penerbit'] }}</td></tr>
        <tr><td>Physical Description</td><td>{{ $book['deskripsi_fisik'] }}</td></tr>
        <tr><td>ISBN</td><td>{{ $book['isbn'] }}</td></tr>
        <tr><td>Subject</td><td>{{ $book['subjek'] }}</td></tr>
        <tr><td>Language</td><td>{{ $book['bahasa'] }}</td></tr>
      </table>
    </div>

  </div>

  {{-- Quote --}}
  <div class="book-detail-quote">
    <p>"A room without books is like a body without a soul."</p>
    <small>- Marcus Tullius Cicero</small>
  </div>

  {{-- Floating action/nav bar --}}
  <nav
    class="book-detail-fab"
    aria-label="Book actions"
    x-data="{ favorite: false }"
  >
    <button
      type="button"
      class="fab-action"
      aria-label="Share this book"
      title="Share this book"
      @click="navigator.share ? navigator.share({ title: @js($book['judul']), text: @js($book['penulis']), url: window.location.href }) : navigator.clipboard.writeText(window.location.href)"
    >
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="6" cy="12" r="2.5" stroke="currentColor" stroke-width="1.8"/>
        <circle cx="17.5" cy="5.5" r="2.5" stroke="currentColor" stroke-width="1.8"/>
        <circle cx="17.5" cy="18.5" r="2.5" stroke="currentColor" stroke-width="1.8"/>
        <path d="M8.2 10.8l7-4M8.2 13.2l7 4" stroke="currentColor" stroke-width="1.8"/>
      </svg>
      Share this book
    </button>
    <button
      type="button"
      class="fab-action"
      :aria-pressed="favorite.toString()"
      aria-label="Add to favorites"
      title="Add to favorites"
      @click="favorite = !favorite"
    >
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 3.5h12v17l-6-4.5-6 4.5z" :fill="favorite ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
      </svg>
      Add to favorites
    </button>
    @if($book['tersedia'])
      <a href="{{ route('loans.create', $book['isbn']) }}" class="fab-cta">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Borrow this book
      </a>
    @else
      <a href="#" class="fab-cta disabled" aria-disabled="true">
        Not Available
      </a>
    @endif
  </nav>

</div>
@endsection
