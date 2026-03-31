<?php

namespace App\Controllers;

use App\Models\Modelpengembalian;
use App\Models\Modelservismasuk;
use App\Models\Modeltransaksi;

class Pengembalian extends BaseController
{
    public function index()
    {
        $modelTransaksi = new Modeltransaksi(); // Sesuaikan nama model transaksi
        $data = [
            'idkembali' => 'KMB' . date('YmdHis'), // Contoh: KMB20250528152330
            'transaksiservis' => $modelTransaksi->findAll(),
            'cari' => '',
            'tampildata' => [],
            'pager' => null,
            'nohalaman' => 1,
            'totaldata' => 0
        ];
        return view('pengembalian/addpengembalian', $data);
    }

    public function data()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_fakturpengembalian', $cari);
            return redirect()->to('/pengembalian/data');
        } else {
            $cari = session()->get('cari_fakturpengembalian');
        }

        $modelTransaksi = new Modelpengembalian();
        $modelTransaksi->tampildata_cari1($cari); // ini menyetel kondisi query

        $dataSparepartMasuk = $modelTransaksi->paginate(10, 'pengembalian');
        $totaldata = $modelTransaksi->countAllResults(false);

        // ✅ Generate faktur otomatis
        $db = \Config\Database::connect();
        $lastFaktur = $db->query("SELECT idkembali FROM pengembalian ORDER BY idkembali DESC LIMIT 1")->getRow();

        if ($lastFaktur) {
            $nomor = (int) substr($lastFaktur->idkembali, 3) + 1;
        } else {
            $nomor = 1;
        }

        $idkembali = 'KMB' . str_pad($nomor, 5, '0', STR_PAD_LEFT);

        $nohalaman = $this->request->getVar('page_pengembalian') ?? 1;

        $data = [
            'tampildata' => $dataSparepartMasuk,
            'pager' => $modelTransaksi->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari,
            'idkembali' => $idkembali, // ✅ kirim ke view
        ];

        return view('pengembalian/getpengembalian', $data);
    }


    public function cariDataTransaksi()
    {
        if ($this->request->isAJAX()) {
            $json = [
                'data' => view('pengembalian/modalcaritransaksi')
            ];

            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }
    public function detailCariTransaksi()
    {
        if ($this->request->isAJAX()) {
            $cari = $this->request->getPost('cari');

            $modelPengembalian = new Modelpengembalian();
            $data = $modelPengembalian->tampildata_cari($cari)->getResultArray();


            $json = [
                'data' => view('pengembalian/detaildatatransaksi', [
                    'tampildata' => $data,

                ])
            ];

            return $this->response->setJSON($json); // lebih aman daripada echo json_encode
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function simpan()
    {
        if ($this->request->isAJAX()) {
            $idkembali = $this->request->getPost('idkembali');
            $kdtransaksi = $this->request->getPost('kdtransaksi');
            $kdfaktur = $this->request->getPost('kdfaktur');
            $tglkembali = $this->request->getPost('tglkembali');

            $validation = \Config\Services::validation();
            $valid = $this->validate([
                'idkembali' => 'required',
                'kdtransaksi' => 'required',
                'tglkembali' => 'required|valid_date',
            ]);

            if (!$valid) {
                $json = [
                    'error' => $validation->getErrors()
                ];
            } else {
                $model = new Modelpengembalian();
                $model->insert([
                    'idkembali' => $idkembali,
                    'tglkembali' => $tglkembali,
                    'kdkmbtrs' => $kdtransaksi
                ]);

                // Optional: ubah status servis menjadi "Diambil" atau sejenis
                $db = \Config\Database::connect();
                $db->table('servismasuk')
                    ->where('faktur', $kdfaktur)
                    ->update(['status' => 'Sudah diambil (sudah dibayar)']);

                $json = [
                    'sukses' => 'Data pengembalian berhasil disimpan.'
                ];
            }

            echo json_encode($json);
        } else {
            exit('Akses tidak diizinkan');
        }
    }
    public function delete($id)
    {
        if ($this->request->isAJAX()) {
            $modelPengembalian = new Modelpengembalian();
            $modelTransaksi = new Modeltransaksi(); // Buat model ini jika belum ada
            $modelServisMasuk = new Modelservismasuk();

            // Ambil data pengembalian
            $dataPengembalian = $modelPengembalian->find($id);
            if ($dataPengembalian) {
                $idtransaksi = $dataPengembalian['kdkmbtrs'];

                // Ambil data transaksi untuk dapatkan fmasuktrs (faktur dari servismasuk)
                $dataTransaksi = $modelTransaksi->find($idtransaksi);
                if ($dataTransaksi) {
                    $fakturServis = $dataTransaksi['fmasuktrs'];

                    // Update status di tabel servismasuk
                    $modelServisMasuk->update($fakturServis, ['status' => 'Selesai, siap diambil']);

                    // Hapus data pengembalian
                    $modelPengembalian->delete($id);

                    return $this->response->setJSON(['sukses' => 'Data pengembalian berhasil dihapus dan status diperbarui.']);
                } else {
                    return $this->response->setJSON(['error' => 'Transaksi tidak ditemukan.']);
                }
            } else {
                return $this->response->setJSON(['error' => 'Data pengembalian tidak ditemukan.']);
            }
        } else {
            exit('Akses tidak diizinkan');
        }
    }




}