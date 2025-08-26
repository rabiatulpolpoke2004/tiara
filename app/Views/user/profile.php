<?php

use CodeIgniter\Session\Session;
?>
<?= $this->extend('layout/template-user'); ?>
<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Profil</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="">lapangan</a></li>
                        <li class="breadcrumb-item active">Data transaksi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <?= Session()->getFlashdata('pesan'); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body text-center">
                        <img class="img-fluid" alt="" src="<?= base_url(); ?>/assets/user/<?= $user->foto; ?>" style="width: 120px; height: 120px; border-radius: 50%; border: 5px solid #eaeaea">
                        <h5 class="mt-2"><?= $user->nama_user; ?></h5>
                        <p><?= $user->email; ?></p>
                        <button class="btn btn-primary btn-block" data-bs-toggle="modal" data-bs-target="#editModal">Edit Profile</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h6>Riwayat Transaksi</h6>
                        <div class="table-responsive" style="overflow-x: scroll;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <td>Invoice</td>
                                        <td>Lapangan</td>
                                        <td>Tgl Transaksi</td>
                                        <td>Total</td>
                                        <td>Status</td>
                                        <td>Opsi</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($rental != null) : ?>
                                        <?php foreach ($rental as $r) : ?>
                                            <tr>
                                                <td><?= $r->invoice; ?></td>
                                                <td><?= $r->nama_lapangan; ?></td>
                                                <td><?= date('d-M-Y', $r->tgl_transaksi); ?></td>
                                                <td>Rp. <?= number_format($r->total); ?></td>
                                                <td><?= ($r->status == 0) ? '<span class="badge badge-danger">belum bayar</span>' : '<span class="badge badge-success">Lunas</span>'; ?></td>
                                                <td>
                                                    <a href="<?= base_url('user/detail_rental'); ?>/<?= $r->invoice; ?>" class="badge badge-primary">Detail</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="6">
                                                <div class="alert alert-info">Belum Ada Riwayat Pesanan</div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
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
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('user/edit'); ?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Data</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close" data-bs-original-title="" title=""></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Nama</label>
                        <input type="hidden" class="form-control" name="id_user" value="<?= $user->id_user; ?>" required>
                        <input type="text" class="form-control" name="nama_user" value="<?= $user->nama_user; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="">Username</label>
                        <input type="text" class="form-control" name="username" value="<?= $user->username; ?>" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="">Password</label>
                        <input type="text" class="form-control" name="password" value="<?= $user->password; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="text" class="form-control" name="email" value="<?= $user->email; ?>" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="">Hp</label>
                        <input type="text" class="form-control" name="hp" value="<?= $user->hp; ?>">
                    </div>
                    <div class="form-group">
                        <label for="">Alamat</label>
                        <input type="text" class="form-control" name="alamat" value="<?= $user->alamat; ?>">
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
                        <input class="form-control" type="file" name="foto" id="fotoUser" onchange="previewImg();">
                        <input type="hidden" name="foto_lama" value="<?= $user->foto; ?>">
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
    function previewImg() {
        const gambar = document.querySelector('#fotoUser');
        const imgPreview = document.querySelector('.img-thumbnail');

        const filegambar = new FileReader();
        filegambar.readAsDataURL(gambar.files[0]);

        filegambar.onload = function(e) {
            imgPreview.src = e.target.result;
        }
    }
</script>
<?= $this->endSection(); ?>