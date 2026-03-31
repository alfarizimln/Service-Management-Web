<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelservismasuk;
use App\Models\ModelPelanggan; // Add this for getting customer data

class Main extends BaseController
{
    public function index()
    {
        $levelUser = session()->get('idlevel');

        if ($levelUser == 1) {
            // Hitung semua status servis terlebih dahulu
            $totalBelumProses = model('Modelservismasuk')->where('status', 'Belum diproses')->countAllResults();
            $totalSedangProses = model('Modelservismasuk')->where('status', 'Sedang diproses')->countAllResults();
            $totalSelesai = model('Modelservismasuk')->where('status', 'Selesai, siap diambil')->countAllResults();
            $totalDiambil = model('Modelservismasuk')->where('status', 'Sudah diambil (sudah dibayar)')->countAllResults();

            // Baru kirim ke view
            return view('main/dashboard', [
                'levelUser' => $levelUser,
                'totalPelanggan' => model('Modelpelanggan')->countAll(),
                'totalKategori' => model('Modelkategori')->countAll(),
                'totalJenisServis' => model('Modeljenis')->countAll(),
                'totalSparepart' => model('Modelsparepart')->countAll(),
                'totalServismasuk' => model('Modelservismasuk')->countAll(),
                'totalBelumProses' => $totalBelumProses,
                'totalSedangProses' => $totalSedangProses,
                'totalSelesai' => $totalSelesai,
                'totalDiambil' => $totalDiambil,
            ]);

        } elseif ($levelUser == 4) {
            // No need to fetch service data here, just use session data
            return view('main/dashboard', [
                'levelUser' => $levelUser
            ]);
        } elseif ($levelUser == 3) {
            // No need to fetch service data here, just use session data
            return view('laporan/getlaporan', [
                'levelUser' => $levelUser
            ]);
        }
    }

    public function dashboardpelanggan()
    {
        $levelUser = session()->get('idlevel');
        $model = new Modelservismasuk();
        $kodePelanggan = session()->get('iduser');

        $dataServis = $model->getDataServisPelanggan($kodePelanggan);

        return view('main/dashboardpelanggan', [
            'levelUser' => $levelUser,
            'dataServis' => $dataServis
        ]);
    }

}