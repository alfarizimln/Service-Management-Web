<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class User extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_user' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'kode_user' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'nama_user' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'password_user' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'alamat_user' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'nohp_user' => [
                'type'       => 'VARCHAR',
                'constraint' => 15
            ],
            'level_user' => [
                'type'       => 'INT',
                'constraint' => 11
            ]
        ]);

        // Primary Key
        $this->forge->addKey('id_user', true);

        // Buat Tabel
        $this->forge->createTable('user');
    }

    public function down()
    {
        $this->forge->dropTable('user');
    }
}
