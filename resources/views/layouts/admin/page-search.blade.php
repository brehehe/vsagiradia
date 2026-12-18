<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2">
            <select class="form-select" wire:model="perPage" style="width: 90px">
                <option value="10">10</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="col-lg-6"></div>
        <div class="col-lg-4">
            <div class="input-group">
                <button class="btn btn-primary" disabled>
                    <i class="fa fa-search me-1"></i>
                </button>
                <input type="text" class="form-control form-control-lg" wire:model="search" placeholder="Cari Sesuatu...">
            </div>
        </div>
    </div>
</div>
