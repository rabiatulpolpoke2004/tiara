<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<?= $this->include('layout/sidebar/admin'); ?>
<div class="page-body">
  <div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Dashboard</h3>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
            <!-- <li class="breadcrumb-item">Pages</li>
            <li class="breadcrumb-item active">Sample Page</li> -->
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- Container-fluid starts-->
  <div class="container-fluid dashboard-default-sec">
    <div class="row">
      <div class="col-xl-12 box-col-12 des-xl-100">
        <div class="row">

          <div class="col-xl-4 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
            <div class="card income-card card-primary">
              <div class="card-body text-center">
                <div class="round-box">
                  <i class="fa fa-dollar"></i>
                </div>
                <h5><?= number_format($hari_ini->total ?? 0); ?></h5>
                <p><?= count($total_hari_ini); ?> Transaksi</p><a class="btn-arrow arrow-primary" href="javascript:void(0)">Pendapatan Hari Ini</a>
                <div class="parrten">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign" style="opacity: 0.1;">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-4 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
            <div class="card income-card card-secondary">
              <div class="card-body text-center">
                <div class="round-box">
                  <i class="fa fa-dollar"></i>
                </div>
                <h5><?= number_format($bulan_ini->total); ?></h5>
                <p><?= count($total_bulan_ini); ?> Transaksi</p><a class="btn-arrow arrow-secondary" href="javascript:void(0)">Pendapatan Bulan Ini</a>
                <div class="parrten">
                  <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                    <g>
                      <g>
                        <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                      </g>
                    </g>
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-4 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
            <div class="card income-card card-primary">
              <div class="card-body text-center">
                <div class="round-box">
                  <i class="fa fa-dollar"></i>
                </div>
                <h5><?= number_format($tahun_ini->total); ?></h5>
                <p><?= count($total_tahun_ini); ?> Transaksi</p><a class="btn-arrow arrow-primary" href="javascript:void(0)">Pendapatan Tahun Ini</a>
                <div class="parrten">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign" style="opacity: 0.1;">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                  </svg>
                </div>
              </div>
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