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
            <li class="breadcrumb-item active">Lapangan</li>
            <!-- <li class="breadcrumb-item active">Sample Page</li> -->
          </ol>
        </div>
        <div class="col-sm-6">
          <!-- Bookmark Start-->
          <div class="bookmark">
            <ul>
              <li><a href="<?= base_url(); ?>/admin/tambah_lapangan" class="btn btn-primary text-white">Tambah
                  Lapangan</a></li>
            </ul>
          </div>
          <!-- Bookmark Ends-->
        </div>
      </div>
    </div>
  </div>
  <!-- Container-fluid starts-->
  <div class="container-fluid list-products">
    <div class="row">
      <!-- Individual column searching (text inputs) Starts-->
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header pb-0">
            <h5>Data Lapangan</h5>
            <div class="mt-2">
              <?= Session()->getFlashdata('pesan'); ?>
            </div>
          </div>
          <div class="card-body pt-2">
            <div class="table-responsive product-table" style="overflow-x: scroll;">
              <table class="display" id="basic-1">
                <thead>
                  <tr>
                    <th>Thumbnail</th>
                    <th>Nama Lapangan</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Tarif /jam</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($lapangan != null): ?>
                    <?php foreach ($lapangan as $l): ?>
                      <tr>
                        <td><a href="<?= base_url('admin/detail_lapangan'); ?>/<?= $l->kode_lapangan; ?>"><img
                              src="<?= base_url(); ?>/assets/lapangan/<?= $l->thumbnail; ?>" alt=""></a></td>
                        <td>
                          <a href="<?= base_url('admin/detail_lapangan'); ?>/<?= $l->kode_lapangan; ?>">
                            <h6> <?= $l->nama_lapangan; ?> </h6>
                          </a><span><?= $l->deskripsi; ?></span>
                        </td>
                        <td><?= $l->jenis_lapangan; ?></td>
                        <td><?= $l->lokasi; ?></td>
                        <td>Rp. <?= number_format($l->tarif); ?></td>
                        <td class="text-nowrap">
                          <a href="<?= base_url('admin/detail_lapangan'); ?>/<?= $l->kode_lapangan; ?>"
                            class="btn btn-success btn-xs" data-original-title="btn btn-danger btn-xs" title="">Detail</a>
                          <a href="<?= base_url('admin/edit_lapangan'); ?>/<?= $l->kode_lapangan; ?>"
                            class="btn btn-primary btn-xs" data-original-title="btn btn-danger btn-xs" title="">Edit</a>
                          <a href="<?= base_url('admin/hapus_lapangan'); ?>/<?= $l->kode_lapangan; ?>"
                            class="btn btn-danger btn-xs" data-original-title="btn btn-danger btn-xs" title=""
                            onclick="return confirm('apakah anda yakin?')">Delete</a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- Individual column searching (text inputs) Ends-->
    </div>
  </div>
  <!-- Container-fluid Ends-->
</div>
<?= $this->endSection(); ?>