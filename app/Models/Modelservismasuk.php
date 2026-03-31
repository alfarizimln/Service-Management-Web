<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelservismasuk extends Model
{

    protected $table = 'servismasuk';
    protected $primaryKey = 'faktur';
    protected $allowedFields = [
        'faktur',
        'tglservismasuk',
        'kdplgservis',
        'status',
        'tglkomplain',
        'komplain',
        'detailkomplain'
    ];



    public function tampildata_cari($cari = null)
    {
        $this->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan, servismasuk.status')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan')
            ->orderBy('servismasuk.faktur', 'ASC');

        if ($cari) {
            $this->like('servismasuk.faktur', $cari)->orLike('pelanggan.nama_pelanggan', $cari);
        }

        return $this; // return model instance
    }

    public function tampildata_cari1($cari = null)
    {
        $builder = $this->select('
            servismasuk.faktur, 
            servismasuk.tglservismasuk, 
            pelanggan.nama_pelanggan, 
            detail_servismasuk.detnamaperangkat, 
            detail_servismasuk.detkendala,
            kategori.namakategori,
            servismasuk.STATUS as status
        ')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan')
            ->join('detail_servismasuk', 'detail_servismasuk.detfaktur = servismasuk.faktur')
            ->join('kategori', 'kategori.idkategori = detail_servismasuk.detkdkategori')
            ->where('servismasuk.STATUS', 'Belum Diproses')
            ->orderby('servismasuk.tglservismasuk', 'ASC');

        if ($cari) {
            $builder->groupStart()
                ->like('servismasuk.faktur', $cari)
                ->orLike('pelanggan.nama_pelanggan', $cari)
                ->groupEnd();
        }

        return $builder;
    }



    public function cekFaktur($faktur)
    {
        return $this->select('servismasuk.faktur, servismasuk.tglservismasuk, servismasuk.kdplgservis, servismasuk.status,
                          pelanggan.id_pelanggan, pelanggan.nama_pelanggan, pelanggan.nohp_pelanggan, 
                          pelanggan.alamat_pelanggan, pelanggan.kode_pelanggan')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan')
            ->where('sha1(servismasuk.faktur)', $faktur)  // Menggunakan SHA1 seperti fungsi asli
            ->get();
    }

    public function getFakturHeader($faktur)
    {
        return $this->select('servismasuk.faktur, servismasuk.tglservismasuk, 
                              pelanggan.nama_pelanggan, pelanggan.nohp_pelanggan, pelanggan.alamat_pelanggan, pelanggan.kode_pelanggan,pelanggan.password_pelanggan')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan')
            ->where('servismasuk.faktur', $faktur)
            ->get()
            ->getRowArray();
    }

    public function getDataServisPelanggan($kodePelanggan)
    {
        return $this->db->table('servismasuk')
            ->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan, detail_servismasuk.detnamaperangkat, kategori.namakategori, detail_servismasuk.detkendala, servismasuk.status')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan')
            ->join('detail_servismasuk', 'servismasuk.faktur = detail_servismasuk.detfaktur')
            ->join('kategori', 'detail_servismasuk.detkdkategori = kategori.idkategori')
            ->where('pelanggan.kode_pelanggan', $kodePelanggan)
            ->get()->getResultArray();
    }


    public function getKomplainByNama($cari = null, $paginate = true)
    {
        $builder = $this->select('servismasuk.*, pelanggan.nama_pelanggan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = servismasuk.kdplgservis');

        if (!empty($cari)) {
            $builder->like('pelanggan.nama_pelanggan', $cari);
        }

        return $paginate ? $builder->paginate(5, 'komplain') : $builder;
    }

    public function getLaporankomplain()
    {
        $builder = $this->db->query("SELECT pelanggan.nama_pelanggan,tglkomplain,komplain,detailkomplain FROM servismasuk 
JOIN pelanggan ON servismasuk.kdplgservis=id_pelanggan");
        return $builder;
    }

    public function laporanPerPeriode($tglawal, $tglakhir)
    {
        return $this->db->table('servismasuk')
            ->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan', 'left')
            ->where('servismasuk.tglservismasuk >=', $tglawal)
            ->where('servismasuk.tglservismasuk <=', $tglakhir)
            ->orderBy('servismasuk.tglservismasuk', 'ASC')
            ->get()
            ->getResultArray();
    }


    public function laporanByFakturDanPeriode($faktur, $tglAwal, $tglAkhir)
    {
        return $this->db->table('servismasuk')
            ->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan')
            ->join('pelanggan', 'servismasuk.kdplgservis = pelanggan.id_pelanggan', 'left')
            ->where('servismasuk.faktur', $faktur)
            ->where('servismasuk.tglservismasuk >=', $tglAwal)
            ->where('servismasuk.tglservismasuk <=', $tglAkhir)
            ->orderBy('servismasuk.tglservismasuk', 'ASC')
            ->get()
            ->getResultArray();
    }


    public function getAllSparepart()
    {
        return $this->select('faktur, tglservismasuk ')
            ->groupBy('faktur, tglservismasuk, ')
            ->orderBy('tglservismasuk', 'DESC')
            ->findAll();
    }

    public function getSparepartByFaktur($faktur)
    {
        return $this->select('faktur, tglservismasuk ')
            ->where('faktur', $faktur)
            ->groupBy('faktur, tglservismasuk, ')
            ->first();
    }

    public function getByPeriode($tglAwal, $tglAkhir)
    {
        $result = $this->selectSum('')
            ->where('tglservismasuk >=', $tglAwal)
            ->where('tglservismasuk <=', $tglAkhir)
            ->groupBy('faktur')
            ->get()
            ->getResultArray();

        $total = 0;
        foreach ($result as $row) {
            $total += $row[''];
        }

        return $total;
    }

    public function getStatistikBulanan($tahun)
    {
        return $this->select('MONTH(tglservismasuk) as bulan')
            ->where('YEAR(tglservismasuk)', $tahun)
            ->groupBy('MONTH(tglservismasuk)')
            ->orderBy('MONTH(tglservismasuk)', 'ASC')
            ->findAll();
    }


}


