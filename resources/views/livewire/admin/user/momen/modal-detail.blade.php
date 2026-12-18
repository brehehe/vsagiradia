<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal-block-tabs-alt" aria-hidden="true">
        <div class="modal-dialog @if($modal_type == 'filemanager') modal-xl @endif modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-transparent mb-0">
                    @if($modal_type == 'cerita')
                    <div class="block-header block-header-default">
                        <h3 class="block-title">{{ $modal }}</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="form('cerita','{{ $form }}')">
                        <div class="block-content block-content-full fs-sm scroll">
                            <div class="mb-3">
                                <label class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" wire:model.defer="nama" placeholder="Nama Cerita...">
                                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            @if($modal == 'Tambah')
                            <div class="mb-3">
                                <label class="form-label">Tipe <span class="text-danger">*</span></label>
                                <div class="space-x-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="foto" name="tipe" wire:model.defer="tipe" value="foto">
                                        <label class="form-check-label" for="foto">Foto</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="video" name="tipe" wire:model.defer="tipe" value="video">
                                        <label class="form-check-label" for="video">Video</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="cerita" name="tipe" wire:model.defer="tipe" value="cerita">
                                        <label class="form-check-label" for="cerita">Cerita</label>
                                    </div>
                                </div>
                                @error('tipe') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            @elseif($modal == 'Edit')
                            <hr>
                            @foreach($stories->where('id', $story_id) as $value)
                            @if($value->tipe == 'foto')
                            <label class="form-label">Photo :</label>
                            <div class="row g-sm items-push">
                                @foreach($substory as $item)
                                <div class="col-4 animated fadeIn">
                                    <div class="options-container fx-item-zoom-in rounded">
                                        <img class="img-fluid w-100 rounded option-item" src="{{ asset('storage/'.$item->photo->file) }}">
                                        <div class="options-overlay bg-primary-dark-op">
                                            <div class="options-overlay-content">
                                                <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)" wire:click.prevent="delete('substory',{{ $item->id }})">
                                                    <i class="fa fa-times text-danger me-1"></i> Hapus
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @elseif($value->tipe == 'video')
                            @elseif($value->tipe == 'cerita')
                            <div class="mb-3">
                                <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" wire:model.defer="deskripsi" placeholder="Deskripsi Cerita..." style="height: 163px"></textarea>
                                <div class="form-text">Feel free to use common tags: &lt;blockquote&gt;, &lt;strong&gt;, &lt;em&gt;</div>
                                @error('deskripsi') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            @endif
                            @endforeach
                            @endif
                        </div>
                        <div class="block-content block-content-full text-end bg-body">
                            <button type="submit" class="btn btn-{{ $modal_class }}"><i class="fa fa-{{ $modal_icon }} me-1"></i> {{ $modal }}</button>
                        </div>
                    </form>
                    @elseif($modal_type == 'filemanager')
                    <ul class="nav nav-tabs nav-tabs-alt" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link @if($tabs == 'upload') active @endif" wire:click="changetabs('upload')" data-bs-toggle="tab" data-bs-target="#upload">Upload</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link @if($tabs == 'filemanager') active @endif" wire:click="changetabs('filemanager')" data-bs-toggle="tab" data-bs-target="#file_manager">File Manager</button>
                        </li>
                        <li class="nav-item ms-auto">
                            <button class="nav-link" wire:click.prevent="close()" data-bs-dismiss="modal">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane @if($tabs == 'upload') active @endif" id="upload">
                            <form wire:submit.prevent="upload">
                                <div class="block-content block-content-full fs-sm scroll">
                                    <div class="mb-3">
                                        <label class="form-label">Gambar / Photo / Video <span class="text-danger">*PNG / JPG / JPEG / MP4</span></label>
                                        <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true" x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                                            <input wire:model.lazy="file" class="@error('file') is-invalid @enderror" type="file" multiple>
                                            <div x-show="isUploading">
                                                <progress max="100" x-bind:value="progress"></progress>
                                            </div>
                                        </div>
                                        <div class="form-text">*Support Multiple Files</div>
                                        @error('file.*') <span class="invalid-feedback text-danger-50 d-block">*{{ $message }}</span> @enderror
                                    </div>
                                    <hr>
                                    <label class="form-label">Preview Photo :</label>
                                    <div class="row g-sm items-push">
                                        @if($file)
                                        @foreach($file as $item)
                                        @if($item->guessExtension() == 'mp4')
                                        <div class="col-4">
                                            <video class="w-100 h-100 rounded" controls>
                                                <source src="{{ $item->temporaryUrl() }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                        @else
                                        <div class="col-4">
                                            <img class="img-fluid w-100 rounded" src="{{ $item->temporaryUrl() }}">
                                        </div>
                                        @endif
                                        @endforeach
                                        @endif
                                    </div>
                                </div>
                                <div class="block-content block-content-full text-end bg-body">
                                    <button type="submit" class="btn btn-primary w-100"><i class="fa fa-upload me-1"></i> Upload</button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane @if($tabs == 'filemanager') active @endif" id="file_manager">
                            <div class="block-content block-content-full fs-sm scroll">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-6">
                                                <h1>{{ $category_filemanager }}</h1>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-floating mb-4">
                                                    <select class="form-select" id="category_filemanager" wire:model="category_filemanager">
                                                        <option value="Photo">Photo</option>
                                                        <option value="Video">Video</option>
                                                    </select>
                                                    <label for="category_filemanager">Pilih Kategori</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row g-sm items-push">
                                            @if($category_filemanager == 'Photo')
                                            @foreach($files->where('tipe','photo') as $item)
                                            <div class="col-4 animated fadeIn">
                                                <div class="options-container fx-item-zoom-in rounded">
                                                    <img class="img-fluid w-100 rounded option-item" src="{{ asset('storage/'.$item->file) }}">
                                                    <div class="options-overlay bg-primary-dark-op">
                                                        <div class="options-overlay-content">
                                                            <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)" wire:click="pilih('photo',{{ $item->id }})">
                                                                <i class="fa fa-check text-primary me-1"></i> Pilih
                                                            </a>
                                                            <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)">
                                                                <i class="fa fa-times text-danger me-1"></i> Delete
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                            @elseif($category_filemanager == 'Video')
                                            @foreach($videos->where('tipe','video') as $item)
                                            <div class="col-4 animated fadeIn">
                                                <div class="options-container fx-item-zoom-in rounded">
                                                    <video class="w-100 h-100 rounded" controls>
                                                        <source src="{{ asset('storage/'.$item->file) }}" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                    <div class="options-overlay bg-primary-dark-op">
                                                        <div class="options-overlay-content">
                                                            <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)" wire:click="pilih('video',{{ $item->id }})">
                                                                <i class="fa fa-check text-primary me-1"></i> Pilih
                                                            </a>
                                                            <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)">
                                                                <i class="fa fa-times text-danger me-1"></i> Delete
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
                                        @if($category_filemanager == 'Photo')
                                        <label class="form-label">Gambar Yang Anda Pilih :</label>
                                        @if($photo_id)<img src="{{ asset('storage/'.$photo->file) }}" class="img-fluid w-100 rounded mb-2">@endif
                                        <button class="btn btn-primary w-100" @if(!$photo_id) disabled @else wire:click.prevent="show" @endif><i class="fa fa-check me-1"></i> Tampilkan Gambar</button>
                                        @elseif($category_filemanager == 'Video')
                                        <label class="form-label">Video Yang Anda Pilih :</label>
                                        @if($video_id)
                                        <video class="w-100 h-100" controls>
                                            <source src="{{ asset('storage/'.$video->file) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        @endif
                                        <button class="btn btn-primary w-100" @if(!$video_id) disabled @else wire:click.prevent="show" @endif><i class="fa fa-check me-1"></i> Tampilkan Video</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="block-content block-content-full bg-body">
                                <div class="form-text">Total : {{ $category_filemanager == 'photo' ? $files->where('tipe','photo')->count() : $files->where('tipe','video')->count() }}</div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
