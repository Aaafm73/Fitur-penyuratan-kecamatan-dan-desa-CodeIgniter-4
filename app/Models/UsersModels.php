<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModels extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'desa_id',
        'nama_lengkap',
        'username',
        'password',
        'role',
        'is_active',
        'created_at',
        'updated_at'
    ];
}