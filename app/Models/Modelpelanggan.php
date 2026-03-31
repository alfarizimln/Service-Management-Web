<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelpelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $allowedFields = [
        'kode_pelanggan',
        'nama_pelanggan',
        'password_pelanggan',
        'alamat_pelanggan',
        'nohp_pelanggan'
    ];

    public function cariData($cari) {
        return $this->table('pelanggan')
                    ->groupStart()
                        ->like('kode_pelanggan', $cari)
                        ->orLike('nama_pelanggan', $cari)
                        ->orLike('alamat_pelanggan', $cari)
                        ->orLike('nohp_pelanggan', $cari)
                    ->groupEnd();
    }

    public function getLaporan()
    {
        $builder = $this->db->query("select kode_pelanggan,nama_pelanggan,alamat_pelanggan,nohp_pelanggan from pelanggan");
        return $builder;
    }
    
}
