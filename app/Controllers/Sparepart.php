<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelsparepart;
use App\Models\Modelkategori;
use App\Models\Modelsatuan;
use Dompdf\Dompdf;
use Dompdf\Options;

class Sparepart extends BaseController
{
    public function __construct()
    {
        $this->sparepart = new Modelsparepart();
    }
    public function index()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_sparepart', $cari);
            redirect()->to('/sparepart');
        } else {
            $cari = session()->get('cari_sparepart');
        }

        $totaldata = $cari ? $this->sparepart->tampildata_cari($cari)->countAllResults() : $this->sparepart->countAllResults();

        $dataSparepart = $cari ? $this->sparepart->tampildata_cari($cari)->paginate(10, 'sparepart') : $this->sparepart->tampildata(10, 'sparepart');

        $nohalaman = $this->request->getVar('page_sparepart') ? $this->request->getVar('page_sparepart') : 1;
        $data = [
            'tampildata' => $dataSparepart,
            'pager' => $this->sparepart->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('sparepart/getsparepart', $data);
    }

    public function formtambah()
    {
        $modelkategori = new Modelkategori();
        $modelsatuan = new Modelsatuan();

        $data = [
            'datakategori' => $modelkategori->findAll(),
            'datasatuan' => $modelsatuan->findAll(),
        ];
        return view('sparepart/addsparepart', $data);
    }

    public function simpandata()
    {
        $kodesparepart = $this->request->getVar('kodesparepart');
        $namasparepart = $this->request->getVar('namasparepart');
        $kategori = $this->request->getVar('kategori');
        $satuan = $this->request->getVar('satuan');
        $harga = $this->request->getVar('harga');
        $stok = $this->request->getVar('stok');
        $keterangan = $this->request->getVar('keterangan');

        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'kodesparepart' => [
                'rules' => 'required|is_unique[sparepart.sprkode]',
                'label' => 'Kode sparepart',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'is_unique' => '{field} sudah ada'
                ]
            ],
            'namasparepart' => [
                'rules' => 'required',
                'label' => 'Nama sparepart',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'kategori' => [
                'rules' => 'required',
                'label' => 'Kategori',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'satuan' => [
                'rules' => 'required',
                'label' => 'Satuan',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'harga' => [
                'rules' => 'required|numeric',
                'label' => 'Harga',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} hanya dalam bentuk angka'
                ]
            ],
            'stok' => [
                'rules' => 'required|numeric',
                'label' => 'Stok',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} hanya dalam bentuk angka'
                ]
            ],
            'gambar' => [
                'rules' => 'mime_in[gambar,image/png,image/jpeg,image/jpg]|ext_in[gambar,png,jpg,jpeg]',
                'label' => 'Gambar'
            ]
        ]);

        if (!$valid) {
            $sess_Pesan = [
                'error' => '<div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-ban"></i> Error</h5>
                  ' . $validation->listErrors() . '
                </div>'
            ];

            session()->setFlashdata($sess_Pesan);
            return redirect()->to('/sparepart/addsparepart');
        } else {
            $gambar = $_FILES['gambar']['name'];

            if ($gambar != NULL) {
                $namaFileGambar = $kodesparepart;
                $fileGambar = $this->request->getFile('gambar');
                $fileGambar->move('upload', $namaFileGambar . '.' . $fileGambar->getExtension());

                $pathGambar = 'upload/' . $fileGambar->getName();
            } else {
                $pathGambar = '';
            }
            $this->sparepart->insert([
                'sprkode' => $kodesparepart,
                'sprnama' => $namasparepart,
                'sprkatid' => $kategori,
                'sprsatid' => $satuan,
                'sprharga' => $harga,
                'sprstok' => $stok,
                'keterangan' => $keterangan,
                'sprgambar' => $pathGambar,

            ]);
            $pesan_sukses = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                  Data Sparepart Dengan Kode <strong>' . $kodesparepart . '</strong> Berhasil Disimpan
                </div>'
            ];

            session()->setFlashdata($pesan_sukses);
            return redirect()->to('/sparepart');
        }
    }

    public function edit($kode)
    {
        $cekData = $this->sparepart->find($kode);

        if ($cekData) {
            $modelkategori = new Modelkategori();
            $modelsatuan = new Modelsatuan();

            $data = [
                'kodesparepart' => $cekData['sprkode'],
                'namasparepart' => $cekData['sprnama'],
                'kategori' => $cekData['sprkatid'],
                'satuan' => $cekData['sprsatid'],
                'harga' => $cekData['sprharga'],
                'stok' => $cekData['sprstok'],
                'keterangan' => $cekData['keterangan'],
                'datakategori' => $modelkategori->findAll(),
                'datasatuan' => $modelsatuan->findAll(),
                'gambar' => $cekData['sprgambar']
            ];

            return view('sparepart/editsparepart', $data);
        } else {
            $pesan_error = '<div class="alert alert-danger alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
          <h5><i class="icon fas fa-band"></i> Error!</h5>
          Data sparepart Tidak Ditemukan
        </div>';

            session()->setFlashdata('error', $pesan_error);
            return redirect()->to('/sparepart');
        }
    }


    public function updatedata()
    {
        $kodesparepart = $this->request->getVar('kodesparepart');
        $namasparepart = $this->request->getVar('namasparepart');
        $kategori = $this->request->getVar('kategori');
        $satuan = $this->request->getVar('satuan');
        $harga = $this->request->getVar('harga');
        $stok = $this->request->getVar('stok');
        $keterangan = $this->request->getVar('keterangan');

        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'namasparepart' => [
                'rules' => 'required',
                'label' => 'Nama sparepart',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'kategori' => [
                'rules' => 'required',
                'label' => 'Kategori',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'satuan' => [
                'rules' => 'required',
                'label' => 'Satuan',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'harga' => [
                'rules' => 'required|numeric',
                'label' => 'Harga',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} hanya dalam bentuk angka'
                ]
            ],
            'stok' => [
                'rules' => 'required|numeric',
                'label' => 'Stok',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} hanya dalam bentuk angka'
                ]
            ],
            'gambar' => [
                'rules' => 'mime_in[gambar,image/png,image/jpeg,image/jpg]|ext_in[gambar,png,jpg,jpeg]',
                'label' => 'Gambar'
            ]
        ]);

        if (!$valid) {
            session()->setFlashdata([
                'error' => '<div class="alert alert-danger alert-dismissible">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
              <h5><i class="icon fas fa-ban"></i> Error</h5>'
                    . $validation->listErrors() .
                    '</div>'
            ]);
            return redirect()->to('/sparepart/edit/' . $kodesparepart);
        } else {
            $cekData = $this->sparepart->find($kodesparepart);
            $pathGambarLama = $cekData['sprgambar'];
            $gambar = $_FILES['gambar']['name'];

            if ($gambar != NULL) {
                $namaFileGambar = $kodesparepart;
                $fileGambar = $this->request->getFile('gambar');
                $fileGambar->move('upload', $namaFileGambar . '.' . $fileGambar->getExtension());
                $pathGambar = 'upload/' . $fileGambar->getName();
            } else {
                $pathGambar = $pathGambarLama;
            }

            // Set field opsional menjadi null jika kosong
            $keterangan = (trim($keterangan) === '') ? null : $keterangan;

            $this->sparepart->update($kodesparepart, [
                'sprnama' => $namasparepart,
                'sprkatid' => $kategori,
                'sprsatid' => $satuan,
                'sprharga' => $harga,
                'sprstok' => $stok,
                'keterangan' => $keterangan,
                'sprgambar' => $pathGambar,
            ]);

            session()->setFlashdata([
                'sukses' => '<div class="alert alert-success alert-dismissible">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
              <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
              Data Sparepart Dengan Kode <strong>' . $kodesparepart . '</strong> Berhasil Diupdate
            </div>'
            ]);
            return redirect()->to('/sparepart');
        }
    }


    public function hapus($kode)
    {
        $cekData = $this->sparepart->find($kode);

        if ($cekData) {

            $pathGambarLama = $cekData['sprgambar'];
            $this->sparepart->delete($kode);

            $pesan_sukses = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                  Data sparepart Dengan Kode <strong>' . $kode . '</strong> Berhasil Dihapus
                </div>'
            ];

            session()->setFlashdata($pesan_sukses);
            return redirect()->to('/sparepart');
        } else {
            $sess_Pesan = [
                'error' => '<div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-ban"></i> Error</h5>
                  Data sparepart Tidak ditemukan
                </div>'
            ];

            session()->setFlashdata($sess_Pesan);
            return redirect()->to('/sparepart');
        }
    }

    public function getLaporansparepart()
    {
        $model = new Modelsparepart();
        $data['data'] = $model->getLaporan()->getResultArray();

        return view('sparepart/laporansparepart', $data);
    }

    public function downloadLaporanSparepart()
    {
        $model = new Modelsparepart();
        $data['sparepart'] = $model->getLaporan()->getResultArray();

        // Render HTML view ke string
        $html = view('sparepart/laporansparepart_pdf', $data); // Gunakan view khusus tanpa tombol print dan script JS

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true); // Agar gambar bisa dimuat

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Unduh file PDF
        $dompdf->stream("Laporan_Data_Sparepart_" . date('Ymd_His') . ".pdf", ["Attachment" => true]);
    }
}

