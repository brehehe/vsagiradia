<main id="main-container">
    @include('livewire.main.momen.modal')
    <div class="border-bottom">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2">
                <div class="flex-grow-1">
                    <h1 class="h3 fw-bold mb-2">
                        {{ $title }} @section('title',"$title - ")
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
                            Momen
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Semua Momen</h3>
            </div>
        </div>
        <div class="row row-deck">
            @foreach($moments as $result)
            <div class="col-6 col-xl-3">
                <a class="block block-bordered block-rounded block-link-pop link-fx" href="/momen/{{ $result->slug }}">
                    <div class="border-bottom text-center">
                        <img class="w-100 rounded-top" src="{{ asset('assets/images/default-photo.png') }}" alt="Default Photo">
                    </div>
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <span class="fw-semibold text-uppercase fs-sm">{{ $result->nama }}</span>
                        <span class="badge bg-black-50">{{ $result->stories->count() }}</span>
                    </div>
                </a>
            </div>
            @endforeach
            <div class="col-6 col-xl-3">
                <a class="block block-bordered block-rounded block-link-pop link-fx" href="javascript:void(0)" wire:click="modal('tambah')" data-bs-toggle="modal" data-bs-target="#modal">
                    <div class="block-content block-content-full border-bottom text-center">
                        <div style="padding-top: 1.8rem;padding-bottom: 1.7rem;">
                            <i class="fa fa-plus fa-2x text-amethyst"></i>
                        </div>
                    </div>
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <span class="fw-semibold text-uppercase fs-sm">Tambah</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</main>
