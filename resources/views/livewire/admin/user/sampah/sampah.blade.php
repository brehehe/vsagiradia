<main id="main-container">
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
                            Sampah
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded">
            <div class="block-header block-header-default mb-4">
                <h3 class="block-title">Table Pelanggan</h3>
            </div>
            @include('layouts.admin.page-search')
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-borderless table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">NO</th>
                                <th>Nama</th>
                                <th>E-Mail</th>
                                <th>No. Telp</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($files as $data)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ (($files->currentPage() * $perPage) - $perPage) + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->name }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->email }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->no_telp }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <button data-bs-toggle="modal" data-bs-target="#modal" class="btn btn-sm btn-warning" title="Edit" wire:click="modal({{ $data->id }})" @if($data->trashed()) disabled @endif>
                                        <i class="fa fa-fw fa-pencil-alt"></i>
                                    </button>
                                    <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete('force',{{ $data->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
                                        <i class="fa fa-fw fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        {{ $files->links() }}
                    </div>
                    <div class="col text-end text-muted mt-2 mb-4">
                        Menampilkan {{ $files->firstItem() }} hingga {{ $files->lastItem() }} dari {{ $files->total() }} hasil
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
