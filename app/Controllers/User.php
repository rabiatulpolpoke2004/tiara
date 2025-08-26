<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\DiskonModel;
use App\Models\UserModel;
use App\Models\LapanganModel;
use App\Models\FileModel;
use App\Models\JadwalModel;
use App\Models\RentalModel;
use App\Models\SmtpModel;
use CodeIgniter\Session\Session;
use stdClass;

class User extends BaseController
{
    protected $AdminModel;
    protected $UserModel;
    protected $LapanganModel;
    protected $FileModel;
    protected $JadwalModel;
    protected $RentalModel;
    protected $SmtpModel;
    protected $diskonTiap;
    protected $diskonSetting;
    protected $email;

    public function __construct()
    {
        $this->UserModel = new UserModel();
        $this->AdminModel = new AdminModel();
        $this->LapanganModel = new LapanganModel();
        $this->FileModel = new FileModel();
        $this->JadwalModel = new JadwalModel();
        $this->RentalModel = new RentalModel();
        $this->SmtpModel = new SmtpModel();
        date_default_timezone_set('Asia/Jakarta');

        $loadSetting = new DiskonModel();
        $this->diskonSetting = $loadSetting->first();

        $this->diskonTiap = $this->diskonSetting["banyak_pembelian"] ?? 5;

        $this->email = \Config\Services::email();
    }

    // DASHBOARD
    public function index()
    {
        // Data Menu
        $data['menu_lapangan'] = 'active'; //tambahkan active jika sedang berada di menu tersebut
        $data['menu_profile'] = '';
        // PLUGIN HALAMAN
        $data['plugin_css'] = '';
        $data['plugin_js'] = '';
        // JUDUL HALAMAN
        $data['judul'] = 'Lapangan Futsal';

        // DATA SEMUA LAPANGAN
        $data['lapangan'] = $this->LapanganModel->asObject()->findAll();

        return view('user/lapangan', $data);
    }

