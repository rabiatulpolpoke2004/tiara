<?php

use App\Models\JadwalModel;

$JadwalModel = new JadwalModel();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aplikasi rental futsal codeigniter 4 by abduloh malela">
    <meta name="keywords" content="aplikasi rental futsal, rental futsal, aplikasi website, aplikasi rental futsal codeigniter, web app">
    <meta name="author" content="abduloh malela">
    <link rel="icon" href="<?= base_url(); ?>/assets/template/images/logo/logo-1.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url(); ?>/assets/template/images/logo/logo-1.png" type="image/x-icon">
    <title><?= $judul; ?></title>
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <!-- Font Awesome-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/fontawesome.css">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/icofont.css">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/themify.css">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/flag-icon.css">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/feather-icon.css">
    <!-- Plugins css start-->
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/bootstrap.css">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/style.css">
    <link id="color" rel="stylesheet" href="<?= base_url(); ?>/assets/template/css/color-1.css" media="screen">
    <!-- Responsive css-->
    <!-- latest jquery-->
    <script src="<?= base_url(); ?>/assets/template/js/jquery-3.5.1.min.js"></script>
</head>

<body>

    <!-- Container-fluid starts-->
    <div class="invoice p-0">
        <div class="row">
            <div class="col-lg-12">
                <div>
                    <div>
                        <div class="row invo-header">
                            <div class="col-lg-12" style="position: relative;">
                                <div class="media">
                                    <div class="media-left"><a href="index.html" data-bs-original-title="" title=""><img class="media-object img-60" src="<?= base_url(); ?>/assets/template/images/logo/logo-1.png" alt=""></a></div>
                                    <div class="media-body m-l-20">
                                        <h4 class="media-heading f-w-600">Rental malela</h4>
                                        <p>hello@malela.id<br><span class="digits">289-335-6503</span></p>
                                    </div>
                                </div>
                                <div class="" style="position: absolute; right: 30px; top: 0px;">
                                    <h3>#<span class="digits counter"><?= $rental->invoice; ?></span></h3>
                                    <p>
                                        Tgl Transaksi: <?= date('M', $rental->tgl_transaksi); ?><span class="digits"> <?= date('d, Y', $rental->tgl_transaksi); ?></span>
                                        <br>
                                        Status Pembayaran: <span class="digits"></span>
                                        <?php if ($rental->status != null) : ?>
                                            <?= ($rental->status == 0) ? '<span class="digits text-danger">Belum Bayar</span>' : '<span class="digits">Lunas</span>'; ?>
                                        <?php else : ?>
                                            <span class="digits">Lunas</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <!-- End Info-->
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
                                    <?php foreach ($kode_jam as $kd) : ?>
                                        <?php $jadwal = $JadwalModel->getByKode($kd); ?>
                                        <?php if ($jadwal != null) : ?>
                                            <tr>
                                                <td>
                                                    <label><?= $rental->nama_lapangan; ?></label>
                                                    <p class="m-0">Jenis Lapangan : <?= $rental->jenis_lapangan; ?> | Lokasi : <?= $rental->lokasi; ?></p>
                                                </td>
                                                <td>
                                                    <?php
                                                    $date = strtotime("$rental->tgl");
                                                    ?>
                                                    <label><?= date('d-M-Y', $date) ?></label>
                                                    <p class="itemtext digits"><?= $jadwal->jam_jadwal; ?></p>
                                                </td>
                                                <td>
                                                    <p class="itemtext digits">Rp. <?= number_format($rental->tarif); ?></p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <tr>
                                        <td></td>
                                        <td class="Rate">
                                            <h6 class="mb-0 p-2">Total</h6>
                                        </td>
                                        <td class="payment digits">
                                            <h6 class="mb-0 p-2">Rp. <?= number_format($rental->total); ?></h6>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-lg-end mt-2">
                                <p>Jenis Transaksi : <span class="digits"> <?= ($rental->status == null) ? 'Offline' : 'Online'; ?></span></p>
                            </div>
                        </div>
                        <!-- End Table-->
                        <div class="row mt-3">
                            <div class="col-md-8">
                                <div>
                                    <p class="legal"><strong>Terimakasih atas kepercayaan Anda!</strong>&nbsp; Kami harap anda puas dengan pelayanan, Tempat dan Fasilitas yang kami berikan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End InvoiceBot-->
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
    <script>
        window.print();
    </script>
</body>

</html>