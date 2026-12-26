<?php

namespace App\Models;

use CodeIgniter\Model;

class DesaModels extends Model
{
    protected $table = 'desa';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_desa',
        'nama_desa',
        'slug',
        'nama_kades',
        'nip_kades',
        'alamat_kantor',
        'no_wa_admin',
        'deskripsi_seo',
        'created_at',
        'updated_at'
    ];
}