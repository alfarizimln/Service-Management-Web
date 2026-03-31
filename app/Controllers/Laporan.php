<?php

namespace App\Controllers;

use App\Models\Modeldetailservismasuk;
use App\Models\Modelsparepartmasuk;
use App\Models\Modeldetailsparepartmasuk;
use App\Models\Modeltransaksi;
use App\Models\Modeldetailtransaksi;
use App\Models\Modelservismasuk;

class Laporan extends BaseController
{
    protected $sparepartModel;
    protected $detailModel;

    protected $transaksiModel;
    protected $detailModelTransaksi;

    protected $servismasukModel;
    protected $detailModelServismasuk;

    protected $db;


    public function __construct()
    {
        $this->db = \Config\Database::connect();

        $this->sparepartModel = new Modelsparepartmasuk();
        $this->detailModel = new Modeldetailsparepartmasuk();
        $this->transaksiModel = new Modeltransaksi();
        $this->detailModelTransaksi = new Modeldetailtransaksi();
        $this->servismasukModel = new Modelservismasuk();
        $this->detailModelServismasuk = new Modeldetailservismasuk();
    }

    public function index()
    {
        // Tampilkan halaman utama laporan
        return view('laporan/getlaporan');
    }

    public function laporansparepartmasuk()
    {
        // Tampilkan halaman utama laporan
        return view('laporan/viewlaporansparepartmasuk');
    }

    public function cetak_sparepart_masuk_periode()
    {
        $data = [];

        // Cek apakah form sudah disubmit
        if ($this->request->getMethod() == 'post') {
            $jenisLaporan = $this->request->getPost('jenis_laporan');
            $faktur = $this->request->getPost('faktur');
            $tglAwal = $this->request->getPost('tgl_awal');
            $tglAkhir = $this->request->getPost('tgl_akhir');
            $bulan = $this->request->getPost('bulan');
            $tahun = $this->request->getPost('tahun');

            // Validasi dasar
            if (empty($jenisLaporan)) {
                $data['error'] = 'Jenis laporan harus dipilih';
                return view('laporan/viewlaporansparepartmasuk', $data);
            }

            // Validasi berdasarkan jenis laporan
            switch ($jenisLaporan) {
                case 'faktur':
                    if (empty($faktur)) {
                        $data['error'] = 'Nomor faktur harus diisi';
                        return view('laporan/viewlaporansparepartmasuk', $data);
                    }
                    break;

                case 'periode':
                    if (empty($tglAwal) || empty($tglAkhir)) {
                        $data['error'] = 'Tanggal awal dan akhir harus diisi';
                        return view('laporan/viewlaporansparepartmasuk', $data);
                    }
                    if (strtotime($tglAwal) > strtotime($tglAkhir)) {
                        $data['error'] = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir';
                        return view('laporan/viewlaporansparepartmasuk', $data);
                    }
                    break;

                case 'bulanan':
                    if (empty($bulan) || empty($tahun)) {
                        $data['error'] = 'Bulan dan tahun harus diisi';
                        return view('laporan/viewlaporansparepartmasuk', $data);
                    }
                    break;

                case 'tahunan':
                    if (empty($tahun)) {
                        $data['error'] = 'Tahun harus diisi';
                        return view('laporan/viewlaporansparepartmasuk', $data);
                    }
                    break;

                default:
                    $data['error'] = 'Jenis laporan tidak valid';
                    return view('laporan/viewlaporansparepartmasuk', $data);
            }

            // Ambil data berdasarkan jenis laporan
            $datalaporan = [];
            $grandTotal = 0;
            $totalTransaksi = 0;

            try {
                switch ($jenisLaporan) {
                    case 'faktur':
                        $datalaporan = $this->getDataByFaktur($faktur);
                        $data['faktur'] = $faktur;
                        break;

                    case 'periode':
                        $datalaporan = $this->getDataByPeriode($tglAwal, $tglAkhir);
                        $data['tgl_awal'] = $tglAwal;
                        $data['tgl_akhir'] = $tglAkhir;
                        break;

                    case 'bulanan':
                        $datalaporan = $this->getDataByBulan($bulan, $tahun);
                        $data['bulan'] = $bulan;
                        $data['tahun'] = $tahun;
                        $data['bulanNama'] = $this->getNamaBulan($bulan);
                        break;

                    case 'tahunan':
                        // Untuk laporan tahunan, langsung kelompokkan per bulan
                        $datalaporan = $this->getDataByTahun($tahun);
                        $data['tahun'] = $tahun;

                        // Kelompokkan data per bulan untuk laporan tahunan
                        $dataPerBulan = $this->groupDataByMonthExpanded($datalaporan);
                        $data['dataPerBulan'] = $dataPerBulan;

                        // Set flag untuk menampilkan format expanded
                        $data['showExpandedFormat'] = true;
                        break;
                }

                // Hitung total untuk laporan normal (bukan tahunan)
                if ($jenisLaporan != 'tahunan') {
                    $totalTransaksi = count($datalaporan);

                    // PERBAIKAN: Hitung total berdasarkan FAKTUR UNIK saja
                    $uniqueTransaksi = [];
                    foreach ($datalaporan as $item) {
                        $faktur = $item['faktur'];

                        // Hanya hitung sekali per faktur
                        if (!isset($uniqueTransaksi[$faktur])) {
                            $uniqueTransaksi[$faktur] = $item['totalharga'];
                            $grandTotal += $item['totalharga'];
                        }
                    }

                    // Update total transaksi berdasarkan faktur unik
                    $totalTransaksi = count($uniqueTransaksi);

                } else {
                    // Untuk laporan tahunan, hitung dari data per bulan
                    $totalTransaksi = 0;
                    foreach ($data['dataPerBulan'] as $bulanData) {
                        $totalTransaksi += $bulanData['jumlah_transaksi'];
                        $grandTotal += $bulanData['total_harga'];
                    }
                }

                // Prepare data untuk view
                $data['datalaporan'] = $datalaporan;
                $data['jenis_laporan'] = $jenisLaporan;
                $data['grandTotal'] = $grandTotal;
                $data['totalTransaksi'] = $totalTransaksi;
                $data['success'] = true;

            } catch (Exception $e) {
                $data['error'] = 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage();
            }
        }

        return view('laporan/viewlaporansparepartmasuk', $data);
    }

