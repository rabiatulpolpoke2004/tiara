<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<?= $this->include('layout/sidebar/admin'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Penyewaan</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
                        <li class="breadcrumb-item active">Penyewaan</li>
                        <!-- <li class="breadcrumb-item active">Sample Page</li> -->
                    </ol>
                </div>
                <div class="col-sm-6">
                    <!-- Bookmark Start-->
                    <div class="bookmark">
                        <ul>
                            <li><a href="<?= base_url(); ?>/admin/pilih_lapangan"
                                    class="btn btn-primary text-white">Tambah Penyewaan</a></li>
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
                        <h5>Data Penyewaan</h5>
                        <div class="mt-2">
                            <?= Session()->getFlashdata('pesan'); ?>
                        </div>
                    </div>
                    <div class="card-body pt-2">
                        <div class="table-responsive product-table" style="overflow-x: scroll;">
                            <table class="display" id="basic-1">
                                <thead>
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Pelanggan</th>
                                        <th>Tgl Transaksi</th>
                                        <th>Jenis Transaksi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rental as $r): ?>
                                        <?php if ($r->status == 0): ?>
                                            <tr class="text-center text-nowrap">
                                                <td><?= $r->invoice; ?></td>
                                                <td><?= ($r->pelanggan == null) ? 'umum' : $r->pelanggan; ?></td>
                                                <td><?= date('d-M-Y H:i', $r->tgl_transaksi); ?></td>
                                                <td><?= ($r->email == null) ? '<span class="badge badge-light">offline</span>' : '<span class="badge badge-primary text-white">online</span>'; ?>
                                                </td>
                                                <td>Rp. <?= number_format($r->total); ?></td>
                                                <td>
                                                    <?php if ($r->status != null): ?>
                                                        <?= ($r->status == 0) ? '<span class="badge badge-warning">Belum Bayar</span>' : '<span class="badge badge-primary text-white">Lunas</span>'; ?>
                                                    <?php else: ?>
                                                        <span class="badge badge-primary text-white">Lunas</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?= base_url('admin/detail_rental'); ?>/<?= $r->invoice; ?>"
                                                        class="badge badge-light">Detail</a>
                                                    <a href="<?= base_url('admin/hapus_rental'); ?>/<?= $r->invoice; ?>"
                                                        class="badge badge-danger btn-hapus">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <tr class="text-center text-nowrap">
                                                <td><?= $r->invoice; ?></td>
                                                <td><?= ($r->pelanggan == null) ? 'umum' : $r->pelanggan; ?></td>
                                                <td><?= date('d-M-Y H:i', $r->tgl_transaksi); ?></td>
                                                <td><?= ($r->email == null) ? '<span class="badge badge-light">offline</span>' : '<span class="badge badge-primary text-white">online</span>'; ?>
                                                </td>
                                                <td>Rp. <?= number_format($r->total); ?></td>
                                                <td>
                                                    <?php if ($r->status != null): ?>
                                                        <?= ($r->status == 0) ? '<span class="badge badge-warning">Belum Bayar</span>' : '<span class="badge badge-primary text-white">Lunas</span>'; ?>
                                                    <?php else: ?>
                                                        <span class="badge badge-primary text-white">Lunas</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?= base_url('admin/detail_rental'); ?>/<?= $r->invoice; ?>"
                                                        class="badge badge-primary">Detail</a>
                                                    <a href="<?= base_url('admin/hapus_rental'); ?>/<?= $r->invoice; ?>"
                                                        class="badge badge-danger btn-hapus">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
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
<script>
    $('.btn-hapus').click(function (e) {
        e.preventDefault();
        url = $(this).attr('href');
        if (confirm('Yakin di hapus?')) {
            // Save it!
            document.location.href = url;
        }
    });
</script>
<?= $this->endSection(); ?>