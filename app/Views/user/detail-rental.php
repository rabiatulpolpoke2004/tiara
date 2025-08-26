<?php

use CodeIgniter\Session\Session;
?>
<?= $this->extend('layout/template-user'); ?>
<?= $this->section('content'); ?>

<?php

use App\Models\JadwalModel;

$JadwalModel = new JadwalModel();
?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Rental</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/user/profile">Profile</a></li>
                        <li class="breadcrumb-item active">Detail Rental</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <?php if ($rental->status == 0): ?>
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        silahkan lakukan pembayaran ke nomor rekening dibawah ini :
                        <br>
                        <table class="table">
                            <tr>
                                <td>Dana</td>
                                <td>: 08225432109</td>
                            </tr>
                            <tr>
                                <td>BCA</td>
                                <td>: 1234567</td>
                            </tr>
                            <tr>
                                <td>BRI</td>
                                <td>: 321456789977</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="to-print container invoice">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div>
                            <div>
                                <div class="row invo-header">
                                    <div class="col-sm-6">
                                        <div class="media">
                                            <div class="media-left"><a href="index.html" data-bs-original-title=""
                                                    title=""><img class="media-object img-60"
                                                        src="<?= base_url(); ?>/assets/template/images/logo/logo-1.png"
                                                        alt=""></a></div>
                                            <div class="media-body m-l-20">
                                                <h4 class="media-heading f-w-600">Rental malela</h4>
                                                <p>hello@malela.id<br><span class="digits">289-335-6503</span></p>
                                            </div>
                                        </div>
                                        <!-- End Info-->
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-md-end text-xs-center">
                                            <h3>#<span class="digits counter"><?= $rental->invoice; ?></span></h3>
                                            <p>
                                                Tgl Transaksi: <?= date('M', $rental->tgl_transaksi); ?><span
                                                    class="digits"> <?= date('d, Y', $rental->tgl_transaksi); ?></span>
                                                <br>
                                                Status Pembayaran: <span class="digits"></span>
                                                <?php if ($rental->status != null): ?>
                                                    <?= ($rental->status == 0) ? '<span class="digits text-danger">Belum Bayar</span>' : '<span class="digits">Lunas</span>'; ?>
                                                <?php else: ?>
                                                    <span class="digits">Lunas</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <!-- End Title -->
                                    </div>
                                </div>
                            </div>
                            <!-- End InvoiceTop-->
                            <div class="row invo-profile">
                                <div class="col-xl-4">
                                    <div class="media">
                                        <div class="media-body">
                                            <h4 class="media-heading f-w-600"><?= $rental->pelanggan; ?></h4>
                                            <p><?= $rental->email; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Invoice Mid-->
                            <div>
                                <div class="table-responsive invoice-table" id="table">
                                    <table class="table table-bordered table-striped">
                                        <tbody>
                                            <tr>
                                                <td class="item">
                                                    <h6 class="p-2 mb-0">Item Description</h6>
                                                </td>
                                                <td class="Hours">
                                                    <h6 class="p-2 mb-0">Jadwal</h6>
                                                </td>
                                                <td class="subtotal">
                                                    <h6 class="p-2 mb-0">Sub-total</h6>
                                                </td>
                                            </tr>
                                            <?php
                                            $kode_jam = explode(',', $rental->jam);
                                            ?>
                                            <?php foreach ($kode_jam as $kd): ?>
                                                <?php $jadwal = $JadwalModel->getByKode($kd); ?>
                                                <?php if ($jadwal != null): ?>
                                                    <tr>
                                                        <td>
                                                            <label><?= $rental->nama_lapangan; ?></label>
                                                            <p class="m-0">Jenis Lapangan : <?= $rental->jenis_lapangan; ?> |
                                                                Lokasi : <?= $rental->lokasi; ?></p>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $date = strtotime("$rental->tgl");
                                                            ?>
                                                            <label><?= date('d-M-Y', $date) ?></label>
                                                            <p class="itemtext digits"><?= $jadwal->jam_jadwal; ?></p>
                                                        </td>
                                                        <td>
                                                            <p class="itemtext digits">Rp. <?= number_format($rental->tarif); ?>
                                                            </p>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                            <?php if($rental->diskon != null && $rental->diskon > 0) : ?>
                                            <tr>
                                                <td></td>
                                                <td class="Rate">
                                                    <h6 class="mb-0 p-2">Diskon</h6>
                                                </td>
                                                <td class="payment digits">
                                                    <h6 class="mb-0 p-2">- Rp. <?= number_format($rental->diskon); ?> <code>(30%)</code></h6>
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td></td>
                                                <td class="Rate">
                                                    <h6 class="mb-0 p-2">Total</h6>
                                                </td>
                                                <td class="payment digits">
                                                    <h6 class="mb-0 p-2">-Rp. <?= number_format($rental->total); ?></h6>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="text-lg-end mt-2">
                                        <p>Jenis Transaksi : <span class="digits">
                                                <?= ($rental->status == null) ? 'Offline' : 'Online'; ?></span></p>
                                        <?php if ($rental->status != null): ?>
                                            <p class="digits">Bukti Transfer</p>
                                            <?php if ($rental->status == 1): ?>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#buktiModal">lihat bukti</button>
                                            <?php else: ?>
                                                <p class="digits">Tidak Ada</p>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!-- End Table-->
                                <div class="row mt-3">
                                    <div class="col-md-8">
                                        <div>
                                            <p class="legal"><strong>Terimakasih atas kepercayaan Anda!</strong>&nbsp;
                                                Kami harap anda puas dengan pelayanan, Tempat dan Fasilitas yang kami
                                                berikan.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End InvoiceBot-->
                        </div>
                        <div class="col-sm-12 text-center mt-3">
                            <a href="<?= base_url('admin/print_detail'); ?>/<?= $rental->invoice; ?>" target="_blank"
                                class="btn btn btn-primary me-2">Print</a>
                            <a href="<?= base_url('user/bayar'); ?>/<?= $rental->invoice; ?>" class="btn btn-primary">Bayar</a>
                            <a href="<?= base_url('user/profile'); ?>" class="btn btn-secondary">Kembali</a>
                        </div>
                        <!-- End Invoice-->
                        <!-- End Invoice Holder-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>
<!-- MODAL BUKTI -->
<div class="modal fade" id="buktiModal" tabindex="-1" aria-labelledby="buktiModalLabel" style="display: none;"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buktiModalLabel">Bukti Transfer</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"
                    data-bs-original-title="" title=""></button>
            </div>
            <div class="modal-body">
                <img src="<?= base_url(); ?>/assets/bukti-tf/<?= $rental->bukti_transfer; ?>" class="img-thumbnail">
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" type="button" data-bs-dismiss="modal" data-bs-original-title=""
                    title="">Close</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>