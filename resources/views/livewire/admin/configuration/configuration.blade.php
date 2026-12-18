<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Konfigurasi</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Admin</a></li>
                        <li class="breadcrumb-item active">Konfigurasi</li>
                    </ol>
                </div>
                <div class="col-sm-6 text-end">
                    <!-- <div class="btn-group btn-group-pill">
                        <button class="btn btn-primary">Tambah <i class="fa-regular fa-plus ms-2"></i></button>
                    </div> -->
                    <!-- <a href="/admin/berita/tambah" class="btn btn-pill btn-outline-primary btn-air-primary">Tambah <i class="fa-regular fa-plus ms-2"></i></a> -->
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header pb-0">
                <h5>Konfigurasi / Instagram </h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link {{ $slug == 'instagram' ? 'active' : null }}" data-bs-toggle="tab" href="#instagram" wire:click="mount_change('instagram')">
                            <i class="fa-brands fa-instagram"></i>Instagram
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $slug == 'mediasosial' ? 'active' : null }}" data-bs-toggle="tab" href="#mediasosial" wire:click="mount_change('mediasosial')">
                            <i class="fa-regular fa-photo-film-music"></i>Media Sosial
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $slug == 'pengguna' ? 'active' : null }}" data-bs-toggle="tab" href="#pengguna" wire:click="mount_change('pengguna')">
                            <i class="fa-regular fa-users"></i>Pengguna
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade {{ $slug == 'instagram' ? 'show active' : null }}" id="instagram">
                        <div class="row mb-0 m-t-30">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="d-block">Link Embed <code>*</code></label>
                                    <textarea class="form-control @error('instagram') is-invalid @enderror" wire:model.defer="instagram" placeholder="Link Embed Instagram..." style="height: 750px"></textarea>
                                </div>
                                <button class="btn btn-warning w-100" wire:click.prevent="update()">Perbarui</button>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="d-block">Preview <code>*</code></label>
                                    <div wire:ignore>
                                        {!! $instagram !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade {{ $slug == 'mediasosial' ? 'show active' : null }}" id="mediasosial">
                        <form wire:submit.prevent="update" class="mt-3">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label>Media Sosial</label>
                                    <select class="form-select digits @error('icon') is-invalid @enderror" wire:model.defer="icon">
                                        <option value="">--- Pilih Media Sosial ---</option>
                                        <option value="instagram">Instagram</option>
                                        <option value="youtube">Youtube</option>
                                        <option value="twitter">Twitter</option>
                                        <option value="whatsapp">Whatsapp</option>
                                        <option value="line">Line</option>
                                        <option value="telegram">Telegram</option>
                                    </select>
                                    @error('icon') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-6">
                                    <label>Link</label>
                                    <input type="text" class="form-control @error('link') is-invalid @enderror" wire:model.defer="link" placeholder="Link Akun...">
                                    @error('link') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-6">
                                    <label>Warna <code>*Hex Color (<a href="https://www.w3schools.com/colors/colors_picker.asp" target="_blank">Cari</a>)</code></label>
                                    <input type="text" class="form-control @error('warna') is-invalid @enderror" wire:model.lazy="warna" placeholder="Warna...">
                                    @error('warna') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-6">
                                    <label>Tips</label>
                                    <input type="text" class="form-control @error('tips') is-invalid @enderror" wire:model.lazy="tips" placeholder="Masukkan Tips...">
                                    @error('tips') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12 mt-3">
                                    @if(!$data_id)
                                    <button class="btn btn-success w-100" type="submit">Tambah <i class="fa-regular fa-plus ms-2"></i></button>
                                    @else
                                    <div class="btn-group btn-group-pill w-100">
                                        <button class="btn btn-dark" wire:click.prevent="clear">Batal <i class="fa-regular fa-x ms-2"></i></button>
                                        <button class="btn btn-warning" type="submit">Perbarui <i class="fa-regular fa-pencil ms-2"></i></button>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                        <div class="row mt-4">
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-4 mb-3 d-flex">
                                        <div class="col-form-label pe-2">Show</div>
                                        <select class="form-select digits" wire:model="perPage_sosmeds">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                        <div class="col-form-label ps-2">entries</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
                                    <input class="form-control" type="text" placeholder="Cari Sesuatu.." wire:model="search_sosmeds">
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center">NO</th>
                                        <th scope="col">Link</th>
                                        <th scope="col">Media Sosial</th>
                                        <th scope="col">Warna</th>
                                        <th scope="col">Tips</th>
                                        <th scope="col">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sosmeds as $data)
                                    <tr>
                                        <td scope="row" class="text-center font-size-sm">
                                            <strong>{{ $sosmeds->currentPage() * $perPage_sosmeds - $perPage_sosmeds + $loop->iteration }}</strong>
                                        </td>
                                        <td class="font-size-sm">
                                            <a href="{{ $data->link }}" target="_blank"><b>Kunjungi Link</b></a>
                                        </td>
                                        <td class="font-size-sm">
                                            <i class="fab fa-fw fa-{{ $data->icon }}"></i> {{ Str::ucfirst($data->icon) }}
                                        </td>
                                        <td class="font-size-sm">
                                            <span style="color: {{ $data->warna }}">{{ $data->warna }}</span>
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $data->tips }}
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <a href="javascript:void(0)" wire:click="edit({{ $data->id }})" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $data->id }})" class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="row mt-4">
                            <div class="col-6 d-flex align-item-center">
                                Showing {{ $sosmeds->firstItem() }} to {{ $sosmeds->lastItem() }} out of {{ $sosmeds->total() }} results
                            </div>
                            <div class="col-6 text-end float-end pull-end">
                                {{ $sosmeds->links('vendor.livewire.bootstrap') }}
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade {{ $slug == 'pengguna' ? 'show active' : null }}" id="pengguna">
                        <form wire:submit.prevent="update" class="mt-3">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label>Role</label>
                                    <select class="form-select digits @error('role') is-invalid @enderror" wire:model.defer="role">
                                        <option value="">--- Pilih Role ---</option>
                                        <option value="1">Superuser</option>
                                        <option value="2">Admin</option>
                                    </select>
                                    @error('role') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-6">
                                    <label>Nama Akun</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.lazy="name" placeholder="Nama Akun...">
                                    @error('name') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-6">
                                    <label>E-Mail</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model.lazy="email" placeholder="Email..." autocomplete="off">
                                    @error('email') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-6">
                                    <label>Password</label>
                                    <input type="text" class="form-control @error('password') is-invalid @enderror" wire:model.lazy="password" placeholder="Password..." autocomplete="off">
                                    @error('password') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12 mt-3">
                                    @if(!$data_id)
                                    <button class="btn btn-success w-100" type="submit">Tambah <i class="fa-regular fa-plus ms-2"></i></button>
                                    @else
                                    <div class="btn-group btn-group-pill w-100">
                                        <button class="btn btn-dark" wire:click.prevent="clear">Batal <i class="fa-regular fa-x ms-2"></i></button>
                                        <button class="btn btn-warning" type="submit">Perbarui <i class="fa-regular fa-pencil ms-2"></i></button>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                        <div class="row mt-4">
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-4 mb-3 d-flex">
                                        <div class="col-form-label pe-2">Show</div>
                                        <select class="form-select digits" wire:model="perPage_sosmeds">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                        <div class="col-form-label ps-2">entries</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
                                    <input class="form-control" type="text" placeholder="Cari Sesuatu.." wire:model="search_sosmeds">
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center">NO</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">E-Mail</th>
                                        <th scope="col">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $data)
                                    <tr>
                                        <td scope="row" class="text-center font-size-sm">
                                            <strong>{{ $users->currentPage() * $perPage_users - $perPage_users + $loop->iteration }}</strong>
                                        </td>
                                        <td class="font-size-sm">
                                            @if($data->role == 1)
                                            Superuser
                                            @elseif($data->role == 2)
                                            Admin
                                            @endif
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $data->name }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $data->email }}
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <a href="javascript:void(0)" wire:click="edit({{ $data->id }})" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $data->id }})" class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="row mt-4">
                            <div class="col-6 d-flex align-item-center">
                                Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} out of {{ $users->total() }} results
                            </div>
                            <div class="col-6 text-end float-end pull-end">
                                {{ $users->links('vendor.livewire.bootstrap') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