    // PROFILE
    public function profile()
    {
        if (Session()->get('role') != 2) {
            return redirect()->to('user');
        }

        // Data Menu
        $data['menu_lapangan'] = ''; //tambahkan active jika sedang berada di menu tersebut
        $data['menu_profile'] = 'active';
        // PLUGIN HALAMAN
        $data['plugin_css'] = '';
        $data['plugin_js'] = '';
        // JUDUL HALAMAN
        $data['judul'] = 'My Profile';

        // DATA USER
        $data['user'] = $this->UserModel->getById(Session()->get('id'));
        $data['rental'] = $this->RentalModel->getAllByUsername($data['user']->username);

        return view('user/profile', $data);
    }
    public function edit()
    {
        // tangkap file foto
        $foto = $this->request->getFile('foto');
        // cek apakah ada foto atau tidak,jika tidak ada, maka foto untuk admin adalah foto yg sebelumnya
        if ($foto->getError() == 4) {
            $nama_foto = $this->request->getVar('foto_lama');
        } else {
            $nama_foto = $foto->getRandomName();
            $foto->move('assets/user', $nama_foto);
            if ($this->request->getVar('foto_lama') != 'default.png') {
                unlink('assets/user/' . $this->request->getVar('foto_lama'));
            }
        }

        $this->UserModel->save([
            'id_user' => $this->request->getVar('id_user'),
            'nama_user' => $this->request->getVar('nama_user'),
            'username' => $this->request->getVar('username'),
            'password' => $this->request->getVar('password'),
            'email' => $this->request->getVar('email'),
            'hp' => $this->request->getVar('hp'),
            'alamat' => $this->request->getVar('alamat'),
            'foto' => $nama_foto,
        ]);

        Session()->setFlashdata('pesan', '
        <div class="alert alert-primary" role="alert">
            <p>Berhasil di ubah!</p>
        </div>
        ');
        return redirect()->to('user/profile');
    }

    // PILIH JADWAL LAPANGAN
    public function pilih_lapangan($kode_lapangan)
    {
        $lapangan = $this->LapanganModel->getByKode($kode_lapangan);
        if ($lapangan == null) {
            return redirect()->to('user');
        }

        // Data Menu
        $data['menu_lapangan'] = 'active'; //tambahkan active jika sedang berada di menu tersebut
        $data['menu_profile'] = '';
        // PLUGIN HALAMAN
        $data['plugin_css'] = '
            <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/slick.css">
            <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/slick-theme.css">
            <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/rating.css">
            <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/date-picker.css">
        ';
        $data['plugin_js'] = '
            <script src="' . base_url() . '/assets/template/js/rating/jquery.barrating.js"></script>
            <script src="' . base_url() . '/assets/template/js/rating/rating-script.js"></script>
            <script src="' . base_url() . '/assets/template/js/slick-slider/slick.min.js"></script>
            <script src="' . base_url() . '/assets/template/js/slick-slider/slick-theme.js"></script>
            <script src="' . base_url() . '/assets/template/js/product-tab.js"></script>
            <script src="' . base_url() . '/assets/template/js/owlcarousel/owl.carousel.js"></script>

            <script src="' . base_url() . '/assets/template/js/datepicker/date-picker/datepicker.js"></script>
            <script src="' . base_url() . '/assets/template/js/datepicker/date-picker/datepicker.en.js"></script>
            <script src="' . base_url() . '/assets/template/js/datepicker/date-picker/datepicker.custom.js"></script>
            <script src="' . base_url() . '/assets/template/js/tooltip-init.js"></script>
        ';
        // JUDUL HALAMAN
        $data['judul'] = 'Pilih Jadwal';

        // DATA LAPANGAN
        $data['lapangan'] = $this->LapanganModel->getByKode($kode_lapangan);
        // AMBIL SEMUA DATA RENTAL HARI INI
        $data['rental'] = $this->RentalModel
            ->where('lapangan', $kode_lapangan)
            ->where('tgl', date('m/d/Y', time()))
            ->get()->getResultObject();

        if ($data['rental'] != null) {
            $jam = '';
            foreach ($data['rental'] as $dr) {
                $jam .= $jam . $dr->jam;
            }
            $data['jadwal_booked'] = $jam;
        } else {
            $data['jadwal_booked'] = '';
        }
        // DATA JADWAL
        $data['jadwal'] = $this->JadwalModel->asObject()->getaktif();
        $data['file'] = $this->FileModel->getByKode($kode_lapangan);
        return view('user/pilih-jadwal', $data);
    }

    // HALAMAN PEMBAYARAN
    public function pembayaran()
    {
        if ($this->request->getVar('kode_lapangan') == null) {
            return redirect()->to('user');
        }
        // Data Menu
        $data['menu_lapangan'] = 'active'; //tambahkan active jika sedang berada di menu tersebut
        $data['menu_profile'] = '';
        // PLUGIN HALAMAN
        $data['plugin_css'] = '
        ';
        $data['plugin_js'] = '
        ';
        // JUDUL HALAMAN
        $data['judul'] = 'Pembayaran';
        // DATA LAPANGAN
        $data['lapangan'] = $this->LapanganModel->getByKode($this->request->getVar('kode_lapangan'));

        $kode_jadwal = [];
        $jam_jadwal = [];

        $jadwal_Kode = $this->request->getVar('kode_jadwal');

        $i = 0;
        if ($jadwal_Kode == null) {
            return redirect()->to('user/pilih_lapangan/' . $this->request->getVar('kode_lapangan'));
        }

        foreach ($jadwal_Kode as $j) {
            array_push($kode_jadwal, substr($j, 0, 1));
            array_push($jam_jadwal, substr($j, 2, 13));
            $i++;
        }

        Session()->set([
            'kode_jadwal' => $kode_jadwal,
            'jam_jadwal' => $jam_jadwal,
            'tgl_rental' => $this->request->getVar('tgl'),
        ]);

        $data['user'] = $this->UserModel->getById(Session()->get('id'));

        // $pesanan = $this->RentalModel->where('email', $data['user']->email)->findAll();
        // dd($pesanan);
        // $checkTotalPesanan = count($this->RentalModel->where('email', $data['user']->email)->where('status', 1)->findColumn("status")) + 1;
        $checkTotalPesanan = $this->RentalModel->builder()->where('email', $data["user"]->email)->where('status', 1)->countAllResults() + 1;
        // dd($checkTotalPesanan);
        if($checkTotalPesanan >= $this->diskonTiap && $this->diskonSetting["ulangi"]) {
            $data["next_diskon"] = 99;
            $data["bisa_diskon"] = false;
        } else {
            $iterasiBookingHinggaDiskon = $this->diskonTiap - ($checkTotalPesanan % $this->diskonTiap);
            $bisaDiskon = $iterasiBookingHinggaDiskon == $this->diskonTiap;
            if($this->diskonSetting["ulangi"] && $checkTotalPesanan >= $this->diskonTiap) {
                $bisaDiskon = true;
                $iterasiBookingHinggaDiskon = 0;
            }
            if($bisaDiskon) {
                Session()->set([
                    'diskon' => ($this->diskonSetting["jumlah_diskon"] / 100)
                ]);
            }
            // dd($bisaDiskon, $iterasiBookingHinggaDiskon, $checkTotalPesanan, $this->diskonSetting, $this->diskonTiap);
            $data["next_diskon"] = $iterasiBookingHinggaDiskon;
            $data["bisa_diskon"] = $bisaDiskon;
        }


        return view('user/pembayaran', $data);
    }
    public function pembayaran_()
    {
        if ($this->request->getVar('lapangan') == null) {
            return redirect()->to('user');
        }


        // SIAPKAN INVOICE
        $invoice = 'INV' . random_string('numeric', 10);

        // ambil data lapangan by kode
        $lapangan = $this->LapanganModel->getByKode($this->request->getVar('lapangan'));

        // siapkan variable untuk di isi data
        $jam_rental = '';
        $index = 0;
        $total = 0;
        $tabel = '<table style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; color: #000;">';

        foreach (Session()->get('kode_jadwal') as $jam):
            $jam_rental .= $jam . ',';

            $tabel .= '
                <tr>
                    <td>' . Session()->get('jam_jadwal')[$index] . '</td>
                    <td> : ' . number_format($lapangan->tarif) . '</td>
                </tr>
            ';
            $total = $total + $lapangan->tarif;
            $index++;
        endforeach;

        $diskonRp = $this->request->getVar("diskon"); 

        if($diskonRp > 0 || $diskonRp != null) {
            $tabel .= '<tr>
                <td>Diskon</td>
                <td>: '. number_format($diskonRp) .' </td>
            </tr>';
        } 
        // dd($diskonRp, $tabel);

        $tabel .= '
            <tr>
                <th>Total</th>
                <th> : ' . $total . '</th>
            </tr>';
        $tabel .= '</table>';

        // KIRIM EMAIL
        $smtp = $this->SmtpModel->getSmtp();
        $config['SMTPHost'] = $smtp->smtp_host;
        $config['SMTPUser'] = $smtp->smtp_user;
        $config['SMTPPass'] = $smtp->smtp_password;
        $config['SMTPPort'] = $smtp->smtp_port;
        $config['SMTPCrypto'] = $smtp->smtp_crypto;
        $config['mailType'] = 'html';

        $this->email->initialize($config);
        $this->email->setNewline("\r\n");
        $this->email->setFrom($smtp->smtp_user, 'GOR Putra Bone');
        $this->email->setTo($this->request->getVar('email'));
        $this->email->setSubject('Proses Pembayaran');

        $this->email->setMessage('
            <div style="color: #000; padding: 10px;">
                <div style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; font-size: 20px; color: #24695c; font-weight: bold;">
                    GOR Futsal Tantui
                </div>
                <small style="color: #000;">V 1.0 by Admin Futsal Tantui</small>
                <br>
                <p style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; color: #000;">
                    Terimakasih karena sudah menggunakan layanan kami. Berikut adalah total biaya yang harus di bayar
                </p>
                <p>Nama Lapangan : ' . $lapangan->nama_lapangan . '</p>
                ' . $tabel . '
                <br>
                <p>pembayaran bisa dilakukan melalui nomor dibawah ini</p>
                <table style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; color: #000;">
                    <tr>
                        <td>Dana</td>
                        <td>: 081248337862</td>
                    </tr>
                    <tr>
                        <td>BCA</td>
                        <td>: 0441206428</td>
                    </tr>
                    <tr>
                        <td>BRI</td>
                        <td>: 000101127745507</td>
                    </tr>
                </table>
                <p>Silahkan lakukan pembayaran dengan nominal sebanyak yang tertera di atas, pastikan untuk screenshoot atau fotokan bukti pembayaran. jika sudah melakukan pembayaran silahkan kirimkan bukti pembayaran melalui link di bawah ini</p>
                <a href="' . base_url('user/bayar') . '/' . $invoice . '" style="display: inline-block; width: 100px; height: 30px; background: #24695c; color: #fff; text-decoration: none; border-radius: 5px; text-align: center; line-height: 30px; font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif;">
                    Kirim Bukti
                </a>
            </div>
        ');

        // Cek email terkirim
        if (!$this->email->send()) {
            echo $this->email->printDebugger();
            die();
        }

        if (Session()->get('id') != null) {
            $this->RentalModel->save([
                'invoice' => $invoice,
                'pelanggan' => $this->request->getVar('pelanggan'),
                'lapangan' => $this->request->getVar('lapangan'),
                'tgl' => $this->request->getVar('tgl'),
                'jam' => $this->request->getVar('jam'),
                'total' => $this->request->getVar('total'),
                'user' => $this->request->getVar('user'),
                'email' => $this->request->getVar('email'),
                'status' => 0,
                'diskon' => $diskonRp,
                'tgl_transaksi' => time(),
                'tgl_transaksi2' => date('Y-m-d H:i:s', time())
            ]);
        } else {
            $this->RentalModel->save([
                'invoice' => $invoice,
                'pelanggan' => $this->request->getVar('pelanggan'),
                'lapangan' => $this->request->getVar('lapangan'),
                'tgl' => $this->request->getVar('tgl'),
                'jam' => $this->request->getVar('jam'),
                'total' => $this->request->getVar('total'),
                'email' => $this->request->getVar('email'),
                'status' => 0,
                'diskon' => $diskonRp,
                'tgl_transaksi' => time(),
                'tgl_transaksi2' => date('Y-m-d H:i:s', time())
            ]);
        }

        Session()->setFlashdata('pesan', '
        <div class="alert alert-primary" role="alert">
            <p>Pemesanan Berhasil, Siahkan periksa email anda untuk melanjutkan pembayaran</p>
        </div>
        ');

        Session()->remove('kode_jadwal');
        Session()->remove('jam_jadwal');
        Session()->remove('tgl_rental');

        return redirect()->to('user');
    }

    // HALAMAN BAYAR
    public function bayar($invoice = '')
    {
        // ambil data rental berdasarkan invoice
        $rental = $this->RentalModel->getByInvoice($invoice);
        // cek data rental ada atau tidak
        if ($rental == null) {
            return redirect()->to('user');
        }
        // cek apakah sudah di bayar
        if ($rental->status != null) {
            if ($rental->status != 0) {
                return redirect()->to('user');
            }
        } else {
            return redirect()->to('user');
        }

        $data['rental'] = $rental;
        return view('user/bayar', $data);
    }
    public function bayar_()
    {
        $invoice = $this->request->getVar('invoice');
        $fileGambar = $this->request->getFile('bukti');

        $rental = $this->RentalModel->getByInvoice($invoice);

        // Cek Gambar, Apakah Ada
        if ($fileGambar->getError() == 4) {
            return redirect()->to('user/bayar' . '/' . $invoice);
        } else {
            // Generate nama file Random
            $nama_gambar = $fileGambar->getRandomName();
            // Upload Gambar
            $fileGambar->move('assets/bukti-tf', $nama_gambar);
        }

        $smtp = $this->SmtpModel->getSmtp();
        $config['SMTPHost'] = $smtp->smtp_host;
        $config['SMTPUser'] = $smtp->smtp_user;
        $config['SMTPPass'] = $smtp->smtp_password;
        $config['SMTPPort'] = $smtp->smtp_port;
        $config['SMTPCrypto'] = $smtp->smtp_crypto;
        $config['mailType'] = 'html';

        $this->email->initialize($config);
        $this->email->setNewline("\r\n");
        $this->email->setFrom($smtp->smtp_user, 'Rental Malela');
        $this->email->setTo($rental->email);
        $this->email->setSubject('Pembayaran Berhasil');

        $this->email->setMessage('
            <div style="color: #000; padding: 10px;">
                <div style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; font-size: 20px; color: #24695c; font-weight: bold;">
                    GOR Futsal Tantui
                </div>
                <small style="color: #000;">V 1.0 byAdmin Futsal Tantui</small>
                <br>
                <p style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; color: #000;">
                    Terimakasih Sudah mengirim bukti transfer. anda bisa datang langsung ke tempat rental atau pada jam yang sudah anda booking dengan menunjukan Email ini
                </p>
                <p>Invoice : <strong>' . $invoice . '</strong> Lunas</p>
                <p>
                    Info: <br>
                    pesanan anda dapat di hapus oleh admin apabila anda mengirimkan bukti pembayaran palsu atau tidak sesuai dengan nominal yang semestinya
                </p>
            </div>
        ');

        // Cek email terkirim
        if (!$this->email->send()) {
            echo $this->email->printDebugger();
            die();
        }

        $this->RentalModel
            ->set('bukti_transfer', $nama_gambar)
            ->set('status', 1)
            ->where('invoice', $invoice)
            ->update();

        Session()->setFlashdata('pesan', '
        <div class="alert alert-primary" role="alert">
            <p>Bukti pebayaran berhasil dikirim, Info selengkapnya bisa anda lihat pada pesan email yang kami kirim, Terimakasih</p>
        </div>
        ');
        return redirect()->to('user');
    }

    // HALAMA DETAIL RENTAL
    public function detail_rental($invoice)
    {
        if (Session()->get('role') != 2) {
            return redirect()->to('user');
        }

        // Data Menu
        $data['menu_lapangan'] = ''; //tambahkan active jika sedang berada di menu tersebut
        $data['menu_profile'] = 'active';
        // PLUGIN HALAMAN
        $data['plugin_css'] = '';
        $data['plugin_js'] = '';
        // JUDUL HALAMAN
        $data['judul'] = 'My Profile';

        // DATA USER
        $data['user'] = $this->UserModel->getById(Session()->get('id'));
        $data['rental'] = $this->RentalModel->getByInvoice($invoice);
        $data['diskon_persent'] = $this->diskonSetting["jumlah_diskon"];

        return view('user/detail-rental', $data);
    }

    // AJAX FILTER LAPANGAN BY JENIS
    public function filter_jenis()
    {
        if ($this->request->isAJAX()) {
            $jenis_lapangan = $this->request->getVar('jenis');
            $lapangan = $this->LapanganModel->getAllByJenis($jenis_lapangan);

            $data['lapangan'] = $lapangan;
            return view('user/filter-jenis', $data);
        }
    }
}
