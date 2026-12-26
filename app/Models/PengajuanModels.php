<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanModels extends Model
{
    protected $table = 'pengajuan';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nomor_tiket',
        'desa_id',
        'jenis_surat_id',
        'nik_pemohon',
        'nama_pemohon',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'pekerjaan',
        'alamat_ktp',
        'no_wa_pemohon',
        'data_tambahan',
        'file_ktp',
        'file_kk',
        'file_pendukung',
        'nomor_surat_desa',
        'nomor_surat_kecamatan',
        'status',
        'catatan_revisi',
        'created_at',
        'updated_at'
    ];
}
