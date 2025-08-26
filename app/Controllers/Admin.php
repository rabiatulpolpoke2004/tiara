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


class Admin extends BaseController
{
  protected $AdminModel;
  protected $UserModel;
  protected $LapanganModel;
  protected $FileModel;
  protected $JadwalModel;
  protected $RentalModel;
  protected $SmtpModel;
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
  }

  // DASHBOARD ADMIN
  
public function processOrder($username, $total)
{
    // Panggil fungsi applyDiscount dari RentalModel untuk menghitung diskon
    $totalWithDiscount = $this->RentalModel->applyDiscount($total, $username);

    // Lakukan pemesanan dengan harga yang sudah didiskon
    // Misalnya, simpan data pemesanan ke database
    $data = [
        'user' => $username,
        'total' => $totalWithDiscount,
        // field lain yang diperlukan untuk pemesanan
    ];

    // Simpan pemesanan ke tabel rental
    $this->RentalModel->save($data);

    // Memberikan feedback atau redirect setelah pemesanan
    return redirect()->to('/success')->with('message', 'Order processed with discount if applicable!');
}

public function index()
    
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = 'active'; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '
    <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/animate.css">
    <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/chartist.css">
    <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/date-picker.css">
    <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/prism.css">
    <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/vector-map.css">
    ';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Dashboard Admin';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));

    // Pendapatan Hari Ini
    $hari = date("d", strtotime(date('Y-m-d', time())));
    $data['hari_ini'] = $this->RentalModel
      ->where('day(tgl_transaksi2)', $hari)
      ->select('sum(total) as total')
      ->get()->getRowObject();
    $data['total_hari_ini'] = $this->RentalModel
      ->where('day(tgl_transaksi2)', $hari)
      ->get()->getResultObject();

    // dd($data);

    // Pendapatan Bulan Ini
    $bulan = date("m", strtotime(date('Y-m-d', time())));
    $data['bulan_ini'] = $this->RentalModel
      ->where('month(tgl_transaksi2)', $bulan)
      ->select('sum(total) as total')
      ->get()->getRowObject();
    $data['total_bulan_ini'] = $this->RentalModel
      ->where('month(tgl_transaksi2)', $bulan)
      ->get()->getResultObject();

    // Pendapatan Tahun Ini
    $tahun = date("Y", strtotime(date('Y-m-d', time())));
    $data['tahun_ini'] = $this->RentalModel
      ->where('year(tgl_transaksi2)', $tahun)
      ->select('sum(total) as total')
      ->get()->getRowObject();
    $data['total_tahun_ini'] = $this->RentalModel
      ->where('year(tgl_transaksi2)', $tahun)
      ->get()->getResultObject();

    return view('admin/dashboard', $data);
  }

  // START DATA ADMIN
  public function data_admin()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => 'active',
      'display' => 'block', //none jika tidak aktive, block  jika aktive
      'admin' => 'active',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Data Admin';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA SEMUA ADMIN
    $data['data_admin'] = $this->AdminModel->asObject()->findAll();

    return view('admin/user/data-admin', $data);
  }
  public function tambah_admin()
  {
    // tangkap file foto
    $foto = $this->request->getFile('foto');
    // cek apakah ada foto atau tidak,jika tidak ada, maka foto untuk admin adalah "default.png"
    if ($foto->getError() == 4) {
      $nama_foto = 'default.png';
    } else {
      $nama_foto = $foto->getRandomName();
      $foto->move('assets/user', $nama_foto);
    }

    $this->AdminModel->save([
      'nama_admin' => $this->request->getVar('nama_admin'),
      'username' => $this->request->getVar('username'),
      'password' => $this->request->getVar('password'),
      'foto' => $nama_foto,
      'date_created' => time(),
      'role' => 1
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di simpan!</p>
      </div>
    ');
    return redirect()->to('admin/data_admin');
  }
  public function hapus_admin($id = '')
  {
    // ambil data admin berdasarkan id yg dikirim
    $admin = $this->AdminModel->getById($id);
    // cek, jika tidak ada admin maka tampilkan alert error
    if ($admin == null) {
      Session()->setFlashdata('pesan', '
        <div class="alert alert-danger" role="alert">
          <p>Data tidak ditemukan!</p>
        </div>
      ');
      return redirect()->to('admin/data_admin');
    }
    // Cek apakah fotonya bukan foto default, jika bukan, Hapus foto admin di storage
    if ($admin->foto != 'default.png') {
      unlink('assets/user/' . $admin->foto);
    }
    $this->AdminModel->delete($id);
    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di hapus!</p>
      </div>
    ');
    return redirect()->to('admin/data_admin');
  }
  public function edit_admin()
  {
    // tangkap file foto
    $foto = $this->request->getFile('e_foto');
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

    $this->AdminModel->save([
      'id_admin' => $this->request->getVar('id_admin'),
      'nama_admin' => $this->request->getVar('e_nama_admin'),
      'username' => $this->request->getVar('e_username'),
      'foto' => $nama_foto,
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di ubah!</p>
      </div>
    ');
    return redirect()->to('admin/data_admin');
  }

  // START DATA USER
  public function data_user()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => 'active',
      'display' => 'block', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => 'active',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Data User';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA SEMUA USER
    $data['data_user'] = $this->UserModel->asObject()->findAll();

    return view('admin/user/data-user', $data);
  }
  public function tambah_user()
  {
    // tangkap file foto
    $foto = $this->request->getFile('foto');
    // cek apakah ada foto atau tidak,jika tidak ada, maka foto untuk user adalah "default.png"
    if ($foto->getError() == 4) {
      $nama_foto = 'default.png';
    } else {
      $nama_foto = $foto->getRandomName();
      $foto->move('assets/user', $nama_foto);
    }

    $this->UserModel->save([
      'nama_user' => $this->request->getVar('nama_user'),
      'username' => $this->request->getVar('username'),
      'password' => $this->request->getVar('password'),
      'hp' => $this->request->getVar('hp'),
      'email' => $this->request->getVar('email'),
      'alamat' => $this->request->getVar('alamat'),
      'foto' => $nama_foto,
      'aktif' => 1,
      'date_created' => time(),
      'role' => 2
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di simpan!</p>
      </div>
    ');
    return redirect()->to('admin/data_user');
  }
  public function hapus_user($id = '')
  {
    // ambil data user berdasarkan id yg dikirim
    $user = $this->UserModel->getById($id);
    // cek, jika tidak ada user maka tampilkan alert error
    if ($user == null) {
      Session()->setFlashdata('pesan', '
        <div class="alert alert-danger" role="alert">
          <p>Data tidak ditemukan!</p>
        </div>
      ');
      return redirect()->to('admin/data_user');
    }
    // Cek apakah fotonya bukan foto default, jika bukan, Hapus foto user di storage
    if ($user->foto != 'default.png') {
      unlink('assets/user/' . $user->foto);
    }
    $this->UserModel->delete($id);
    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di hapus!</p>
      </div>
    ');
    return redirect()->to('admin/data_user');
  }
  public function edit_user()
  {
    // tangkap file foto
    $foto = $this->request->getFile('e_foto');
    // cek apakah ada foto atau tidak,jika tidak ada, maka foto untuk user adalah foto yg sebelumnya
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
      'nama_user' => $this->request->getVar('e_nama_user'),
      'username' => $this->request->getVar('e_username'),
      'hp' => $this->request->getVar('e_hp'),
      'email' => $this->request->getVar('e_email'),
      'alamat' => $this->request->getVar('e_alamat'),
      'foto' => $nama_foto,
      'aktif' => $this->request->getVar('aktif')
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di ubah!</p>
      </div>
    ');
    return redirect()->to('admin/data_user');
  }

  // STARTDATA LAPANGAN
  public function data_lapangan()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => 'active',
      'display' => 'block', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => 'active',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '
      <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/datatables.css">
    ';
    $data['plugin_js'] = '
      <script src="' . base_url() . '/assets/template/js/datatable/datatables/jquery.dataTables.min.js"></script>
      <script src="' . base_url() . '/assets/template/js/product-list-custom.js"></script>
    ';
    // JUDUL HALAMAN
    $data['judul'] = 'Data Lapangan';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA LAPANGAN
    $data['lapangan'] = $this->LapanganModel->asObject()->findAll();
    return view('admin/lapangan/data-lapangan', $data);
  }
  public function tambah_lapangan()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => 'active',
      'display' => 'block', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => 'active',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Tambah Lapangan';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));

    return view('admin/lapangan/tambah-lapangan', $data);
  }
  public function tambah_lapangan_()
  {
    // tangkap file thumbnail
    $thumbnail = $this->request->getFile('thumbnail');
    // cek apakah ada thumbnail atau tidak,jika tidak ada, maka thumbnail untuk user adalah "default.jpg"
    if ($thumbnail->getError() == 4) {
      $nama_thumbnail = 'default.jpg';
    } else {
      $nama_thumbnail = $thumbnail->getRandomName();
      $thumbnail->move('assets/lapangan', $nama_thumbnail);
    }

    // buat kode lapangan menggunakan campuran angka + huruf acak
    $kode_lapangan = random_string('alnum', 10);

    // cek apakah ada gambar tambahan yg di upload
    // jika ada maka jalanakan fungsi untuk mengupload gambar dan mennyimpan datanya kedalam tabel File
    $gambar_tambahan = $this->request->getFileMultiple('gambar');
    if ($gambar_tambahan[0]->getError() != 4) {
      $data_gambar_tambahan = [];

      // FUNGSI UPLOAD FILE
      foreach ($gambar_tambahan as $file) {
        // Generate nama file Random
        $nama_file = $file->getRandomName();
        // Upload Gambar
        $file->move('assets/lapangan', $nama_file);

        array_push($data_gambar_tambahan, [
          'kode_file' => $kode_lapangan,
          'nama_file' => $nama_file
        ]);
      }

      $this->FileModel->insertBatch($data_gambar_tambahan);
    }
    // simpan data lapangan kedalam database
    $this->LapanganModel->save([
      'kode_lapangan' => $kode_lapangan,
      'nama_lapangan' => $this->request->getVar('nama_lapangan'),
      'jenis_lapangan' => $this->request->getVar('jenis_lapangan'),
      'lokasi' => $this->request->getVar('lokasi'),
      'deskripsi' => $this->request->getVar('deskripsi'),
      'tarif' => $this->request->getVar('tarif'),
      'thumbnail' => $nama_thumbnail
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di simpan!</p>
      </div>
    ');
    return redirect()->to('admin/data_lapangan');
  }
  public function detail_lapangan($kode_lapangan)
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => 'active',
      'display' => 'block', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => 'active',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '
      <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/slick.css">
      <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/slick-theme.css">
      <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/rating.css">
    ';
    $data['plugin_js'] = '
      <script src="' . base_url() . '/assets/template/js/rating/jquery.barrating.js"></script>
      <script src="' . base_url() . '/assets/template/js/rating/rating-script.js"></script>
      <script src="' . base_url() . '/assets/template/js/slick-slider/slick.min.js"></script>
      <script src="' . base_url() . '/assets/template/js/slick-slider/slick-theme.js"></script>
    ';
    // JUDUL HALAMAN
    $data['judul'] = 'Detail Lapangan';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA LAPANGAN
    $data['lapangan'] = $this->LapanganModel->getByKode($kode_lapangan);
    // DATA GAMBAR LAPANGAN
    $data['file'] = $this->FileModel->getByKode($kode_lapangan);

    return view('admin/lapangan/detail-lapangan', $data);
  }
  public function edit_lapangan($kode_lapangan)
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => 'active',
      'display' => 'block', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => 'active',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Edit Lapangan';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA LAPANGAN
    $data['lapangan'] = $this->LapanganModel->getByKode($kode_lapangan);
    // DATA GAMBAR LAPANGAN
    $data['file'] = $this->FileModel->getByKode($kode_lapangan);

    return view('admin/lapangan/edit-lapangan', $data);
  }
  public function gambar_lapangan()
  {
    $id_file = $this->request->getVar('id_file');
    $file = $this->FileModel->asObject()->find($id_file);
    unlink('assets/lapangan/' . $file->nama_file);

    $this->FileModel->delete($id_file);
  }
  public function edit_lapangan_()
  {
    // tangkap file thumbnail
    $thumbnail = $this->request->getFile('thumbnail');
    // cek apakah ada thumbnail atau tidak,jika tidak ada, maka thumbnail untuk user adalah "default.jpg"
    if ($thumbnail->getError() == 4) {
      $nama_thumbnail = $this->request->getVar('gambar_lama');
    } else {
      $nama_thumbnail = $thumbnail->getRandomName();
      $thumbnail->move('assets/lapangan', $nama_thumbnail);
    }

    // buat kode lapangan menggunakan campuran angka + huruf acak
    $kode_lapangan = $this->request->getVar('kode_lapangan');

    // cek apakah ada gambar tambahan yg di upload
    // jika ada maka jalanakan fungsi untuk mengupload gambar dan mennyimpan datanya kedalam tabel File
    $gambar_tambahan = $this->request->getFileMultiple('gambar');
    if ($gambar_tambahan[0]->getError() != 4) {
      $data_gambar_tambahan = [];

      // FUNGSI UPLOAD FILE
      foreach ($gambar_tambahan as $file) {
        // Generate nama file Random
        $nama_file = $file->getRandomName();
        // Upload Gambar
        $file->move('assets/lapangan', $nama_file);

        array_push($data_gambar_tambahan, [
          'kode_file' => $kode_lapangan,
          'nama_file' => $nama_file
        ]);
      }

      $this->FileModel->insertBatch($data_gambar_tambahan);
    }
    // simpan data lapangan kedalam database
    $this->LapanganModel->save([
      'id_lapangan' => $this->request->getVar('id_lapangan'),
      'nama_lapangan' => $this->request->getVar('nama_lapangan'),
      'jenis_lapangan' => $this->request->getVar('jenis_lapangan'),
      'lokasi' => $this->request->getVar('lokasi'),
      'deskripsi' => $this->request->getVar('deskripsi'),
      'tarif' => $this->request->getVar('tarif'),
      'thumbnail' => $nama_thumbnail
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di Edit!</p>
      </div>
    ');
    return redirect()->to('admin/data_lapangan');
  }

  // START DATA JADWAL
  public function jadwal()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => 'active',
      'display' => 'block', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => 'active'
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Data Jadwal';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA JADWAL
    $data['data_jadwal'] = $this->JadwalModel->asObject()->findAll();

    return view('admin/jadwal/data-jadwal', $data);
  }
  public function jadwal_aktif()
  {
    $id_jadwal = $this->request->getVar('id_jadwal');
    $aktif = $this->request->getVar('aktif');

    if ($aktif == 0) {
      $aktif = 1;
    } else {
      $aktif = 0;
    }

    $this->JadwalModel->save([
      'id_jadwal' => $id_jadwal,
      'aktif' => $aktif
    ]);
  }

  // FUNGSI RENTAL
  public function data_rental()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = 'active';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '
      <link rel="stylesheet" type="text/css" href="' . base_url() . '/assets/template/css/datatables.css">
    ';
    $data['plugin_js'] = '
      <script src="' . base_url() . '/assets/template/js/datatable/datatables/jquery.dataTables.min.js"></script>
      <script src="' . base_url() . '/assets/template/js/product-list-custom.js"></script>
    ';
    // JUDUL HALAMAN
    $data['judul'] = 'Data Rental';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA LAPANGAN
    $data['lapangan'] = $this->LapanganModel->asObject()->findAll();
    // DATA RENTAL
    $data['rental'] = $this->RentalModel->getAll();
    return view('admin/rental/data-rental', $data);
  }
  public function pilih_lapangan($kode_lapangan = '')
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = 'active';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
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
    $data['judul'] = 'Pilih Lapangan';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));

    if ($kode_lapangan == '') {

      // DATA LAPANGAN
      $data['lapangan'] = $this->LapanganModel->asObject()->findAll();
      return view('admin/rental/list-lapangan', $data);
    } else {

      // DATA LAPANGAN
      $data['lapangan'] = $this->LapanganModel->getByKode($kode_lapangan);

      if ($data['lapangan'] == null) {
        $data['lapangan'] = $this->LapanganModel->asObject()->findAll();
        return view('admin/rental/list-lapangan', $data);
      }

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

      // DATA GAMBAR LAPANGAN
      $data['file'] = $this->FileModel->getByKode($kode_lapangan);
      // DATA JADWAL
      $data['jadwal'] = $this->JadwalModel->getaktif();
      return view('admin/rental/list-jadwal', $data);
    }
  }
  public function pembayaran()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = 'active';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Pembayaran';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA LAPANGAN
    $data['lapangan'] = $this->LapanganModel->getByKode($this->request->getVar('kode_lapangan'));

    $kode_jadwal = [];
    $jam_jadwal = [];

    $jadwal_Kode = $this->request->getVar('kode_jadwal');

    $i = 0;
    if ($jadwal_Kode == null) {
      return redirect()->to('admin/pilih_lapangan/' . $this->request->getVar('kode_lapangan'));
    }

    foreach ($jadwal_Kode  as $j) {
      array_push($kode_jadwal, substr($j, 0, 1));
      array_push($jam_jadwal, substr($j, 2, 13));
      $i++;
    }


    Session()->set([
      'kode_jadwal' => $kode_jadwal,
      'jam_jadwal' => $jam_jadwal,
      'tgl_rental' => $this->request->getVar('tgl')
    ]);

    return view('admin/rental/pembayaran', $data);
  }
  public function pembayaran_()
  {
    $this->RentalModel->save([
      'invoice' => 'INV' . random_string('numeric', 10),
      'pelanggan' => $this->request->getVar('pelanggan'),
      'lapangan' => $this->request->getVar('lapangan'),
      'tgl' => $this->request->getVar('tgl'),
      'jam' => $this->request->getVar('jam'),
      'total' => $this->request->getVar('total'),
      'tgl_transaksi' => time(),
      'tgl_transaksi2' => date('Y-m-d H:i:s', time())
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di Simpan!</p>
      </div>
    ');

    Session()->remove('id_jam');
    Session()->remove('jam_jadwal');
    Session()->remove('tgl_rental');

    return redirect()->to('admin/data_rental');
  }
  public function tgl_booking()
  {
    if ($this->request->isAJAX()) {
      $tgl = $this->request->getVar('tgl');
      $kode_lapangan = $this->request->getVar('kode_lapangan');

      // AMBIL SEMUA DATA RENTAL BERDASARKAN TGL
      $rental = $this->RentalModel
        ->where('lapangan', $kode_lapangan)
        ->where('tgl', $tgl)
        ->get()->getResultObject();

      if ($rental != null) {
        $jam = '';
        foreach ($rental as $dr) {
          $jam .= $jam . $dr->jam;
        }
        $data['jadwal_booked'] = $jam;
      } else {
        $data['jadwal_booked'] = '';
      }

      // DATA JADWAL
      $data['jadwal'] = $this->JadwalModel->getaktif();

      return view('admin/rental/tgl-booking', $data);
    }
  }
  public function detail_rental($invoice = '')
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = 'active';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Data Rental';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA LAPANGAN
    $data['lapangan'] = $this->LapanganModel->asObject()->findAll();
    // DATA RENTAL
    $data['rental'] = $this->RentalModel->getByInvoice($invoice);
    if ($data['rental'] == null) {
      return redirect()->to('admin/data-rental');
    }
    return view('admin/rental/detail-rental', $data);
  }
  public function print_detail($invoice = '')
  {
    // JUDUL HALAMAN
    $data['judul'] = 'Invoice';

    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // DATA LAPANGAN
    $data['lapangan'] = $this->LapanganModel->asObject()->findAll();
    // DATA RENTAL
    $data['rental'] = $this->RentalModel->getByInvoice($invoice);
    if ($data['rental'] == null) {
      return redirect()->to('admin/data-rental');
    }
    return view('admin/rental/print-detail', $data);
  }
  public function hapus_rental($invoice = '')
  {
    $this->RentalModel
      ->where('invoice', $invoice)
      ->delete();

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di Hapus!</p>
      </div>
    ');
    return redirect()->to('admin/data_rental');
  }

  // SMTP EMAIL
  public function smtp_mail()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = '';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = 'active';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'SMTP Email';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    $data['smtp'] = $this->SmtpModel->getSmtp();

    return view('admin/smtp-email', $data);
  }
  public function smtp_mail_()
  {
    $this->SmtpModel->save([
      'id_smtp' => $this->request->getVar('id_smtp'),
      'smtp_host' => $this->request->getVar('smtp_host'),
      'smtp_user' => $this->request->getVar('smtp_user'),
      'smtp_password' => $this->request->getVar('smtp_password'),
      'smtp_port' => $this->request->getVar('smtp_port'),
      'smtp_crypto' => $this->request->getVar('smtp_crypto')
    ]);

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di Simpan!</p>
      </div>
    ');
    return redirect()->to('admin/smtp_mail');
  }

  // LAPORAN
  public function laporan()
  {
    // cek sudah login atau belum login
    if (Session()->get('role') != 1) {
      return redirect()->to('auth');
    }

    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = 'active';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Laporan';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));

    return view('admin/laporan/data-laporan', $data);
  }
  public function sortir_laporan()
  {
    $dari_tgl = $this->request->getVar('dari_tgl');
    $sampai_tgl = $this->request->getVar('sampai_tgl');


    $rental = $this->RentalModel
      ->where("tgl_transaksi >=", strtotime($dari_tgl . '00:00:00'))
      ->where("tgl_transaksi <=", strtotime($sampai_tgl . '23:59:59'))
      ->get()->getResultObject();


    if ($rental == null) {
      echo '<div class="alert alert-danger">data tidak ditemukan</div>';
    } else {
      $data['dari_tgl'] = strtotime($dari_tgl . '00:00:00');
      $data['sampai_tgl'] = strtotime($sampai_tgl . '23:59:59');

      $data['rental'] = $rental;
      return view('admin/laporan/sortir-laporan', $data);
    }
  }
  public function print_laporan($dari_tgl, $sampai_tgl)
  {
    $rental = $this->RentalModel
      ->where("tgl_transaksi >=", $dari_tgl)
      ->where("tgl_transaksi <=", $sampai_tgl)
      ->get()->getResultObject();
    if ($rental == null) {
      return redirect()->to('admin/laporan');
    }
    $data['dari_tgl'] = $dari_tgl;
    $data['sampai_tgl'] = $sampai_tgl;
    $data['rental'] = $rental;
    return view('admin/laporan/print-laporan', $data);
  }
  public function hapus_lapangan($kode)
  {
    $this->RentalModel
      ->where('lapangan', $kode)
      ->delete();
    $this->LapanganModel
      ->where('kode_lapangan', $kode)
      ->delete();

    Session()->setFlashdata('pesan', '
      <div class="alert alert-primary" role="alert">
        <p>Berhasil di hapus!</p>
      </div>
    ');
    return redirect()->to('admin/data_lapangan');
  }

  public function diskon() {
    $diskonModel = new DiskonModel();
    $data["diskon"] = $diskonModel->first();
    // Data Menu
    $data['menu_dashboard'] = ''; //tambahkan active jika sedang berada di menu tersebut
    $data['menu_rental'] = '';
    $data['menu_laporan'] = 'active';
    $data['master'] = [
      'menu' => '',
      'display' => 'none', //none jika tidak aktive, block  jika aktive
      'admin' => '',
      'user' => '',
      'lapangan' => '',
      'jadwal' => ''
    ];
    $data['menu_smtp'] = '';
    // PLUGIN HALAMAN
    $data['plugin_css'] = '';
    $data['plugin_js'] = '';
    // JUDUL HALAMAN
    $data['judul'] = 'Laporan';
    // DATA ADMIN YG SEDANG LOGIN
    $data['admin'] = $this->AdminModel->getById(Session()->get('id'));
    // dd($data);
    return view("admin/data-diskon", $data);
  }

  public function diskon_update() {
    // dd($_POST);
    $diskonUpdate = [
      "jumlah_diskon" => $this->request->getVar("jumlah_diskon"),
      "banyak_pembelian" => $this->request->getVar("banyak_pembelian"),
      "ulangi" => $this->request->getVar("ulangi")
    ];
    // dd($diskonUpdate);
    $diskonTable = new DiskonModel();
    $diskonTable->update(1, $diskonUpdate);
    return redirect()->back();
  }
}
