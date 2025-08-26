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
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/data_rental">Penyewaan</a></li>
                        <li class="breadcrumb-item">Pilih Lapangan</li>
                        <li class="breadcrumb-item active">Pembayaran</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row col-lg-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h5><?= $lapangan->nama_lapangan; ?></h5>
                </div>
                <div class="card-body">
                    <div class="checkout-details">
                        <div class="order-box">
                            <form action="<?= base_url('admin/pembayaran_'); ?>" method="POST">
                                <ul class="sub-total">
                                    <li>Tanggal Penyewaan <span
                                            class="count"><?= Session()->get('tgl_rental'); ?></span>
                                    </li>
                                    <li class="shipping-class">Jam Penyewaan
                                        <div class="shopping-checkout-option">
                                            <?php $jam_rental = ''; ?>
                                            <?php $index = 0; ?>
                                            <?php $total = 0 ?>

                                            <?php foreach (Session()->get('kode_jadwal') as $jam): ?>
                                                <?php $jam_rental .= $jam . ',' ?>

                                                <label class="d-block" for="chk-ani" style="font-weight: bold;">
                                                    <?= Session()->get('jam_jadwal')[$index]; ?> = Rp.
                                                    <?= number_format($lapangan->tarif); ?>
                                                </label>
                                                <?php $total = $total + $lapangan->tarif ?>
                                                <?php $index++; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </li>
                                </ul>
                                <ul class="sub-total total">
                                    <li>Total <span class="count">Rp. <?= number_format($total); ?></span></li>
                                </ul>
                                <ul class="sub-total total">
                                    <li>Atas Nama <span class="count"><input type="text" class="form-control"
                                                name="pelanggan" autofocus></span></li>
                                </ul>
                                <input type="hidden" name="lapangan" value="<?= $lapangan->kode_lapangan; ?>">
                                <input type="hidden" name="tgl" value="<?= Session()->get('tgl_rental'); ?>">
                                <input type="hidden" name="jam" value="<?= $jam_rental; ?>">
                                <input type="hidden" name="total" value="<?= $total; ?>">
                                <div class="order-place"><button type="submit" class="btn btn-primary">Bayar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>
<?= $this->endSection(); ?>