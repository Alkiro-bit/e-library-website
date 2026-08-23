<?php

// app/Livewire/BooksFilter.php

namespace App\Livewire;

use App\Services\DummyDataService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class BooksFilter extends Component
{
    #[Url(as: 'search')]
    public string $search = '';

    #[Url(as: 'kategori')]
    public string $kategori = 'semua';

    #[Computed]
    public function books(): array
    {
        return DummyDataService::filterBooks(
            $this->search !== '' ? $this->search : null,
            $this->kategori !== 'semua' ? $this->kategori : null,
        );
    }

    public function render()
    {
        return view('livewire.books-filter', [
            'categories' => DummyDataService::categories(),
        ]);
    }
}
