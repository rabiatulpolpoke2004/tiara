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
          <h3>Diskon</h3>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url(); ?>/admin">Home</a></li>
            <li class="breadcrumb-item active">Diskon</li>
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
    <div class="p-0">
        <form action="<?= base_url('admin/diskon_update'); ?>" method="POST" class="theme-form login-form p-3">
            <h4>Form Diskon</h4>
            <h6>Update setting diskon di bawah ini</h6>
            <?= Session()->getFlashdata('pesan'); ?>
            <div class="form-group" style="margin-top: -15px;">
                <label>Jumlah Diskon</label>
                <div class="small-group">
                    <div class="input-group"><span class="input-group-text"><i
                                class="icon-money"></i></span>
                        <input class="form-control" type="text" name="jumlah_diskon" value="<?= old('jumlah_diskon') ?? $diskon["jumlah_diskon"]; ?>"
                            required="" placeholder="diskon dalam % : 50%">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Diskon Pada Booking ke-berapa</label>
                <div class="input-group"><span class="input-group-text"><i
                            class="icon-email"></i></span>
                    <input class="form-control" type="number" name="banyak_pembelian" value="<?= old('banyak_pembelian') ?? $diskon["banyak_pembelian"]; ?>"required="" >
                </div>
            </div>
            <div class="form-group">
                <p>Ulangi Diskon Tiap Booking kesekian :</p>
                <div class="form-check">
                    <input class="form-check-input <?= $diskon["ulangi"] ? "checked" : "" ?>" value="1" type="radio" name="ulangi" id="ulangi1">
                    <label class="form-check-label" for="ulangi1">
                        Yes
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input <?= !$diskon["ulangi"] ? "checked" : "" ?>" value="0" type="radio" name="ulangi" id="ulangi2">
                    <label class="form-check-label" for="ulangi2">
                        No
                    </label>
                </div>
            </div>
            <div class="form-group">
                <button class="btn btn-primary btn-block" type="submit">simpan</button>
            </div>
        </form>
    </div>
  </div>
  <!-- Container-fluid Ends-->
</div>


<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        const radioElements = document.getElementsByClassName("checked");
        const element = radioElements.item(0);
        element.setAttribute("checked", ""); 
    });
</script>
<?= $this->endSection(); ?>