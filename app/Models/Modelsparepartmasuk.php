<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelsparepartmasuk extends Model
{
    protected $table = 'sparepartmasuk';
    protected $primaryKey = 'faktur';
    protected $allowedFields = [
        'faktur',
        'tglfaktur',
        'totalharga'
    ];


    public function tampildata_cari($cari)
    {
        return $this->table('sparepartmasuk')->like('faktur', $cari);
    }

    public function cekFaktur($faktur)
    {
        return $this->table('sparepartmasuk')->getWhere([
            'sha1(faktur)' => $faktur
        ]);
    }

    public function laporanPerPeriode($tglawal, $tglakhir)
    {
        return $this->table('sparepartmasuk')
            ->where('tglfaktur >=', $tglawal)
            ->where('tglfaktur <=', $tglakhir)
            ->get()
            ->getResultArray();
    }

    public function laporanByFakturDanPeriode($faktur, $tglAwal, $tglAkhir)
    {
        return $this->select('faktur, tglfaktur, totalharga')
                    ->where('faktur', $faktur)
                    ->where('tglfaktur >=', $tglAwal)
                    ->where('tglfaktur <=', $tglAkhir)
                    ->groupBy('faktur, tglfaktur, totalharga')
                    ->orderBy('tglfaktur', 'ASC')
                    ->findAll();
    }

    public function getAllSparepart()
    {
        return $this->select('faktur, tglfaktur, totalharga')
                    ->groupBy('faktur, tglfaktur, totalharga')
                    ->orderBy('tglfaktur', 'DESC')
                    ->findAll();
    }

    public function getSparepartByFaktur($faktur)
    {
        return $this->select('faktur, tglfaktur, totalharga')
                    ->where('faktur', $faktur)
                    ->groupBy('faktur, tglfaktur, totalharga')
                    ->first();
    }

    public function getTotalHargaByPeriode($tglAwal, $tglAkhir)
    {
        $result = $this->selectSum('totalharga')
                       ->where('tglfaktur >=', $tglAwal)
                       ->where('tglfaktur <=', $tglAkhir)
                       ->groupBy('faktur')
                       ->get()
                       ->getResultArray();
        
        $total = 0;
        foreach ($result as $row) {
            $total += $row['totalharga'];
        }
        
        return $total;
    }

    public function getStatistikBulanan($tahun)
    {
        return $this->select('MONTH(tglfaktur) as bulan, COUNT(DISTINCT faktur) as jumlah_transaksi, SUM(totalharga) as total_harga')
                    ->where('YEAR(tglfaktur)', $tahun)
                    ->groupBy('MONTH(tglfaktur)')
                    ->orderBy('MONTH(tglfaktur)', 'ASC')
                    ->findAll();
    }


}
