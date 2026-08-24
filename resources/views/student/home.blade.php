{{-- resources/views/student/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Home')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/components/carousel.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
@endpush

@section('content')

{{-- Background SVG layer --}}
<div class="home-bg">
  <img src="{{ asset('') }}" alt="" class="home-bg__svg">
</div>

<div class="home-content">

  {{-- Section 1: Book Recommendation --}}
  <section class="section-recommendation">
    <div class="svg-heading-placeholder">
      <img src="{{ asset('svg/Book Recomendation.svg') }}" alt="Book Recommendation">
    </div>

    {{-- Infinite Carousel --}}
    <div class="carousel-wrapper"
         x-data="bookCarousel()"
         x-init="init()"
         @mouseenter="pause()"
         @mouseleave="resume()"
         @wheel.prevent="scrollWheel($event)">
      <div class="carousel-track" x-ref="track">
        {{-- Books duplicated 3x for seamless loop --}}
        @foreach(array_merge($recommendedBooks, $recommendedBooks, $recommendedBooks) as $book)
          <x-book-carousel-card :book="$book" />
        @endforeach
      </div>
    </div>
  </section>

  {{-- Section 2: Book Category --}}
  <section class="section-category">
    <div class="svg-heading-placeholder">
      <img src="{{ asset('svg/Book Category.svg') }}" alt="Book Category">
    </div>

    <div class="category-folder-row">
      @foreach($homeCategories as $cat)
        <x-category-folder-item :category="$cat" />
      @endforeach
    </div>
  </section>

</div>

@endsection

@push('scripts')
<script>
function bookCarousel() {
  return {
    timer: null,
    resumeTimer: null,
    speed: 0.2,
    init() {
      this.resume();
    },
    step() {
      const track = this.$refs.track;
      track.scrollLeft += this.speed;
      if (track.scrollLeft >= track.scrollWidth / 3) {
        track.scrollLeft = 0;
      }
    },
    pause()  {
      clearInterval(this.timer);
      clearTimeout(this.resumeTimer);
    },
    resume() {
      clearTimeout(this.resumeTimer);
      clearInterval(this.timer);
      this.timer = setInterval(() => this.step(), 16);
    },
    scrollWheel(event) {
      this.pause();
      this.$refs.track.scrollLeft += event.deltaY || event.deltaX;
      this.resumeTimer = setTimeout(() => this.resume(), 800);
    },
  }
}
</script>
@endpush
