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
            <li class="breadcrumb-item">Lapangan</li>
            <li class="breadcrumb-item active">Tambah Lapangan</li>
          </ol>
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
            <h5>Tambah Lapangan</h5>
          </div>
          <div class="card-body">
            <form class="form theme-form" action="<?= base_url('admin/tambah_lapangan_'); ?>" method="POST"
              enctype="multipart/form-data">
              <div class="row">
                <div class="col">
                  <div class="mb-3">
                    <label>Nama Lapangan</label>
                    <input class="form-control" type="text" name="nama_lapangan" required>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-sm-4">
                  <div class="mb-3">
                    <label>Jenis Lapangan</label>
                    <select class="form-select" name="jenis_lapangan" required>
                      <option value="Vinyl">Vinyl</option>
                      <option value="Semen">Semen</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="mb-3">
                    <label>Lokasi</label>
                    <select class="form-select" name="lokasi" required>
                      <option value="Indoor">Indoor</option>
                      <option value="Outdoor">Outdoor</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="mb-3">
                    <label>Tarif /jam</label>
                    <input class="form-control" type="number" name="tarif" required>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col">
                  <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" id="exampleFormControlTextarea4"
                      rows="3"></textarea>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-4">
                  <img src="<?= base_url(); ?>/assets/lapangan/default.jpg" alt="" class="img-thumbnail">
                </div>
              </div>
              <div class="row mt-2">
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label>Thumbnail</label>
                    <input type="file" class="form-control" name="thumbnail" id="thumbnail" accept=".jpg, .png, .jpeg"
                      onchange="previewImg();">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label>Gambar Tambahan</label>
                    <input type="file" class="form-control" name="gambar[]" multiple accept=".jpg, .png, .jpeg">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col">
                  <div class="text-end"><button type="submit" class="btn btn-secondary me-3">Add</button><a
                      class="btn btn-danger" href="<?= base_url('admin/data_lapangan'); ?>">Cancel</a></div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Container-fluid Ends-->
</div>
<script>
  function previewImg() {
    const gambar = document.querySelector('#thumbnail');
    const imgPreview = document.querySelector('.img-thumbnail');

    const filegambar = new FileReader();
    filegambar.readAsDataURL(gambar.files[0]);

    filegambar.onload = function (e) {
      imgPreview.src = e.target.result;
    }
  }
</script>
<?= $this->endSection(); ?>