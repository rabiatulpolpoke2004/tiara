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
  <link rel="icon" href="<?= base_url(); ?>/assets/template/images/logo/lg-1.png" type="image/x-icon">
  <link rel="shortcut icon" href="<?= base_url(); ?>/assets/template/images/logo/lg-1.png" type="image/x-icon">
  <title><?= $judul; ?></title>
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
  <?= $plugin_css; ?>
  <style>
    @media (max-width: 480px) {
      .logo-aplikasi {
        height: 44px !important;
      }
    }
  </style>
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
  <div class="page-wrapper" id="pageWrapper">
    <!-- Page Header Start-->
    <div class="page-main-header">
      <div class="main-header-right row m-0">
        <div class="main-header-left">
          <div class="logo-wrapper"><a href="index.html"><img class="img-fluid logo-aplikasi"
                src="<?= base_url(); ?>/assets/template/images/logo/lg.png" alt="Penyewaan GOR ByAdmin Futsal Tantui"
                style="width: 100px;"></a></div>
          <div class="dark-logo-wrapper"><a href="index.html"><img class="img-fluid logo-aplikasi"
                src="<?= base_url(); ?>/assets/template/images/logo/dlg.png"
                alt="Penyewaan GOR By Admin Futsal Tantui" style="width: 100px;"></a></div>
          <div class="toggle-sidebar"><i class="status_toggle middle" data-feather="align-center"
              id="sidebar-toggle"></i></div>
        </div>
        <div class="nav-right col pull-right right-menu p-0">
          <ul class="nav-menus">
            <li><a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()"><i
                  data-feather="maximize"></i></a></li>
            <li>
              <div class="mode"><i class="fa fa-moon-o"></i></div>
            </li>
            <li class="onhover-dropdown p-0">
              <button class="btn btn-primary-light" type="button"><a href="<?= base_url('auth/logout'); ?>"
                  class="btn-logout"><i data-feather="log-out"></i>Log out</a></button>
            </li>
          </ul>
        </div>
        <div class="d-lg-none mobile-toggle pull-right w-auto"><i data-feather="more-horizontal"></i></div>
      </div>
    </div>
    <!-- Page Header Ends                              -->
    <!-- Page Body Start-->
    <div class="page-body-wrapper horizontal-menu">
      <!-- Page Sidebar Start-->

      <!-- Page Sidebar Ends-->
      <!-- Page Content Start -->
      <?= $this->renderSection('content'); ?>
      <!-- Page Content Ends -->
      <!-- footer start-->
      <footer class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6 footer-copyright">
              <p class="mb-0">Copyright 2024 © Penyewaan GOR <a href="http://bit.ly/demo-abdul/">By Admin Futsal Tantui</a>.</p>
            </div>
            <div class="col-md-6">
              <p class="pull-right mb-0">Hand crafted & made with <i class="fa fa-heart font-secondary"></i></p>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>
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
  <script src="<?= base_url(); ?>/assets/template/js/theme-customizer/customizer.js"></script>
  <!-- login js-->
  <!-- Plugin used-->
  <?= $plugin_js; ?>
  <script>
    $('.btn-logout').click(function (e) {
      e.preventDefault();
      url = $(this).attr('href');
      if (confirm('Yakin logout?')) {
        // Save it!
        document.location.href = url;
      }
    });
  </script>
</body>

</html>