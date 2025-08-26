<header class="main-nav">
  <div class="sidebar-user text-center"><a class="setting-primary" href="javascript:void(0)"><i
        data-feather="settings"></i></a><img class="img-90 rounded-circle"
      src="<?= base_url(); ?>/assets/user/<?= $admin->foto; ?>" alt="">
    <div class="badge-bottom"><span class="badge badge-primary">Active</span></div><a href="">
      <h6 class="mt-3 f-14 f-w-600"><?= $admin->nama_admin; ?></h6>
    </a>
    <p class="mb-0 font-roboto">Pemilik GOR Futsal Tantui</p>
  </div>
  <nav>
    <div class="main-navbar">
      <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
      <div id="mainnav">
        <ul class="nav-menu custom-scrollbar" style="display: block;">
          <li class="back-btn">
            <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i>
            </div>
          </li>
          <li><a class="nav-link menu-title link-nav <?= $menu_dashboard; ?>" href="<?= base_url(); ?>/admin"><i
                data-feather="airplay"></i><span>Dashboard</span></a></li>
          <li class="dropdown"><a class="nav-link menu-title <?= $master['menu']; ?>" href="javascript:void(0)"><i
                data-feather="database"></i><span>Master Data</span></a>
            <ul class="nav-submenu menu-content <?= $master['display']; ?>">
              <li><a href="<?= base_url(); ?>/admin/data_admin" class="<?= $master['admin']; ?>">Admin</a></li>
              <li><a href="<?= base_url(); ?>/admin/diskon" class="<?= $master['admin']; ?>">Diskon</a></li>
              <li><a href="<?= base_url(); ?>/admin/data_user" class="<?= $master['user']; ?>">User</a></li>
              <li><a href="<?= base_url(); ?>/admin/data_lapangan" class="<?= $master['lapangan']; ?>">Lapangan</a></li>
              <li><a href="<?= base_url(); ?>/admin/jadwal" class="<?= $master['jadwal']; ?>">Jadwal</a></li>
            </ul>
          </li>
          <li><a class="nav-link menu-title link-nav <?= $menu_rental; ?>"
              href="<?= base_url(); ?>/admin/data_rental"><i data-feather="clock"></i><span>Data Penyewaan</span></a>
          </li>
          <li><a class="nav-link menu-title link-nav <?= $menu_smtp; ?>" href="<?= base_url(); ?>/admin/smtp_mail"><i
                data-feather="mail"></i><span>Smtp Mail</span></a></li>
          <li><a class="nav-link menu-title link-nav <?= $menu_laporan; ?>" href="<?= base_url(); ?>/admin/laporan"><i
                data-feather="printer"></i><span>Laporan</span></a></li>
        </ul>
      </div>
      <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
    </div>
  </nav>
</header>
<?php if ($master['display'] == 'block'): ?>
  <script>
    setTimeout(() => {
      $('.block').css('display', 'block');
    }, 1000);
  </script>
<?php endif; ?>