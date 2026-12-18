<?php

namespace App\Http\Livewire\Admin\News;

use App\Models\News;
use Livewire\Component;
use Livewire\WithPagination;
use File;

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
        return view('livewire.admin.news.data',
        [
            'news' => News::search($this->search)
                      ->orderBy('id', 'desc')
                      ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function delete($id)
    {
        $data = News::find($id);
        File::delete(public_path('storage/'.$data->album_foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Berita Telah Dihapus !"
        ]);
    }
}
