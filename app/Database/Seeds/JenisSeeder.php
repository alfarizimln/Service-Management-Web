<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JenisSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['jeniskode' => 'JS001', 'jenisnama' => 'Ganti LCD Laptop', 'jeniskatid' => 11, 'jenisharga' => 150000],
            ['jeniskode' => 'JS002', 'jenisnama' => 'Install Ulang Windows + Driver', 'jeniskatid' => 11, 'jenisharga' => 80000],
            ['jeniskode' => 'JS003', 'jenisnama' => 'Upgrade RAM/SSD', 'jeniskatid' => 11, 'jenisharga' => 50000],
            ['jeniskode' => 'JS004', 'jenisnama' => 'Service Mati Total Laptop', 'jeniskatid' => 11, 'jenisharga' => 200000],
            ['jeniskode' => 'JS005', 'jenisnama' => 'Ganti LCD Handphone', 'jeniskatid' => 12, 'jenisharga' => 100000],
            ['jeniskode' => 'JS006', 'jenisnama' => 'Flash Ulang Handphone', 'jeniskatid' => 12, 'jenisharga' => 70000],
            ['jeniskode' => 'JS007', 'jenisnama' => 'Ganti Baterai Laptop', 'jeniskatid' => 11, 'jenisharga' => 120000],
            ['jeniskode' => 'JS008', 'jenisnama' => 'Ganti Tombol Power Handphone', 'jeniskatid' => 12, 'jenisharga' => 50000],
            ['jeniskode' => 'JS009', 'jenisnama' => 'Upgrade HDD ke SSD', 'jeniskatid' => 11, 'jenisharga' => 60000],
            ['jeniskode' => 'JS010', 'jenisnama' => 'Ganti Speaker Handphone', 'jeniskatid' => 12, 'jenisharga' => 40000],
            ['jeniskode' => 'JS011', 'jenisnama' => 'Pembersihan Fan Laptop', 'jeniskatid' => 11, 'jenisharga' => 45000],
            ['jeniskode' => 'JS012', 'jenisnama' => 'Perbaikan Software Handphone', 'jeniskatid' => 12, 'jenisharga' => 60000],
            ['jeniskode' => 'JS013', 'jenisnama' => 'Kalibrasi Baterai Laptop', 'jeniskatid' => 11, 'jenisharga' => 40000],
            ['jeniskode' => 'JS014', 'jenisnama' => 'Ganti Kamera Belakang Handphone', 'jeniskatid' => 12, 'jenisharga' => 90000],
            ['jeniskode' => 'JS015', 'jenisnama' => 'Reinstall macOS', 'jeniskatid' => 11, 'jenisharga' => 100000],
            ['jeniskode' => 'JS016', 'jenisnama' => 'Perbaikan Port Charger Handphone', 'jeniskatid' => 12, 'jenisharga' => 75000],
            ['jeniskode' => 'JS017', 'jenisnama' => 'Ganti Keyboard Laptop', 'jeniskatid' => 11, 'jenisharga' => 125000],
            ['jeniskode' => 'JS018', 'jenisnama' => 'Ganti IC Power Handphone', 'jeniskatid' => 12, 'jenisharga' => 95000],
            ['jeniskode' => 'JS019', 'jenisnama' => 'Upgrade VGA External Laptop', 'jeniskatid' => 11, 'jenisharga' => 250000],
            ['jeniskode' => 'JS020', 'jenisnama' => 'Ganti Touchscreen Handphone', 'jeniskatid' => 12, 'jenisharga' => 110000],
            ['jeniskode' => 'JS021', 'jenisnama' => 'Pasang Aplikasi Anti Virus', 'jeniskatid' => 11, 'jenisharga' => 30000],
            ['jeniskode' => 'JS022', 'jenisnama' => 'Pindah Data dari Handphone', 'jeniskatid' => 12, 'jenisharga' => 35000],
            ['jeniskode' => 'JS023', 'jenisnama' => 'Ganti Engsel Laptop', 'jeniskatid' => 11, 'jenisharga' => 70000],
            ['jeniskode' => 'JS024', 'jenisnama' => 'Perbaikan Sinyal Handphone', 'jeniskatid' => 12, 'jenisharga' => 80000],
            ['jeniskode' => 'JS025', 'jenisnama' => 'Ganti Body Casing Laptop', 'jeniskatid' => 11, 'jenisharga' => 130000],
            ['jeniskode' => 'JS026', 'jenisnama' => 'Pembersihan Virus dan Malware', 'jeniskatid' => 11, 'jenisharga' => 50000],
            ['jeniskode' => 'JS027', 'jenisnama' => 'Ganti Casing Handphone', 'jeniskatid' => 12, 'jenisharga' => 90000],
            ['jeniskode' => 'JS028', 'jenisnama' => 'Instalasi Dual Boot Laptop', 'jeniskatid' => 11, 'jenisharga' => 85000],
            ['jeniskode' => 'JS029', 'jenisnama' => 'Perbaikan Mikrofon Handphone', 'jeniskatid' => 12, 'jenisharga' => 45000],
            ['jeniskode' => 'JS030', 'jenisnama' => 'Ganti Backdoor Handphone', 'jeniskatid' => 12, 'jenisharga' => 70000],
        ];

        $this->db->table('jenis')->insertBatch($data);
    }
}
