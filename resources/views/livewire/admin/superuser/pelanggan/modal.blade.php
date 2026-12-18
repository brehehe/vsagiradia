<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-transparent mb-0">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Tambah</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="form('{{ $form }}')">
                        <div class="block-content fs-sm scroll">
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name" placeholder="Nama Pelanggan...">
                                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">No. Telp <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('no_telp') is-invalid @enderror" wire:model.defer="no_telp" placeholder="No. Telp...">
                                        @error('no_telp') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">E-Mail <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('email') is-invalid @enderror" wire:model.defer="email" placeholder="E-Mail...">
                                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" wire:model.defer="password" autocomplete="off" placeholder="Password">
                                    <button type="button" class="btn btn-warning" onclick="showPassword()"><i id="changeicon" class="fa fa-eye-slash"></i></button>
                                </div>
                                @error('password') <span class="invalid-feedback text-danger-50 d-block" role="alert">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="block-content block-content-full text-end bg-body">
                            <button type="submit" class="btn btn-{{ $modal_class }}"><i class="fa fa-{{ $modal_icon }} me-1"></i> {{ $modal }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
