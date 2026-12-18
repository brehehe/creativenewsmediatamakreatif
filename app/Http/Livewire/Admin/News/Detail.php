<?php

namespace App\Http\Livewire\Admin\News;

use App\Models\News;
use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class Detail extends Component
{
    use WithFileUploads;

    public $data_id, $slug;
    public $category_id, $nama, $deskripsi, $album_foto, $album_video, $tipe = 0, $preview_foto;

    public function mount($slug)
    {
        $this->slug = $slug;

        if(is_numeric($slug)) {

            if(News::find($slug) != null) {

                $data               = News::find($slug);
                $this->data_id      = $data->id;
                $this->category_id  = $data->category_id;
                $this->nama         = $data->nama;
                $this->deskripsi    = $data->deskripsi;
                $this->preview_foto = $data->album_foto;
                $this->album_video  = $data->album_video;
                $this->tipe         = $data->tipe;

            } else {

                abort(404);

            }

        }
    }

    public function render()
    {
        return view('livewire.admin.news.detail',
        [
            'categories' => Category::orderBy('nama', 'asc')
                            ->get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function submit()
    {
        $this->validate([
            'category_id' => 'required',
            'tipe'        => 'required',
            'nama'        => 'required',
            'deskripsi'   => 'required',
            'album_foto'  => $this->tipe == 0 ? "required|image" : 'nullable',
            'album_video' => $this->tipe == 1 ? "required" : 'nullable',
        ]);

        if($this->album_foto) $filepath = $this->album_foto->store('upload');

        News::updateOrCreate([
           'id' => $this->data_id,
        ],
        [
           'user_id'     => Auth::user()->id,
           'category_id' => $this->category_id,
           'tipe'        => $this->tipe,
           'nama'        => $this->nama,
           'slug'        => Str::slug($this->nama),
           'deskripsi'   => $this->deskripsi,
           'album_foto'  => $this->album_foto != null ? $filepath : null,
           'album_video' => $this->album_video,
        ]);

        session()->flash('message', 'Berita Telah Ditambahkan.');
        session()->flash('color', 'success');

        return redirect()->to('/admin/berita/data');
    }
}
