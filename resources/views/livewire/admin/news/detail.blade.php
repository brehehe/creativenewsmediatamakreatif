<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>{{ $slug == 'tambah' ? 'Tambah' : 'Edit' }} Berita</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Admin</a></li>
                        <li class="breadcrumb-item">Berita</li>
                        <li class="breadcrumb-item active">Tambah Berita</li>
                    </ol>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="/admin/berita/data" class="btn btn-pill btn-outline-dark btn-air-dark"><i class="fa-solid fa-arrow-left me-2"></i>Kembali</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <form class="theme-form" wire:submit.prevent="submit">
                <div class="card-body">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Berita</label>
                        <div class="col-sm-9">
                            <input class="form-control @error('nama') is-invalid @enderror" type="text" placeholder="Nama Berita..." wire:model.defer="nama">
                            @error('nama')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kategori</label>
                        <div class="col-sm-9">
                            <select class="form-select digits @error('category_id') is-invalid @enderror" wire:model.defer="category_id">
                                <option value="">--- Pilih Kategori ---</option>
                                @foreach($categories->whereNotIn('id', [3]) as $result)
                                <option value="{{ $result->id }}">{{ $result->nama }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Tipe Album</label>
                        <div class="col-sm-9">
                            <div class="form-check-inline radio radio-primary">
                                <input class="form-check-input @error('tipe') is-invalid @enderror" type="radio" name="tipe" id="foto" value="0" wire:model.lazy="tipe">
                                <label class="form-check-label" for="foto">Foto</label>
                            </div>
                            <div class="form-check-inline radio radio-primary">
                                <input class="form-check-input @error('tipe') is-invalid @enderror" type="radio" name="tipe" id="video" value="1" wire:model.lazy="tipe">
                                <label class="form-check-label" for="video">Video</label>
                            </div>
                            @error('tipe')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">{{ $tipe == 0 ? 'Upload Foto' : 'Link Embed Youtube' }}</label>
                        <div class="col-sm-9">
                            @if($tipe == 0)
                            <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true" x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                                <input wire:model.lazy="album_foto" type="file" class="@error('album_foto') is-invalid @enderror">
                                <div x-show="isUploading">
                                    <progress max="100" x-bind:value="progress"></progress>
                                </div>
                            </div>
                            @error('album_foto')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            @elseif($tipe == 1)
                            <textarea class="form-control @error('album_video') is-invalid @enderror" wire:model.defer="album_video" placeholder="T3E9Wjbq44E"></textarea>
                            <span class="text-secondary">*https://www.youtube.com/watch?v=???????????????</span>
                            @error('album_video')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            @endif
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Preview {{ $tipe == 0 ? 'Foto' : 'Video' }}</label>
                        <div class="col-sm-9">
                            @if($tipe == 0)
                            @if($album_foto)
                            <img src="{{ $album_foto->temporaryUrl() }}" class="w-100 img-rounded" style="height: 400px">
                            @else
                            @if(is_numeric($slug))
                            <img src="{{ asset('storage/'.$preview_foto) }}" class="w-100 img-rounded" style="height: 400px">
                            @endif
                            @endif
                            @elseif($tipe == 1)
                            <iframe class="w-100" style="border-radius: 0.25rem;height: 400px" src="https://www.youtube.com/embed/{{ $album_video }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            @endif
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Deskripsi Berita</label>
                        <div class="col-sm-9">
                            <div wire:ignore>
                                <textarea id="editor" data-note="@this" wire:model.defer="deskripsi">{{ $deskripsi }}</textarea>
                            </div>
                            @error('deskripsi')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary w-100" type="submit" id="submit"><i class="fa-solid fa-check me-2"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
