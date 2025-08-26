<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<?= $this->include('layout/sidebar/admin'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Laporan</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
                        <li class="breadcrumb-item active">Lapoan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Dari Tanggal</label>
                                    <input type="date" class="form-control" name="dari_tgl">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Sampai Tanggal</label>
                                    <input type="date" class="form-control" name="sampai_tgl">
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary btn-cari">Cari</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasil Sorting -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body hasil">
                        <div class="alert alert-warning">Pilih Tanggal Terlebihdahulu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>
<script>
    $('.btn-cari').click(function() {
        var dari_tgl = $('input[name=dari_tgl]').val();
        var sampai_tgl = $('input[name=sampai_tgl]').val();

        if (dari_tgl != '' && sampai_tgl != '') {
            // Fungsi Ajax
            $.ajax({
                type: 'post',
                data: {
                    dari_tgl: dari_tgl,
                    sampai_tgl: sampai_tgl
                },
                async: true,
                url: "<?= base_url('admin/sortir_laporan') ?>",
                beforeSend: function() {
                    var loading = `
                        <div class="loader-box" style="transform: scale(2);">
                            <div class="loader-20"></div>
                        </div>
                        <h6 class="text-center" style="margin-top: -5px;">loading</h6>
                    `;
                    $('.hasil').html(loading)
                },
                success: function(data) {
                    $('.hasil').html(data);
                }
            });
        } else {
            var html = '<div class="alert alert-danger">Kolom tanggal tidak boleh kosong</div>';
            $('.hasil').html(html)
        }
    });
</script>
<?= $this->endSection(); ?>