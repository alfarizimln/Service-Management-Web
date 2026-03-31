<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelpengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'idkembali';
    protected $allowedFields = [
        'idkembali',
        'tglkembali',
        'kdkmbtrs'
    ];

    public function tampildata_cari($cari = null)
    {
        $builder = $this->db->table('transaksi');
        $builder->select('transaksi.idtransaksi, transaksi.tgltransaksi,transaksi.fmasuktrs, pelanggan.nama_pelanggan, servismasuk.status, servismasuk.faktur');
        $builder->join('servismasuk', 'transaksi.fmasuktrs = servismasuk.faktur');
        $builder->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan');
        $builder->where('servismasuk.status', 'Selesai, siap diambil');
        $builder->orderBy('transaksi.idtransaksi', 'ASC');

        if ($cari) {
            $builder->groupStart()
                ->like('transaksi.idtransaksi', $cari)
                ->orLike('pelanggan.nama_pelanggan', $cari)
                ->groupEnd();
        }

        return $builder->get(); // langsung return hasilnya

        
    }

    public function tampildata_cari1($cari = null)
    {
        $this->select('pengembalian.idkembali,transaksi.idtransaksi, servismasuk.faktur, pengembalian.tglkembali, pelanggan.nama_pelanggan, servismasuk.status')
            ->join('transaksi', 'pengembalian.kdkmbtrs = transaksi.idtransaksi')
            ->join('servismasuk', 'transaksi.fmasuktrs = servismasuk.faktur')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan')
            ->orderBy('pengembalian.tglkembali', 'ASC');

        if ($cari) {
            $this->groupStart()
                ->like('pengembalian.idkembali', $cari)
                ->orLike('pengembalian.kdkmbtrs', $cari)
                ->orLike('pelanggan.nama_pelanggan', $cari)
                ->groupEnd();
        }

        return $this; // return model instance
    }




}