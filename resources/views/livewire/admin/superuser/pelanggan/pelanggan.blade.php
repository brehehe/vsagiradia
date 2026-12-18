<main id="main-container">
    @include('livewire.admin.superuser.pelanggan.modal')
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
                        <button class="btn btn-outline-success" wire:click="modal('tambah')" data-bs-toggle="modal" data-bs-target="#modal"><i class="fa fa-plus"></i> Tambah</button>
                    </div>
                </div>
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
                                <th class="text-center">File Terunggah</th>
                                <th>Status</th>
                                <th class="text-center">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $data)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ (($users->currentPage() * $perPage) - $perPage) + $loop->iteration }}</strong>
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
                                <td class="font-size-sm text-center">
                                    {{ $data->uploads()->count() }}
                                </td>
                                <td class="font-size-sm">
                                    @if(!$data->trashed())
                                    <a href="javascript:void(0)" wire:click="delete('soft',{{ $data->id }})"><span class="fs-xs fw-semibold d-inline-block py-1 px-3 rounded-pill bg-info-light text-info" >Aktif</span></a>
                                    @else
                                    <a href="javascript:void(0)" wire:click="delete('restore',{{ $data->id }})"><span class="fs-xs fw-semibold d-inline-block py-1 px-3 rounded-pill bg-danger-light text-danger">Tidak Aktif</span></a>
                                    @endif
                                </td>
                                <td class="text-center font-size-sm">
                                    <a href="/superuser/pelanggan/cerita/{{ $data->unique_id }}" class="btn btn-sm btn-success" title="Cerita">
                                        <i class="fa-duotone fa-book-heart fa-fw"></i>
                                    </a>
                                    <a href="/superuser/pelanggan/{{ $data->unique_id }}" class="btn btn-sm btn-info" title="Detail Pelanggan">
                                        <i class="fa-duotone fa-info fa-fw"></i>
                                    </a>
                                    <button data-bs-toggle="modal" data-bs-target="#modal" class="btn btn-sm btn-warning" title="Edit" wire:click="modal({{ $data->id }})" @if($data->trashed()) disabled @endif>
                                        <i class="fa-duotone fa-pencil-alt fa-fw"></i>
                                    </button>
                                    <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete('force',{{ $data->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
                                        <i class="fa-duotone fa-trash-xmark fa-fw"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        {{ $users->links() }}
                    </div>
                    <div class="col text-end text-muted mt-2 mb-4">
                        Menampilkan {{ $users->firstItem() }} hingga {{ $users->lastItem() }} dari {{ $users->total() }} hasil
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
