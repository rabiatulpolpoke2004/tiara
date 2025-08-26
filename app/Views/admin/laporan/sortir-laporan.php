<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Tgl Transaksi</th>
                <th>Jenis Transaksi</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; ?>
            <?php foreach ($rental as $r) : ?>
                <tr class="text-nowrap">
                    <td><?= $r->invoice; ?></td>
                    <td><?= date('d-M-Y', $r->tgl_transaksi); ?></td>
                    <td><?= ($r->email != null) ? '<span class="badge bg-warning">Online</span>' : '<span class="badge bg-secondary">Ofline</span>'; ?></td>
                    <td>Rp. <?= number_format($r->total); ?></td>
                </tr>
                <?php $total = $total + $r->total; ?>
            <?php endforeach; ?>
            <tr>
                <td colspan="3">Total <?= count($rental); ?> Transaksi</td>
                <td>Rp. <?= number_format($total); ?></td>
            </tr>
        </tbody>
    </table>
    <a href="<?= base_url('admin/print_laporan'); ?>/<?= $dari_tgl; ?>/<?= $sampai_tgl; ?>" class="btn btn-primary mt-2" target="_blank">Print</a>
</div>