    private function getDataByTahun($tahun)
    {
        $result = $this->db->table('sparepartmasuk')
            ->select('sparepartmasuk.faktur, sparepartmasuk.tglfaktur, sparepartmasuk.totalharga, 
                 detail_sparepartmasuk.detsprkode as kode_sparepart, 
                 sparepart.sprnama as nama_sparepart,
                 detail_sparepartmasuk.detjml as jumlah,
                 detail_sparepartmasuk.dethargamasuk as harga')
            ->join('detail_sparepartmasuk', 'detail_sparepartmasuk.detfaktur = sparepartmasuk.faktur', 'left')
            ->join('sparepart', 'sparepart.sprkode = detail_sparepartmasuk.detsprkode', 'left')
            ->where('YEAR(sparepartmasuk.tglfaktur)', $tahun)
            ->orderBy('sparepartmasuk.tglfaktur', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function groupDataByMonthExpanded($data)
    {
        $grouped = [];
        $bulanIndo = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // Inisialisasi semua bulan dengan data kosong
        for ($i = 1; $i <= 12; $i++) {
            $grouped[$i] = [
                'nama_bulan' => $bulanIndo[$i],
                'jumlah_transaksi' => 0,
                'total_harga' => 0,
                'transaksi' => [],
                'faktur_list' => [] // untuk tracking faktur yang sudah ada
            ];
        }

        foreach ($data as $item) {
            $bulan = date('n', strtotime($item['tglfaktur'])); // n = bulan tanpa leading zero

            // Cek apakah faktur sudah ada di grup bulan ini
            if (!in_array($item['faktur'], $grouped[$bulan]['faktur_list'])) {
                // Jika faktur belum ada, tambahkan sebagai transaksi baru
                $grouped[$bulan]['transaksi'][] = [
                    'faktur' => $item['faktur'],
                    'tglfaktur' => $item['tglfaktur'],
                    'totalharga' => $item['totalharga']
                ];

                $grouped[$bulan]['jumlah_transaksi']++;
                $grouped[$bulan]['total_harga'] += $item['totalharga'];
                $grouped[$bulan]['faktur_list'][] = $item['faktur'];
            }
        }

        // Hapus faktur_list karena tidak diperlukan di view
        foreach ($grouped as &$bulanData) {
            unset($bulanData['faktur_list']);
        }

        return $grouped;
    }

    private function getDataByBulan($bulan, $tahun)
    {
        $result = $this->db->table('sparepartmasuk')
            ->select('sparepartmasuk.faktur, sparepartmasuk.tglfaktur, sparepartmasuk.totalharga,
                 detail_sparepartmasuk.detsprkode as kode_sparepart, 
                 sparepart.sprnama as nama_sparepart,
                 detail_sparepartmasuk.detjml as jumlah,
                 detail_sparepartmasuk.dethargamasuk as harga')
            ->join('detail_sparepartmasuk', 'detail_sparepartmasuk.detfaktur = sparepartmasuk.faktur', 'left')
            ->join('sparepart', 'sparepart.sprkode = detail_sparepartmasuk.detsprkode', 'left')
            ->where('MONTH(sparepartmasuk.tglfaktur)', $bulan)
            ->where('YEAR(sparepartmasuk.tglfaktur)', $tahun)
            ->orderBy('sparepartmasuk.tglfaktur', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getDataByPeriode($tglAwal, $tglAkhir)
    {
        $result = $this->db->table('sparepartmasuk')
            ->select('sparepartmasuk.faktur, sparepartmasuk.tglfaktur, sparepartmasuk.totalharga,
                 detail_sparepartmasuk.detsprkode as kode_sparepart, 
                 sparepart.sprnama as nama_sparepart,
                 detail_sparepartmasuk.detjml as jumlah,
                 detail_sparepartmasuk.dethargamasuk as harga')
            ->join('detail_sparepartmasuk', 'detail_sparepartmasuk.detfaktur = sparepartmasuk.faktur', 'left')
            ->join('sparepart', 'sparepart.sprkode = detail_sparepartmasuk.detsprkode', 'left')
            ->where('sparepartmasuk.tglfaktur >=', $tglAwal)
            ->where('sparepartmasuk.tglfaktur <=', $tglAkhir)
            ->orderBy('sparepartmasuk.tglfaktur', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getDataByFaktur($faktur)
    {
        $result = $this->db->table('sparepartmasuk')
            ->select('sparepartmasuk.faktur, sparepartmasuk.tglfaktur, sparepartmasuk.totalharga,
                 detail_sparepartmasuk.detsprkode as kode_sparepart, 
                 sparepart.sprnama as nama_sparepart,
                 detail_sparepartmasuk.detjml as jumlah,
                 detail_sparepartmasuk.dethargamasuk as harga')
            ->join('detail_sparepartmasuk', 'detail_sparepartmasuk.detfaktur = sparepartmasuk.faktur', 'left')
            ->join('sparepart', 'sparepart.sprkode = detail_sparepartmasuk.detsprkode', 'left')
            ->where('sparepartmasuk.faktur', $faktur)
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getNamaBulan($bulan)
    {
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        return $namaBulan[$bulan] ?? 'Bulan Tidak Valid';
    }

    // Method untuk mendapatkan detail sparepart (untuk AJAX)
    public function get_detail_sparepart($faktur)
    {
        try {
            $detail = $this->db->table('detail_sparepartmasuk')
                ->select('detail_sparepartmasuk.*, sparepart.sprnama as namaSparepart')
                ->join('sparepart', 'sparepart.sprkode = detail_sparepartmasuk.detsprkode', 'left')
                ->where('detail_sparepartmasuk.detfaktur', $faktur)
                ->get()
                ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'detail' => $detail
            ]);
        } catch (Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function laporantransaksi()
    {
        // Tampilkan halaman utama laporan
        return view('laporan/viewlaporantransaksi');
    }

    public function cetak_transaksi_periode()
    {
        $data = [];

        // Cek apakah form sudah disubmit
        if ($this->request->getMethod() == 'post') {
            $jenisLaporan = $this->request->getPost('jenis_laporan');
            $faktur = $this->request->getPost('faktur');
            $tglAwal = $this->request->getPost('tgl_awal');
            $tglAkhir = $this->request->getPost('tgl_akhir');
            $bulan = $this->request->getPost('bulan');
            $tahun = $this->request->getPost('tahun');

            // Validasi dasar
            if (empty($jenisLaporan)) {
                $data['error'] = 'Jenis laporan harus dipilih';
                return view('laporan/viewlaporantransaksi', $data);
            }

            // Validasi berdasarkan jenis laporan
            switch ($jenisLaporan) {
                case 'faktur':
                    if (empty($faktur)) {
                        $data['error'] = 'Nomor faktur harus diisi';
                        return view('laporan/viewlaporantransaksi', $data);
                    }
                    break;

                case 'periode':
                    if (empty($tglAwal) || empty($tglAkhir)) {
                        $data['error'] = 'Tanggal awal dan akhir harus diisi';
                        return view('laporan/viewlaporantransaksi', $data);
                    }
                    if (strtotime($tglAwal) > strtotime($tglAkhir)) {
                        $data['error'] = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir';
                        return view('laporan/viewlaporantransaksi', $data);
                    }
                    break;

                case 'bulanan':
                    if (empty($bulan) || empty($tahun)) {
                        $data['error'] = 'Bulan dan tahun harus diisi';
                        return view('laporan/viewlaporantransaksi', $data);
                    }
                    break;

                case 'tahunan':
                    if (empty($tahun)) {
                        $data['error'] = 'Tahun harus diisi';
                        return view('laporan/viewlaporantransaksi', $data);
                    }
                    break;

                default:
                    $data['error'] = 'Jenis laporan tidak valid';
                    return view('laporan/viewlaporantransaksi', $data);
            }

            // Ambil data berdasarkan jenis laporan
            $datalaporan = [];
            $grandTotal = 0;
            $totalTransaksi = 0;

            try {
                switch ($jenisLaporan) {
                    case 'faktur':
                        $datalaporan = $this->getDataByFaktur2($faktur);
                        $data['faktur'] = $faktur;
                        break;

                    case 'periode':
                        $datalaporan = $this->getDataByPeriode2($tglAwal, $tglAkhir);
                        $data['tgl_awal'] = $tglAwal;
                        $data['tgl_akhir'] = $tglAkhir;
                        break;

                    case 'bulanan':
                        $datalaporan = $this->getDataByBulan2($bulan, $tahun);
                        $data['bulan'] = $bulan;
                        $data['tahun'] = $tahun;
                        $data['bulanNama'] = $this->getNamaBulan2($bulan);
                        break;

                    case 'tahunan':
                        // Untuk laporan tahunan, ambil data dengan detail lengkap
                        $datalaporan = $this->getDataByTahun2($tahun);
                        $data['tahun'] = $tahun;

                        // Kelompokkan data per bulan untuk laporan tahunan dengan detail
                        $dataPerBulan = $this->groupDataByMonth2($datalaporan);
                        $data['dataPerBulan'] = $dataPerBulan;
                        $data['showExpandedFormat'] = true; // Flag untuk menampilkan format expanded
                        break;
                }

                // PERBAIKAN: Hitung total dengan cara yang konsisten
                // Bagian perhitungan total di controller
                if ($jenisLaporan != 'tahunan') {
                    $totalTransaksi = count($datalaporan);

                    // PERBAIKAN: Hitung total berdasarkan FAKTUR UNIK saja
                    $uniqueTransaksi = [];
                    foreach ($datalaporan as $item) {
                        $faktur = $item['faktur'];

                        // Hanya hitung sekali per faktur
                        if (!isset($uniqueTransaksi[$faktur])) {
                            $uniqueTransaksi[$faktur] = $item['totalharga'];
                            $grandTotal += $item['totalharga'];
                        }
                    }

                    // Update total transaksi berdasarkan faktur unik
                    $totalTransaksi = count($uniqueTransaksi);

                } else {
                    // Untuk laporan tahunan, hitung dari data per bulan
                    $totalTransaksi = 0;
                    foreach ($data['dataPerBulan'] as $bulanData) {
                        $totalTransaksi += $bulanData['jumlah_transaksi'];
                        $grandTotal += $bulanData['total_harga'];
                    }
                }

                // Prepare data untuk view
                $data['datalaporan'] = $datalaporan;
                $data['jenis_laporan'] = $jenisLaporan;
                $data['grandTotal'] = $grandTotal;
                $data['totalTransaksi'] = $totalTransaksi;
                $data['success'] = true;

            } catch (Exception $e) {
                $data['error'] = 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage();
            }
        }

        return view('laporan/viewlaporantransaksi', $data);
    }

    private function getDataByFaktur2($faktur)
    {
        // Ambil data detail transaksi berdasarkan faktur dengan join ke sparepart dan jenis transaksi
        $result = $this->db->table('detail_transaksi')
            ->select('
            detail_transaksi.detfaktur as faktur,
            transaksi.tgltransaksi as tglfaktur,
            detail_transaksi.detsprkode as kode_sparepart,
            sparepart.sprnama as nama_sparepart,
            detail_transaksi.detjeniskode as kode_jenis,
            jenis.jenisnama as nama_jenis,
            detail_transaksi.detbiaya as biaya_jenis,
            detail_transaksi.detjml as jumlah,
            detail_transaksi.dethargajual as harga,
            (detail_transaksi.detjml * detail_transaksi.dethargajual) as subtotal,
            transaksi.totalharga
        ')
            ->join('transaksi', 'transaksi.idtransaksi = detail_transaksi.detfaktur')
            ->join('sparepart', 'sparepart.sprkode = detail_transaksi.detsprkode', 'left')
            ->join('jenis', 'jenis.jeniskode = detail_transaksi.detjeniskode', 'left')
            ->where('detail_transaksi.detfaktur', $faktur)
            ->orderBy('detail_transaksi.detfaktur', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getDataByPeriode2($tglAwal, $tglAkhir)
    {
        $result = $this->db->table('detail_transaksi')
            ->select('
            detail_transaksi.detfaktur as faktur,
            transaksi.tgltransaksi as tglfaktur,
            detail_transaksi.detsprkode as kode_sparepart,
            sparepart.sprnama as nama_sparepart,
            detail_transaksi.detjeniskode as kode_jenis,
            jenis.jenisnama as nama_jenis,
            detail_transaksi.detbiaya as biaya_jenis,
            detail_transaksi.detjml as jumlah,
            detail_transaksi.dethargajual as harga,
            (detail_transaksi.detjml * detail_transaksi.dethargajual) as subtotal,
            transaksi.totalharga
        ')
            ->join('transaksi', 'transaksi.idtransaksi = detail_transaksi.detfaktur')
            ->join('sparepart', 'sparepart.sprkode = detail_transaksi.detsprkode', 'left')
            ->join('jenis', 'jenis.jeniskode = detail_transaksi.detjeniskode', 'left')
            ->where('transaksi.tgltransaksi >=', $tglAwal)
            ->where('transaksi.tgltransaksi <=', $tglAkhir)
            ->orderBy('transaksi.tgltransaksi', 'ASC')
            ->orderBy('detail_transaksi.detfaktur', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getDataByBulan2($bulan, $tahun)
    {
        $result = $this->db->table('detail_transaksi')
            ->select('
            detail_transaksi.detfaktur as faktur,
            transaksi.tgltransaksi as tglfaktur,
            detail_transaksi.detsprkode as kode_sparepart,
            sparepart.sprnama as nama_sparepart,
            detail_transaksi.detjeniskode as kode_jenis,
            jenis.jenisnama as nama_jenis,
            detail_transaksi.detbiaya as biaya_jenis,
            detail_transaksi.detjml as jumlah,
            detail_transaksi.dethargajual as harga,
            (detail_transaksi.detjml * detail_transaksi.dethargajual) as subtotal,
            transaksi.totalharga
        ')
            ->join('transaksi', 'transaksi.idtransaksi = detail_transaksi.detfaktur')
            ->join('sparepart', 'sparepart.sprkode = detail_transaksi.detsprkode', 'left')
            ->join('jenis', 'jenis.jeniskode = detail_transaksi.detjeniskode', 'left')
            ->where('MONTH(transaksi.tgltransaksi)', $bulan)
            ->where('YEAR(transaksi.tgltransaksi)', $tahun)
            ->orderBy('transaksi.tgltransaksi', 'ASC')
            ->orderBy('detail_transaksi.detfaktur', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getDataByTahun2($tahun)
    {
        // Untuk laporan tahunan, ambil hanya data transaksi (tidak detail)
        // karena akan digunakan untuk grouping per bulan
        $result = $this->db->table('transaksi')
            ->select('
            transaksi.idtransaksi as faktur,
            transaksi.tgltransaksi as tglfaktur,
            transaksi.totalharga
        ')
            ->where('YEAR(transaksi.tgltransaksi)', $tahun)
            ->orderBy('transaksi.tgltransaksi', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function groupDataByMonth2($data)
    {
        $grouped = [];
        $bulanIndo = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        foreach ($data as $item) {
            $bulan = date('n', strtotime($item['tglfaktur'])); // n = bulan tanpa leading zero

            if (!isset($grouped[$bulan])) {
                $grouped[$bulan] = [
                    'nama_bulan' => $bulanIndo[$bulan],
                    'jumlah_transaksi' => 0,
                    'total_harga' => 0,
                    'transaksi' => []
                ];
            }

            $grouped[$bulan]['jumlah_transaksi']++;
            $grouped[$bulan]['total_harga'] += $item['totalharga'];
            $grouped[$bulan]['transaksi'][] = $item;
        }

        // Urutkan berdasarkan bulan
        ksort($grouped);

        return $grouped;
    }

    private function getNamaBulan2($bulan)
    {
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        return $namaBulan[$bulan] ?? 'Bulan Tidak Valid';
    }

    public function laporanservismasuk()
    {
        // Tampilkan halaman utama laporan
        return view('laporan/viewlaporanservismasuk');
    }

    public function cetak_servis_masuk_periode()
    {
        $data = [];

        // Cek apakah form sudah disubmit
        if ($this->request->getMethod() == 'post') {
            $jenisLaporan = $this->request->getPost('jenis_laporan');
            $faktur = $this->request->getPost('faktur');
            $tglAwal = $this->request->getPost('tgl_awal');
            $tglAkhir = $this->request->getPost('tgl_akhir');
            $bulan = $this->request->getPost('bulan');
            $tahun = $this->request->getPost('tahun');

            // Validasi dasar
            if (empty($jenisLaporan)) {
                $data['error'] = 'Jenis laporan harus dipilih';
                return view('laporan/viewlaporanservismasuk', $data);
            }

            // Validasi berdasarkan jenis laporan
            switch ($jenisLaporan) {
                case 'faktur':
                    if (empty($faktur)) {
                        $data['error'] = 'Nomor faktur harus diisi';
                        return view('laporan/viewlaporanservismasuk', $data);
                    }
                    break;

                case 'periode':
                    if (empty($tglAwal) || empty($tglAkhir)) {
                        $data['error'] = 'Tanggal awal dan akhir harus diisi';
                        return view('laporan/viewlaporanservismasuk', $data);
                    }
                    if (strtotime($tglAwal) > strtotime($tglAkhir)) {
                        $data['error'] = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir';
                        return view('laporan/viewlaporanservismasuk', $data);
                    }
                    break;

                case 'bulanan':
                    if (empty($bulan) || empty($tahun)) {
                        $data['error'] = 'Bulan dan tahun harus diisi';
                        return view('laporan/viewlaporanservismasuk', $data);
                    }
                    break;

                case 'tahunan':
                    if (empty($tahun)) {
                        $data['error'] = 'Tahun harus diisi';
                        return view('laporan/viewlaporanservismasuk', $data);
                    }
                    break;

                default:
                    $data['error'] = 'Jenis laporan tidak valid';
                    return view('laporan/viewlaporanservismasuk', $data);
            }

            // Ambil data berdasarkan jenis laporan
            $datalaporan = [];
            $grandTotal = 0;
            $totalTransaksi = 0;

            try {
                switch ($jenisLaporan) {
                    case 'faktur':
                        $datalaporan = $this->getDataServisByFaktur1($faktur);
                        $data['faktur'] = $faktur;
                        break;

                    case 'periode':
                        $datalaporan = $this->getDataServisByPeriode1($tglAwal, $tglAkhir);
                        $data['tgl_awal'] = $tglAwal;
                        $data['tgl_akhir'] = $tglAkhir;
                        break;

                    case 'bulanan':
                        $datalaporan = $this->getDataServisByBulan1($bulan, $tahun);
                        $data['bulan'] = $bulan;
                        $data['tahun'] = $tahun;
                        $data['bulanNama'] = $this->getNamaBulan1($bulan);
                        break;

                    case 'tahunan':
                        // Untuk laporan tahunan, langsung kelompokkan per bulan
                        $datalaporan = $this->getDataServisByTahun1($tahun);
                        $data['tahun'] = $tahun;

                        // Kelompokkan data per bulan untuk laporan tahunan
                        $dataPerBulan = $this->groupDataByMonthExpandedServis1($datalaporan);
                        $data['dataPerBulan'] = $dataPerBulan;

                        // Set flag untuk menampilkan format expanded
                        $data['showExpandedFormat'] = true;
                        break;
                }

                // Hitung total untuk laporan normal (bukan tahunan)
                if ($jenisLaporan != 'tahunan') {
                    $totalTransaksi = count($datalaporan);
                    // Untuk laporan servis, tidak ada total harga per item, jadi kita skip perhitungan grand total
                    $grandTotal = 0;
                } else {
                    // Untuk laporan tahunan, hitung dari data per bulan
                    $totalTransaksi = 0;
                    foreach ($data['dataPerBulan'] as $bulanData) {
                        $totalTransaksi += $bulanData['jumlah_transaksi'];
                    }
                    $grandTotal = 0; // Servis tidak ada total harga
                }

                // Prepare data untuk view
                $data['datalaporan'] = $datalaporan;
                $data['jenis_laporan'] = $jenisLaporan;
                $data['grandTotal'] = $grandTotal;
                $data['totalTransaksi'] = $totalTransaksi;
                $data['success'] = true;

            } catch (Exception $e) {
                $data['error'] = 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage();
            }
        }

        return view('laporan/viewlaporanservismasuk', $data);
    }

    private function getDataServisByTahun1($tahun)
    {
        $result = $this->db->table('servismasuk')
            ->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan as namapelanggan, 
             detail_servismasuk.detnamaperangkat, 
             kategori.namakategori,
             detail_servismasuk.detkendala,
             servismasuk.status')
            ->join('detail_servismasuk', 'detail_servismasuk.detfaktur = servismasuk.faktur', 'left')
            ->join('kategori', 'kategori.idkategori = detail_servismasuk.detkdkategori', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = servismasuk.kdplgservis', 'left')
            ->where('YEAR(servismasuk.tglservismasuk)', $tahun)
            ->orderBy('servismasuk.tglservismasuk', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function groupDataByMonthExpandedServis1($data)
    {
        $grouped = [];
        $bulanIndo = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // Inisialisasi semua bulan dengan data kosong
        for ($i = 1; $i <= 12; $i++) {
            $grouped[$i] = [
                'nama_bulan' => $bulanIndo[$i],
                'jumlah_transaksi' => 0,
                'transaksi' => [],
                'faktur_list' => [] // untuk tracking faktur yang sudah ada
            ];
        }

        foreach ($data as $item) {
            $bulan = date('n', strtotime($item['tglservismasuk'])); // n = bulan tanpa leading zero

            // Cek apakah faktur sudah ada di grup bulan ini
            if (!in_array($item['faktur'], $grouped[$bulan]['faktur_list'])) {
                // Jika faktur belum ada, tambahkan sebagai transaksi baru
                $grouped[$bulan]['transaksi'][] = [
                    'faktur' => $item['faktur'],
                    'tglservismasuk' => $item['tglservismasuk'],
                    'namapelanggan' => $item['namapelanggan'],
                    'detnamaperangkat' => $item['detnamaperangkat'],
                    'namakategori' => $item['namakategori'],
                    'detkendala' => $item['detkendala']
                ];

                $grouped[$bulan]['jumlah_transaksi']++;
                $grouped[$bulan]['faktur_list'][] = $item['faktur'];
            }
        }

        // Hapus faktur_list karena tidak diperlukan di view
        foreach ($grouped as &$bulanData) {
            unset($bulanData['faktur_list']);
        }

        return $grouped;
    }

    private function getDataServisByBulan1($bulan, $tahun)
    {
        $result = $this->db->table('servismasuk')
            ->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan as namapelanggan,
             detail_servismasuk.detnamaperangkat, 
             kategori.namakategori,
             detail_servismasuk.detkendala,
             servismasuk.status')
            ->join('detail_servismasuk', 'detail_servismasuk.detfaktur = servismasuk.faktur', 'left')
            ->join('kategori', 'kategori.idkategori = detail_servismasuk.detkdkategori', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = servismasuk.kdplgservis', 'left')
            ->where('MONTH(servismasuk.tglservismasuk)', $bulan)
            ->where('YEAR(servismasuk.tglservismasuk)', $tahun)
            ->orderBy('servismasuk.tglservismasuk', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getDataServisByPeriode1($tglAwal, $tglAkhir)
    {
        $result = $this->db->table('servismasuk')
            ->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan as namapelanggan,
             detail_servismasuk.detnamaperangkat, 
             kategori.namakategori,
             detail_servismasuk.detkendala,
             servismasuk.status')
            ->join('detail_servismasuk', 'detail_servismasuk.detfaktur = servismasuk.faktur', 'left')
            ->join('kategori', 'kategori.idkategori = detail_servismasuk.detkdkategori', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = servismasuk.kdplgservis', 'left')
            ->where('servismasuk.tglservismasuk >=', $tglAwal)
            ->where('servismasuk.tglservismasuk <=', $tglAkhir)
            ->orderBy('servismasuk.tglservismasuk', 'ASC')
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getDataServisByFaktur1($faktur)
    {
        $result = $this->db->table('servismasuk')
            ->select('servismasuk.faktur, servismasuk.tglservismasuk, pelanggan.nama_pelanggan as namapelanggan,
             detail_servismasuk.detnamaperangkat, 
             kategori.namakategori,
             detail_servismasuk.detkendala,
             servismasuk.status')
            ->join('detail_servismasuk', 'detail_servismasuk.detfaktur = servismasuk.faktur', 'left')
            ->join('kategori', 'kategori.idkategori = detail_servismasuk.detkdkategori', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = servismasuk.kdplgservis', 'left')
            ->where('servismasuk.faktur', $faktur)
            ->get()
            ->getResultArray();

        return $result;
    }

    private function getNamaBulan1($bulan)
    {
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        return $namaBulan[$bulan] ?? 'Bulan Tidak Valid';
    }

    public function laporanpemakaiansparepart()
    {
        return view('/laporan/viewlaporanpemakaiansparepart');
    }

    public function cetak_pemakaian_sparepart_periode()
    {
        // Cek apakah form sudah disubmit
        if ($this->request->getMethod() == 'post') {
            $jenisLaporan = $this->request->getPost('jenis_laporan');
            $faktur = $this->request->getPost('faktur');
            $tanggalMulai = $this->request->getPost('tanggal_mulai');
            $tanggalSelesai = $this->request->getPost('tanggal_selesai');
            $bulan = $this->request->getPost('bulan');
            $tahun = $this->request->getPost('tahun');

            // Validasi input dasar
            $validation = \Config\Services::validation();

            // Validasi berdasarkan jenis laporan
            switch ($jenisLaporan) {
                case 'faktur':
                    $validation->setRules([
                        'faktur' => 'required'
                    ]);
                    break;
                case 'tanggal':
                    $validation->setRules([
                        'tanggal_mulai' => 'required|valid_date',
                        'tanggal_selesai' => 'required|valid_date'
                    ]);
                    break;
                case 'bulan':
                    $validation->setRules([
                        'bulan' => 'required|integer|greater_than[0]|less_than[13]',
                        'tahun' => 'required|integer|greater_than[1900]'
                    ]);
                    break;
                case 'tahun':
                    $validation->setRules([
                        'tahun' => 'required|integer|greater_than[1900]'
                    ]);
                    break;
                case 'paling_sering':
                case 'paling_sedikit':
                    // No validation needed for analysis reports
                    break;
            }

            if (in_array($jenisLaporan, ['faktur', 'tanggal', 'bulan', 'tahun']) && !$validation->run($this->request->getPost())) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }

            // Buat nama bulan dalam bahasa Indonesia
            $bulanIndo = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ];

            $db = \Config\Database::connect();
            $datalaporan = [];
            $judulLaporan = '';
            $totalItem = 0;
            $totalJumlah = 0;

            switch ($jenisLaporan) {
                case 'faktur':
                    $datalaporan = $this->getLaporanByFaktur3($db, $faktur);
                    $judulLaporan = "Laporan Pemakaian Sparepart - Faktur: $faktur";
                    break;

                case 'tanggal':
                    $datalaporan = $this->getLaporanByTanggal3($db, $tanggalMulai, $tanggalSelesai);
                    $judulLaporan = "Laporan Pemakaian Sparepart - Periode: " .
                        date('d M Y', strtotime($tanggalMulai)) . " s/d " .
                        date('d M Y', strtotime($tanggalSelesai));
                    break;

                case 'bulan':
                    $datalaporan = $this->getLaporanByBulan3($db, $bulan, $tahun);
                    $judulLaporan = "Laporan Pemakaian Sparepart - " . $bulanIndo[$bulan] . " $tahun";
                    break;

                case 'tahun':
                    $datalaporan = $this->getLaporanByTahun3($db, $tahun);
                    $judulLaporan = "Laporan Pemakaian Sparepart - Tahun $tahun (Dikelompokkan per Bulan)";
                    break;

                case 'paling_sering':
                    $datalaporan = $this->getLaporanPalingSering($db);
                    $judulLaporan = "Laporan Sparepart Paling Sering Digunakan";
                    break;

                case 'paling_sedikit':
                    $datalaporan = $this->getLaporanPalingSedikit($db);
                    $judulLaporan = "Laporan Sparepart Paling Sedikit Digunakan";
                    break;

                default:
                    return redirect()->back()->with('error', 'Jenis laporan tidak valid');
            }

            $totalItem = count($datalaporan);

            // Hitung total jumlah berdasarkan jenis laporan
            if (in_array($jenisLaporan, ['paling_sering', 'paling_sedikit'])) {
                // Untuk laporan analisis
                foreach ($datalaporan as $item) {
                    $totalJumlah += $item['total_digunakan'];
                }
            } else {
                // Untuk laporan detail lainnya
                foreach ($datalaporan as $item) {
                    if (isset($item['detjml'])) {
                        $totalJumlah += $item['detjml'];
                    }
                }
            }

            $data = [
                'datalaporan' => $datalaporan,
                'jenisLaporan' => $jenisLaporan,
                'judulLaporan' => $judulLaporan,
                'faktur' => $faktur,
                'tanggalMulai' => $tanggalMulai,
                'tanggalSelesai' => $tanggalSelesai,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'bulanNama' => isset($bulanIndo[$bulan]) ? $bulanIndo[$bulan] : '',
                'totalItem' => $totalItem,
                'totalJumlah' => $totalJumlah,
                'bulanIndo' => $bulanIndo
            ];

            return view('/laporan/viewlaporanpemakaiansparepart', $data);
        }

        return redirect()->to('/laporan/cetak-pemakaian-sparepart-periode');
    }

    private function getLaporanByFaktur3($db, $faktur)
    {
        $builder = $db->table('transaksi');
        $builder->select('transaksi.idtransaksi as detfaktur, tgltransaksi AS tanggalpemakaian, detsprkode, sprnama, kategori.namakategori, detjml');
        $builder->join('detail_transaksi', 'transaksi.idtransaksi = detail_transaksi.detfaktur');
        $builder->join('sparepart', 'detsprkode = sprkode');
        $builder->join('kategori', 'sprkatid = idkategori');
        $builder->where('transaksi.idtransaksi', $faktur);
        $builder->orderBy('tgltransaksi', 'DESC');
        return $builder->get()->getResultArray();
    }

    private function getLaporanByTanggal3($db, $tanggalMulai, $tanggalSelesai)
    {
        $builder = $db->table('transaksi');
        $builder->select('
        tgltransaksi AS tanggalpemakaian,
        detsprkode,
        sprnama,
        kategori.namakategori,
        SUM(detjml) AS detjml
    ');
        $builder->join('detail_transaksi', 'transaksi.idtransaksi = detail_transaksi.detfaktur');
        $builder->join('sparepart', 'detsprkode = sprkode');
        $builder->join('kategori', 'sprkatid = idkategori');
        $builder->where('DATE(tgltransaksi) >=', $tanggalMulai);
        $builder->where('DATE(tgltransaksi) <=', $tanggalSelesai);
        $builder->groupBy(['tgltransaksi', 'detsprkode']);
        $builder->orderBy('tgltransaksi', 'ASC');
        $builder->orderBy('sprnama', 'ASC');

        return $builder->get()->getResultArray();
    }

    // PERBAIKAN: Fungsi getLaporanByBulan - pastikan menggunakan format yang benar
    private function getLaporanByBulan3($db, $bulan, $tahun)
    {
        $builder = $db->table('transaksi');
        $builder->select('
        tgltransaksi AS tanggalpemakaian,
        detsprkode,
        sprnama,
        kategori.namakategori,
        SUM(detjml) AS detjml
    ');
        $builder->join('detail_transaksi', 'transaksi.idtransaksi = detail_transaksi.detfaktur');
        $builder->join('sparepart', 'detsprkode = sprkode');
        $builder->join('kategori', 'sprkatid = idkategori');

        // Filter berdasarkan bulan dan tahun
        $builder->where('MONTH(tgltransaksi)', intval($bulan));
        $builder->where('YEAR(tgltransaksi)', intval($tahun));

        // Group by berdasarkan tanggal dan kode sparepart
        $builder->groupBy(['tgltransaksi', 'detsprkode']);

        // Urutkan hasil
        $builder->orderBy('tgltransaksi', 'ASC');
        $builder->orderBy('sprnama', 'ASC');

        $result = $builder->get()->getResultArray();

        // Debug log (opsional)
        log_message('info', 'Query Bulan (Grouped): ' . $builder->getCompiledSelect());
        log_message('info', 'Bulan: ' . $bulan . ', Tahun: ' . $tahun);
        log_message('info', 'Result count: ' . count($result));

        return $result;
    }


    private function getLaporanByTahun3($db, $tahun)
    {
        $sql = "
    SELECT
        MONTH(tanggalpemakaian) AS bulan_num,
        MAX(MONTHNAME(tanggalpemakaian)) AS nama_bulan,
        COUNT(*) AS total_transaksi,
        SUM(detjml) AS detjml,
        GROUP_CONCAT(
            CONCAT(detsprkode, '|', sprnama, '|', tanggalpemakaian, '|', detjml, '|', idtransaksi)
            SEPARATOR '||'
        ) AS sparepart_details
    FROM (
        SELECT
            MAX(transaksi.idtransaksi) AS idtransaksi,
            DATE(tgltransaksi) AS tanggalpemakaian,
            detsprkode,
            sprnama,
            SUM(detjml) AS detjml
        FROM transaksi
        JOIN detail_transaksi ON transaksi.idtransaksi = detail_transaksi.detfaktur
        JOIN sparepart ON detsprkode = sprkode
        JOIN kategori ON sprkatid = idkategori
        WHERE YEAR(tgltransaksi) = ?
        GROUP BY DATE(tgltransaksi), detsprkode
    ) AS grouped_sparepart
    GROUP BY bulan_num
    ORDER BY bulan_num ASC
    ";

        $query = $db->query($sql, [$tahun]);
        $result = $query->getResultArray();

        // Format hasil akhir untuk view
        $formattedResult = [];
        foreach ($result as $row) {
            $sparepartDetails = [];
            if (!empty($row['sparepart_details'])) {
                $details = explode('||', $row['sparepart_details']);
                foreach ($details as $detail) {
                    $parts = explode('|', $detail);
                    if (count($parts) >= 5) {
                        $sparepartDetails[] = [
                            'kode' => $parts[0],
                            'nama' => $parts[1],
                            'tanggal' => $parts[2], // Format: YYYY-MM-DD
                            'jumlah' => (int) $parts[3],
                            'idtransaksi' => $parts[4]
                        ];
                    }
                }
            }

            $formattedResult[] = [
                'detfaktur' => 'BULAN-' . sprintf('%02d', $row['bulan_num']),
                'tanggalpemakaian' => $tahun . '-' . sprintf('%02d', $row['bulan_num']) . '-01',
                'detsprkode' => '', // Kompatibilitas
                'sprnama' => '',   // Kompatibilitas
                'namakategori' => 'Ringkasan Bulanan',
                'detjml' => $row['detjml'],
                'bulan_num' => $row['bulan_num'],
                'nama_bulan' => $row['nama_bulan'],
                'total_transaksi' => $row['total_transaksi'],
                'sparepart_details' => $sparepartDetails
            ];
        }

        return $formattedResult;
    }



    private function getLaporanPalingSering($db)
    {
        $builder = $db->table('detail_transaksi');
        $builder->select('
        detail_transaksi.detsprkode, 
        sparepart.sprnama, 
        kategori.namakategori, 
        SUM(detail_transaksi.detjml) as total_digunakan, 
        COUNT(DISTINCT detail_transaksi.detfaktur) as frekuensi_penggunaan
    ');
        $builder->join('sparepart', 'detail_transaksi.detsprkode = sparepart.sprkode', 'left');
        $builder->join('kategori', 'sparepart.sprkatid = kategori.idkategori', 'left');
        $builder->groupBy('detail_transaksi.detsprkode, sparepart.sprnama, kategori.namakategori');
        $builder->having('total_digunakan >', 0); // Hanya tampilkan yang pernah digunakan
        $builder->orderBy('total_digunakan', 'DESC');
        $builder->orderBy('frekuensi_penggunaan', 'DESC');

        $result = $builder->get()->getResultArray();

        // Debug log
        log_message('info', 'Query Paling Sering: ' . $builder->getCompiledSelect());
        log_message('info', 'Result count: ' . count($result));

        return $result;
    }

    // Method untuk laporan paling sedikit (tanpa limit)
    private function getLaporanPalingSedikit($db)
    {
        $builder = $db->table('detail_transaksi');
        $builder->select('
        detail_transaksi.detsprkode, 
        sparepart.sprnama, 
        kategori.namakategori, 
        SUM(detail_transaksi.detjml) as total_digunakan, 
        COUNT(DISTINCT detail_transaksi.detfaktur) as frekuensi_penggunaan
    ');
        $builder->join('sparepart', 'detail_transaksi.detsprkode = sparepart.sprkode', 'left');
        $builder->join('kategori', 'sparepart.sprkatid = kategori.idkategori', 'left');
        $builder->groupBy('detail_transaksi.detsprkode, sparepart.sprnama, kategori.namakategori');
        $builder->having('total_digunakan >', 0); // Hanya tampilkan yang pernah digunakan
        $builder->orderBy('total_digunakan', 'ASC');
        $builder->orderBy('frekuensi_penggunaan', 'ASC');

        $result = $builder->get()->getResultArray();

        // Debug log
        log_message('info', 'Query Paling Sedikit: ' . $builder->getCompiledSelect());
        log_message('info', 'Result count: ' . count($result));

        return $result;
    }

    public function cetak_pemakaian_sparepart()
    {
        return view('/laporan/viewlaporanpemakaiansparepart');
    }
}