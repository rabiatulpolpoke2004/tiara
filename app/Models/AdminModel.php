<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table            = 'admin';
    protected $primaryKey       = 'id_admin';
    protected $allowedFields    = ['nama_admin', 'username', 'password', 'foto', 'date_created', 'role'];

    public function getByUsername($username)
    {
        return $this
            ->where('username', $username)
            ->get()->getRowObject();
    }
    public function getById($id)
    {
        return $this->asObject()->find($id);
    }
}
