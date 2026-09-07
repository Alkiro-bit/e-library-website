@extends('layouts.admin')

@section('title', 'Edit Book')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/pages/admin-books.css') }}">
@endpush

@section('content')
<div class="admin-books-page">

  {{-- SVG Heading --}}
  <div class="svg-heading-placeholder svg-heading-placeholder--edit">
    <!-- TODO: user will insert heading_edit_book.svg manually -->
    <img src="{{ asset('svg/heading_add_new_book.svg') }}" alt="Edit Book">
  </div>

  <form method="POST" action="{{ route('admin.books.update', $book->isbn) }}" enctype="multipart/form-data" class="book-form-card" x-data="{
    preview: '{{ $book->cover_url }}',
    dragOver: false,
    handleDrop(event) {
      const file = event.dataTransfer.files[0];
      if (file && file.type.startsWith('image/')) {
        this.preview = URL.createObjectURL(file);
        this.$refs.file.files = event.dataTransfer.files;
      }
    }
  }">

    @csrf
    @method('PUT')

    {{-- Left: Cover Upload --}}
    <div class="cover-upload-area" :class="{ 'has-cover': preview, 'is-dragover': dragOver }"
         @click="$refs.file.click()"
         @drop.prevent="handleDrop($event); dragOver = false"
         @dragover.prevent="dragOver = true"
         @dragleave.prevent="dragOver = false">
      <template x-if="!preview">
        <div class="cover-upload-placeholder">
          <!-- TODO: user will insert image icon SVG manually -->
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <circle cx="8.5" cy="8.5" r="1.5"></circle>
            <polyline points="21 15 16 10 5 21"></polyline>
          </svg>
          <div>Add Book Cover</div>
          <small>Drop an image or browse it from your computer</small>
        </div>
      </template>
      <img x-show="preview" :src="preview" alt="Cover preview">

      {{-- Hover overlay (Edit only) --}}
      <div class="cover-overlay" x-show="preview" @click.stop="$refs.file.click()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
          <circle cx="12" cy="13" r="4"></circle>
        </svg>
        <span>Replace Cover</span>
      </div>

      <input type="file" x-ref="file" class="hidden" accept="image/*" name="cover_file" @change="preview = URL.createObjectURL($event.target.files[0]); dragOver = false">
    </div>

    {{-- Right: Form Fields --}}
    <div class="form-fields">

      <h2>Book Detail</h2>

      {{-- Title --}}
      <div class="form-field">
        <label for="judul">Title</label>
        <input class="form-input-pill" type="text" id="judul" name="judul" value="{{ old('judul', $book->judul) }}" placeholder="Insert book title..." required>
      </div>

      {{-- Author + Genre --}}
      <div class="form-row-2">
        <div>
          <label for="penulis">Author</label>
          <input class="form-input-pill" type="text" id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}" placeholder="Insert author name..." required>
        </div>
        <div>
          <label for="id_jenis">Genre</label>
          <select class="form-input-pill" id="id_jenis" name="id_jenis" required>
            <option value="" disabled>Select</option>
            @foreach($jenisList as $j)
              <option value="{{ $j->id_jenis }}" {{ old('id_jenis', $book->id_jenis) == $j->id_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
            @endforeach
          </select>
        </div>
      </div>

      {{-- Edition + Publisher --}}
      <div class="form-row-2">
        <div>
          <label for="edisi">Edition</label>
          <input class="form-input-pill" type="text" id="edisi" name="edisi" value="{{ old('edisi', $book->edisi) }}" placeholder="Insert edition...">
        </div>
        <div>
          <label for="penerbit">Publisher</label>
          <input class="form-input-pill" type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" placeholder="Insert publisher name..." required>
        </div>
      </div>

      {{-- Physical Description + ISBN --}}
      <div class="form-row-2">
        <div>
          <label for="deskripsi_fisik">Physical Description</label>
          <input class="form-input-pill" type="text" id="deskripsi_fisik" name="deskripsi_fisik" value="{{ old('deskripsi_fisik', $book->deskripsi_fisik) }}" placeholder="Insert physical description...">
        </div>
        <div>
          <label for="isbn">ISBN</label>
          <input class="form-input-pill" type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" placeholder="Insert ISBN..." readonly>
        </div>
      </div>

      {{-- Language --}}
      <div class="form-field">
        <label for="bahasa">Language</label>
        <input class="form-input-pill" type="text" id="bahasa" name="bahasa" value="{{ old('bahasa', $book->bahasa) }}" placeholder="Insert language...">
      </div>

      <button type="submit" class="btn-submit-book">Save Changes</button>
    </div>
  </form>
</div>

{{-- Success Modal --}}
@if(session('book_added'))
  <x-success-modal
    :show="true"
    title="Buku berhasil ditambahkan!"
    message="Anda sekarang dapat mengedit detail buku atau menutup pesan ini."
    :closeUrl="route('admin.books.edit', $book->isbn)" />
@elseif(session('book_updated'))
  <x-success-modal
    :show="true"
    title="Buku berhasil diperbarui!"
    message="Perubahan telah disimpan."
    :closeUrl="route('admin.books.edit', $book->isbn)" />
@endif

@endsection