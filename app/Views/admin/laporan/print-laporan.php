<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aplikasi penyewaan gor codeigniter 4 byAdmin Futsal Tantui">
    <meta name="keywords"
        content="aplikasi penyewaan gor, penyewaan gor, aplikasi website, aplikasi penyewaan gor codeigniter, web app">
    <meta name="author" content="Fahrul Aziz Supriatna">
    <link rel="icon" href="<?= base_url(); ?>/assets/template/images/logo/logo-1.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url(); ?>/assets/template/images/logo/logo-1.png" type="image/x-icon">
    <title>Print Laporan</title>
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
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
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/responsive.css">
    <!-- latest jquery-->
    <script src="<?= base_url(); ?>/assets/template/js/jquery-3.5.1.min.js"></script>
</head>

<body style="background-color: #fff;">
    <div class="text-center">
        <h3>RENTAL MALELA</h3>
        <p>Jln Samping Toko Bunga Ino, No 17. Desa Konoha Tengah</p>
        <hr>
        <h5>Laporan Transaksi</h5>
    </div>
    <table class="mt-4">
        <tr>
            <td>Periode Tanggal</td>
            <td>: <?= date('d-M-Y', $dari_tgl); ?> - <?= date('d-M-Y', $sampai_tgl); ?></td>
        </tr>
    </table>

    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tgl Transaksi</th>
                    <th>Jenis Transaksi</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php foreach ($rental as $r): ?>
                    <tr class="text-nowrap">
                        <td><?= $r->invoice; ?></td>
                        <td><?= date('d-M-Y', $r->tgl_transaksi); ?></td>
                        <td><?= ($r->email != null) ? 'Online' : 'Ofline'; ?></td>
                        <td>Rp. <?= number_format($r->total); ?></td>
                    </tr>
                    <?php $total = $total + $r->total; ?>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3">Total <?= count($rental); ?> Transaksi</td>
                    <td>Rp. <?= number_format($total); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <script>
        window.print();
    </script>
</body>

</html>