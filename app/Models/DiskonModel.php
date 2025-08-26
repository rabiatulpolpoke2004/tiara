<?php

namespace App\Models;

use CodeIgniter\Model;

class DiskonModel extends Model {
    protected $table = 'diskon';
    protected $primarykey = 'id';
    protected $allowedFields = ['jumlah_diskon','banyak_pembelian','ulangi'];
}