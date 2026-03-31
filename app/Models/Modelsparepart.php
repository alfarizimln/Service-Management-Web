<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelsparepart extends Model
{
    protected $table = 'sparepart';
    protected $primaryKey = 'sprkode';
    protected $allowedFields = [
        'sprkode',
        'sprnama',
        'sprkatid',
        'sprsatid',
        'sprharga',
        'sprgambar',
        'sprstok',
        'keterangan',
    ];

    public function tampildata(){
        return $this->table('sparepart')->join('kategori','sprkatid=idkategori')->join('satuan','sprsatid=idsatuan')->orderBy('sprkode','asc')->paginate(10, 'sparepart');
    }

    public function tampildata_cari($cari)  {
        return $this->table('sparepart')->join('kategori','sprkatid=idkategori')->join('satuan','sprsatid=idsatuan')->orderBy('sprkode','asc')->orlike('sprkode',$cari)->orlike('sprnama',$cari)->orlike('namakategori',$cari);
    }

    public function getLaporan()
    {
        $builder = $this->db->query("SELECT sprkode,sprnama,namakategori,namasatuan,sprharga,sprgambar,sprstok,sparepart.`created_at`,sparepart.`updated_at` FROM sparepart JOIN kategori ON sprkatid=idkategori JOIN satuan ON sprsatid=idsatuan ORDER BY sprkode ASC");
        return $builder;
    }
}
