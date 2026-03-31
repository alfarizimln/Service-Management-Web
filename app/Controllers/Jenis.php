<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modeljenis;
use App\Models\Modelkategori;
use Dompdf\Dompdf;
use Dompdf\Options;

class Jenis extends BaseController
{
    public function __construct()
    {
        $this->jenis = new Modeljenis();
    }
    public function index()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_jenis', $cari);
            redirect()->to('/jenis');
        } else {
            $cari = session()->get('cari_jenis');
        }

        $totaldata = $cari ? $this->jenis->tampildata_cari($cari)->countAllResults() : $this->jenis->countAllResults();

        $datajenis = $cari ? $this->jenis->tampildata_cari($cari)->paginate(5, 'jenis') : $this->jenis->tampildata(5, 'jenis');

        $nohalaman = $this->request->getVar('page_jenis') ? $this->request->getVar('page_jenis') : 1;

        $data = [
            'tampildata' => $datajenis,
            'pager' => $this->jenis->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('jenis/getjenis', $data);
    }

    public function formtambah()
    {
        $modelkategori = new Modelkategori();

        $data = [
            'datakategori' => $modelkategori->findAll()
        ];
        return view('jenis/addjenis', $data);
    }
    public function simpandata()
    {
        $kodejenis = $this->request->getVar('kodejenis');
        $namajenis = $this->request->getVar('namajenis');
        $kategori = $this->request->getVar('kategori');
        $harga = $this->request->getVar('harga');

        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'kodejenis' => [
                'rules' => 'required|is_unique[jenis.jeniskode]',
                'label' => 'Kode Jenis',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'is_unique' => '{field} Kode Jenis sudah ada'
                ]
            ],
            'namajenis' => [
                'rules' => 'required',
                'label' => 'Nama Jenis',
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
            'harga' => [
                'rules' => 'required|numeric',
                'label' => 'Harga',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} hanya dalam bentuk angka'
                ]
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
            return redirect()->to('/jenis/addjenis');
        } else {

            $this->jenis->insert([
                'jeniskode' => $kodejenis,
                'jenisnama' => $namajenis,
                'jeniskatid' => $kategori,
                'jenisharga' => $harga,

            ]);
            $pesan_sukses = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                  Data Jenis Dengan Kode <strong>' . $kodejenis . '</strong> Berhasil Disimpan
                </div>'
            ];

            session()->setFlashdata($pesan_sukses);
            return redirect()->to('/jenis');
        }
    }

    public function edit($kode)
    {
        $cekData = $this->jenis->find($kode);

        if ($cekData) {
            $modelkategori = new Modelkategori();

            $data = [
                'kodejenis' => $cekData['jeniskode'],
                'namajenis' => $cekData['jenisnama'],
                'kategori' => $cekData['jeniskatid'],
                'harga' => $cekData['jenisharga'],
                'datakategori' => $modelkategori->findAll(),
            ];

            return view('jenis/editjenis', $data);
        } else {
            $pesan_error = '<div class="alert alert-danger alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
          <h5><i class="icon fas fa-band"></i> Error!</h5>
          Data Jenis Tidak Ditemukan
        </div>';

            session()->setFlashdata('error', $pesan_error);
            return redirect()->to('/jenis');
        }
    }


    public function updatedata()
    {
        $kodejenis = $this->request->getVar('kodejenis');
        $namajenis = $this->request->getVar('namajenis');
        $kategori = $this->request->getVar('kategori');
        $harga = $this->request->getVar('harga');

        $validation = \Config\Services::validation();

        $valid = $this->validate([

            'namajenis' => [
                'rules' => 'required',
                'label' => 'Nama Jenis',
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
            'harga' => [
                'rules' => 'required|numeric',
                'label' => 'Harga',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} hanya dalam bentuk angka'
                ]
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
            return redirect()->to('/jenis/edit/' . $kodejenis);
        } else {

            $this->jenis->update($kodejenis, [
                'jenisnama' => $namajenis,
                'jeniskatid' => $kategori,
                'jenisharga' => $harga,

            ]);
            $pesan_sukses = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                  Data jenis Dengan Kode <strong>' . $kodejenis . '</strong> Berhasil Diupdate
                </div>'
            ];

            session()->setFlashdata($pesan_sukses);
            return redirect()->to('/jenis');
        }
    }

    public function hapus($kode)
    {
        $cekData = $this->jenis->find($kode);

        if ($cekData) {

            $this->jenis->delete($kode);

            $pesan_sukses = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                  Data jenis Dengan Kode <strong>' . $kode . '</strong> Berhasil Dihapus
                </div>'
            ];

            session()->setFlashdata($pesan_sukses);
            return redirect()->to('/jenis');
        } else {
            $sess_Pesan = [
                'error' => '<div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-ban"></i> Error</h5>
                  Data Jenis Tidak ditemukan
                </div>'
            ];

            session()->setFlashdata($sess_Pesan);
            return redirect()->to('/jenis');
        }
    }

    public function getLaporanjenis()
    {
        $kategori = $this->request->getGet('kategori');
        $model = new Modeljenis();

        $data['data'] = $model->getLaporan($kategori);

        $data['kategorilist'] = (new Modelkategori())->findAll();
        $data['selectedKategori'] = $kategori;

        return view('jenis/laporanjenis', $data);
    }

    public function downloadLaporanJenis()
    {
        $kategori = $this->request->getGet('kategori');
        $model = new Modeljenis();
        $data['jenis'] = $model->getLaporan();

        $data['kategorilist'] = (new Modelkategori())->findAll();
        $data['selectedKategori'] = $kategori;

        // Render HTML view ke string
        $html = view('jenis/laporanjenis_pdf', $data); // Gunakan view khusus tanpa tombol print dan script JS

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true); // Agar gambar bisa dimuat

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Unduh file PDF
        $dompdf->stream("Laporan_Data_Jenis_" . date('Ymd_His') . ".pdf", ["Attachment" => true]);
    }


}
