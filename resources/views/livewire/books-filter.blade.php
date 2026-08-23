{{-- resources/views/livewire/books-filter.blade.php --}}
<div class="books-filter">

  {{-- Search bar --}}
  <div class="search-wrapper">
    <div class="search-bar">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
        <path d="M20 20L16.5 16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <input type="text"
             wire:model.live.debounce.200ms="search"
             placeholder="Cari Judul/Pengarang/ISBN"
             class="search-input">
    </div>

    {{-- Category chips --}}
    <div class="category-chips">
      <button type="button"
              wire:click="$set('kategori', 'semua')"
              class="category-chip {{ $kategori === 'semua' ? 'active' : '' }}">
        Semua
      </button>
      @foreach($categories as $cat)
        <button type="button"
                wire:click="$set('kategori', '{{ $cat['id'] }}')"
                class="category-chip {{ $kategori === $cat['id'] ? 'active' : '' }}">
          {{ $cat['nama'] }}
        </button>
      @endforeach
    </div>
  </div>

  {{-- Book grid --}}
  <div class="book-grid" wire:loading.class="is-loading" wire:target="search, kategori">
    @forelse($this->books as $book)
      <x-book-grid-card :book="$book" :key="$book['isbn']" />
    @empty
      <p class="empty-state">Tidak ada buku ditemukan.</p>
    @endforelse
  </div>

</div>
