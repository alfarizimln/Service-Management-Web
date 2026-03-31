<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pelanggan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pelanggan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'kode_pelanggan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'nama_pelanggan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'password_pelanggan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'alamat_pelanggan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'nohp_pelanggan' => [
                'type'       => 'VARCHAR',
                'constraint' => 15
            ]
        ]);

        // Primary Key
        $this->forge->addKey('id_pelanggan', true);

        // Buat Tabel
        $this->forge->createTable('pelanggan');
    }

    public function down()
    {
        $this->forge->dropTable('pelanggan');
    }
}
