<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SparepartMasuk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_sparepart' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'kode_sparepart' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],
            'nama_sparepart' => [
                'type'       => 'VARCHAR',
                'constraint' => 255
            ],
            'kategori' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true
            ],
            'stok' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'tanggalmasuk_sparepart' => [
                'type' => 'DATE'
            ],
            'hargabeli_sparepart' => [
                'type' => 'DOUBLE'
            ]
        ]);

        // Primary Key
        $this->forge->addKey('id_sparepart', true);

        // Foreign Key
        $this->forge->addForeignKey('kategori', 'kategori', 'idkategori', 'CASCADE', 'CASCADE');


        // Buat Tabel
        $this->forge->createTable('sparepart_masuk');
    }

    public function down()
    {
        $this->forge->dropTable('sparepart_masuk');
    }
}
