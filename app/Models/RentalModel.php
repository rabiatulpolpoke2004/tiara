<?php

namespace App\Models;

use CodeIgniter\Model;

class RentalModel extends Model
{
    protected $table = 'rental';
    protected $primaryKey = 'id_rental';
    protected $allowedFields = ['invoice', 'pelanggan', 'lapangan', 'tgl', 'jam', 'total', 'user', 'email', 'diskon', 'bukti_transfer', 'status', 'tgl_transaksi', 'tgl_transaksi2'];

    public function getAll()
    {
        return $this
            ->join('lapangan', 'lapangan.kode_lapangan=rental.lapangan')
            ->get()->getResultObject();
    }

    public function getAllByUsername($username)
    {
        return $this
            ->join('lapangan', 'lapangan.kode_lapangan=rental.lapangan')
            ->where('rental.user', $username)
            ->get()->getResultObject();
    }

    
public function countBookingsByUser($username)
{
    return $this->where('user', $username)->countAllResults();
}

public function applyDiscount($total, $username)
{
    $bookingCount = $this->countBookingsByUser($username);
    
    if ($bookingCount >= 5) {
        // Diskon 30% pada pemesanan ke-5 dan seterusnya
        $discount = 0.30;
        $total = $total - ($total * $discount);
    }
    
    return $total;
}

public function getByInvoice($invoice)
    
    {
        return $this
            ->join('lapangan', 'lapangan.kode_lapangan=rental.lapangan')
            ->where('rental.invoice', $invoice)
            ->get()->getRowObject();
    }
}
