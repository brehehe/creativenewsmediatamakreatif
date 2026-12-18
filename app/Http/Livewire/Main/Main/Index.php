<?php

namespace App\Http\Livewire\Main\Main;

use App\Models\News;
use Livewire\Component;

class Index extends Component
{
    public $show = 8;

    public function render()
    {
        return view('livewire.main.main.index',
        [
            'news' => News::orderBy('id', 'desc')
                      ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }

    public function load()
    {
        $this->show = $this->show + 2;
    }
}
