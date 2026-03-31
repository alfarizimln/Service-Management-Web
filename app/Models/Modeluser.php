<?php

namespace App\Models;

use CodeIgniter\Model;

class Modeluser extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'userid';
    protected $allowedFields = [
        'userid',
        'username',
        'userpassword',
        'userlevelid',
        'userstatus',

    ];

    public function cariData($cari){
        return $this->table('users')->like('username',$cari);
    }

    public function getLaporan()
    {
        return $this->db->table('users')->get()->getResultArray();
    }
}
