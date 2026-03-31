<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class FilterAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->has('idlevel')) {
            return redirect()->to('/login');
        }

        $levelUser = session()->get('idlevel');
        $uri = trim($request->uri->getPath(), '/');

        // 🔒 Khusus halaman dashboard/pelanggan
        if ($uri === 'dashboard/pelanggan' && $levelUser != 4) {
            return redirect()->to('/dashboard');
        }

        // 🔒 Batasan untuk pelanggan (idlevel = 4)
        if ($levelUser == 4) {
            $adminOnlyPaths = [
                'kategori',
                'satuan',
                'sparepart',
                'jenis',
                'pelanggan',
                'sparepartmasuk',
                'laporan',
                'user',
                'transaksi',
                'servismasuk',
                'pengembalian',
                'komplain'
            ];

            foreach ($adminOnlyPaths as $path) {
                if (strpos($uri, $path) !== false && $uri !== 'dashboard/pelanggan') {
                    return redirect()->to('/dashboard/pelanggan');
                }
            }

        }

        // 🔒 Batasan untuk teknisi (idlevel = 3)
        if ($levelUser == 3) {
            if (!str_starts_with($uri, 'laporan') && $uri !== 'dashboard' && $uri !== 'login/keluar') {
                return redirect()->to('/dashboard');
            }
        }

        // ✅ Admin (level 1) bebas akses
    }



    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu apa-apa
    }
}