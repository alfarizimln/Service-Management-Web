<?php

namespace App\Models;

use CodeIgniter\Model;

class Modeltempsparepartmasuk extends Model
{
    protected $table            = 'temp_sparepartmasuk';
    protected $primaryKey       = 'iddetail';
    protected $allowedFields    = [
        'detfaktur','detsprkode','dethargamasuk','dethargajual','detjml','detsubtotal'
    ];

    public function tampilDataTemp($faktur){
        return $this->table('temp_sparepartmasuk')->join('sparepart','sprkode=detsprkode')->orderby('detsprkode','asc')->where(['detfaktur' =>$faktur])->get();
    }
}
