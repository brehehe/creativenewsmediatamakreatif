<?php

namespace App\Http\Livewire\Main\News;

use App\Models\News;
use Livewire\Component;
use Livewire\WithPagination;

class Data extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.main.news.data',
        [
            'news' => News::search($this->search)
                      ->orderBy('id', 'desc')
                      ->paginate($this->perPage),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}
