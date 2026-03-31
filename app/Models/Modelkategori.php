<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelkategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'idkategori';
    protected $allowedFields = [
        'idkategori',
        'namakategori'
    ];

    public function cariData($cari){
        return $this->table('kategori')->like('namakategori',$cari);
    }

    public function getLaporan()
    {
        $builder = $this->db->query("select*from kategori");
        return $builder;
    }
}
