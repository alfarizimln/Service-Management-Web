<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SparepartSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['sprkode' => 'SP001', 'sprnama' => 'LCD Laptop 14"', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 650000, 'sprstok' => 10, 'keterangan' => 'Pengganti layar rusak'],
            ['sprkode' => 'SP002', 'sprnama' => 'Baterai Laptop Acer', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 350000, 'sprstok' => 15, 'keterangan' => 'Original'],
            ['sprkode' => 'SP003', 'sprnama' => 'RAM DDR4 8GB', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 420000, 'sprstok' => 20, 'keterangan' => 'Upgrade kecepatan'],
            ['sprkode' => 'SP004', 'sprnama' => 'SSD 256GB SATA', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 550000, 'sprstok' => 8, 'keterangan' => 'Speed tinggi'],
            ['sprkode' => 'SP005', 'sprnama' => 'LCD Handphone Samsung', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 450000, 'sprstok' => 12, 'keterangan' => 'AMOLED'],
            ['sprkode' => 'SP006', 'sprnama' => 'Touchscreen Oppo A3s', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 220000, 'sprstok' => 17, 'keterangan' => 'Layar sentuh'],
            ['sprkode' => 'SP007', 'sprnama' => 'IC Power Android', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 150000, 'sprstok' => 25, 'keterangan' => 'Untuk IC power rusak'],
            ['sprkode' => 'SP008', 'sprnama' => 'Speaker iPhone X', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 170000, 'sprstok' => 10, 'keterangan' => 'Speaker pengganti'],
            ['sprkode' => 'SP009', 'sprnama' => 'Kamera Belakang Xiaomi', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 120000, 'sprstok' => 14, 'keterangan' => 'Modul kamera'],
            ['sprkode' => 'SP010', 'sprnama' => 'Engsel Laptop Lenovo', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 110000, 'sprstok' => 5, 'keterangan' => 'Engsel patah'],
            ['sprkode' => 'SP011', 'sprnama' => 'Keyboard Laptop Toshiba', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 180000, 'sprstok' => 9, 'keterangan' => 'QWERTY layout'],
            ['sprkode' => 'SP012', 'sprnama' => 'Charger Laptop ASUS 65W', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 200000, 'sprstok' => 10, 'keterangan' => 'Adaptor original'],
            ['sprkode' => 'SP013', 'sprnama' => 'Backdoor HP Vivo', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 90000, 'sprstok' => 13, 'keterangan' => 'Tutup belakang'],
            ['sprkode' => 'SP014', 'sprnama' => 'Microphone Android', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 50000, 'sprstok' => 30, 'keterangan' => 'Mic kecil'],
            ['sprkode' => 'SP015', 'sprnama' => 'Kabel Fleksibel Laptop', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 45000, 'sprstok' => 7, 'keterangan' => 'Flexible cable'],
            ['sprkode' => 'SP016', 'sprnama' => 'Touch ID iPhone 8', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 250000, 'sprstok' => 4, 'keterangan' => 'Sensor sidik jari'],
            ['sprkode' => 'SP017', 'sprnama' => 'Fan Cooling Laptop', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 75000, 'sprstok' => 6, 'keterangan' => 'Pendingin internal'],
            ['sprkode' => 'SP018', 'sprnama' => 'USB Port HP Android', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 60000, 'sprstok' => 20, 'keterangan' => 'Port charge'],
            ['sprkode' => 'SP019', 'sprnama' => 'Baterai iPhone 6', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 230000, 'sprstok' => 15, 'keterangan' => 'Original battery'],
            ['sprkode' => 'SP020', 'sprnama' => 'Fan Laptop Acer', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 80000, 'sprstok' => 5, 'keterangan' => 'Cooling fan'],

            ['sprkode' => 'SP021', 'sprnama' => 'Socket RAM Laptop', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 40000, 'sprstok' => 9, 'keterangan' => 'Tempat RAM'],
            ['sprkode' => 'SP022', 'sprnama' => 'Flexible Kamera HP', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 30000, 'sprstok' => 11, 'keterangan' => 'Kabel fleksibel'],
            ['sprkode' => 'SP023', 'sprnama' => 'IC Charger Laptop', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 100000, 'sprstok' => 8, 'keterangan' => 'Power control'],
            ['sprkode' => 'SP024', 'sprnama' => 'Power Button Android', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 30000, 'sprstok' => 20, 'keterangan' => 'Tombol power'],
            ['sprkode' => 'SP025', 'sprnama' => 'Fan Laptop HP', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 90000, 'sprstok' => 4, 'keterangan' => 'Internal cooling'],
            ['sprkode' => 'SP026', 'sprnama' => 'SIM Tray Xiaomi', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 20000, 'sprstok' => 25, 'keterangan' => 'Tempat SIM'],
            ['sprkode' => 'SP027', 'sprnama' => 'LCD ASUS Zenfone', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 400000, 'sprstok' => 10, 'keterangan' => 'Layar rusak'],
            ['sprkode' => 'SP028', 'sprnama' => 'USB Converter Laptop', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 60000, 'sprstok' => 15, 'keterangan' => 'Konverter USB'],
            ['sprkode' => 'SP029', 'sprnama' => 'Kabel Power Laptop', 'sprkatid' => 11, 'sprsatid' => 1, 'sprharga' => 50000, 'sprstok' => 18, 'keterangan' => 'Kabel power'],
            ['sprkode' => 'SP030', 'sprnama' => 'Casing Handphone Samsung', 'sprkatid' => 12, 'sprsatid' => 1, 'sprharga' => 150000, 'sprstok' => 10, 'keterangan' => 'Casing belakang'],
        ];

        // Tambahkan keterangan khusus untuk kategori Handphone
        foreach ($data as &$item) {
            if ($item['sprkatid'] == 12) {
                $item['keterangan'] .= ' (Sudah termasuk biaya jasa)';
            }
        }

        $this->db->table('sparepart')->insertBatch($data);
    }
}
