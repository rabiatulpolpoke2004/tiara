<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
  protected $table            = 'user';
  protected $primaryKey       = 'id_user';
  protected $allowedFields    = ['nama_user', 'username', 'password', 'hp', 'email', 'alamat', 'foto', 'aktif', 'date_created', 'role'];

  public function getByUsername($username)
  {
    return $this
      ->where('username', $username)
      ->get()->getRowObject();
  }
  public function getByEmail($email)
  {
    return $this
      ->where('email', $email)
      ->get()->getRowObject();
  }
  public function getById($id)
  {
    return $this
      ->where('id_user', $id)
      ->get()->getRowObject();
  }
}
