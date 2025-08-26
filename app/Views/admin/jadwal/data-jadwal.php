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
                    <h3>Jadwal</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
                        <li class="breadcrumb-item active">Jadwal</li>
                        <!-- <li class="breadcrumb-item active">Sample Page</li> -->
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header pb-0">
                        <h5>Data Jadwal</h5>
                        <div class="mt-2">
                            <?= Session()->getFlashdata('pesan'); ?>
                        </div>
                    </div>
                    <div class="card-body pt-2">
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th>Jam</th>
                                    <th>Aktif</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data_jadwal as $dj) : ?>
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control text-center" name="" value="<?= $dj->jam_jadwal; ?>" readonly style="font-weight: bold;">
                                        </td>
                                        <td>
                                            <?php if ($dj->aktif == 1) : ?>
                                                <div class="checkbox">
                                                    <input id="checkbox<?= $dj->id_jadwal ?>" type="checkbox" value="<?= $dj->aktif; ?>" data-id_jadwal="<?= $dj->id_jadwal; ?>" checked>
                                                    <label for="checkbox<?= $dj->id_jadwal ?>"></label>
                                                </div>
                                            <?php else : ?>
                                                <div class="checkbox">
                                                    <input id="checkbox<?= $dj->id_jadwal ?>" type="checkbox" value="<?= $dj->aktif; ?>" data-id_jadwal="<?= $dj->id_jadwal; ?>">
                                                    <label for="checkbox<?= $dj->id_jadwal ?>"></label>
                                                </div>
                                            <?php endif; ?>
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
    <!-- Container-fluid Ends-->
</div>

<script>
    $('input[type=checkbox]').click(function() {
        var id_jadwal = $(this).data('id_jadwal');
        var aktif = $(this).val();

        // alert(id_jadwal + ' ' + aktif);

        $.ajax({
            type: 'POST',
            data: {
                id_jadwal: id_jadwal,
                aktif: aktif
            },
            async: true,
            url: "<?= base_url('admin/jadwal_aktif') ?>",
            success: function() {
                alert('berhasil di ubah');
            }
        });
    });
</script>
<?= $this->endSection(); ?>