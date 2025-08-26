<?php

namespace App\Models;

use CodeIgniter\Model;

class SmtpModel extends Model
{
    protected $table            = 'smtp';
    protected $primaryKey       = 'id_smtp';
    protected $allowedFields    = ['smtp_host', 'smtp_user', 'smtp_password', 'smtp_port'];

    public function getSmtp()
    {
        return $this->asObject()->first();
    }
}
