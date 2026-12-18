<main id="main-container">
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
                        <a href="/superuser/pelanggan" class="btn btn-outline-primary">
                            <i class="fa-duotone fa-arrow-left fa-fw"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="row mb-3">
            @if($option == 'default')
            <div class="col-9">
                <div class="input-group">
                    <input type="text" class="form-control" wire:model="search" placeholder="Cari Cerita..">
                    <span class="input-group-text">
                        <i class="fa-solid fa-search fa-fw"></i>
                    </span>
                </div>
            </div>
            <div class="col-3">
                <button class="btn btn-primary w-100" wire:click="option('tambah')"><i class="fa-solid fa-plus fa-fw"></i> Tambah Cerita</button>
            </div>
            @else
            <div class="col-9">
                <div class="input-group">
                    <input type="text" class="form-control" wire:model.defer="nama" placeholder="Nama Cerita..">
                    <span class="input-group-text">
                        <i class="fa-solid fa-plus fa-fw"></i>
                    </span>
                </div>
            </div>
            <div class="col-3">
                <div class="btn-group w-100">
                    <button class="btn btn-success" wire:click="form()"><i class="fa-solid fa-plus fa-fw"></i> Tambah</button>
                    <button class="btn btn-danger" wire:click="option('default')"><i class="fa-duotone fa-arrow-left fa-fw"></i> Batal</button>
                </div>
            </div>
            @endif
        </div>
        <div class="row">
            @foreach($stories as $result)
            <div class="col-lg-4">
                <a class="block block-rounded block-link-pop overflow-hidden" href="/superuser/pelanggan/cerita/{{ $user->unique_id }}/{{ $result->slug }}">
                    <!-- <img class="img-fluid" src="" alt="{{ $result->nama }}"> -->
                    <div class="block-content">
                        <h4 class="mb-1">
                            {{ $result->nama }}
                        </h4>
                        <p class="fs-sm fw-medium mb-2">
                            {{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('MMMM DD, Y') }} · <span class="text-muted">{{ $result->created_at->diffForHumans() }}</span>
                        </p>
                        <p class="fs-sm text-muted">
                            {!! Str::limit(strip_tags($result->deskripsi), $limit = 190, $end = '...') !!}
                        </p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="row">
            <div class="col">
                {{ $stories->links() }}
            </div>
            <div class="col text-end text-muted mt-2 mb-4">
                Menampilkan {{ $stories->firstItem() }} hingga {{ $stories->lastItem() }} dari {{ $stories->total() }} hasil
            </div>
        </div>
    </div>
</main>
