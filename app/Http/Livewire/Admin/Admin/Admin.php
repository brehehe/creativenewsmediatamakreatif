<?php

namespace App\Http\Livewire\Admin\Admin;

use App\Models\News;
use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Redirect;

class Admin extends Component
{
    public function render()
    {
        return view('livewire.admin.admin.admin',
        [
            'news'  => News::get(),
            'users' => User::get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
