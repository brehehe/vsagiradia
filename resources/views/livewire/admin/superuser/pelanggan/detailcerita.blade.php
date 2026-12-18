<main id="main-container">
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-transparent mb-0">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">File Manager</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content block-content-full fs-sm scroll">
                        <div class="row">
                            <div class="col-8">
                                <div class="row g-sm items-push">
                                    @if($category_filemanager == 'foto')
                                    @foreach($files->where('tipe','photo') as $item)
                                    <div class="col-3 animated fadeIn">
                                        <a href="javascript:void(0)" wire:click="pilih_file({{ $item->id }})">
                                            <img class="w-100 rounded option-item" src="{{ asset('storage/'.$item->file) }}" style="height: 150px;object-fit: cover !important;">
                                        </a>
                                    </div>
                                    @endforeach
                                    @elseif($category_filemanager == 'video')
                                    @foreach($files->where('tipe','video') as $item)
                                    <div class="col-4 animated fadeIn">
                                        <div class="options-container fx-item-zoom-in rounded">
                                            <video class="w-100 h-100 rounded" controls>
                                                <source src="{{ asset('storage/'.$item->file) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                            <div class="options-overlay bg-primary-dark-op">
                                                <div class="options-overlay-content">
                                                    <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)" wire:click="pilih_file({{ $item->id }})">
                                                        <i class="fa fa-check text-primary me-1"></i> Pilih
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif
                                </div>
                            </div>
                            <div class="col-4">
                                @if($category_filemanager == 'foto')
                                <label class="form-label">Gambar Yang Anda Pilih :</label>
                                @if($file_id)<img src="{{ asset('storage/'.$file_get->file) }}" class="img-fluid w-100 rounded mb-2">@endif
                                @elseif($category_filemanager == 'video')
                                <label class="form-label">Video Yang Anda Pilih :</label>
                                @if($file_id)
                                <video class="w-100 h-100" controls>
                                    <source src="{{ asset('storage/'.$file_get->file) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                @endif
                                @endif
                                <button class="btn btn-primary w-100" @if(!$file_id) disabled @else wire:click.prevent="show()" @endif><i class="fa fa-check me-1"></i> Tampilkan {{ $category_filemanager == 'foto' ? 'Foto' : 'Video' }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full bg-body">
                        <div class="form-text">Total : {{ $category_filemanager == 'photo' ? $files->where('tipe','photo')->count() : $files->where('tipe','video')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <h1 class="h3 fw-bold mb-2">
                        {{ $title }} @section('title',"$title - ")
                    </h1>
                    <h2 class="h6 fw-medium text-muted mb-0">
                        {{ $application }}
                    </h2>
                </div>
                <div class="col-6 mt-3 text-end">
                    <div class="btn-group">
                        <a href="/superuser/pelanggan/cerita/{{ $unique_id }}" class="btn btn-outline-primary">
                            <i class="fa-duotone fa-arrow-left fa-fw"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Detail</h3>
            </div>
            <div class="block-content block-content-full space-y-4">
                <div class="row">
                    <label class="col-sm-4 col-form-label">Nama Cerita <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" wire:model.defer="nama" placeholder="Nama Cerita...">
                        @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Deskripsi <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <div wire:ignore>
                            <textarea id="deskripsi" wire:model.defer="deskripsi" wire:key="ckeditor-1" x-data x-init="
                            CKEDITOR.replace('deskripsi');
                            CKEDITOR.instances.deskripsi.on('change', function(){ 
                                $dispatch('input', this.getData()); 
                            });
                            CKEDITOR.editorConfig = function( config ) {
                                config.allowedContent = true;
                                config.extraAllowedContent = 'span(*) p(*)';
                            };">{!! $deskripsi !!}
                            </textarea>
                        </div>
                        @error('deskripsi') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Foto Utama <span class="text-danger">*</span></h3>
                <div class="block-options">
                    <a wire:click="filemanager('foto','utama')" href="javascript:void(0)" class="btn-block-option" data-bs-toggle="modal" data-bs-target="#modal"><i class="fa-solid fa-plus"></i></a>
                </div>
            </div>
            <div class="block-content block-content-full">
            </div>
        </div>
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Foto Tambahan <span class="text-white-50">*Opsional</span></h3>
                <div class="block-options">
                    <button class="btn-block-option"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>
            <div class="block-content block-content-full">
                <div class="row">
                    <div class="col-3"></div>
                </div>
            </div>
        </div>
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Video Tambahan <span class="text-white-50">*Opsional</span></h3>
                <div class="block-options">
                    <button class="btn-block-option"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>
            <div class="block-content block-content-full">
                <div class="row">
                    <div class="col-6"></div>
                </div>
            </div>
        </div>
        <button class="btn btn-warning w-100" wire:click="edit"><i class="fa-duotone fa-pencil-alt fa-fw me-2"></i>Perbarui</button>
    </div>
</main>
