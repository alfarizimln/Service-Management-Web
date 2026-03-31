<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelsparepart;
use App\Models\Modelsparepartmasuk;
use App\Models\Modeldetailsparepartmasuk;
use App\Models\Modeldetailtransaksi;
use App\Models\Modeljenis;
use App\Models\Modelservismasuk;
use App\Models\Modeltemptransaksi;
use App\Models\Modeltransaksi;
use Dompdf\Dompdf;
use Dompdf\Options;

class Transaksi extends BaseController
{

    public function __construct()
    {
        $this->modelTransaksi = new Modeltransaksi();
        $this->modelDetail = new Modeldetailtransaksi();
    }
    public function index()
    {
        $fakturbaru = $this->generateFakturTransaksi();

        return view('transaksi/addtransaksi', [
            'fakturbaru' => $fakturbaru
        ]);
    }


    private function generateFakturTransaksi()
    {
        $tanggal = date('Ymd');
        $db = \Config\Database::connect();

        // Ambil nomor urut terakhir dari transaksi hari ini
        $query = $db->query("SELECT MAX(CAST(SUBSTRING(idtransaksi, 13, 3) AS UNSIGNED)) AS no_urut 
                             FROM transaksi 
                             WHERE SUBSTRING(idtransaksi, 4, 8) = ?", [$tanggal]);

        $hasil = $query->getRow();
        $urutTerakhir = $hasil->no_urut ?? 0;
        $urutBaru = str_pad($urutTerakhir + 1, 3, '0', STR_PAD_LEFT);

        return 'TRX' . $tanggal . '-' . $urutBaru;
    }



    public function dataTemp()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');

            $modelTemp = new Modeltemptransaksi();
            $data = [
                'datatemp' => $modelTemp->tampilDataTemp($faktur)
            ];

            $json = [
                'data' => view('transaksi/datatemp', $data)
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function ambilDataSparepart()
    {
        if ($this->request->isAJAX()) {
            $kodesparepart = $this->request->getPost('kodesparepart');

            $modeSparepart = new Modelsparepart();
            $ambilData = $modeSparepart->find($kodesparepart);

            if ($ambilData == NULL) {
                $json = [
                    'error' => 'Data Sparepart tidak ditemukan'
                ];
            } else {
                $data = [
                    'namasparepart' => $ambilData['sprnama'],
                    'hargajual' => $ambilData['sprharga'],
                ];

                $json = [
                    'sukses' => $data
                ];
            }
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function ambilDataJenis()
    {
        if ($this->request->isAJAX()) {
            $kodejenis = $this->request->getPost('kodejenis');

            $modeJenis = new Modeljenis();
            $ambilData = $modeJenis->find($kodejenis);

            if ($ambilData == NULL) {
                $json = [
                    'error' => 'Data Jenis Servis tidak ditemukan'
                ];
            } else {
                $data = [
                    'namajenis' => $ambilData['jenisnama'],
                    'biaya' => $ambilData['jenisharga'],
                ];

                $json = [
                    'sukses' => $data
                ];
            }
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function ambilDataServis()
    {
        if ($this->request->isAJAX()) {
            $kodeservis = $this->request->getPost('kodeservis');

            $modelservis = new Modelservismasuk();
            $ambilData = $modelservis->find($kodeservis);

            if ($ambilData == NULL) {
                $json = [
                    'error' => 'Data Servis Masuk tidak ditemukan'
                ];
            } else {
                $data = [
                    'namaservis' => $ambilData['faktur']
                ];

                $json = [
                    'sukses' => $data
                ];
            }
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function simpanTemp()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $hargajual = $this->request->getPost('hargajual');
            $kodesparepart = $this->request->getPost('kodesparepart');
            $kodejenis = $this->request->getPost('kodejenis');
            $jumlah = $this->request->getPost('jumlah');
            $biaya = $this->request->getPost('biaya');

            $modelTempTransaksi = new Modeltemptransaksi();

            $modelTempTransaksi->insert([
                'detfaktur' => $faktur,
                'detsprkode' => $kodesparepart ?: null, // <-- ini penting!
                'detjeniskode' => $kodejenis,     // pastikan juga aman
                'dethargajual' => $hargajual ?: 0,
                'detbiaya' => $biaya ?: 0,
                'detjml' => $jumlah ?: 0,
                'detsubtotal' => intval($jumlah) * intval($hargajual) + intval($biaya)
            ]);


            $json = [
                'sukses' => 'Item Berhasil ditambahkan'
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function hapus()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');

            $modelTempTransaksi = new Modeltemptransaksi();
            $modelTempTransaksi->delete($id);

            $json = [
                'sukses' => 'Item Berhasil Dihapus'
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function cariDataSparepart()
    {
        if ($this->request->isAJAX()) {
            $json = [
                'data' => view('transaksi/modalcarisparepart')
            ];

            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function cariDataJenis()
    {
        if ($this->request->isAJAX()) {
            $json = [
                'data' => view('transaksi/modalcarijenis')
            ];

            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function cariDataServis()
    {
        if ($this->request->isAJAX()) {
            $json = [
                'data' => view('transaksi/modalcariservismasuk')
            ];

            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function detailCariSparepart()
    {
        if ($this->request->isAJAX()) {
            $cari = $this->request->getPost('cari');

            $modelsparepart = new Modelsparepart();
            $data = $modelsparepart->tampildata_cari($cari)->get();

            if ($data != null) {
                $json = [
                    'data' => view('transaksi/detaildatasparepart', [
                        'tampildata' => $data
                    ])
                ];

                echo json_encode($json);
            }
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function detailCariJenis()
    {
        if ($this->request->isAJAX()) {
            $cari = $this->request->getPost('cari');

            $modelJenis = new Modeljenis();
            $data = $modelJenis->tampildata_cari($cari)->get();

            if ($data != null) {
                $json = [
                    'data' => view('transaksi/detaildatajenis', [
                        'tampildata' => $data
                    ])
                ];

                echo json_encode($json);
            }
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function detailCariServismasuk()
    {
        if ($this->request->isAJAX()) {
            $cari = $this->request->getPost('cari');

            $modelServismasuk = new Modelservismasuk();
            $data = $modelServismasuk->tampildata_cari1($cari)->get();

            if ($data != null) {
                $json = [
                    'data' => view('transaksi/detaildataservis', [
                        'tampildata' => $data
                    ])
                ];

                echo json_encode($json);
            }
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function simpanTransaksi()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $kodeservis = $this->request->getPost('kodeservis');
            $tgltransaksi = $this->request->getPost('tgltransaksi');

            $modelTemp = new Modeltemptransaksi();
            $dataTemp = $modelTemp->getWhere(['detfaktur' => $faktur]);

            if ($dataTemp->getNumRows() == 0) {
                $json = [
                    'error' => 'Data Item untuk faktur ini belum ada'
                ];
            } else {
                // Simpan ke tabel transaksi
                $modelTransaksi = new Modeltransaksi();
                $totalHarga = 0;

                foreach ($dataTemp->getResultArray() as $total):
                    $totalHarga += intval($total['detsubtotal']);
                endforeach;

                $modelTransaksi->insert([
                    'idtransaksi' => $faktur,
                    'fmasuktrs' => $kodeservis,
                    'tgltransaksi' => $tgltransaksi,
                    'totalharga' => $totalHarga
                ]);

                // Simpan ke tabel detail_transaksi
                $modelDetailTransaksi = new Modeldetailtransaksi();

                foreach ($dataTemp->getResultArray() as $row):
                    $modelDetailTransaksi->insert([
                        'detfaktur' => $row['detfaktur'],
                        'detsprkode' => $row['detsprkode'] ?? null,
                        'detjeniskode' => (!empty($row['detjeniskode'])) ? $row['detjeniskode'] : null,
                        'dethargajual' => $row['dethargajual'] ?? 0,
                        'detbiaya' => $row['detbiaya'] ?? 0,
                        'detjml' => $row['detjml'] ?? 0,
                        'detsubtotal' => $row['detsubtotal'] ?? 0,
                    ]);

                endforeach;

                // Hapus data di tabel temporary berdasarkan faktur
                $modelTemp->emptyTable();

                $json = [
                    'sukses' => 'Transaksi berhasil disimpan'
                ];
            }

            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function data()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_faktur', $cari);
            redirect()->to('/transaksi/data');
        } else {
            $cari = session()->get('cari_fakturtransaksi');
        }

        $modelTransaksi = new Modeltransaksi();
        $modelTransaksi->tampildata_cari($cari); // ini menyetel kondisi query

        $dataSparepartMasuk = $modelTransaksi->paginate(10, 'transaksi');
        $totaldata = $modelTransaksi->countAllResults(false);


        $nohalaman = $this->request->getVar('page_transaksi') ? $this->request->getVar('page_transaksi') : 1;
        $data = [
            'tampildata' => $dataSparepartMasuk,
            'pager' => $modelTransaksi->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('transaksi/gettransaksi', $data);
    }

    public function detailItem()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $modelDetail = new Modeldetailtransaksi();

            $data = [
                'tampildatadetail' => $modelDetail->dataDetailTransaksi($faktur),
                'dataperangkat' => $modelDetail->dataPerangkatDetail($faktur)
            ];

            $json = [
                'data' => view('transaksi/modaldetailitem', $data)
            ];
            echo json_encode($json);
        }
    }

    public function detailItem1()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $modelDetail = new Modeldetailtransaksi();

            $data = [
                'tampildatadetail' => $modelDetail->dataDetailTransaksi($faktur),
                'dataperangkat' => $modelDetail->dataPerangkatDetail($faktur)
            ];

            $json = [
                'data' => view('pengembalian/modaldetailitem', $data)
            ];
            echo json_encode($json);
        }
    }

    public function printTransaksi($faktur)
    {
        $model = new Modeldetailtransaksi();

        // ambil data
        $tampildatadetail = $model->dataDetailTransaksi($faktur);
        $dataperangkat = $model->dataPerangkatDetail($faktur);

        // jika faktur tidak ditemukan
        if (!$tampildatadetail) {
            return redirect()
                ->to('/transaksi')
                ->with('error', 'Data tidak ditemukan.');
        }

        /* === 1. Render view khusus PDF ke HTML string === */
        //   👉 buat view baru: app/Views/transaksi/printtransaksi_pdf.php
        $html = view('transaksi/printtransaksi_pdf', [
            'header' => $tampildatadetail[0],   // baris header
            'tampildatadetail' => $tampildatadetail,      // detail servis/sparepart
            'dataperangkat' => $dataperangkat          // data perangkat
        ]);

        /* === 2. Konfigurasi Dompdf & render === */
        $options = new Options();
        $options->set('isRemoteEnabled', true); // jika ada logo eksternal
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');     // ubah ke 'landscape' jika perlu
        $dompdf->render();

        /* === 3. Kirim PDF ke browser === */
        $dompdf->stream(
            'Transaksi_' . $faktur . '_' . date('Ymd_His') . '.pdf',
            ['Attachment' => true]   // true: download, false: preview
        );
    }



    // Perbaikan controller ubahStatus
    // Controller dengan status lebih lengkap
    public function ubahStatus()
    {
        if ($this->request->isAJAX()) {
            $fmasuktrs = $this->request->getPost('fmasuktrs');
            $status = $this->request->getPost('status');

            $modelServismasuk = new Modelservismasuk();

            // Tentukan status yang sesuai berdasarkan nilai input
            $statusServis = '';
            switch ($status) {
                case 'proses':
                    $statusServis = 'Sedang diproses';
                    break;
                case 'selesai':
                    $statusServis = 'Selesai, siap diambil';
                    break;
                case 'diambil':
                    $statusServis = 'Sudah diambil (sudah dibayar)';
                    break;
                default:
                    $statusServis = $status;
                    break;
            }

            // Update status di tabel servismasuk
            if ($modelServismasuk->update($fmasuktrs, ['status' => $statusServis])) {
                $json = [
                    'sukses' => 'Status berhasil diubah menjadi ' . $statusServis
                ];
            } else {
                $json = [
                    'error' => 'Gagal mengubah status'
                ];
            }

            echo json_encode($json);
        } else {
            exit('Tidak bisa dipanggil langsung');
        }
    }


    public function edit($faktur)
    {
        $modelSparepartMasuk = new Modeltransaksi();


        $cekFaktur = $modelSparepartMasuk->cekFaktur($faktur);

        if ($cekFaktur->getNumRows() > 0) {
            $row = $cekFaktur->getRowArray();

            $data = [
                'nofaktur' => $row['idtransaksi'],
                'fmasuktrs' => $row['fmasuktrs'],
                'tgltransaksi' => $row['tgltransaksi'],
                'totalharga' => number_format($row['totalharga'], 0, ",", "."),

            ];
            return view('transaksi/edittransaksi', $data);

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function dataDetail()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');

            $modelDetail = new Modeldetailtransaksi();

            $data = [
                'datadetail' => $modelDetail->dataDetail($faktur),

            ];

            $totalHargaFaktur = number_format($modelDetail->ambilTotalHarga($faktur), 0, ",", ".");

            $json = [
                'data' => view('transaksi/datadetail', $data),
                'totalharga' => $totalHargaFaktur
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function editItem()
    {
        if ($this->request->isAJAX()) {
            $iddetail = $this->request->getPost('iddetail');

            $modelDetail = new Modeldetailtransaksi();
            $ambilData = $modelDetail->ambilDetailBerdasarkanId($iddetail);

            if ($ambilData->getNumRows() > 0) {
                $row = $ambilData->getRowArray();

                $data = [
                    'kodesparepart' => $row['detsprkode'] ?? '',
                    'namasparepart' => $row['sprnama'] ?? '',
                    'hargajual' => $row['dethargajual'] ?? 0,
                    'hargamasuk' => $row['dethargamasuk'] ?? 0,
                    'jumlah' => $row['detjml'] ?? 0,
                    // Tambahkan data jenis servis
                    'kodejenis' => $row['detjeniskode'] ?? '',
                    'namajenis' => $row['jenisnama'] ?? '',
                    'biaya' => $row['detbiaya'] ?? 0
                ];

                $json = [
                    'sukses' => $data
                ];
            } else {
                $json = [
                    'error' => 'Data tidak ditemukan'
                ];
            }

            echo json_encode($json);
        }
    }

    public function simpanDetail()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $hargajual = $this->request->getPost('hargajual');
            $kodesparepart = $this->request->getPost('kodesparepart');
            $kodejenis = $this->request->getPost('kodejenis');
            $jumlah = $this->request->getPost('jumlah');
            $biaya = $this->request->getPost('biaya');

            $modelDetail = new Modeldetailtransaksi();

            $modelSparepartMasuk = new Modeltransaksi();

            $modelDetail->insert([
                'detfaktur' => $faktur,
                'detsprkode' => $kodesparepart ?: null, // <-- ini penting!
                'detjeniskode' => $kodejenis,     // pastikan juga aman
                'dethargajual' => $hargajual ?: 0,
                'detbiaya' => $biaya ?: 0,
                'detjml' => $jumlah ?: 0,
                'detsubtotal' => intval($jumlah) * intval($hargajual) + intval($biaya)
            ]);

            $ambilTotalHarga = $modelDetail->ambilTotalHarga($faktur);

            $modelSparepartMasuk->update($faktur, [
                'totalharga' => $ambilTotalHarga
            ]);

            $json = [
                'sukses' => 'Item Berhasil ditambahkan'
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function updateItem()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $hargajual = $this->request->getPost('hargajual');
            $kodesparepart = $this->request->getPost('kodesparepart');
            $kodejenis = $this->request->getPost('kodejenis');
            $jumlah = $this->request->getPost('jumlah');
            $biaya = $this->request->getPost('biaya');
            $iddetail = $this->request->getPost('iddetail');

            $modelDetail = new Modeldetailtransaksi();
            $modelSparepartMasuk = new Modeltransaksi();

            $modelDetail->update($iddetail, [
                'detfaktur' => $faktur,
                'detsprkode' => $kodesparepart ?: null, // <-- ini penting!
                'detjeniskode' => $kodejenis,     // pastikan juga aman
                'dethargajual' => $hargajual ?: 0,
                'detbiaya' => $biaya ?: 0,
                'detjml' => $jumlah ?: 0,
                'detsubtotal' => intval($jumlah) * intval($hargajual) + intval($biaya)
            ]);

            $ambilTotalHarga = $modelDetail->ambilTotalHarga($faktur);

            $modelSparepartMasuk->update($faktur, [
                'totalharga' => $ambilTotalHarga
            ]);

            $json = [
                'sukses' => 'Item Berhasil Diupdate'
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function hapusItemDetail()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $faktur = $this->request->getPost('faktur');

            $modelDetail = new Modeldetailtransaksi();
            $modelSparepartMasuk = new Modeltransaksi();

            $modelDetail->delete($id);

            $ambilTotalHarga = $modelDetail->ambilTotalHarga($faktur);

            $modelSparepartMasuk->update($faktur, [
                'totalharga' => $ambilTotalHarga
            ]);


            $json = [
                'sukses' => 'Item Berhasil Dihapus'
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function hapusTransaksi()
    {
        $db = \Config\Database::connect();
        $faktur = $db->table('transaksi')
            ->select('idtransaksi')
            ->where('SHA1(idtransaksi)', $this->request->getPost('idtransaksi'))
            ->get()
            ->getRowArray()['idtransaksi'] ?? null;

        if (!$faktur) {
            return $this->response->setJSON(['error' => 'Faktur tidak ditemukan!']);
        }

        $db->table('detail_transaksi')->where('detfaktur', $faktur)->delete();
        $db->table('transaksi')->where('idtransaksi', $faktur)->delete();

        return $this->response->setJSON(['sukses' => 'Data Transaksi Berhasil Dihapus']);
    }

    public function kirimWaSelesai($idtransaksi)
    {
        /* --- header & nomor HP --- */
        $header = $this->modelTransaksi->getFakturHeader($idtransaksi);
        if (!$header) {
            return redirect()->back()->with('error', 'Data transaksi tidak ditemukan');
        }

        $perangkat = $this->modelDetail->dataPerangkatDetail($idtransaksi);
        $detail = $this->modelDetail->dataDetailTransaksi($idtransaksi);

        /* --- normalisasi nomor --- */
        $noWa = preg_replace('/\D/', '', $header['nohp_pelanggan'] ?? '');
        if (substr($noWa, 0, 1) === '0') {
            $noWa = '62' . substr($noWa, 1);
        }
        if ($noWa === '') {
            return redirect()->back()->with('error', 'Nomor WhatsApp pelanggan kosong');
        }

        /* --- pengaturan toko --- */
        $store = 'DIFO.COM Service';
        $alamat = 'Jl. Singgalang 1 No.2A Gunung Pangilun, Padang';   // ganti sesuai toko
        $jam = 'Senin-Sabtu 10.00 - 22.00';
        $hotline = '0895-3193-4568';                  // nomor resmi

        /* --- pesan --- */
        $pesan = "*$store*\n";
        $pesan .= "_Notifikasi Servis Selesai_\n";
        $pesan .= "--------------------------------\n";
        $pesan .= "Halo *{$header['nama_pelanggan']}*,\n";
        $pesan .= "Perangkat Anda dengan faktur *{$header['idtransaksi']}* telah *SELESAI* diperbaiki dan *SIAP DIAMBIL*.\n\n";

        $pesan .= "*Tanggal Masuk*: " . date('d-m-Y', strtotime($header['tglservismasuk'])) . "\n\n";

        /* --- perangkat --- */
        $pesan .= "*Detail Perangkat*:\n";
        foreach ($perangkat as $i => $p) {
            $idx = $i + 1;
            $pesan .= "{$idx}. {$p['detnamaperangkat']} ({$p['namakategori']})\n";
            $pesan .= "   Kendala : {$p['detkendala']}\n";
        }

        /* --- rincian biaya --- */
        $pesan .= "\n*Rincian Biaya*:\n";
        foreach ($detail as $i => $d) {
            $idx = $i + 1;
            $sp = $d['sprnama'] ?: '-';
            $pesan .= "{$idx}. {$d['jenisnama']} / {$sp} x{$d['detjml']} = Rp "
                . number_format($d['detsubtotal'], 0, ',', '.') . "\n";
        }

        $pesan .= "\n*Total Tagihan* : Rp " . number_format($header['totalharga'], 0, ',', '.') . "\n";

        /* --- info toko & disclaimer --- */
        $pesan .= "\n*Alamat Toko*    : $alamat\n";
        $pesan .= "*Jam Operasional*: $jam\n\n";

        $pesan .= "Silakan datang & tunjukkan faktur atau nama Anda pada Admin.\n";
        $pesan .= "--------------------------------\n";
        $pesan .= "_Pesan otomatis dari nomor resmi $store ($hotline)._\n";
        $pesan .= "Jika Anda merasa tidak pernah melakukan servis, abaikan pesan ini.";

        /* --- redirect --- */
        return redirect()->to('https://wa.me/' . $noWa . '?text=' . urlencode($pesan));
    }

}

