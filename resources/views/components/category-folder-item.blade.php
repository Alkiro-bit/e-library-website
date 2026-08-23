{{-- resources/views/components/category-folder-item.blade.php --}}
@props(['category'])

<a href="{{ route('books.index', ['kategori' => $category['id']]) }}"
   class="category-folder">

  <div class="category-folder__visual">
    <img src="{{ asset('svg/folder_icon.svg') }}"
         alt=""
         class="category-folder__bg">
    <div class="category-folder__covers">
      @foreach(array_slice($category['covers'], 0, 3) as $i => $cover)
        <img src="{{ $cover }}"
             alt=""
             class="category-folder__cover category-folder__cover--{{ $i }}">
      @endforeach
    </div>
  </div>

  <span class="category-folder__name">{{ $category['nama'] }}</span>
</a>
