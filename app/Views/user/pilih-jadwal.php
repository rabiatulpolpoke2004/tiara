<?= $this->extend('layout/template-user'); ?>
<?= $this->section('content'); ?>
<style>
    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap");

    .checkbox-group {
        display: flex;
        flex-wrap: wrap;
        justify-content: left;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
        max-width: 1300px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    .checkbox-group>* {
        margin: 0.5rem 0.2rem;
    }

    .checkbox-group-legend {
        font-size: 1.5rem;
        font-weight: 700;
        color: #9c9c9c;
        text-align: center;
        line-height: 1.125;
        margin-bottom: 1.25rem;
    }

    .checkbox-input {
        clip: rect(0 0 0 0);
        -webkit-clip-path: inset(100%);
        clip-path: inset(100%);
        height: 1px;
        overflow: hidden;
        position: absolute;
        white-space: nowrap;
        width: 1px;
    }

    .checkbox-input:checked+.checkbox-tile {
        border-color: #2260ff;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        color: #2260ff;
    }

    .checkbox-input:checked+.checkbox-tile:before {
        transform: scale(1);
        opacity: 1;
        background-color: #2260ff;
        border-color: #2260ff;
    }

    .checkbox-input:checked+.checkbox-tile .checkbox-icon,
    .checkbox-input:checked+.checkbox-tile .checkbox-label {
        color: #2260ff;
    }

    .checkbox-input:focus+.checkbox-tile {
        border-color: #2260ff;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1), 0 0 0 4px #b5c9fc;
    }

    .checkbox-input:focus+.checkbox-tile:before {
        transform: scale(1);
        opacity: 1;
    }

    .checkbox-tile {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 8rem;
        min-height: 8rem;
        border-radius: 0.5rem;
        border: 2px solid #b5bfd9;
        background-color: #fff;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        transition: 0.15s ease;
        cursor: pointer;
        position: relative;
    }

    .checkbox-tile:before {
        content: "";
        position: absolute;
        display: block;
        width: 1.25rem;
        height: 1.25rem;
        border: 2px solid #b5bfd9;
        background-color: #fff;
        border-radius: 50%;
        top: 0.25rem;
        left: 0.25rem;
        opacity: 0;
        transform: scale(0);
        transition: 0.25s ease;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='192' height='192' fill='%23FFFFFF' viewBox='0 0 256 256'%3E%3Crect width='256' height='256' fill='none'%3E%3C/rect%3E%3Cpolyline points='216 72.005 104 184 48 128.005' fill='none' stroke='%23FFFFFF' stroke-linecap='round' stroke-linejoin='round' stroke-width='32'%3E%3C/polyline%3E%3C/svg%3E");
        background-size: 12px;
        background-repeat: no-repeat;
        background-position: 50% 50%;
    }

    .checkbox-tile:hover {
        border-color: #2260ff;
    }

    .checkbox-tile:hover:before {
        transform: scale(1);
        opacity: 1;
    }

    .checkbox-icon {
        transition: 0.375s ease;
        color: #494949;
    }

    .checkbox-icon svg {
        width: 3rem;
        height: 3rem;
    }

    .checkbox-label {
        color: #707070;
        transition: 0.375s ease;
        text-align: center;
    }

    .checkbox-wrapper::before {
        content: '';
        opacity: 0;
        display: none;
    }
</style>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Jadwal</h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="">Lapangan</a></li>
                        <li class="breadcrumb-item active">Pilih Jadwal</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div>
            <div class="row product-page-main p-0">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-9 product-main">
                                    <div class="pro-slide-single">
                                        <div><img class="img-fluid"
                                                src="<?= base_url(); ?>/assets/lapangan/<?= $lapangan->thumbnail; ?>"
                                                alt=""></div>
                                        <?php foreach ($file as $f): ?>
                                            <div><img class="img-fluid"
                                                    src="<?= base_url(); ?>/assets/lapangan/<?= $f->nama_file; ?>" alt="">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-xl-3 product-thumbnail">
                                    <div class="pro-slide-right">
                                        <div>
                                            <div class="slide-box"><img
                                                    src="<?= base_url(); ?>/assets/lapangan/<?= $lapangan->thumbnail; ?>"
                                                    alt=""></div>
                                        </div>
                                        <?php foreach ($file as $f): ?>
                                            <div>
                                                <div class="slide-box"><img
                                                        src="<?= base_url(); ?>/assets/lapangan/<?= $f->nama_file; ?>"
                                                        alt=""></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="pro-group pt-0 border-0">
                                <div class="product-page-details mt-0">
                                    <h3><?= $lapangan->nama_lapangan; ?>.</h3>
                                </div>
                                <div class="product-price">
                                    Rp. <?= number_format($lapangan->tarif); ?>
                                </div>
                            </div>
                            <div class="pro-group">
                                <p><?= $lapangan->deskripsi; ?></p>
                            </div>
                            <div class="pro-group">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td> <b>Jenis Lapangan &nbsp;&nbsp;</td>
                                                    <td class="txt-success"><b>:</b>&nbsp;&nbsp;
                                                        <?= $lapangan->jenis_lapangan; ?></td>
                                                </tr>
                                                <tr>
                                                    <td> <b>Lokasi &nbsp;&nbsp;</b></td>
                                                    <td><b>:</b>&nbsp;&nbsp; <?= $lapangan->lokasi; ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="row product-page-main">
                <div class="col-lg-12">
                    <form action="<?= base_url('user/pembayaran'); ?>" method="POST">
                        <input type="hidden" name="kode_lapangan" value="<?= $lapangan->kode_lapangan; ?>">
                        <h6>Pilih Tanggal Booking</h6>
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="input-group">
                                    <input class="form-control digits" id="minMaxExample"
                                        value="<?= date('m/d/Y', time()); ?>" name="tgl" type="text">
                                    <button type="button" class="btn btn-primary input-group-append"
                                        onclick="tanggalBooking();">set</button>
                                </div>
                            </div>
                        </div>
                        <br>
                        <small>Tap pada item slot waktu dibawah untuk memilih <b>Jam Booking</b></small>
                        <div class="container-jadwal">
                            <fieldset class="checkbox-group">
                                <?php foreach ($jadwal as $j): ?>

                                    <!-- strpos(string,find,start) -->
                                    <?php if (strstr($jadwal_booked, "$j->kode_jadwal")): ?>

                                        <div class="checkbox ">
                                            <label class="checkbox-wrapper">
                                                <input type="checkbox" class="checkbox-input" disabled>
                                                <span class="checkbox-tile" style="background-color: #eaeaea;">
                                                    <span class="checkbox-icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            fill="currentColor" viewBox="0 0 24 24">
                                                            <path
                                                                d="M12 2c5.514 0 10 4.486 10 10s-4.486 10-10 10-10-4.486-10-10 4.486-10 10-10zm0-2c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm1 12v-6h-2v8h7v-2h-5z" />
                                                        </svg>
                                                    </span>
                                                    <span class="checkbox-label"><?= $j->jam_jadwal; ?></span>
                                                    <strong class="text-danger">Booked</strong>
                                                </span>
                                            </label>
                                        </div>

                                    <?php else: ?>

                                        <div class="checkbox ">
                                            <label class="checkbox-wrapper">
                                                <input type="checkbox" class="checkbox-input" name="kode_jadwal[]"
                                                    value="<?= $j->kode_jadwal; ?>,<?= $j->jam_jadwal; ?>">
                                                <span class="checkbox-tile">
                                                    <span class="checkbox-icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            fill="currentColor" viewBox="0 0 24 24">
                                                            <path
                                                                d="M12 2c5.514 0 10 4.486 10 10s-4.486 10-10 10-10-4.486-10-10 4.486-10 10-10zm0-2c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm1 12v-6h-2v8h7v-2h-5z" />
                                                        </svg>
                                                    </span>
                                                    <span class="checkbox-label"><?= $j->jam_jadwal; ?></span>
                                                    <strong class="text-success">Available</strong>
                                                </span>
                                            </label>
                                        </div>

                                    <?php endif ?>

                                <?php endforeach; ?>
                            </fieldset>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3" style="width: 100%;">Bayar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>
<script>
    function tanggalBooking() {
        var tgl = $('#minMaxExample').val();
        var kode_lapangan = $('input[name=kode_lapangan]').val();

        if (tgl != '') {
            $.ajax({
                type: 'POST',
                data: {
                    tgl: tgl,
                    kode_lapangan: kode_lapangan
                },
                url: "<?= base_url('admin/tgl_booking') ?>",
                async: true,
                beforeSend: function () {
                    var loading = `
                        <div class="loader-box" style="transform: scale(2);">
                            <div class="loader-20"></div>
                        </div>
                        <h6 class="text-center" style="margin-top: -5px;">loading</h6>
                    `;
                    $('.container-jadwal').html(loading);
                },
                success: function (data) {
                    setTimeout(() => {
                        $('.container-jadwal').html(data);
                    }, 1000);
                }
            });
        }
    }
</script>
<?= $this->endSection(); ?>