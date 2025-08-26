<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="viho admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, viho admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="<?= base_url(); ?>/assets/template/images/logo/lg-1.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url(); ?>/assets/template/images/logo/lg-1.png" type="image/x-icon">
    <title>GOR Futsal Tantui</title>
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
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/bootstrap.css">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/style.css">
    <link id="color" rel="stylesheet" href="<?= base_url(); ?>/assets/template/css/color-1.css" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>/assets/template/css/responsive.css">
    <style>
        @media (max-width: 480px) {
            .logo-aplikasi {
                height: 44px !important;
            }
        }
    </style>
</head>

<body style="background-color: #f5f7fb;">
    <!-- Loader starts-->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
        </div>
    </div>
    <!-- Loader ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper horizontal-wrapper" id="pageWrapper">
        <!-- Page Body Start-->
        <div class="page-body-wrapper">

            <div class="page-body" style="margin-top: 0px;">
                <div class="container-fluid">
                    <div class="row col-lg-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <h5 class="text-center">Proses Pembayaran</h5>
                            </div>
                            <div class="card-body text-center">
                                <h6>Invoice = <?= $rental->invoice; ?></h6>
                                <p>Total yang harus di bayar Rp. <?= number_format($rental->total); ?>. Pastikan bukti
                                    pembayaran jelas, terbaca / tidak buram</p>
                                <img src="<?= base_url(); ?>/assets/bukti-tf/default.png" alt="bukti pembayaran"
                                    class="img-thumbnail bukti">
                                <form action="<?= base_url('user/bayar_'); ?>" method="post"
                                    enctype="multipart/form-data">
                                    <div class="form-group mt-3">
                                        <input type="hidden" name="invoice" value="<?= $rental->invoice; ?>">
                                        <input type="file" name="bukti" id="bukti" accept=".jpg, .jpeg, .png" required
                                            onchange="previewImg();">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Kirim</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- latest jquery-->
    <script src="<?= base_url(); ?>/assets/template/js/jquery-3.5.1.min.js"></script>
    <!-- feather icon js-->
    <script src="<?= base_url(); ?>/assets/template/js/icons/feather-icon/feather.min.js"></script>
    <script src="<?= base_url(); ?>/assets/template/js/icons/feather-icon/feather-icon.js"></script>
    <!-- Sidebar jquery-->
    <!-- Bootstrap js-->
    <script src="<?= base_url(); ?>/assets/template/js/bootstrap/popper.min.js"></script>
    <script src="<?= base_url(); ?>/assets/template/js/bootstrap/bootstrap.min.js"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="<?= base_url(); ?>/assets/template/js/script.js"></script>
    <!-- login js-->
    <!-- Plugin used-->
    <script>
        function previewImg() {
            const gambar = document.querySelector('#bukti');
            const imgPreview = document.querySelector('.bukti');

            const filegambar = new FileReader();
            filegambar.readAsDataURL(gambar.files[0]);

            filegambar.onload = function (e) {
                imgPreview.src = e.target.result;
            }
        }
    </script>
</body>

</html>