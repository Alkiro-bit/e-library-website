{{-- resources/views/components/book-carousel-card.blade.php --}}
@props(['book'])

<a href="{{ route('books.show', $book['slug'] ?? $book['isbn']) }}" class="carousel-card">
  <img src="{{ $book['cover'] }}"
       alt="{{ $book['judul'] }}"
       class="carousel-card__img"
       loading="lazy">
</a>
