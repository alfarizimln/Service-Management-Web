<?php

namespace App\Models;

use CodeIgniter\Model;

class Modeltransaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'idtransaksi';
    protected $allowedFields = [
        'idtransaksi',
        'fmasuktrs',
        'tgltransaksi',
        'totalharga'
    ];


    public function tampildata_cari($cari = null)
    {
        $this->select('transaksi.idtransaksi, transaksi.tgltransaksi, transaksi.totalharga, servismasuk.faktur AS fmasuktrs, servismasuk.tglservismasuk, servismasuk.status, pelanggan.nama_pelanggan')
            ->join('servismasuk', 'fmasuktrs = servismasuk.faktur')
            ->join('pelanggan', 'kdplgservis = pelanggan.id_pelanggan')
            // Menggunakan whereIn untuk status 'Selesai, siap diambil' atau 'Sedang diproses'
            ->whereIn('servismasuk.status', ['Selesai, siap diambil', 'Sedang diproses','Belum Diproses','Sudah diambil (sudah dibayar)']);

        if ($cari) {
            $this->like('transaksi.idtransaksi', $cari)->orlike('pelanggan.nama_pelanggan', $cari);
        }

        return $this; // return model instance
    }

    public function getFakturHeader($idtransaksi)
    {
        return $this->db->table('transaksi')
            ->join('servismasuk', 'fmasuktrs = faktur')
            ->join('pelanggan', 'kdplgservis = id_pelanggan', 'left')
            ->where('idtransaksi', $idtransaksi)
            ->get()
            ->getRowArray();
    }

    public function getDataPengembalian($cari = null)
    {
        $this->select('transaksi.idtransaksi, transaksi.tgltransaksi, transaksi.totalharga, servismasuk.faktur AS fmasuktrs, servismasuk.tglservismasuk, servismasuk.status, pelanggan.nama_pelanggan')
            ->join('servismasuk', 'fmasuktrs = servismasuk.faktur')
            ->join('pelanggan', 'kdplgservis = pelanggan.id_pelanggan')
            ->where('servismasuk.status', 'Sudah diambil');

        if ($cari) {
            $this->like('transaksi.idtransaksi', $cari);
        }

        return $this; // return model instance
    }



    public function cekFaktur($faktur)
    {
        return $this->table('transaksi')->getWhere([
            'sha1(idtransaksi)' => $faktur
        ]);
    }

    public function laporanPerPeriode($tglawal, $tglakhir)
    {
        return $this->table('transaksi')
            ->where('tgltransaksi >=', $tglawal)
            ->where('tgltransaksi <=', $tglakhir)
            ->get()
            ->getResultArray();
    }

    public function laporanByFakturDanPeriode($faktur, $tglAwal, $tglAkhir)
    {
        return $this->select('idtransaksi, tgltransaksi, totalharga')
                    ->where('idtransaksi', $faktur)
                    ->where('tgltransaksi >=', $tglAwal)
                    ->where('tgltransaksi <=', $tglAkhir)
                    ->groupBy('idtransaksi, tgltransaksi, totalharga')
                    ->orderBy('tgltransaksi', 'ASC')
                    ->findAll();
    }

    public function getAllSparepart()
    {
        return $this->select('idtransaksi, tgltransaksi, totalharga')
                    ->groupBy('idtransaksi, tgltransaksi, totalharga')
                    ->orderBy('tgltransaksi', 'DESC')
                    ->findAll();
    }

    public function getSparepartByFaktur($faktur)
    {
        return $this->select('idtransaksi, tgltransaksi, totalharga')
                    ->where('idtransaksi', $faktur)
                    ->groupBy('idtransaksi, tgltransaksi, totalharga')
                    ->first();
    }

    public function getTotalHargaByPeriode($tglAwal, $tglAkhir)
    {
        $result = $this->selectSum('totalharga')
                       ->where('tgltransaksi >=', $tglAwal)
                       ->where('tgltransaksi <=', $tglAkhir)
                       ->groupBy('idtransaksi')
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
        return $this->select('MONTH(tgltransaksi) as bulan, COUNT(DISTINCT idtransaksi) as jumlah_transaksi, SUM(totalharga) as total_harga')
                    ->where('YEAR(tgltransaksi)', $tahun)
                    ->groupBy('MONTH(tgltransaksi)')
                    ->orderBy('MONTH(tgltransaksi)', 'ASC')
                    ->findAll();
    }

    public function laporanByFakturDanPeriode1($faktur, $tglAwal, $tglAkhir)
    {
        return $this->select('idtransaksi, tgltransaksi, totalharga')
                    ->where('idtransaksi', $faktur)
                    ->where('tgltransaksi >=', $tglAwal)
                    ->where('tgltransaksi <=', $tglAkhir)
                    ->groupBy('idtransaksi, tgltransaksi, totalharga')
                    ->orderBy('tgltransaksi', 'ASC')
                    ->findAll();
    }

    public function laporanPerPeriode1($tglawal, $tglakhir)
    {
        return $this->table('transaksi')
            ->where('tgltransaksi >=', $tglawal)
            ->where('tgltransaksi <=', $tglakhir)
            ->get()
            ->getResultArray();
    }
}
