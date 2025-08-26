<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\UserModel;

class Auth extends BaseController
{
  protected $AdminModel;
  protected $UserModel;
  public function __construct()
  {
    $this->AdminModel = new AdminModel();
    $this->UserModel = new UserModel();
  }
  public function index()
  {
    return view('auth/login');
  }
  public function login()
  {
    // ambil data admin berdasarkan username
    $admin = $this->AdminModel->getByUsername($this->request->getVar('username'));
    // cek apakah ada admin
    if ($admin != null) {
      // cek apakah passwod benar
      if ($admin->password != $this->request->getVar('password')) {
        Session()->setFlashdata('pesan', '
        <div class="alert alert-danger" role="alert">
          <p>Password salah!</p>
        </div>
      ');
        return redirect()->to('auth');
      }

      // siapkan session
      $data = [
        'id' => $admin->id_admin,
        'role'  => $admin->role
      ];

      Session()->set($data);
      Session()->setFlashdata('pesan', '
        <div class="alert alert-primary" role="alert">
          <p>Berhasil Login!</p>
        </div>
      ');
      return redirect()->to('admin');
    }

    // ambil data user berdasarkan userame
    $user = $this->UserModel->getByUsername($this->request->getVar('username'));
    // cek apakah ada User
    if ($user != null) {
      // cek apakah passwod benar
      if ($user->password != $this->request->getVar('password')) {
        Session()->setFlashdata('pesan', '
          <div class="alert alert-danger" role="alert">
            <p>Password salah!</p>
          </div>
        ');
        return redirect()->to('auth');
      }

      // siapkan session
      $data = [
        'id' => $user->id_user,
        'role'  => $user->role
      ];

      Session()->set($data);
      Session()->setFlashdata('pesan', '
        <div class="alert alert-primary" role="alert">
          <p>Berhasil Login!</p>
        </div>
      ');
      return redirect()->to('user/profile');
    }

    Session()->setFlashdata('pesan', '
      <div class="alert alert-danger" role="alert">
        <p>username tidak ditemukan!</p>
      </div>
    ');
    return redirect()->to('auth');
  }

  public function daftar()
  {
    return view('auth/daftar');
  }
  public function daftar_()
  {
    $email = $this->request->getVar('email');
    $username = $this->request->getVar('username');

    // Cek username, apakah sudah di pakai orang lain
    $admin = $this->AdminModel->getByUsername($username);
    if ($admin != null) {
      Session()->setFlashdata('pesan', '
        <div class="alert alert-danger" role="alert">
          <p>username sudah dipakai!</p>
        </div>
      ');
      return redirect()->to('auth/daftar')->withInput();
    }
    $user = $this->UserModel->getByUsername($username);
    if ($user != null) {
      Session()->setFlashdata('pesan', '
        <div class="alert alert-danger" role="alert">
          <p>username sudah dipakai!</p>
        </div>
      ');
      return redirect()->to('auth/daftar')->withInput();
    }
    // Cek username, apakah sudah di pakai orang lain
    $user = $this->UserModel->getByEmail($email);
    if ($user != null) {
      Session()->setFlashdata('pesan', '
        <div class="alert alert-danger" role="alert">
          <p>Email sudah dipakai!</p>
        </div>
      ');
      return redirect()->to('auth/daftar')->withInput();
    }

    $this->UserModel->save([
      'nama_user' => $this->request->getVar('nama'),
      'username' => $this->request->getVar('username'),
      'password' => $this->request->getVar('password'),
      'hp' => $this->request->getVar('hp'),
      'email' => $this->request->getVar('email'),
      'foto' => 'default.png',
      'aktif' => 1,
      'date_created' => time(),
      'role' => 2,
    ]);
    Session()->setFlashdata('pesan', '
      <div class="alert alert-success" role="alert">
        <p>Akun Berhasil dibuat</p>
      </div>
    ');
    return redirect()->to('auth');
  }

  public function logout()
  {
    $data = [
      'id',
      'role'
    ];

    Session()->remove($data);
    Session()->setFlashdata('pesan', '
        <div class="alert alert-primary" role="alert">
          <p>Berhasil logout!</p>
        </div>
      ');
    return redirect()->to('user');
  }
}
