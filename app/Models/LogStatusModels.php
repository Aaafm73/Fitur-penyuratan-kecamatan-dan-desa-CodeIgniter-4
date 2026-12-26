<?php

namespace App\Models;

use CodeIgniter\Model;

class LogStatusModels extends Model
{
    protected $table = 'log_status';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'pengajuan_id',
        'user_id',
        'status_baru',
        'keterangan',
        'created_at'
    ];
}
