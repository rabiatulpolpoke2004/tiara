<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<?= $this->include('layout/sidebar/admin'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Rental</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
                        <li class="breadcrumb-item active">Rental</li>
                        <li class="breadcrumb-item active">Pilih Lapangan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Container Lapangan -->
    <div class="container-fluid product-wrapper">
        <div class="product-grid">
            <div class="feature-products">
                <div class="row m-b-10">
                    <div class="col-md-3 col-sm-2 products-total">
                        <div class="square-product-setting d-inline-block"><a class="icon-grid grid-layout-view" href="javascript:void(0)" data-original-title="" title="" data-bs-original-title=""><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-grid">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg></a></div>
                        <div class="square-product-setting d-inline-block"><a class="icon-grid m-0 list-layout-view" href="javascript:void(0)" data-original-title="" title="" data-bs-original-title=""><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-list">
                                    <line x1="8" y1="6" x2="21" y2="6"></line>
                                    <line x1="8" y1="12" x2="21" y2="12"></line>
                                    <line x1="8" y1="18" x2="21" y2="18"></line>
                                    <line x1="3" y1="6" x2="3" y2="6"></line>
                                    <line x1="3" y1="12" x2="3" y2="12"></line>
                                    <line x1="3" y1="18" x2="3" y2="18"></line>
                                </svg></a></div>
                        <div class="d-none-productlist filter-toggle">
                            <h6 class="mb-0">Filters<span class="ms-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down toggle-data">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg></span></h6>
                        </div>
                        <div class="grid-options d-inline-block">
                            <ul>
                                <li><a class="product-2-layout-view" href="javascript:void(0)" data-original-title="" title="" data-bs-original-title=""><span class="line-grid line-grid-1 bg-primary"></span><span class="line-grid line-grid-2 bg-primary"></span></a></li>
                                <li><a class="product-3-layout-view" href="javascript:void(0)" data-original-title="" title="" data-bs-original-title=""><span class="line-grid line-grid-3 bg-primary"></span><span class="line-grid line-grid-4 bg-primary"></span><span class="line-grid line-grid-5 bg-primary"></span></a></li>
                                <li><a class="product-4-layout-view" href="javascript:void(0)" data-original-title="" title="" data-bs-original-title=""><span class="line-grid line-grid-6 bg-primary"></span><span class="line-grid line-grid-7 bg-primary"></span><span class="line-grid line-grid-8 bg-primary"></span><span class="line-grid line-grid-9 bg-primary"></span></a></li>
                                <li><a class="product-6-layout-view" href="javascript:void(0)" data-original-title="" title="" data-bs-original-title=""><span class="line-grid line-grid-10 bg-primary"></span><span class="line-grid line-grid-11 bg-primary"></span><span class="line-grid line-grid-12 bg-primary"></span><span class="line-grid line-grid-13 bg-primary"></span><span class="line-grid line-grid-14 bg-primary"></span><span class="line-grid line-grid-15 bg-primary"></span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <select name="" id="filter-jenis" class="form-control" onchange="filter_jenis();">
                                <option value="">Pilih</option>
                                <option value="Vinyl">Vinyl</option>
                                <option value="Rumput Sintetis">Rumput Sintetis</option>
                                <option value="Semen">Semen</option>
                                <option value="Parquette">Parquette</option>
                                <option value="Taraflex">Taraflex</option>
                                <option value="Karpet Plastik">Karpet Plastik</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="product-wrapper-grid" style="opacity: 1;">
                <div class="row filter-jenis">
                    <?php foreach ($lapangan as $l) : ?>
                        <div class="col-xl-3 col-sm-3">
                            <div class="card">
                                <div class="product-box">
                                    <div class="product-img"><img class="img-fluid" src="<?= base_url(); ?>/assets/lapangan/<?= $l->thumbnail; ?>" alt="">
                                        <div class="product-hover">
                                            <ul>
                                                <li><a data-bs-toggle="modal" data-bs-target="#modal<?= $l->id_lapangan ?>" data-bs-original-title="" title=""><i class="icon-eye"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="modal<?= $l->id_lapangan ?>">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <div class="product-box row">
                                                        <div class="product-img col-lg-6"><img class="img-fluid" src="<?= base_url(); ?>/assets/lapangan/<?= $l->thumbnail; ?>" alt=""></div>
                                                        <div class="product-details col-lg-6 text-start"><a href="<?= base_url('admin/pilih_lapangan'); ?>/<?= $l->kode_lapangan; ?>" data-bs-original-title="" title="">
                                                                <h4><?= $l->nama_lapangan; ?> </h4>
                                                            </a>
                                                            <div class="product-price">Rp. <?= number_format($l->tarif); ?></div>
                                                            <div class="product-view">
                                                                <h6 class="f-w-600">Details</h6>
                                                                <p class="mb-0"><?= $l->deskripsi; ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close" data-bs-original-title="" title=""></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-details"><a href="<?= base_url('admin/pilih_lapangan'); ?>/<?= $l->kode_lapangan; ?>" data-bs-original-title="" title="">
                                            <h4><?= $l->nama_lapangan; ?> </h4>
                                        </a>
                                        <p><?= $l->jenis_lapangan; ?></p>
                                        <div class="product-price">
                                            Rp <?= number_format($l->tarif); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function filter_jenis() {
        var jenis = $('#filter-jenis').val();
        if (jenis != '') {
            $.ajax({
                type: 'post',
                data: {
                    jenis: jenis
                },
                url: "<?= base_url('user/filter_jenis'); ?>",
                async: true,
                beforeSend: function(data) {
                    var loading = `
                        <div class="loader-box" style="transform: scale(2);">
                            <div class="loader-20"></div>
                        </div>
                        <h6 class="text-center" style="margin-top: -5px;">loading</h6>
                    `;
                    $('.filter-jenis').html(loading);
                },
                success: function(data) {
                    setTimeout(() => {
                        $('.filter-jenis').html(data);
                    }, 1000);
                }
            });
        }
    }
</script>
<?= $this->endSection(); ?>