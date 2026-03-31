<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class FilterNoAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check for any logged-in user (admin or pelanggan)
        if (session()->has('idlevel')) {
            $levelUser = session()->get('idlevel');
            
            // Redirect based on user level
            if ($levelUser == 1 || $levelUser == 4 || $levelUser == 3) {
                return redirect()->to('/dashboard');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu apa-apa
    }
}