<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelsparepart;
use App\Models\Modeltempsparepartmasuk;
use App\Models\Modelsparepartmasuk;
use App\Models\Modeldetailsparepartmasuk;

class Sparepartmasuk extends BaseController
{
    public function index()
    {
        // Koneksi ke database
        $db = \Config\Database::connect();

        // Ambil faktur terakhir dari tabel sparepartmasuk
        $lastFaktur = $db->query("SELECT faktur FROM sparepartmasuk ORDER BY faktur DESC LIMIT 1")->getRow();

        if ($lastFaktur) {
            // Ambil nomor urut, misalnya dari 'SPM00012' ambil 12 lalu +1
            $nomor = (int) substr($lastFaktur->faktur, 3) + 1;
        } else {
            $nomor = 1;
        }

        // Format faktur: SPM00001, SPM00002, dst
        $fakturbaru = 'SPM' . str_pad($nomor, 5, '0', STR_PAD_LEFT);

        // Kirim ke view
        return view('sparepartmasuk/addsparepartmasuk', [
            'fakturbaru' => $fakturbaru
        ]);
    }


    public function dataTemp()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');

            $modelTemp = new Modeltempsparepartmasuk();
            $data = [
                'datatemp' => $modelTemp->tampilDataTemp($faktur)
            ];

