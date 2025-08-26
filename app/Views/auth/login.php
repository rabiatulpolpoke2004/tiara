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
  <title>Rental Malela - Login</title>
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
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-7"><img class="bg-img-cover bg-center" src="<?= base_url(); ?>/assets/template/images/login/2.jpeg" alt="looginpage"></div>
        <div class="col-xl-5 p-0">
          <div class="login-card">
            <form class="theme-form login-form" action="<?= base_url('auth/login'); ?>" method="POST">~
              <h4>Login</h4>
              <h6>Welcome back! Log in to your account.</h6>
              <?= Session()->getFlashdata('pesan'); ?>
              <div class="form-group">
                <label>Username</label>
                <div class="input-group"><span class="input-group-text"><i class="icon-user"></i></span>
                  <input class="form-control" type="text" name="username" required="" placeholder="username">
                </div>
              </div>
              <div class="form-group">
                <label>Password</label>
                <div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span>
                  <input class="form-control" type="password" name="password" required="" placeholder="*********">
                </div>
              </div>
              <div class="form-group">
                <button class="btn btn-primary" type="submit">Sign in</button>
              </div>
              <p>Belum punya akun?<a class="ms-2" href="<?= base_url('auth/daftar'); ?>">Daftar Akun</a></p>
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