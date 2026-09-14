<?php

namespace App\Livewire;

use App\Models\Buku;
use App\Models\Jenis;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BooksFilter extends Component
{
    use WithPagination;

    #[Url(as: 'search')]
    public string $search = '';

    #[Url(as: 'kategori')]
    public string $kategori = 'semua';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingKategori()
    {
        $this->resetPage();
    }

    #[Computed]
    public function books()
    {
        return Buku::with(['jenis'])
            ->search($this->search ?: null)
            ->byKategori($this->kategori !== 'semua' ? $this->kategori : null)
            ->paginate(12)
            ->withQueryString();
    }

    public function render()
    {
        return view('livewire.books-filter', [
            'categories' => Jenis::all(),
        ]);
    }
}