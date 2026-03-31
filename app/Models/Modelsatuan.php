<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelsatuan extends Model
{
    protected $table = 'satuan';
    protected $primaryKey = 'idsatuan';
    protected $allowedFields = [
        'idsatuan',
        'namasatuan'
    ];

    public function cariData($cari){
        return $this->table('satuan')->like('namasatuan',$cari);
    }

    public function getLaporan()
    {
        $builder = $this->db->query("select*from satuan");
        return $builder;
    }
}
