<main id="main-container">
    <div class="border-top border-bottom">
        <div class="content content-boxed py-3">
            {{--<div class="row row-cols-auto">
                
                @foreach($moments as $result)
                <div class="col">
                    <button class="btn rounded-pill btn-alt-secondary">{{ $result->nama }}</button>
                </div>
                @endforeach
            </div>--}}
            <div class="text-nowrap text-center" style="overflow-x: auto;white-space: nowrap;">
                <div class="col d-inline-block">
                    <button class="btn rounded-pill btn-light">Semua</button>
                </div>
                @foreach($moments as $result)
                <div class="col d-inline-block">
                    <button class="btn rounded-pill btn-alt-secondary">{{ $result->nama }}</button>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">
                    <i class="fa fa-play fa-fw me-1 text-primary"></i> Foto Terbaru
                </h3>
            </div>
            <div class="js-slider slick-nav-black slick-nav-hover slick-dotted-inner slick-dotted-white" data-dots="true" data-arrows="true" data-slides-to-show="3" data-center-mode="true" data-autoplay="true" data-autoplay-speed="3000">
                <div>
                    <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo15@2x.jpg') }}" alt="">
                </div>
                <div>
                    <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo16@2x.jpg') }}" alt="">
                </div>
                <div>
                    <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo17@2x.jpg') }}" alt="">
                </div>
                <div>
                    <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo18@2x.jpg') }}" alt="">
                </div>
                <div>
                    <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo19@2x.jpg') }}" alt="">
                </div>
            </div>
        </div>
        <div class="row row-deck">
            <div class="col-sm-6 col-xxl-3">
                <a class="block block-bordered block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="border-bottom text-center">
                        <img class="w-100 rounded-top" src="{{ asset('assets/images/default-photo.png') }}" style="height: 130px;object-fit: cover !important;" alt="">
                    </div>
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <span class="fw-semibold text-uppercase fs-sm">Pernikahan</span>
                        <span class="badge bg-black-50">23</span>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-xxl-3">
                <a class="block block-bordered block-rounded block-link-pop" href="javascript:void(0)">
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
        <div id="cerita">
            <div class="block block-rounded">
                <a class="text-muted" data-bs-toggle="collapse" data-bs-parent="#cerita" href="#kelahiran-1">
                    <div class="block-header block-header-default">
                        <h3 class="block-title"><i class="far fa-heart fa-fw me-1 text-primary"></i> Kelahiran Anak Pertama</h3>
                        <div class="block-options">
                            <i class="fa fa-fw fa-chevron-down"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div id="kelahiran-1" class="collapse show" data-bs-parent="#cerita">
                <ul class="timeline timeline-alt timeline-centered">
                    <li class="timeline-event">
                        <div class="timeline-event-icon bg-success">
                            <i class="fa fa-images"></i>
                        </div>
                        <div class="timeline-event-block">
                            <div class="block block-rounded">
                                <div class="block-header block-header-default">
                                    <h3 class="block-title">Bidan Rengganik </h3>
                                    <div class="block-options">
                                        <div class="timeline-event-time block-options-item fs-sm">
                                            <em class="text-muted">23 November 2018 08:33</em>
                                        </div>
                                    </div>
                                </div>
                                <div class="js-slider slick-nav-black slick-nav-hover slick-dotted-inner slick-dotted-white" data-dots="true" data-arrows="true" data-slides-to-show="1" data-center-mode="true" data-autoplay="true" data-autoplay-speed="3000">
                                    <div>
                                        <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo15@2x.jpg') }}" alt="">
                                    </div>
                                    <div>
                                        <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo16@2x.jpg') }}" alt="">
                                    </div>
                                    <div>
                                        <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo17@2x.jpg') }}" alt="">
                                    </div>
                                    <div>
                                        <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo18@2x.jpg') }}" alt="">
                                    </div>
                                    <div>
                                        <img class="img-fluid" src="{{ asset('assets/admin/media/photos/photo19@2x.jpg') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="timeline-event">
                        <div class="timeline-event-icon bg-smooth">
                            <i class="far fa-file-alt"></i>
                        </div>
                        <div class="timeline-event-block block block-rounded">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Cerita</h3>
                                <div class="block-options">
                                    <button type="button" class="btn-block-option">
                                        <i class="fa fa-fw fa-pencil-alt"></i>
                                    </button>
                                    <button type="button" class="btn-block-option">
                                        <i class="far fa-fw fa-trash-alt"></i>
                                    </button>
                                </div>
                                <div class="block-options">
                                    <div class="timeline-event-time block-options-item fs-sm">
                                        <em class="text-muted">23 November 2018 08:33</em>
                                    </div>
                                </div>
                            </div>
                            <div class="block-content fs-sm">
                                <p>Cinta tidak kenal waktu, kondisimu, berapa usiamu, dan siapa kamu. Cinta adalah pendekripsian yang tidak ada habisnya. Cinta bukan apa-apa bagi yang tidak pernah merasakan. Sebab ia hanya sebuah kata. Mudah di ucap. Namun tidak mudah untuk di jelaskan. Cinta itu yang kami rasakan. Cinta itu adalah asal mula. Asal Mula yang kami rasakan melalui sebuah jaringan sosial media. Berawal dari Eska menyapa Arin. Usut punya usut, kedekatan itu pun terjalin hanya melalui sosmed.Disanalah kami memulai menulis cerita dalam sebuah buku yang sama merasakan hal yang sama tanpa dipaksa. Tepat tanggal 23 bulan Oktober Tahun 2013 kami pun menjalin suatu ikatan. Kami yakin Allah SWT telah merencanakannya,singkat dan bermakna pendekatan yang dilakukan hanya satu minggu.</p>
                            </div>
                        </div>
                    </li>
                    <li class="timeline-event" style="margin-bottom: 9%;">
                        <a href="javascript:void(0)">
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
        </div>
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title"><i class="far fa-clone fa-fw me-1 text-primary"></i> File Terbaru</h3>
            </div>
            <div class="block-content block-content-full">
                <table class="js-table-checkable table table-hover table-vcenter">
                    <thead>
                        <tr>
                            <th>Nama File</th>
                            <th style="width: 15%;">Ukuran</th>
                            <th style="width: 20%;">Terakhir Diubah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fs-sm">
                                <i class="far fa-file-image fa-fw me-1 text-primary"></i> prewed-1.jpg
                            </td>
                            <td class="fs-sm">
                                500 MB
                            </td>
                            <td class="fs-sm">
                                <em class="text-muted">23 November 2018 08:33</em>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-sm">
                                <i class="far fa-file-video fa-fw me-1 text-primary"></i> prewed-1.mp4
                            </td>
                            <td class="fs-sm">
                                2 GB
                            </td>
                            <td class="fs-sm">
                                <em class="text-muted">23 November 2018 08:33</em>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
