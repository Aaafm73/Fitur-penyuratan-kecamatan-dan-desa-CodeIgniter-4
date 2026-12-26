<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisSuratModels extends Model {
    
    protected $table = 'jenis_surat';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_kalasifikasi',
        'nama_surat',
        'slug',
        'level_pengesahan',
        'syarat_dokumen',
        'template_file',
        'is_active'
    ];
}