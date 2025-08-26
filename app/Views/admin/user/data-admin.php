<?php

use CodeIgniter\Session\Session;
?>
<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<?= $this->include('layout/sidebar/admin'); ?>
<div class="page-body">
  <div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Admin</h3>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
            <li class="breadcrumb-item active">Admin</li>
            <!-- <li class="breadcrumb-item active">Sample Page</li> -->
          </ol>
        </div>
        <div class="col-sm-6">
          <!-- Bookmark Start-->
          <div class="bookmark">
            <ul>
              <li><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#tambahModal" class="btn btn-primary text-white">Tambah Admin</a></li>
            </ul>
          </div>
          <!-- Bookmark Ends-->
        </div>
      </div>
    </div>
  </div>
  <!-- Container-fluid starts-->
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header pb-0">
            <h5>Data Admin</h5>
            <div class="mt-2">
              <?= Session()->getFlashdata('pesan'); ?>
            </div>
          </div>
          <div class="card-body pt-2">
            <div class="table-responsive" style="overflow-x: scroll;">
              <table class="table table-bordered text-nowrap">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Tgl Dibuat</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1; ?>
                  <?php foreach ($data_admin as $da) : ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td>
                        <img class="img-50 img-fluid m-r-20 rounded-circle" alt="" src="<?= base_url(); ?>/assets/user/<?= $da->foto; ?>">
                      </td>
                      <td><?= $da->nama_admin; ?></td>
                      <td><?= $da->username; ?></td>
                      <td><?= date('d-M-Y', $da->date_created); ?></td>
                      <td>
                        <a href="javascript:void(0);" class="badge badge-warning btn-edit" data-id_admin="<?= $da->id_admin; ?>" data-nama_admin="<?= $da->nama_admin; ?>" data-username="<?= $da->username; ?>" data-foto="<?= $da->foto; ?>" data-bs-toggle="modal" data-bs-target="#editModal">Edit</a>
                        <a href="<?= base_url('admin/hapus_admin'); ?>/<?= $da->id_admin; ?>" class="badge badge-danger btn-hapus">Hapus</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Container-fluid Ends-->
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" style="display: none;" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('admin/tambah_admin'); ?>" method="post" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahModalLabel">Tambah Data</h5>
          <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close" data-bs-original-title="" title=""></button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Nama Admin</label>
            <input type="text" class="form-control" name="nama_admin" required>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="">Username</label>
                <input type="text" class="form-control" name="username" required>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group">
                <label for="">Password</label>
                <input type="text" class="form-control" name="password" required>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="">Foto</label><br>
                <img src="<?= base_url(); ?>/assets/user/default.png" class="img-thumbnail">
              </div>
            </div>
          </div>
          <div class="form-group">
            <input class="form-control" type="file" name="foto" id="fotoAdmin" onchange="previewImg();">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal" data-bs-original-title="" title="">Close</button>
          <button class="btn btn-secondary" type="submit" data-bs-original-title="" title="">Save changes</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" style="display: none;" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('admin/edit_admin'); ?>" method="post" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Data</h5>
          <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close" data-bs-original-title="" title=""></button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Nama Admin</label>
            <input type="hidden" class="form-control" name="id_admin" required>
            <input type="text" class="form-control" name="e_nama_admin" required>
          </div>
          <div class="form-group">
            <label for="">Username</label>
            <input type="text" class="form-control" name="e_username" required>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="">Foto</label><br>
                <img src="<?= base_url(); ?>/assets/user/default.png" class="img-thumbnail e_img-thumbnail">
              </div>
            </div>
          </div>
          <div class="form-group">
            <input class="form-control" type="file" name="e_foto" id="e_fotoAdmin" onchange="epreviewImg();">
            <input type="hidden" name="foto_lama">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal" data-bs-original-title="" title="">Close</button>
          <button class="btn btn-secondary" type="submit" data-bs-original-title="" title="">Save changes</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
  $('.btn-hapus').click(function(e) {
    e.preventDefault();
    url = $(this).attr('href');
    if (confirm('Yakin di hapus?')) {
      // Save it!
      document.location.href = url;
    }
  });
  $('.btn-edit').click(function() {
    $('input[name=id_admin]').val($(this).data('id_admin'));
    $('input[name=e_nama_admin]').val($(this).data('nama_admin'));
    $('input[name=e_username]').val($(this).data('username'));
    $('input[name=foto_lama]').val($(this).data('foto'));

    var foto = "<?= base_url(); ?>/assets/user/" + $(this).data('foto');
    $('.e_img-thumbnail').attr('src', foto);
  })

  function previewImg() {
    const gambar = document.querySelector('#fotoAdmin');
    const imgPreview = document.querySelector('.img-thumbnail');

    const filegambar = new FileReader();
    filegambar.readAsDataURL(gambar.files[0]);

    filegambar.onload = function(e) {
      imgPreview.src = e.target.result;
    }
  }

  function epreviewImg() {
    const gambar = document.querySelector('#e_fotoAdmin');
    const imgPreview = document.querySelector('.e_img-thumbnail');

    const filegambar = new FileReader();
    filegambar.readAsDataURL(gambar.files[0]);

    filegambar.onload = function(e) {
      imgPreview.src = e.target.result;
    }
  }
</script>
<?= $this->endSection(); ?>