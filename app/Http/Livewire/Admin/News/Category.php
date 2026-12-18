<?php

namespace App\Http\Livewire\Admin\News;

use App\Models\Category as Categories;
use Livewire\Component;
use Livewire\WithPagination;

class Category extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $perPage = 10, $search;

    public $nama, $data_id;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    protected $messages = [
        'nama.required' => 'Beri Nama Kategori',
        'nama.unique' => 'Ada Kategori Dengan Nama Yang Sama',
    ];

    public function render()
    {
        return view('livewire.admin.news.category',
        [
            'categories' => Categories::search($this->search)
                            ->orderBy('id', 'desc')
                            ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function form()
    {
        $this->validate([
            'nama' => 'required|unique:categories,id|unique:categories',
        ]);

        Categories::updateOrCreate([
           'id' => $this->data_id,
        ],
        [
           'nama' => $this->nama
        ]);

        $this->clear();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Kategori Telah Diperbarui !"
        ]);
    }

    public function edit($id)
    {
        $this->data_id = $id;
        $this->nama    = Categories::find($id)->nama;
    }

    public function delete($id)
    {
        $data = Categories::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Kategori Telah Dihapus !"
        ]);
    }

    public function clear()
    {
        $this->reset(['data_id','nama']);
    }
}
