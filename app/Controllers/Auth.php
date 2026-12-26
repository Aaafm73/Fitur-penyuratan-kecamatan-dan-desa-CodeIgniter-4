<?php

namespace App\Controllers;

use App\Models\UsersModels;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLogedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/login');
    }

    public function prosesLogin()
    {
        $usersModel = new UsersModels();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $usersModel->where('username', $username)->first();

        // dd([
        //     'input_username' => $username,
        //     'input_password' => $password,
        //     'data_dari_db'   => $user,
        //     'cek_verify'     => $user ? password_verify($password, $user['password']) : 'User tidak ditemukan'
        // ]);

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Username atau Password Salah!');
        }

        if ($user['is_active'] != 1) {
            return redirect()->back()->with('error', 'Akun Anda Tidak Aktif!');
        }

        session()->set([
            'user_id' => $user['id'],
            'desa_id' => $user['desa_id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role' => $user['role'],
            'isLogedIn' => true
        ]);
        session()->close();

        // dd(session()->get());

        return $this->redirectByRole($user['role']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('sukses', 'Anda Telah Keluar dari Sistem!');
    }

    private function redirectByRole($role)
    {
        if ($role === 'operator_desa') {
            return redirect()->to('/operator/dashboard');
        } elseif ($role === 'admin_kecamatan' || $role === 'superadmin') {
            return redirect()->to('/kecamatan/dashboard');
        }

        session()->destroy();
        return redirect()->to('/login')->with('error', 'Akses Ditolak: Anda Tidak Memiliki Hak Akses!');
    }
}
