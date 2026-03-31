<?php

namespace App\Models;

use CodeIgniter\Model;

class Modeltemptransaksi extends Model
{
    protected $table = 'temp_transaksi';
    protected $primaryKey = 'iddetail';
    protected $allowedFields = [
        'detfaktur',
        'detsprkode',
        'detjeniskode',
        'dethargajual',
        'detbiaya',
        'detjml',
        'detsubtotal'
    ];

    public function tampilDataTemp($faktur)
    {
        // We'll use a more flexible approach with left joins for sparepart
        return $this->table('temp_transaksi')
            ->select('
            iddetail, 
            detfaktur, 
            temp_transaksi.detsprkode, 
            IFNULL(sparepart.sprnama, "-") as sprnama, 
            IFNULL(kategori_sparepart.namakategori, "-") as kategorisparepart, 
            jenis.jenisnama, 
            kategori_jenis.namakategori as kategorijenis, 
            IFNULL(dethargajual, 0) as dethargajual, 
            detbiaya, 
            IFNULL(detjml, 0) as detjml, keterangan, 
            detsubtotal
        ')
            ->join('jenis', 'jenis.jeniskode = temp_transaksi.detjeniskode', 'left')
            ->join('kategori as kategori_jenis', 'jenis.jeniskatid = kategori_jenis.idkategori', 'left')
            ->join('sparepart', 'sparepart.sprkode = temp_transaksi.detsprkode', 'left')
            ->join('kategori as kategori_sparepart', 'sparepart.sprkatid = kategori_sparepart.idkategori', 'left')
            ->where(['detfaktur' => $faktur])
            ->orderBy('iddetail', 'ASC')
            ->get();
    }
}