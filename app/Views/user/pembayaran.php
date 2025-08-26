<?= $this->extend('layout/template-user'); ?>
<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Rental</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/user">Lapangan</a></li>
                        <li class="breadcrumb-item">Pilih Jadwal</li>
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
                <div class="card-header pb-0" style="padding-left: 5px;">
                    <h5><?= $lapangan->nama_lapangan; ?></h5>
                </div>
                <div class="card-body" style="padding: 5px; padding-bottom: 20px;">
                    <div class="checkout-details">
                        <div class="order-box">
                            <form action="<?= base_url('user/pembayaran_'); ?>" method="POST">
                                <ul class="sub-total">
                                    <li>Tanggal Penyewaan <span
                                            class="count"><?= Session()->get('tgl_rental'); ?></span></li>
                                    <li class="shipping-class">Jam Penyewaan
                                        <div class="shopping-checkout-option" style="width: 75%;">
                                            <?php $jam_rental = ''; ?>
                                            <?php $index = 0; ?>
                                            <?php $total = 0 ?>
                                            <br>
                                            <?php foreach (Session()->get('kode_jadwal') as $jam): ?>
                                                <?php $jam_rental .= $jam . ',' ?>

                                                <label class="d-block" for="chk-ani">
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
                                    <li cla>Diskon <span class="count">
                                            <?php if($bisa_diskon): ?>
                                            <?php $diskon = 0.3; $potong_harga = $total * $diskon; $total -= $potong_harga; ?>
                                            <label for="" class="d-block text-sm" style="color: #24695c;"> - Rp. <?= number_format($potong_harga); ?> <code>(<?= $diskon * 100 ?>%)</code></label>
                                            <?php else: ?>
                                            <?php $diskon = 1; $potong_harga = 0; ?>
                                            <label for="" class="d-block text-sm" style="color: #24695c;">Rp. 0</label>
                                            <?php endif; ?>
                                    </span></li>
                                    <li>Total <span class="count">Rp. <?= number_format($total); ?></span></li>
                                </ul>
                                <?php if ($user != null): ?>
                                    <ul class="sub-total total">
                                        <li>Atas Nama <span class="count"><input type="text" class="form-control"
                                                    name="pelanggan" value="<?= $user->nama_user; ?>" required></span></li>
                                    </ul>
                                    <ul class="sub-total total">
                                        <li>Email <span class="count"><input type="email" class="form-control" name="email"
                                                    value="<?= $user->email; ?>" required readonly></span></li>
                                    </ul>
                                    <input type="hidden" name="user" value="<?= $user->username; ?>">
                                <?php else: ?>
                                    <ul class="sub-total total">
                                        <li>Atas Nama <span class="count"><input type="text" class="form-control"
                                                    name="pelanggan" required></span></li>
                                    </ul>
                                    <ul class="sub-total total">
                                        <li>Email <span class="count"><input type="email" class="form-control" name="email"
                                                    required></span></li>
                                    </ul>
                                <?php endif; ?>
                                <input type="hidden" name="lapangan" value="<?= $lapangan->kode_lapangan; ?>">
                                <input type="hidden" name="tgl" value="<?= Session()->get('tgl_rental'); ?>">
                                <input type="hidden" name="jam" value="<?= $jam_rental; ?>">
                                <input type="hidden" name="total" value="<?= $total; ?>">
                                <input type="hidden" name="diskon" value="<?= $potong_harga ?>">
                                <div class="order-place"><button type="submit" class="btn btn-primary">Bayar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="lega">Pastikan Email yg dimasukan adalah email aktif agar transaksi bisa di proses</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>
<?= $this->endSection(); ?>