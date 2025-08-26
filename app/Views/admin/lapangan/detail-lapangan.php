<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<?= $this->include('layout/sidebar/admin'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Lapangan</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
                        <li class="breadcrumb-item">Lapangan</li>
                        <li class="breadcrumb-item active">Detail Lapangan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div>
            <div class="row product-page-main p-0">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-9 product-main">
                                    <div class="pro-slide-single">
                                        <div><img class="img-fluid" src="<?= base_url(); ?>/assets/lapangan/<?= $lapangan->thumbnail; ?>" alt=""></div>
                                        <?php foreach ($file as $f) : ?>
                                            <div><img class="img-fluid" src="<?= base_url(); ?>/assets/lapangan/<?= $f->nama_file; ?>" alt=""></div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-xl-3 product-thumbnail">
                                    <div class="pro-slide-right">
                                        <div>
                                            <div class="slide-box"><img src="<?= base_url(); ?>/assets/lapangan/<?= $lapangan->thumbnail; ?>" alt=""></div>
                                        </div>
                                        <?php foreach ($file as $f) : ?>
                                            <div>
                                                <div class="slide-box"><img src="<?= base_url(); ?>/assets/lapangan/<?= $f->nama_file; ?>" alt=""></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="pro-group pt-0 border-0">
                                <div class="product-page-details mt-0">
                                    <h3><?= $lapangan->nama_lapangan; ?>.</h3>
                                </div>
                                <div class="product-price">
                                    Rp. <?= number_format($lapangan->tarif); ?>
                                </div>
                            </div>
                            <div class="pro-group">
                                <p><?= $lapangan->deskripsi; ?></p>
                            </div>
                            <div class="pro-group">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td> <b>Jenis Lapangan &nbsp;&nbsp;</td>
                                                    <td class="txt-success"><b>:</b>&nbsp;&nbsp; <?= $lapangan->jenis_lapangan; ?></td>
                                                </tr>
                                                <tr>
                                                    <td> <b>Lokasi &nbsp;&nbsp;</b></td>
                                                    <td><b>:</b>&nbsp;&nbsp; <?= $lapangan->lokasi; ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>
<?= $this->endSection(); ?>