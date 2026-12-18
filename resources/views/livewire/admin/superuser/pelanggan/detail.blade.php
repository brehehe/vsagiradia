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
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Profil</h3>
            </div>
            <div class="block-content block-content-full">
                <form action="be_pages_projects_edit.html" method="POST" enctype="multipart/form-data" onsubmit="return false;">
                    <div class="row push">
                        <div class="col-lg-4">
                            <p class="fs-sm text-muted">
                                This is Detail Profile User. Do With Your Own Risk.
                            </p>
                        </div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="mb-4">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" wire:model="name">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" wire:model="email">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" wire:model="no_telp">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Join Date</label>
                                <input type="text" class="form-control" wire:model="created_at" disabled>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="text" class="form-control" wire:model="pw">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">File Terunggah</h3>
            </div>
            <div class="block-content block-content-full">
                <div class="table-responsive">
                    <table class="table table-borderless table-striped table-vcenter fs-xs">
                        <thead>
                            <tr>
                                <th class="text-center">NO</th>
                                <th>Nama File</th>
                                <th>Ukuran</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($uploads as $result)
                            <tr>
                                <td class="text-center">
                                    <strong>{{ $loop->iteration }}</strong>
                                </td>
                                <td>
                                    <a href="{{ asset('storage/'.$result->file) }}" download="{{ $result->nama }}.{{ $result->ekstensi }}" title="{{ $result->nama }}.{{ $result->ekstensi }}">
                                        {{ $result->nama }}.{{ $result->ekstensi }}
                                    </a>
                                </td>
                                <td>
                                    <?php
                                        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
                                        for ($i = 0; $result->ukuran > 1024; $i++) {
                                            $result->ukuran /= 1024;
                                        }
                                        echo round($result->ukuran, 2).' '.$units[$i];
                                    ?>
                                </td>
                                <td>
                                    {!! $result->keterangan !!}
                                </td>
                                <td>
                                    @if($result->status == 0)
                                    <button class="btn btn-sm btn-outline-primary" wire:click="status({{ $result->id }},{{ $result->status }})">
                                        <i class="fa-duotone fa-rotate fa-fw me-2"></i>Proses
                                    </button>
                                    @elseif($result->status == 1)
                                    <button class="btn btn-sm btn-outline-success" wire:click="status({{ $result->id }},{{ $result->status }})">
                                        <i class="fa-duotone fa-check fa-fw me-2"></i>Selesai
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @livewire('admin.user.file.file', ['unique' => $data->unique_id])
    </div>
</main>
