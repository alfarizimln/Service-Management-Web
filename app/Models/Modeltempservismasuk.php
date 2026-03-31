<?php

namespace App\Models;

use CodeIgniter\Model;

class Modeltempservismasuk extends Model
{
    protected $table            = 'temp_servismasuk';
    protected $primaryKey       = 'iddetail';
    protected $allowedFields    = [
        'detfaktur','detnamaperangkat','detkdkategori','detkendala'
    ];

    public function tampilDataTemp($faktur){
        return $this->table('temp_servismasuk')
    ->join('kategori','kategori.idkategori=detkdkategori')
    ->orderBy('detkdkategori','asc')
    ->where(['detfaktur' => $faktur])
    ->get();

    }
}
