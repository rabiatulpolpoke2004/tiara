<?php if ($lapangan != null) : ?>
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
                                        <?php if (Session()->get('role') != 1) : ?>
                                            <div class="product-details col-lg-6 text-start"><a href="<?= base_url('user/pilih_lapangan'); ?>/<?= $l->kode_lapangan; ?>" data-bs-original-title="" title="">
                                                <?php else : ?>
                                                    <div class="product-details col-lg-6 text-start"><a href="<?= base_url('admin/pilih_lapangan'); ?>/<?= $l->kode_lapangan; ?>" data-bs-original-title="" title="">
                                                        <?php endif; ?>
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
                        <div class="product-details">
                            <?php if (Session()->get('role') != 1) : ?>
                                <a href="<?= base_url('user/pilih_lapangan'); ?>/<?= $l->kode_lapangan; ?>" data-bs-original-title="" title="">
                                <?php else : ?>
                                    <a href="<?= base_url('admin/pilih_lapangan'); ?>/<?= $l->kode_lapangan; ?>" data-bs-original-title="" title="">
                                    <?php endif; ?>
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
    <?php else : ?>
        <div class="alert alert-danger">Data Tidak Ada</div>
    <?php endif; ?>