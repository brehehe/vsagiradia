@if(Request::is('admin/file'))<main id="main-container">
    <div class="border-bottom">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2">
                <div class="flex-grow-1">
                    <h1 class="h3 fw-bold mb-2">
                        {{ $title }} @section('title',"$title - ")
                    </h1>
                    <h2 class="fs-base lh-base fw-medium text-muted mb-0">
                        This is the best place to keep your photo and video.
                    </h2>
                </div>
                <nav class="flex-shrink-0 mt-3 mt-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0)">Menu</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            File Manager
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content content-full">@endif
        <div class="block block-rounded">
            <ul class="nav nav-tabs nav-tabs-alt nav-tabs-block" role="tablist">
                <li class="nav-item">
                    <button class="nav-link @if($tabs == 'upload') active @endif" wire:click="changetabs('upload')" data-bs-toggle="tab" data-bs-target="#upload">Upload</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link @if($tabs == 'filemanager') active @endif" wire:click="changetabs('filemanager')" data-bs-toggle="tab" data-bs-target="#file_manager">File Manager</button>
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
                            <label class="form-label">Preview :</label>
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
                        <div class="block-content block-content-full">
                            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-upload me-1"></i> Upload</button>
                        </div>
                    </form>
                </div>
                <div class="tab-pane @if($tabs == 'filemanager') active @endif" id="file_manager">
                    <div class="block-content block-content-full">
                        <div class="row">
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-6">
                                        <h1>{{ $category }}</h1>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-floating mb-4">
                                            <select class="form-select" id="category" wire:model="category">
                                                <option value="Photo">Photo</option>
                                                <option value="Video">Video</option>
                                            </select>
                                            <label for="category">Pilih Kategori</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-sm items-push">
                                    @if($category == 'Photo')
                                    @foreach($files->where('tipe','photo') as $item)
                                    <div class="col-3">
                                        <a href="javascript:void(0)" wire:click="detail({{ $item->id }})">
                                            <img class="w-100 rounded option-item" src="{{ asset('storage/'.$item->file) }}" style="height: 150px;object-fit: cover !important;">
                                        </a>
                                    </div>
                                    @endforeach
                                    @elseif($category == 'Video')
                                    @foreach($files->where('tipe','video') as $item)
                                    <div class="col-4 animated fadeIn">
                                        <div class="options-container fx-item-zoom-in rounded">
                                            <video class="w-100 h-100 rounded" controls>
                                                <source src="{{ asset('storage/'.$item->file) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                            <div class="options-overlay bg-primary-dark-op">
                                                <div class="options-overlay-content">
                                                    <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)" wire:click="detail({{ $item->id }})">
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
                                <label class="form-label">Attachment Details :</label>
                                @if($nama_file)
                                @if($category == 'Photo')
                                <img src="{{ asset('storage/'.$nama_file) }}" class="img-fluid w-100 rounded mb-3">
                                @elseif($category == 'Video')
                                <video class="w-100 rounded" controls>
                                    <source src="{{ asset('storage/'.$nama_file) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                @endif
                                @else
                                <img src="{{ asset('assets/images/nophoto.png') }}" class="img-fluid w-100 rounded mb-3" alt="No Photo">
                                @endif
                                <div class="row g-md items-push fs-sm">
                                    <div class="col-4">
                                        Nama File
                                    </div>
                                    <div class="col-8">
                                        <div class="input-group">
                                            <input type="type" class="form-control" wire:model="nama" wire:change="nama()">
                                            <span class="input-group-text">{{ $ekstensi }}</span>
                                        </div>
                                    </div>
                                    @if($category == 'Photo')
                                    <div class="col-4">
                                        Pixels
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-5">
                                                <input type="type" class="form-control" wire:model="width" disabled>
                                            </div>
                                            <div class="col-2" style="padding-top: 5px">
                                                x
                                            </div>
                                            <div class="col-5">
                                                <input type="type" class="form-control" wire:model="height" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-4">
                                        Ukuran
                                    </div>
                                    <div class="col-8">
                                        <input type="text" class="form-control" wire:model="ukuran" disabled>
                                    </div>
                                    <div class="col-4">
                                        Tanggal Unggah
                                    </div>
                                    <div class="col-8">
                                        <input type="text" class="form-control" wire:model="tanggal" disabled>
                                    </div>
                                    <div class="col-4">
                                        Link File
                                    </div>
                                    <div class="col-8">
                                        <input type="text" class="form-control" value="{{ $nama_file ? asset('storage/'.$nama_file) : '' }}" disabled>
                                    </div>
                                </div>
                                <button class="btn btn-outline-danger w-100" onclick="confirm('Apakah Anda Ingin Memindahkannya Ke Sampah?') || event.stopImmediatePropagation()" wire:click="trash()"><i class="fa fa-fw fa-trash me-2"></i>Sampah</button>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full border-top">
                        <div class="form-text">Total : {{ $category == 'Photo' ? $files->where('tipe','photo')->count() : $files->where('tipe','video')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        @if(Request::is('admin/file'))
    </div>
</main>@endif
