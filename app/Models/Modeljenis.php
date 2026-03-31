<?php

namespace App\Models;

use CodeIgniter\Model;

class Modeljenis extends Model
{
    protected $table = 'jenis';
    protected $primaryKey = 'jeniskode';
    protected $allowedFields = [
        'jeniskode',
        'jenisnama',
        'jeniskatid',
        'jenisharga'
    ];

    public function tampildata()
    {
        return $this->table('jenis')->join('kategori', 'jeniskatid=idkategori')->orderBy('jeniskode', 'asc')->paginate(5, 'jenis');
    }

    public function tampildata_cari($cari)
    {
        return $this->table('jenis')->join('kategori', 'jeniskatid=idkategori')->orderBy('jeniskode', 'asc')->orlike('jeniskode', $cari)->orlike('jenisnama', $cari)->orlike('namakategori', $cari);
    }

    public function getLaporan($kategori = null)
    {
        $builder = $this->db->table('jenis');
        $builder->select('jenis.*, kategori.namakategori');
        $builder->join('kategori', 'kategori.idkategori = jenis.jeniskatid');

        if ($kategori != null) {
            $builder->where('jenis.jeniskatid', $kategori);
        }

        $builder->orderBy('jeniskode', 'ASC'); // <-- tambahkan ini

        return $builder->get()->getResultArray();
    }


}
