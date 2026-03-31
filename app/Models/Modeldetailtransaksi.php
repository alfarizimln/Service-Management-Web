<?php

namespace App\Models;

use CodeIgniter\Config\ForeignCharacters;
use CodeIgniter\Model;

class Modeldetailtransaksi extends Model
{
    protected $table = 'detail_transaksi';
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

    public function dataPerangkatDetail($faktur)
    {
        $db = \Config\Database::connect();
        $sql = "SELECT 
                detail_servismasuk.detnamaperangkat,
                kategori.namakategori,
                detail_servismasuk.detkendala
            FROM servismasuk
            JOIN detail_servismasuk ON servismasuk.faktur = detail_servismasuk.detfaktur
            JOIN kategori ON detail_servismasuk.detkdkategori = kategori.idkategori
            WHERE servismasuk.faktur = (
                SELECT fmasuktrs FROM transaksi WHERE idtransaksi = :faktur:
            )";
        $query = $db->query($sql, ['faktur' => $faktur]);
        return $query->getResultArray();
    }

    public function dataDetailTransaksi($faktur)
    {
        $db = \Config\Database::connect();
        $sql = "SELECT DISTINCT
        dt.detsprkode,
        s.sprnama,
        ks.namakategori AS kategorispr,
        dt.detjeniskode,
        kj.namakategori AS kategorijenis,
        j.jenisnama,
        j.jenisharga,
        dt.dethargajual,
        dt.detbiaya,
        dt.detjml,
        dt.detsubtotal,
        t.idtransaksi,
        t.tgltransaksi,
        t.totalharga,
        sm.tglservismasuk,
        p.nama_pelanggan
    FROM detail_transaksi dt
    LEFT JOIN sparepart s ON s.sprkode = dt.detsprkode
    LEFT JOIN kategori ks ON s.sprkatid = ks.idkategori
    LEFT JOIN jenis j ON j.jeniskode = dt.detjeniskode
    LEFT JOIN kategori kj ON j.jeniskatid = kj.idkategori
    JOIN transaksi t ON dt.detfaktur = t.idtransaksi
    JOIN servismasuk sm ON sm.faktur = t.fmasuktrs
    JOIN pelanggan p ON p.id_pelanggan = sm.kdplgservis
    WHERE dt.detfaktur = :faktur:";

        $query = $db->query($sql, ['faktur' => $faktur]);
        return $query->getResultArray();
    }


    public function getFakturDetail($idtransaksi)
    {
        return $this->db->table('detail_transaksi')
            ->join('sparepart', 'detsprkode = kode_sparepart', 'left')
            ->join('kategori', 's.kategoriid = k.idkategori', 'left')
            ->join('jenis', 'detjeniskode = jeniskode', 'left')
            ->join('kategorijenis kj', 'j.kategorijenisid = kj.idkategorijenis', 'left')
            ->where('dt.transaksiid', $idtransaksi)
            ->get()
            ->getResultArray();
    }

    public function dataDetail($faktur)
    {
        $db = \Config\Database::connect();
        $sql = "SELECT 
                dt.iddetail,
                dt.detsprkode,
                s.sprnama,
                ks.namakategori AS kategorisparepart,
                dt.detjeniskode,
                j.jenisnama,
                kj.namakategori AS kategorijenis,
                dt.dethargajual,
                dt.detbiaya,
                dt.detjml,
                dt.detsubtotal
            FROM detail_transaksi dt
            LEFT JOIN sparepart s ON s.sprkode = dt.detsprkode
            LEFT JOIN kategori ks ON s.sprkatid = ks.idkategori
            LEFT JOIN jenis j ON j.jeniskode = dt.detjeniskode
            LEFT JOIN kategori kj ON j.jeniskatid = kj.idkategori
            WHERE dt.detfaktur = :faktur:";

        return $db->query($sql, ['faktur' => $faktur]);
    }



    public function ambilTotalHarga($faktur)
    {
        $query = $this->table('detail_transaksi')->getWhere([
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
        return $this->table('detail_transaksi')
            ->select('detail_transaksi.*, sparepart.sprnama, jenis.jenisnama')
            ->join('sparepart', 'sprkode = detsprkode', 'left') // left join untuk handle null
            ->join('jenis', 'jeniskode = detjeniskode', 'left')   // left join untuk handle null
            ->where('iddetail', $iddetail)
            ->get();
    }

    public function getDetailByFaktur($faktur)
    {
        return $this->select('
                detail_transaksi.*, 
                sparepart.sprnama, 
                kategori_spr.namakategori AS kategorispr, 
                jenis.jenisnama, 
                kategori_jenis.namakategori AS kategorijenis
            ')
            ->join('sparepart', 'sparepart.sprkode = detail_transaksi.detsprkode', 'left')
            ->join('kategori AS kategori_spr', 'sparepart.sprkatid = kategori_spr.idkategori', 'left')
            ->join('jenis', 'jenis.jeniskode = detail_transaksi.detjeniskode', 'left')
            ->join('kategori AS kategori_jenis', 'jenis.jeniskatid = kategori_jenis.idkategori', 'left')
            ->where('detail_transaksi.detfaktur', $faktur)
            ->orderBy('detail_transaksi.iddetail', 'ASC')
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

    public function getDetailByFaktur1($faktur)
    {
        return $this->select('
                detail_transaksi.*, 
                sparepart.sprnama, 
                kategori_spr.namakategori AS kategorispr, 
                jenis.jenisnama, 
                kategori_jenis.namakategori AS kategorijenis
            ')
            ->join('sparepart', 'sparepart.sprkode = detail_transaksi.detsprkode', 'left')
            ->join('kategori AS kategori_spr', 'sparepart.sprkatid = kategori_spr.idkategori', 'left')
            ->join('jenis', 'jenis.jeniskode = detail_transaksi.detjeniskode', 'left')
            ->join('kategori AS kategori_jenis', 'jenis.jeniskatid = kategori_jenis.idkategori', 'left')
            ->where('detail_transaksi.detfaktur', $faktur)
            ->orderBy('detail_transaksi.iddetail', 'ASC')
            ->findAll();
    }
}
