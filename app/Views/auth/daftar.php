<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aplikasi penyewaam gor codeigniter 4 byAdmin Futsal Tantui">
    <meta name="keywords"
        content="aplikasi penyewaan gor, penyewaan gor, aplikasi website, aplikasi penyewaan gor codeigniter, web app">
    <meta name="author" content="fahrul supriatna">
    <link rel="icon" href="<?= base_url(); ?>/assets/template/images/logo/lg-1.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url(); ?>/assets/template/images/logo/lg-1.png" type="image/x-icon">
    <title>GOR Futsal Tantui- Daftar Akun</title>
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
</head>

<body>
    <!-- Loader starts-->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
        </div>
    </div>
    <!-- Loader ends-->
    <!-- page-wrapper Start-->
    <section>
        <div class="container-fluid p-0">
            <div class="row m-0">
                <div class="col-xl-7 p-0"><img class="bg-img-cover bg-center"
                        src="<?= base_url(); ?>/assets/template/images/login/1.jpg" alt="looginpage"></div>
                <div class="col-xl-5 p-0">
                    <div class="login-card p-0">
                        <form action="<?= base_url('auth/daftar_'); ?>" method="POST" class="theme-form login-form p-3">
                            <h4>Buat Akun Anda</h4>
                            <h6>Masukan data diri anda di bawah ini</h6>
                            <?= Session()->getFlashdata('pesan'); ?>
                            <div class="form-group" style="margin-top: -15px;">
                                <label>Nama</label>
                                <div class="small-group">
                                    <div class="input-group"><span class="input-group-text"><i
                                                class="icon-user"></i></span>
                                        <input class="form-control" type="text" name="nama" value="<?= old('nama'); ?>"
                                            required="" placeholder="Nama">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Alamat Email</label>
                                <div class="input-group"><span class="input-group-text"><i
                                            class="icon-email"></i></span>
                                    <input class="form-control" type="email" name="email" value="<?= old('email'); ?>"
                                        required="" placeholder="email@example.com">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>No HP</label>
                                <div class="input-group"><span class="input-group-text"><i
                                            class="icofont icofont-ui-cell-phone"></i></span>
                                    <input class="form-control" type="number" name="hp" value="<?= old('hp'); ?>"
                                        required="" placeholder="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <div class="small-group">
                                    <div class="input-group"><span class="input-group-text"><i
                                                class="icon-user"></i></span>
                                        <input class="form-control" type="text" name="username"
                                            value="<?= old('username'); ?>" required="" placeholder="usrname">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span>
                                    <input class="form-control" type="password" name="password" required=""
                                        placeholder="*********">
                                    <div class="show-hide"><span class="show"> </span></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <button class="btn btn-primary btn-block" type="submit">Create Account</button>
                            </div>
                            <p>Sudah punya akun?<a class="ms-2" href="<?= base_url('auth'); ?>">Login disini</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- page-wrapper end-->
    <!-- latest jquery-->
    <script src="<?= base_url(); ?>/assets/template/js/jquery-3.5.1.min.js"></script>
    <!-- feather icon js-->
    <script src="<?= base_url(); ?>/assets/template/js/icons/feather-icon/feather.min.js"></script>
    <script src="<?= base_url(); ?>/assets/template/js/icons/feather-icon/feather-icon.js"></script>
    <!-- Sidebar jquery-->
    <script src="<?= base_url(); ?>/assets/template/js/sidebar-menu.js"></script>
    <script src="<?= base_url(); ?>/assets/template/js/config.js"></script>
    <!-- Bootstrap js-->
    <script src="<?= base_url(); ?>/assets/template/js/bootstrap/popper.min.js"></script>
    <script src="<?= base_url(); ?>/assets/template/js/bootstrap/bootstrap.min.js"></script>
    <!-- Plugins JS start-->
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="<?= base_url(); ?>/assets/template/js/script.js"></script>
    <!-- login js-->
    <!-- Plugin used-->
</body>

</html>