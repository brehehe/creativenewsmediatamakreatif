<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Kategori Berita</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Admin</a></li>
                        <li class="breadcrumb-item">Berita</li>
                        <li class="breadcrumb-item active">Kategori</li>
                    </ol>
                </div>
                <div class="col-sm-6 text-end">
                    <!-- <button class="btn btn-pill btn-outline-primary btn-air-primary">Tambah <i class="fa-regular fa-plus ms-2"></i></button> -->
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <form wire:submit.prevent="form">
                    <div class="row">
                        <div class="col-8">
                            <input class="form-control @error('nama') is-invalid @enderror" type="text" placeholder="Nama Kategori..." wire:model.defer="nama">
                            @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-4">
                            @if(!$data_id)
                            <button class="btn btn-success btn-air-success w-100" type="submit">Tambah <i class="fa-regular fa-plus ms-2"></i></button>
                            @else
                            <div class="btn-group btn-group-pill w-100">
                                <button class="btn btn-dark" wire:click.prevent="clear">Batal <i class="fa-regular fa-x ms-2"></i></button>
                                <button class="btn btn-warning" type="submit">Perbarui <i class="fa-regular fa-pencil ms-2"></i></button>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <div class="row">
                            <div class="col-4 mb-3 d-flex">
                                <div class="col-form-label pe-2">Show</div>
                                <select class="form-select digits" wire:model="perPage">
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
                            <input class="form-control" type="text" placeholder="Cari Sesuatu.." wire:model="search">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">NO</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $data)
                        <tr>
                            <td scope="row" class="text-center font-size-sm">
                                <strong>{{ $categories->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ $data->nama }}
                            </td>
                            <td class="text-center font-size-sm">
                                <a wire:click="edit({{ $data->id }})" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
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
            <div class="card-body">
                <div class="row">
                    <div class="col-6 d-flex align-item-center">
                        Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} out of {{ $categories->total() }} results
                    </div>
                    <div class="col-6">
                        {{ $categories->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