            $json = [
                'data' => view('sparepartmasuk/datatemp', $data)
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

    public function simpanTemp()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $hargajual = $this->request->getPost('hargajual');
            $hargabeli = $this->request->getPost('hargabeli');
            $kodesparepart = $this->request->getPost('kodesparepart');
            $jumlah = $this->request->getPost('jumlah');

            $modelTempSparepart = new Modeltempsparepartmasuk();

            $modelTempSparepart->insert([
                'detfaktur' => $faktur,
                'detsprkode' => $kodesparepart,
                'dethargamasuk' => $hargabeli,
                'dethargajual' => $hargajual,
                'detjml' => $jumlah,
                'detsubtotal' => intval($jumlah) * intval($hargabeli)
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

            $modelTempBarang = new Modeltempsparepartmasuk();
            $modelTempBarang->delete($id);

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
                'data' => view('sparepartmasuk/modalcarisparepart')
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
                    'data' => view('sparepartmasuk/detaildatasparepart', [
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
            $tglfaktur = $this->request->getPost('tglfaktur');

            $modelTemp = new Modeltempsparepartmasuk();
            $dataTemp = $modelTemp->getWhere(['detfaktur' => $faktur]);

            if ($dataTemp->getNumRows() == 0) {
                $json = [
                    'error' => 'Data Item untuk faktur Ini Belum ada'
                ];
            } else {

                // simpan ke tabel sparepartmasuk
                $modelsparepartmasuk = new Modelsparepartmasuk();
                $totalSubtotal = 0;
                foreach ($dataTemp->getResultArray() as $total):
                    $totalSubtotal += intval($total['detsubtotal']);
                endforeach;

                $modelsparepartmasuk->insert([
                    'faktur' => $faktur,
                    'tglfaktur' => $tglfaktur,
                    'totalharga' => $totalSubtotal
                ]);

                // Simpan ke Tabel detail sparepartmasuk
                $modeldetailsparepartmasuk = new Modeldetailsparepartmasuk();
                $totalSubtotal = 0;
                foreach ($dataTemp->getResultArray() as $row):
                    $modeldetailsparepartmasuk->insert([
                        'detfaktur' => $row['detfaktur'],
                        'det' => $row['detfaktur'],
                        'detsprkode' => $row['detsprkode'],
                        'dethargamasuk' => $row['dethargamasuk'],
                        'dethargajual' => $row['dethargajual'],
                        'detjml' => $row['detjml'],
                        'detsubtotal' => $row['detsubtotal'],
                    ]);
                endforeach;

                // Hapus Data Ayng ada ditable temporary berdasarkan faktur
                $modelTemp->emptyTable();

                $json = [
                    'sukses' => 'Transaksi Sparepart Masuk Berhasil Disimpan'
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
            redirect()->to('/sparepartmasuk/data');
        } else {
            $cari = session()->get('cari_faktursprmasuk');
        }

        $modelSparepartmasuk = new Modelsparepartmasuk();
        $totaldata = $cari ? $modelSparepartmasuk->tampildata_cari($cari)->countAllResults() : $modelSparepartmasuk->countAllResults();

        $dataSparepartMasuk = $cari ? $modelSparepartmasuk->tampildata_cari($cari)->paginate(10, 'sparepartmasuk') : $modelSparepartmasuk->paginate(10, 'sparepartmasuk');

        $nohalaman = $this->request->getVar('page_sparepartmasuk') ? $this->request->getVar('page_sparepartmasuk') : 1;
        $data = [
            'tampildata' => $dataSparepartMasuk,
            'pager' => $modelSparepartmasuk->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('sparepartmasuk/getsparepartmasuk', $data);
    }

    public function detailItem()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $modelDetail = new Modeldetailsparepartmasuk();

            $data = [
                'tampildatadetail' => $modelDetail->dataDetail($faktur)
            ];
            $json = [
                'data' => view('sparepartmasuk/modaldetailitem', $data)
            ];
            echo json_encode($json);
        }
    }

    public function edit($faktur)
    {
        $modelSparepartMasuk = new Modelsparepartmasuk();

        $cekFaktur = $modelSparepartMasuk->cekFaktur($faktur);

        if ($cekFaktur->getNumRows() > 0) {
            $row = $cekFaktur->getRowArray();

            $data = [
                'nofaktur' => $row['faktur'],
                'tanggal' => $row['tglfaktur'],
            ];
            return view('sparepartmasuk/editsparepartmasuk', $data);

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function dataDetail()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');

            $modelDetail = new Modeldetailsparepartmasuk();

            $data = [
                'datadetail' => $modelDetail->dataDetail($faktur),

            ];

            $totalHargaFaktur = number_format($modelDetail->ambilTotalHarga($faktur), 0, ",", ".");

            $json = [
                'data' => view('sparepartmasuk/datadetail', $data),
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

            $modelDetail = new Modeldetailsparepartmasuk();
            $ambilData = $modelDetail->ambilDetailBerdasarkanId($iddetail);

            $row = $ambilData->getRowArray();

            $data = [
                'kodesparepart' => $row['detsprkode'],
                'namasparepart' => $row['sprnama'],
                'hargajual' => $row['dethargajual'],
                'hargamasuk' => $row['dethargamasuk'],
                'jumlah' => $row['detjml']
            ];
            $json = [
                'sukses' => $data
            ];
            echo json_encode($json);
        }
    }

    public function simpanDetail()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $hargajual = $this->request->getPost('hargajual');
            $hargabeli = $this->request->getPost('hargabeli');
            $kodesparepart = $this->request->getPost('kodesparepart');
            $jumlah = $this->request->getPost('jumlah');

            $modelDetail = new Modeldetailsparepartmasuk();

            $modelSparepartMasuk = new Modelsparepartmasuk();

            $modelDetail->insert([
                'detfaktur' => $faktur,
                'detsprkode' => $kodesparepart,
                'dethargamasuk' => $hargabeli,
                'dethargajual' => $hargajual,
                'detjml' => $jumlah,
                'detsubtotal' => intval($jumlah) * intval($hargabeli)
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
            $hargabeli = $this->request->getPost('hargabeli');
            $kodesparepart = $this->request->getPost('kodesparepart');
            $jumlah = $this->request->getPost('jumlah');
            $iddetail = $this->request->getPost('iddetail');

            $modelDetail = new Modeldetailsparepartmasuk();
            $modelSparepartMasuk = new Modelsparepartmasuk();

            $modelDetail->update($iddetail, [
                'dethargamasuk' => $hargabeli,
                'dethargajual' => $hargajual,
                'detjml' => $jumlah,
                'detsubtotal' => intval($jumlah) * intval($hargabeli)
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

            $modelDetail = new Modeldetailsparepartmasuk();
            $modelSparepartMasuk = new Modelsparepartmasuk();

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
        $faktur = $db->table('sparepartmasuk')
            ->select('faktur')
            ->where('SHA1(faktur)', $this->request->getPost('faktur'))
            ->get()
            ->getRowArray()['faktur'] ?? null;

        if (!$faktur) {
            return $this->response->setJSON(['error' => 'Faktur tidak ditemukan!']);
        }

        $db->table('detail_sparepartmasuk')->where('detfaktur', $faktur)->delete();
        $db->table('sparepartmasuk')->where('faktur', $faktur)->delete();

        return $this->response->setJSON(['sukses' => 'Data Transaksi Sparepart Masuk Berhasil Dihapus']);
    }


}