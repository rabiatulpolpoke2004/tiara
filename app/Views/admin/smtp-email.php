<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<?= $this->include('layout/sidebar/admin'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Smtp Email</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin/smtp_email">Smtp Email</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header pb-0">
                        <h5>Form Smtp Email</h5><span>setting smtp email terlebih dahulu sebelum menggunakan aplikasi</span>
                    </div>
                    <div class="mt-2">
                        <?= Session()->getFlashdata('pesan'); ?>
                    </div>
                    <div class="card-body pt-2">
                        <form action="<?= base_url('admin/smtp_mail_'); ?>" method="POST">
                            <div class="form-group">
                                <label for="">SMTP HOST</label>
                                <input type="hidden" name="id_smtp" value="<?= $smtp->id_smtp; ?>">
                                <input type="text" name="smtp_host" class="form-control" value="<?= $smtp->smtp_host; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="">SMTP USER</label>
                                <input type="text" name="smtp_user" class="form-control" value="<?= $smtp->smtp_user; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="">SMTP PASSWORD</label>
                                <input type="text" name="smtp_password" class="form-control" value="<?= $smtp->smtp_password; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="">SMTP PORT</label>
                                <input type="text" name="smtp_port" class="form-control" value="<?= $smtp->smtp_port; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="">SMTP CRYPTO</label>
                                <input type="text" name="smtp_crypto" class="form-control" value="<?= $smtp->smtp_crypto; ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>
<?= $this->endSection(); ?>