<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Berita</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Admin</a></li>
                        <li class="breadcrumb-item">Berita</li>
                        <li class="breadcrumb-item active">Data</li>
                    </ol>
                </div>
                <div class="col-sm-6 text-end">
                    <!-- <div class="btn-group btn-group-pill">
                        <button class="btn btn-primary">Tambah <i class="fa-regular fa-plus ms-2"></i></button>
                    </div> -->
                    <a href="/admin/berita/tambah" class="btn btn-pill btn-outline-primary btn-air-primary">Tambah <i class="fa-regular fa-plus ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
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
                            <th scope="col">Pengunggah</th>
                            <th scope="col">Nama Berita</th>
                            <th scope="col">Tanggal & Waktu</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($news as $data)
                        <tr>
                            <td scope="row" class="text-center font-size-sm">
                                <strong>{{ $news->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ $data->user->name }}
                            </td>
                            <td class="font-size-sm">
                                {{ \Str::limit($data->nama, 40) }}
                            </td>
                            <td class="font-size-sm">
                                {{ $data->created_at }}
                            </td>
                            <td class="font-size-sm">
                                {{ $data->category->nama }}
                            </td>
                            <td class="text-center font-size-sm">
                                <a href="/admin/berita/{{ $data->id }}" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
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
                        Showing {{ $news->firstItem() }} to {{ $news->lastItem() }} out of {{ $news->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $news->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
