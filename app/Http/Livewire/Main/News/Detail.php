<?php

namespace App\Http\Livewire\Main\News;

use App\Models\News;
use Livewire\Component;

class Detail extends Component
{
    public $item;

    public function mount($slug)
    {
        $this->item = News::where('slug',$slug)->first();

        if(!$this->item) abort(404);
    }

    public function render()
    {
        return view('livewire.main.news.detail',
        [
            'news' => News::orderBy('id', 'desc')
                      ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}
