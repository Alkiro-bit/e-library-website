@extends('layouts.admin')

@section('title', 'Add New Book')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/pages/admin-books.css') }}">
@endpush

@section('content')
<div class="admin-books-page">

  {{-- SVG Heading --}}
  <div class="svg-heading-placeholder" style="margin: 32px 360px 24px;">
    <img src="{{ asset('svg/admin_icons/manage-page/Add New Book.svg') }}" alt="Add New Book" style="height: 48px;">
  </div>

  <div class="book-form-card" x-data="{ preview: null }">

    {{-- Left: Cover Upload --}}
    <div class="cover-upload-area" @click="$refs.file.click()" @drop.prevent="handleDrop($event)" @dragover.prevent>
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
      <input type="file" x-ref="file" class="hidden" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])">
    </div>

    {{-- Right: Form Fields --}}
    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="form-fields">
      @csrf

      <h2>Book Detail</h2>

      {{-- Title --}}
      <div class="form-field">
        <label for="judul">Title</label>
        <input class="form-input-pill" type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Insert" required>
      </div>

      {{-- Author + Genre --}}
      <div class="form-row-2">
        <div>
          <label for="id_penulis">Author</label>
          <select class="form-input-pill" id="id_penulis" name="id_penulis" required>
            <option value="" disabled selected>Insert</option>
            @foreach($penulisList as $p)
              <option value="{{ $p->id_penulis }}" {{ old('id_penulis') == $p->id_penulis ? 'selected' : '' }}>{{ $p->nama_penulis }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="id_jenis">Genre</label>
          <select class="form-input-pill" id="id_jenis" name="id_jenis" required>
            <option value="" disabled selected>Insert</option>
            @foreach($jenisList as $j)
              <option value="{{ $j->id_jenis }}" {{ old('id_jenis') == $j->id_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
            @endforeach
          </select>
        </div>
      </div>

      {{-- Edition + Publisher --}}
      <div class="form-row-2">
        <div>
          <label for="edisi">Edition</label>
          <input class="form-input-pill" type="text" id="edisi" name="edisi" value="{{ old('edisi') }}" placeholder="Insert">
        </div>
        <div>
          <label for="id_penerbit">Publisher</label>
          <select class="form-input-pill" id="id_penerbit" name="id_penerbit" required>
            <option value="" disabled selected>Insert</option>
            @foreach($penerbitList as $pn)
              <option value="{{ $pn->id_penerbit }}" {{ old('id_penerbit') == $pn->id_penerbit ? 'selected' : '' }}>{{ $pn->nama_penerbit }}</option>
            @endforeach
          </select>
        </div>
      </div>

      {{-- Physical Description + ISBN --}}
      <div class="form-row-2">
        <div>
          <label for="deskripsi_fisik">Physical Description</label>
          <input class="form-input-pill" type="text" id="deskripsi_fisik" name="deskripsi_fisik" value="{{ old('deskripsi_fisik') }}" placeholder="Insert">
        </div>
        <div>
          <label for="isbn">ISBN</label>
          <input class="form-input-pill" type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" placeholder="Insert" required>
        </div>
      </div>

      {{-- Language --}}
      <div class="form-field">
        <label for="bahasa">Language</label>
        <input class="form-input-pill" type="text" id="bahasa" name="bahasa" value="{{ old('bahasa') }}" placeholder="Insert">
      </div>

      <button type="submit" class="btn-submit-book">Add Book</button>
    </form>
  </div>
</div>
@endsection
