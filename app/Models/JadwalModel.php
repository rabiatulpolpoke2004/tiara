<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'id_jadwal';
    protected $allowedFields    = ['jam_jadwal', 'aktif', 'kode_jadwal'];

    public function getaktif()
    {
        return $this
            ->where('aktif', 1)
            ->get()->getResultObject();
    }

    public function getByKode($kode)
    {
        return $this
            ->where('kode_jadwal', $kode)
            ->get()->getRowObject();
    }
}
