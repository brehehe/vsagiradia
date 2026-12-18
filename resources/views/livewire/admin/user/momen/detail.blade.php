<main id="main-container">
    @include('livewire.main.momen.modal-detail')
    <div class="border-bottom">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2">
                <div class="flex-grow-1">
                    <h1 class="h3 fw-bold mb-2">
                        {{ $result->nama }} @section('title',"$result->nama - ")
                    </h1>
                    <h2 class="fs-base lh-base fw-medium text-muted mb-0">
                        Save all of your moments in here.
                    </h2>
                </div>
                <nav class="flex-shrink-0 mt-3 mt-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0)">Menu</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            <a href="/momen" class="link-fx">Momen</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            {{ $result->nama }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <a href="{{ url()->previous() == url()->current() ? '/momen' : url()->previous() }}">
                    <h3 class="block-title text-primary"><i class="fa fa-fw fa-chevron-left me-1"></i> Kembali</h3>
                </a>
                <div class="block-options">
                    <button class="btn-block-option" wire:click="modal('momen',{{ $result->id }})">
                        <i class="fa fa-fw fa-pencil-alt"></i>
                    </button>
                    <button class="btn-block-option">
                        <i class="far fa-fw fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        <ul class="timeline timeline-alt timeline-centered">
            @foreach($stories as $item)
            @if($item->tipe == 'foto')
            <li class="timeline-event">
                <div class="timeline-event-icon bg-success">
                    <i class="fa fa-images"></i>
                </div>
                <div class="timeline-event-block">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">{{ $item->nama }}</h3>
                            <div class="block-options">
                                <button class="btn-block-option" wire:click="modal('filemanager',{{ $item->id }})" data-bs-toggle="modal" data-bs-target="#modal">
                                    <i class="fa fa-fw fa-plus"></i>
                                </button>
                                <button class="btn-block-option" wire:click="modal('cerita',{{ $item->id }})" data-bs-toggle="modal" data-bs-target="#modal">
                                    <i class="fa fa-fw fa-pencil-alt"></i>
                                </button>
                                <button class="btn-block-option" onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete('story',{{ $item->id }})">
                                    <i class="far fa-fw fa-trash-alt"></i>
                                </button>
                            </div>
                            <div class="block-options">
                                <div class="timeline-event-time block-options-item fs-sm">
                                    <em class="text-muted">{{ \Carbon\Carbon::createFromTimestamp(strtotime($item->created_at))->isoFormat('dddd, D MMMM Y') }} {{ $item->created_at->format('H:i') }}</em>
                                </div>
                            </div>
                        </div>
                        <div id="carouselExampleControls" class="carousel slide">
                            <div class="carousel-inner">
                                @if(!$item->substories->count())
                                <div class="carousel-item active">
                                    <img src="{{ asset('assets/images/nophoto.png') }}" class="d-block img-fluid w-100 rounded-bottom" alt="No Photo">
                                </div>
                                @endif
                                @foreach($item->substories as $key => $value)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <a href="javascript:void(0)" data-fancybox="{{ $item->tipe }}-{{ $item->id }}" data-src="{{ asset('storage/'.$value->files->file) }}"><img src="{{ asset('storage/'.$value->files->file) }}" class="d-block img-fluid w-100 rounded-bottom" alt="{{ $value->files->nama }}"></a>
                                </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </li>
            @elseif($item->tipe == 'video')
            <li class="timeline-event">
                <div class="timeline-event-icon bg-smooth">
                    <i class="far fa-file-alt"></i>
                </div>
                <div class="timeline-event-block">
                    <div class="block block-rounded mb-0">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">{{ $item->nama }}</h3>
                            <div class="block-options">
                                <button class="btn-block-option" wire:click="modal('filemanager',{{ $item->id }})" data-bs-toggle="modal" data-bs-target="#modal">
                                    <i class="fa fa-fw fa-plus"></i>
                                </button>
                                <button class="btn-block-option" wire:click="modal('cerita',{{ $item->id }})" data-bs-toggle="modal" data-bs-target="#modal">
                                    <i class="fa fa-fw fa-pencil-alt"></i>
                                </button>
                                <button class="btn-block-option" onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete('story',{{ $item->id }})">
                                    <i class="far fa-fw fa-trash-alt"></i>
                                </button>
                            </div>
                            <div class="block-options">
                                <div class="timeline-event-time block-options-item fs-sm">
                                    <em class="text-muted">{{ \Carbon\Carbon::createFromTimestamp(strtotime($item->created_at))->isoFormat('dddd, D MMMM Y') }} {{ $item->created_at->format('H:i') }}</em>
                                </div>
                            </div>
                        </div>
                        @if(!$item->substories->count())
                        <div class="block-content block-content-full">
                            <div class="text-muted">Video belum ditambahkan.</div>
                        </div>
                        @endif
                    </div>
                    @foreach($item->substories as $value)
                    <video class="w-100 h-100 rounded-bottom" controls>
                        <source src="{{ asset('storage/'.$value->files->file) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    @endforeach
                </div>
            </li>
            @elseif($item->tipe == 'cerita')
            <li class="timeline-event">
                <div class="timeline-event-icon bg-smooth">
                    <i class="far fa-file-alt"></i>
                </div>
                <div class="timeline-event-block block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">{{ $item->nama }}</h3>
                        <div class="block-options">
                            <button class="btn-block-option" wire:click="modal('cerita',{{ $item->id }})" data-bs-toggle="modal" data-bs-target="#modal">
                                <i class="fa fa-fw fa-pencil-alt"></i>
                            </button>
                            <button class="btn-block-option" onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete('story',{{ $item->id }})">
                                <i class="far fa-fw fa-trash-alt"></i>
                            </button>
                        </div>
                        <div class="block-options">
                            <div class="timeline-event-time block-options-item fs-sm">
                                <em class="text-muted">{{ \Carbon\Carbon::createFromTimestamp(strtotime($item->created_at))->isoFormat('dddd, D MMMM Y') }} {{ $item->created_at->format('H:i') }}</em>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full fs-sm">
                        @if(!$item->substories->count())
                        <div class="text-muted">Cerita belum ditambahkan.</div>
                        @endif
                        @foreach($item->substories as $key => $value)
                        <p class="mb-0">
                            {!! $value->deskripsi !!}
                        </p>
                        @endforeach
                    </div>
                </div>
            </li>
            @endif
            @endforeach
            <li class="timeline-event" style="margin-bottom: 9%;">
                <a href="javascript:void(0)" wire:click="modal('cerita','tambah')" data-bs-toggle="modal" data-bs-target="#modal">
                    <div class="timeline-event-icon bg-primary">
                        <i class="fa fa-plus"></i>
                    </div>
                    <div class="timeline-event-block">
                        <div class="block-options">
                            <div class="timeline-event-time block-options-item fs-sm">
                                <div class="text-muted">Tambah Cerita</div>
                            </div>
                        </div>
                    </div>
                </a>
            </li>
        </ul>
    </div>
</main>
