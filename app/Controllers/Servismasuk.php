<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelkategori;
use App\Models\Modeltempservismasuk;
use App\Models\Modelservismasuk;
use App\Models\Modeldetailservismasuk;
use App\Models\Modelpelanggan;
use Dompdf\Dompdf;
use Dompdf\Options;

class Servismasuk extends BaseController
{
    public function index()
    {
        $modelKategori = new Modelkategori();
        $data = [
            'kategori' => $modelKategori->findAll(),
            'fakturbaru' => $this->generateFakturOtomatis(), // Generate faktur otomatis
        ];
        return view('servismasuk/addservismasuk', $data);
    }
    public function dataTemp()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');

            $modelTemp = new Modeltempservismasuk();
            $data = [
                'datatemp' => $modelTemp->tampilDataTemp($faktur)
            ];

            $json = [
                'data' => view('servismasuk/datatemp', $data)
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function ambilDataPelanggan()
    {
        if ($this->request->isAJAX()) {
            $kodepelanggan = $this->request->getPost('kodepelanggan');
            $modelPelanggan = new Modelpelanggan();
            $ambilData = $modelPelanggan->find($kodepelanggan);

            if ($ambilData == NULL) {
                $json = ['error' => 'Data Pelanggan tidak ditemukan'];
            } else {
                $json = [
                    'sukses' => [
                        'namapelanggan' => $ambilData['nama_pelanggan']
                    ]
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
            $namaperangkat = $this->request->getPost('namaperangkat');
            $kdkategori = $this->request->getPost('kdkategori');
            $kendala = $this->request->getPost('kendala');

            $modelTempServis = new Modeltempservismasuk();

            $modelTempServis->insert([
                'detfaktur' => $faktur,
                'detnamaperangkat' => $namaperangkat,
                'detkdkategori' => $kdkategori,
                'detkendala' => $kendala
            ]);

            $json = [
                'sukses' => 'Unit servis berhasil ditambahkan'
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

            $modelTempBarang = new Modeltempservismasuk();
            $modelTempBarang->delete($id);

            $json = [
                'sukses' => 'Item Berhasil Dihapus'
            ];
            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function cariDataPelanggan()
    {
        if ($this->request->isAJAX()) {
            $json = [
                'data' => view('servismasuk/modalcaripelanggan')
            ];

            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    public function detailCariPelanggan()
    {
        if ($this->request->isAJAX()) {
            $cari = $this->request->getPost('cari');

            $modelpelanggan = new Modelpelanggan();
            $data = $modelpelanggan->cariData($cari)->get();

            if ($data != null) {
                $json = [
                    'data' => view('servismasuk/detaildatapelanggan', [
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
            $tglfaktur = $this->request->getPost('tglservismasuk');
            $kdpelanggan = $this->request->getPost('kdpelanggan');

            $modelTemp = new Modeltempservismasuk();
            $dataTemp = $modelTemp->getWhere(['detfaktur' => $faktur]);

            if ($dataTemp->getNumRows() == 0) {
                $json = [
                    'error' => 'Data Item untuk faktur Ini Belum ada'
                ];
            } else {

                // simpan ke tabel servismasuk
                $modelsparepartmasuk = new Modelservismasuk();

                $modelsparepartmasuk->insert([
                    'faktur' => $faktur,
                    'tglservismasuk' => $tglfaktur,
                    'kdplgservis' => $kdpelanggan
                ]);

                // Simpan ke Tabel Servismasuk
                $modeldetailsparepartmasuk = new Modeldetailservismasuk();
                foreach ($dataTemp->getResultArray() as $row):
                    $modeldetailsparepartmasuk->insert([
                        'detfaktur' => $row['detfaktur'],
                        'detnamaperangkat' => $row['detnamaperangkat'],
                        'detkdkategori' => $row['detkdkategori'],
                        'detkendala' => $row['detkendala'],
                    ]);
                endforeach;

                // Hapus Data Ayng ada ditable temporary berdasarkan faktur
                $modelTemp->emptyTable();

                $json = [
                    'sukses' => 'Data Servis Masuk Berhasil Disimpan'
                ];
            }

            echo json_encode($json);
        } else {
            exit('Maaf tidak bisa dipanggil');
        }
    }

    private function generateFakturOtomatis()
    {
        $tanggal = date('Ymd');
        $db = \Config\Database::connect();

        // Cek faktur terakhir hari ini
        $query = $db->query("SELECT MAX(CAST(SUBSTRING(faktur, 13, 3) AS UNSIGNED)) AS no_urut 
                         FROM servismasuk 
                         WHERE SUBSTRING(faktur, 4, 8) = ?", [$tanggal]);

        $hasil = $query->getRow();
        $urutTerakhir = $hasil->no_urut ?? 0;
        $urutBaru = str_pad($urutTerakhir + 1, 3, '0', STR_PAD_LEFT);

        return 'SMK' . $tanggal . '-' . $urutBaru;
    }



    public function data()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_faktur', $cari);
            redirect()->to('/servismasuk/data');
        } else {
            $cari = session()->get('cari_fakturservismasuk');
        }

        $modelTransaksi = new Modelservismasuk();
        $modelTransaksi->tampildata_cari($cari); // ini menyetel kondisi query

        $dataSparepartMasuk = $modelTransaksi->paginate(10, 'servismasuk');
        $totaldata = $modelTransaksi->countAllResults(false);


        $nohalaman = $this->request->getVar('page_servismasuk') ? $this->request->getVar('page_servismasuk') : 1;
        $data = [
            'tampildata' => $dataSparepartMasuk,
            'pager' => $modelTransaksi->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('servismasuk/getservismasuk', $data);
    }


    public function detailItem()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $modelDetail = new Modeldetailservismasuk();

            $data = [
                'tampildatadetail' => $modelDetail->dataDetail($faktur)
            ];
            $json = [
                'data' => view('servismasuk/modaldetailitem', $data)
            ];
            echo json_encode($json);
        }
    }


    public function cetakFaktur(string $faktur)
    {
        $servisModel = new Modelservismasuk();
        $detailModel = new Modeldetailservismasuk();

        // ambil data
        $header = $servisModel->getFakturHeader($faktur);
        $detail = $detailModel->getFakturDetail($faktur);

        if (!$header) {
            // faktur tidak ada → kembali ke list
            return redirect()
                ->to('/servismasuk/data')
                ->with('error', 'Faktur tidak ditemukan.');
        }

        /* --------- 1. Render view ke HTML string -------- */
        $html = view('servismasuk/printfaktur_pdf', [
            'header' => $header,
            'detail' => $detail
        ]);

        /* --------- 2. Buat PDF dengan Dompdf ------------ */
        $options = new Options();
        $options->set('isRemoteEnabled', true);   // supaya logo eksternal termuat
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');      // atau landscape
        $dompdf->render();

        /* --------- 3. Kirim ke browser ------------------ */
        // Attachment=true → ter-download; false → pratinjau di browser
        $dompdf->stream(
            "Faktur_" . $faktur . "_" . date('Ymd_His') . ".pdf",
            ['Attachment' => true]
        );
    }



    public function edit($faktur)
    {
        $modelSparepartMasuk = new Modelservismasuk();
        $modelkategori = new Modelkategori();


        $cekFaktur = $modelSparepartMasuk->cekFaktur($faktur);

        if ($cekFaktur->getNumRows() > 0) {
            $row = $cekFaktur->getRowArray();

            $data = [
                'datakategori' => $modelkategori->findAll(),
                'nofaktur' => $row['faktur'],
                'tanggal' => $row['tglservismasuk'],
                'kdpelanggan' => $row['nama_pelanggan'],
            ];
            return view('servismasuk/editservismasuk', $data);

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function dataDetail()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');

            $modelDetail = new Modeldetailservismasuk();

            $data = [
                'datatemp' => $modelDetail->dataDetail($faktur),

            ];


            $json = [
                'data' => view('servismasuk/datadetail', $data),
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
            $modelDetail = new Modeldetailservismasuk();
            $ambilData = $modelDetail->where('iddetail', $iddetail)->first();

            if ($ambilData) {
                $data = [
                    'namaperangkat' => $ambilData['detnamaperangkat'],
                    'kendala' => $ambilData['detkendala'],
                    'kdkategori' => $ambilData['detkdkategori'], // Pastikan field name benar
                ];

                echo json_encode(['sukses' => $data]);
            } else {
                echo json_encode(['error' => 'Data tidak ditemukan']);
            }
        }
    }

    public function simpanDetail()
    {
        if ($this->request->isAJAX()) {
            $faktur = $this->request->getPost('faktur');
            $perangkat = $this->request->getPost('namaperangkat');
            $kategori = $this->request->getPost('kdkategori');
            $kendala = $this->request->getPost('kendala');

            $modelDetail = new Modeldetailservismasuk();

            $modelDetail->insert([
                'detfaktur' => $faktur,
                'detnamaperangkat' => $perangkat,
                'detkdkategori' => $kategori,
                'detkendala' => $kendala,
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
            $namaperangkat = $this->request->getPost('namaperangkat');
            $kdkategori = $this->request->getPost('kdkategori');
            $kendala = $this->request->getPost('kendala');
            $iddetail = $this->request->getPost('iddetail');

            $modelDetail = new Modeldetailservismasuk();

            $modelDetail->update($iddetail, [
                'detfaktur' => $faktur,
                'detnamaperangkat' => $namaperangkat,
                'detkdkategori' => $kdkategori,
                'detkendala' => $kendala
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

            $modelDetail = new Modeldetailservismasuk();

            $modelDetail->delete($id);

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
        $faktur = $db->table('servismasuk')
            ->select('faktur')
            ->where('SHA1(faktur)', $this->request->getPost('faktur'))
            ->get()
            ->getRowArray()['faktur'] ?? null;

        if (!$faktur) {
            return $this->response->setJSON(['error' => 'Faktur tidak ditemukan!']);
        }

        $db->table('detail_servismasuk')->where('detfaktur', $faktur)->delete();
        $db->table('servismasuk')->where('faktur', $faktur)->delete();

        return $this->response->setJSON(['sukses' => 'Data Servis Masuk Berhasil Dihapus']);
    }

    public function submitKomplain()
    {
        if ($this->request->isAJAX()) {
            $idfaktur = $this->request->getPost('idfaktur');
            $tglkomplain = date('Y-m-d');
            $jenis = $this->request->getPost('complain_type');
            $detail = $this->request->getPost('complain_detail');

            // Debug - hapus ini setelah berhasil
            log_message('debug', 'Data komplain: ' . json_encode([
                'idfaktur' => $idfaktur,
                'jenis' => $jenis,
                'detail' => $detail
            ]));

            $validation = \Config\Services::validation();

            $valid = $this->validate([
                'complain_type' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Jenis komplain harus dipilih'
                    ]
                ],
                'complain_detail' => [
                    'rules' => 'required|min_length[10]',
                    'errors' => [
                        'required' => 'Detail komplain harus diisi',
                        'min_length' => 'Detail komplain minimal 10 karakter'
                    ]
                ]
            ]);

            if (!$valid) {
                $json = [
                    'error' => $validation->getErrors()
                ];
            } else {
                try {
                    $model = new \App\Models\Modelservismasuk();

                    // Cek apakah faktur exists
                    $existingData = $model->where('faktur', $idfaktur)->first();

                    if (!$existingData) {
                        $json = [
                            'error' => 'Data servis tidak ditemukan'
                        ];
                    } else {
                        // Update data
                        $updateData = [
                            'tglkomplain' => $tglkomplain,
                            'komplain' => $jenis,
                            'detailkomplain' => $detail
                        ];

                        $result = $model->where('faktur', $idfaktur)->set($updateData)->update();

                        if ($result) {
                            $json = [
                                'sukses' => 'Komplain berhasil diajukan, silahkan datang ke tempat kami untuk klaim garansi/komplain',
                            ];
                        } else {
                            $json = [
                                'error' => 'Gagal menyimpan komplain. Silakan coba lagi.'
                            ];
                        }
                    }
                } catch (\Exception $e) {
                    log_message('error', 'Error saat update komplain: ' . $e->getMessage());
                    $json = [
                        'error' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
                    ];
                }
            }

            return $this->response->setJSON($json);
        } else {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Halaman tidak ditemukan');
        }
    }

    public function komplain($faktur = null)
    {
        $cari = $this->request->getPost('cari') ?? session()->get('cari_komplain');
        session()->set('cari_komplain', $cari);

        $modelKomplain = new Modelservismasuk();
        $dataKomplain = $modelKomplain->getKomplainByNama($cari); // ganti method
        $pager = $modelKomplain->pager;
        $nohalaman = $this->request->getVar('page_komplain') ?? 1;

        $data = [
            'tampildata' => $dataKomplain,
            'pager' => $pager,
            'nohalaman' => $nohalaman,
            'cari' => $cari,
            'totaldata' => $modelKomplain->getKomplainByNama($cari, false)->countAllResults(false) // total data
        ];
        return view('komplain/getkomplain', $data);
    }


    public function getLaporankomplain()
    {
        $model = new Modelservismasuk();
        $data['data'] = $model->getLaporankomplain()->getResultArray();

        return view('komplain/laporankomplain', $data);
    }

}