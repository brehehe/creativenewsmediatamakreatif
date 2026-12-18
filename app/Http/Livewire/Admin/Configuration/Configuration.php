<?php

namespace App\Http\Livewire\Admin\Configuration;

use App\Models\Configuration as Config;
use App\Models\Socialmedia;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class Configuration extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search_sosmeds', 'search_users'];

    public $slug, $perPage_sosmeds = 10, $perPage_users = 10, $search_sosmeds, $search_users;

    public $data_id, $instagram, $link, $icon, $warna, $tips, $name, $role, $email, $password;

    public function updatingSearch_users()
    {
        $this->resetPage();
    }

    public function updatingSearch_sosmeds()
    {
        $this->resetPage();
    }

    public function mount($slug)
    {
        $this->slug = $slug;

        if($slug == 'instagram' || $slug == 'mediasosial' || $slug == 'pengguna') {

            $configuration   = Config::find(1);
            $this->instagram = $configuration['instagram'];
                
        } else {

            abort(404);

        }
        
    }

    public function mount_change($slug)
    {
        $this->mount($slug);
    }

    public function render()
    {
        return view('livewire.admin.configuration.configuration',
        [
            'sosmeds' => Socialmedia::search($this->search_sosmeds)
                         ->orderBy('id','desc')
                         ->paginate($this->perPage_sosmeds),
            'users' => User::search($this->search_users)
                       ->orderBy('id','desc')
                       ->paginate($this->perPage_users),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function clear()
    {
        $this->reset(['data_id','name','link','icon','warna','tips','role','email','password']);
    }

    public function edit($id)
    {
        if($this->slug == 'mediasosial') {

            $data          = Socialmedia::find($id);
            $this->data_id = $data->id;
            $this->link    = $data->link;
            $this->icon    = $data->icon;
            $this->warna   = $data->warna;
            $this->tips    = $data->tips;
                
        } elseif($this->slug == 'pengguna') {

            $data          = User::find($id);
            $this->data_id = $data->id;
            $this->role    = $data->role;
            $this->name    = $data->name;
            $this->email   = $data->email;

        }
    }

    public function update()
    {
        if($this->slug == 'instagram') {

            $this->validate([
                'instagram' => 'required',
            ]);

            Config::updateOrCreate([
               'id' => 1,
            ],
            [
               'instagram' => $this->instagram,
            ]);

            return redirect()->to('/admin/konfigurasi/instagram');

        } elseif($this->slug == 'mediasosial') {

            $this->validate([
                'link'  => 'required',
                'icon'  => 'required',
                'warna' => 'required',
                'tips'  => 'required',
            ]);

            Socialmedia::updateOrCreate([
                'id' => $this->data_id,
            ],
            [
                'link'  => $this->link,
                'icon'  => $this->icon,
                'warna' => $this->warna,
                'tips'  => $this->tips,
            ]);

            $action = $this->data_id != null ? 'Diperbarui' : 'Ditambah';

            $this->dispatchBrowserEvent('alert', [
                'timer'   => 3000, 
                'type'    => 'success', 
                'message' => "Media Sosial Telah $action !"
            ]);

        } elseif($this->slug == 'pengguna') {

            $this->validate([
                'role'     => 'required',
                'name'     => 'required',
                'email'    => 'required',
                'password' => $this->data_id != null ? "required" : 'nullable',
            ]);

            User::updateOrCreate([
                'id' => $this->data_id,
            ],
            [
                'role'     => $this->role,
                'name'     => $this->name,
                'email'    => $this->email,
                'password' => Hash::make($this->password),
            ]);

            $action = $this->data_id != null ? 'Diperbarui' : 'Ditambah';

            $this->dispatchBrowserEvent('alert', [
                'timer'   => 3000, 
                'type'    => 'success', 
                'message' => "Pengguna Telah $action !"
            ]);

        }

        $this->clear();
    }

    public function delete($id)
    {
        if($this->slug == 'mediasosial') {

            $data = Socialmedia::find($id);
            $data->delete();

            $data = 'Media Sosial';

        } elseif($this->slug == 'pengguna') {

            $data = User::find($id);
            $data->delete();

            $data = 'Pengguna';

        }

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "$data Telah Dihapus !"
        ]);
    }
}