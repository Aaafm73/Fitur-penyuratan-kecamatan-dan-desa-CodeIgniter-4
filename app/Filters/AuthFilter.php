<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // dd(session()->get());

        // Cek 1: Jika session hilang/tidak terbaca
        if (!session()->get('isLogedIn')) {
            return redirect()->to('/login')->with('error', 'Session login tidak terbaca.');
        }

        // Cek 2: Jika role tidak cocok dengan route
        $userRole = session()->get('role');
        if (!empty($arguments) && !in_array($userRole, $arguments)) {
            // Hancurkan session supaya tidak mental balik ke dashboard saat dilempar ke /login
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akses Ditolak! Role Anda (' . $userRole . ') tidak cocok dengan filter route.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
