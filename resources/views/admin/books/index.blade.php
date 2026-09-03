@extends('layouts.admin')

@section('title', 'Manage Books')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/pages/admin-books.css') }}">
@endpush

@section('content')
<div class="admin-books-page">

  {{-- SVG Heading: New Books Added --}}
  <div class="svg-heading-placeholder svg-heading-placeholder--new-books">
    <img src="{{ asset('svg/admin_icons/manage-page/New Books Added.svg') }}" alt="New Books Added">
  </div>

  {{-- New Books Carousel --}}
  <div class="carousel-wrapper" x-data="bookCarousel()" x-init="init()" @mouseenter="pause()" @mouseleave="resume()">
    <div class="carousel-track" x-ref="track" @wheel.prevent="scrollWheel($event)">
      @if($newBooks->isNotEmpty())
        @php
          $carouselList = $newBooks;
          if ($carouselList->count() < 4) {
            $carouselList = $carouselList->concat($newBooks)->concat($newBooks);
          }
          $displayItems = $carouselList->concat($carouselList)->concat($carouselList);
        @endphp
        @foreach($displayItems as $book)
          <a href="{{ route('admin.books.edit', $book->isbn) }}" class="carousel-card">
            <img src="{{ $book->cover ?? asset('images/book-placeholder.png') }}" alt="{{ $book->judul }}" loading="lazy">
          </a>
        @endforeach
      @endif
    </div>
  </div>

  {{-- SVG Heading: Recently Added --}}
  <div class="svg-heading-placeholder svg-heading-placeholder--recently-added">
    <img src="{{ asset('svg/admin_icons/manage-page/Recently Added.svg') }}" alt="Recently Added">
  </div>

  {{-- Recently Added Table --}}
  <div class="recently-added-table recently-added-table--index">
    <div class="recently-added-header">
      <div class="col-buku">Buku</div>
      <div class="col-by">By</div>
      <div class="col-time">Time</div>
      <div class="col-menu"></div>
    </div>

    @forelse($recentAdds as $book)
      <div class="recently-added-row">
        <div class="col-buku">
          <img src="{{ $book->cover ?? asset('images/book-placeholder.png') }}" alt="{{ $book->judul }}" class="book-thumb">
          <div>
            <div class="book-title">{{ $book->judul }}</div>
            <div class="book-author">{{ $book->penulis->nama_penulis ?? '-' }}</div>
          </div>
        </div>
        <div class="col-by">{{ $book->penerbit->nama_penerbit ?? 'Admin' }}</div>
        <div class="col-time">{{ $book->created_at->format('j F Y, H.i') }}</div>
        <div class="col-menu" x-data="{ open: false }" @click.outside="open = false">
          <button type="button" class="menu-btn" @click="open = !open">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
              <circle cx="5" cy="12" r="2"></circle>
              <circle cx="12" cy="12" r="2"></circle>
              <circle cx="19" cy="12" r="2"></circle>
            </svg>
          </button>
          <div x-show="open" x-transition class="dropdown">
            <a href="{{ route('admin.books.edit', $book->isbn) }}">Edit</a>
            <form method="POST" action="{{ route('admin.books.destroy', $book->isbn) }}" @submit.prevent="if(confirm('Delete this book?')) $el.submit()">
              @csrf
              @method('DELETE')
              <button type="submit">Delete</button>
            </form>
          </div>
        </div>
      </div>
    @empty
      <div class="empty-state">No books added yet</div>
    @endforelse
  </div>

  {{-- FAB: Add New Book --}}
  <a href="{{ route('admin.books.create') }}" class="fab-add">+</a>
</div>

{{-- Success Modal --}}
@if(session('success'))
  <div class="success-modal-overlay" x-data="{ show: true }" x-show="show" x-cloak>
    <div class="success-modal-card">
      <!-- TODO: user will insert checkmark SVG manually -->
      <svg class="checkmark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 6L9 17l-5-5"></path>
      </svg>
      <h2>Succeed!</h2>
      <p class="quote">"A room without books is like a body without a soul."<br>- Marcus Tullius Cicero</p>
      <a href="{{ route('admin.books.index') }}" class="btn-close">Close</a>
    </div>
  </div>
@endif

@endsection

@push('scripts')
<script>
function bookCarousel() {
  return {
    timer: null,
    speed: 0.8,
    isDragging: false,
    startX: 0,
    scrollLeftStart: 0,
    wheelTimer: null,
    init() {
      this.resume();
      this.setupDrag();
    },
    step() {
      if (this.isDragging) return;
      const track = this.$refs.track;
      track.scrollLeft += this.speed;
      if (track.scrollLeft >= track.scrollWidth / 3) {
        track.scrollLeft = 0;
      }
    },
    pause() {
      if (this.timer) {
        clearInterval(this.timer);
        this.timer = null;
      }
    },
    resume() {
      if (!this.timer) {
        this.timer = setInterval(() => this.step(), 30);
      }
    },
    setupDrag() {
      const track = this.$refs.track;
      let hasMoved = false;

      const onMouseDown = (e) => {
        this.isDragging = true;
        hasMoved = false;
        this.startX = e.pageX - track.offsetLeft;
        this.scrollLeftStart = track.scrollLeft;
      };
      const onMouseMove = (e) => {
        if (!this.isDragging) return;
        const x = e.pageX - track.offsetLeft;
        const distance = Math.abs(x - this.startX);
        if (distance > 5) {
          hasMoved = true;
          track.classList.add('is-dragging');
          e.preventDefault();
          const walk = (x - this.startX) * 2;
          track.scrollLeft = this.scrollLeftStart - walk;
        }
      };
      const onMouseUp = (e) => {
        if (this.isDragging) {
          if (hasMoved) { e.preventDefault(); }
          this.isDragging = false;
          hasMoved = false;
          track.classList.remove('is-dragging');
        }
      };

      track.addEventListener('mousedown', onMouseDown);
      document.addEventListener('mousemove', onMouseMove);
      document.addEventListener('mouseup', onMouseUp);
      track.addEventListener('mouseleave', onMouseUp);
      track.addEventListener('click', (e) => {
        if (hasMoved) { e.preventDefault(); e.stopPropagation(); }
      }, true);
    },
    scrollWheel(event) {
      this.$refs.track.scrollLeft += event.deltaY || event.deltaX;
      clearTimeout(this.wheelTimer);
      this.wheelTimer = setTimeout(() => {}, 1000);
    }
  };
}
</script>
@endpush
