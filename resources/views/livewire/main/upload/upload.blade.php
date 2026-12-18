<div>
    <main>
        <section class="bg-dark pattern-overlay-3 position-relative text-center">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <h1 class="text-white-stroke display-6">Upload</h1>
                        <p>Upload your photos or videos in here, we will make a story about it.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="pt-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <form wire:submit.prevent="store()">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4>File Upload</h4>
                                    <div class="mb-3">
                                        <input type="file" class="form-control @error('file') is-invalid @enderror" wire:model="file" accept=".zip">
                                        <small class="form-text text-muted">Please upload your photos or videos in ZIP file !</small>
                                        @error('file') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <h4>Information <span class="text-secondary">*Optional</span></h4>
                                    <div class="mb-3">
                                        <textarea class="form-control @error('keterangan') is-invalid @enderror" wire:model.defer="keterangan" placeholder="Information..." style="height: 100px"></textarea>
                                        <small class="form-text text-muted">Type if you have information from the file upload.</small>
                                        @error('information') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-outline-danger w-100" type="submit"><i class="fad fa-cloud-upload-alt me-2"></i>Upload</button>
                        </form>
                    </div>
                    <div class="col-12 mt-3">
                        <h4>History Uploads</h4>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">File Name</th>
                                    <th scope="col">File Size</th>
                                    <th scope="col">Information</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Option</th>
                                </tr>
                            </thead>
                            <tbody wire:poll.10s>
                                @foreach($uploads as $result)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $result->nama }}</td>
                                    <td>{{ $result->ukuran }}</td>
                                    <td>{{ $result->keterangan }}</td>
                                    <td>
                                        @if($result->status == 0)
                                        <a class="btn btn-dark btn-sm"><i class="fad fa-ban me-2"></i>Unprocessed</a>
                                        @elseif($result->status == 1)
                                        <button class="btn btn-primary btn-sm">
                                            <span class="spinner-border spinner-border-sm"></span>
                                            Under Process...
                                        </button>
                                        @elseif($result->status == 2)
                                        <a class="btn btn-success btn-sm"><i class="fad fa-check-circle me-2"></i>Complete</a>
                                        @endif
                                    </td>
                                    <td>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
