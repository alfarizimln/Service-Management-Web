<?php

namespace App\Models;

use CodeIgniter\Config\ForeignCharacters;
use CodeIgniter\Model;

class Modeldetailsparepartmasuk extends Model
{
    protected $table = 'detail_sparepartmasuk';
    protected $primaryKey = 'iddetail';
    protected $allowedFields = [
        'detfaktur',
        'detsprkode',
        'dethargamasuk',
        'dethargajual',
        'detjml',
        'detsubtotal'
    ];

    public function dataDetail($faktur)
    {
        return $this->table('detail_sparepartmasuk')->join('sparepart', 'sprkode=detsprkode')->where('detfaktur', $faktur)->get();
    }

    public function ambilTotalHarga($faktur)
    {
        $query = $this->table('detail_sparepartmasuk')->getWhere([
            'detfaktur' => $faktur
        ]);

        $totalHarga = 0;
        foreach ($query->getResultArray() as $r) {
            $totalHarga += $r['detsubtotal'];
        }

        return $totalHarga;
    }

    public function ambilDetailBerdasarkanId($iddetail)
    {
        return $this->table('detail_sparepartmasuk')->join('sparepart', 'sprkode=detsprkode')->where('iddetail', $iddetail)->get();
    }

    public function getDetailByFaktur($faktur)
    {
        return $this->where('detfaktur', $faktur)
            ->orderBy('iddetail', 'ASC')
            ->findAll();
    }

    public function getAllDetailSparepart()
    {
        return $this->join('sparepart s', 's.faktur = iddetail.detfaktur', 'left')
            ->select('iddetail.*, s.tglfaktur')
            ->orderBy('s.tglfaktur', 'DESC')
            ->findAll();
    }

    public function getDetailWithSparepartInfo($faktur)
    {
        return $this->join('sparepart s', 's.faktur = iddetail.detfaktur', 'left')
            ->select('iddetail.*, s.tglfaktur, s.totalharga')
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
