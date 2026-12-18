<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Category;
use App\Models\News;
use Livewire\Component;

class Header extends Component
{
    protected $queryString = ['search'];

    public $search;

    public function render()
    {
        return view('livewire.main.components.header',
        [
            'categories' => Category::orderBy('nama', 'asc')
                            ->get(),
            'news' => News::orderBy('id', 'desc')
                      ->get(),
        ]);
    }

    public function search()
    {
        return redirect()->to("/berita?search=$this->search");
    }
}
