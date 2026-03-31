<?php

namespace App\Models;

use CodeIgniter\Config\ForeignCharacters;
use CodeIgniter\Model;

class Modeldetailservismasuk extends Model
{
    protected $table            = 'detail_servismasuk';
    protected $primaryKey       = 'iddetail';
    protected $allowedFields    = [
        'detfaktur','detnamaperangkat','detkdkategori','detkendala'
    ];

    public function getFakturDetail($faktur)
    {
        return $this->select('detail_servismasuk.detkendala, detail_servismasuk.detnamaperangkat, kategori.namakategori')
                    ->join('kategori', 'detail_servismasuk.detkdkategori = kategori.idkategori')
                    ->where('detail_servismasuk.detfaktur', $faktur)
                    ->get()
                    ->getResultArray();
    }

    public function dataDetail($faktur) {
        return $this->table('detail_servismasuk')
                    ->select('detail_servismasuk.detnamaperangkat, detail_servismasuk.detkendala, kategori.namakategori, detail_servismasuk.iddetail') // pastikan pilih semua kolom yang dipakai
                    ->join('kategori','idkategori=detkdkategori')
                    ->where('detfaktur',$faktur)
                    ->get(); // ✅ JANGAN pakai getResultArray()
    }

    public function ambilDetailBerdasarkanId($iddetail)
    {
        return $this->table('detail_servismasuk')
            ->select('detail_servismasuk.*, kategori.namakategori')
            ->join('kategori', 'idkategori = detkdkategori', 'left')
            ->where('iddetail', $iddetail)
            ->get();
    }

    public function getDetailByFaktur($faktur)
    {
        return $this->select('
                detail_servismasuk.*, 
                kategori.namakategori
            ')
            ->join('kategori', 'detail_servismasuk.detkdkategori = kategori.idkategori', 'left')
            ->where('detail_servismasuk.detfaktur', $faktur)
            ->orderBy('detail_servismasuk.iddetail', 'ASC')
            ->findAll();
    }



    public function getAllDetailSparepart()
    {
        return $this->join('sparepart s', 's.faktur = iddetail.detfaktur', 'left')
            ->select('iddetail.*, s.tglfaktur')
            ->orderBy('s.tgltransaksi', 'DESC')
            ->findAll();
    }

    public function getDetailWithSparepartInfo($faktur)
    {
        return $this->join('sparepart s', 's.faktur = iddetail.detfaktur', 'left')
            ->select('iddetail.*, s.tgltransaksi, s.totalharga')
            ->where('iddetail.detfaktur', $faktur)
            ->findAll();
    }

    public function getTotalItemByFaktur($faktur)
    {
        return $this->selectSum('detjml')
            ->where('detfaktur', $faktur)
            ->get()
            ->getRow()
            ->detjml ?? 0;
    }

    public function getSubtotalByFaktur($faktur)
    {
        return $this->selectSum('detsubtotal')
            ->where('detfaktur', $faktur)
            ->get()
            ->getRow()
            ->detsubtotal ?? 0;
    }
    
    

}