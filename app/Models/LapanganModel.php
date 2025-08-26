<?php

namespace App\Models;

use CodeIgniter\Model;

class LapanganModel extends Model
{
    protected $table            = 'lapangan';
    protected $primaryKey       = 'id_lapangan';
    protected $allowedFields    = ['kode_lapangan', 'nama_lapangan', 'jenis_lapangan', 'lokasi', 'deskripsi', 'tarif', 'thumbnail'];

    public function getByKode($kode)
    {
        return $this
            ->where('kode_lapangan', $kode)
            ->get()->getRowObject();
    }
    public function getAllByJenis($jenis)
    {
        return $this
            ->where('jenis_lapangan', $jenis)
            ->get()->getResultObject();
    }
    public function getById($id)
    {
        return $this->asObject()->find($id);
    }
}
