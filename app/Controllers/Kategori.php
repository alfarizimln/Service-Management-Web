<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelkategori;

class Kategori extends BaseController
{
    public function __construct()
    {
        $this->kategori = new Modelkategori();
    }
    public function index()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_kategori', $cari);
            redirect()->to('/kategori');
        } else {
            $cari = session()->get('cari_kategori');
        }

        $totaldata = $cari ? $this->kategori->cariData($cari)->countAllResults() : $this->kategori->countAllResults();

        $dataKategori = $cari ? $this->kategori->cariData($cari)->paginate(5, 'kategori') : $this->kategori->paginate(5, 'kategori');

        $nohalaman = $this->request->getVar('page_kategori') ? $this->request->getVar('page_kategori') : 1;
        $data = [
            'tampildata' => $dataKategori,
            'pager' => $this->kategori->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('kategori/getkategori', $data);
    }

    public function formtambah()
    {
        return view('kategori/addkategori');
    }

    public function simpandata()
    {
        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'namakategori' => [
                'rules' => 'required|is_unique[kategori.namakategori]',
                'label' => 'Nama Kategori',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/kategori/addkategori')->withInput()->with('validation', $validation);
        } else {
            $this->kategori->insert([
                'namakategori' => $this->request->getVar('namakategori')
            ]);

            $pesan = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                  Data Kategori Berhasil Disimpan.
                </div>'
            ];
            session()->setFlashdata($pesan);
            return redirect()->to('/kategori');
        }
    }



    public function formedit($id)
    {
        $rowData = $this->kategori->find($id);

        if ($rowData) {

            $data = [
                'id' => $id,
                'nama' => $rowData['namakategori']
            ];

            return view('kategori/editkategori', $data);

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function updatedata()
    {
        $idkategori = $this->request->getVar('idkategori');
        $namakategori = $this->request->getVar('namakategori');

        $validation = \config\Services::validation();

        $valid = $this->validate([
            'namakategori' => [
                'rules' => 'required|is_unique[kategori.namakategori]',
                'label' => 'Nama Kategori',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/kategori/edit/' . $idkategori)->withInput()->with('validation', $validation);
        } else {
            $this->kategori->update($idkategori, [
                'namakategori' => $namakategori
            ]);

            $pesan = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                  Data Kategori Berhasil Diupdate.
                </div>'
            ];

            session()->setFlashdata($pesan);
            return redirect()->to('/kategori');
        }
    }

    public function hapus($id)
    {
        $rowData = $this->kategori->find($id);

        if ($rowData) {
            $this->kategori->delete($id);

            $pesan = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                      Data Kategori Berhasil Dihapus.
                    </div>'
            ];

            session()->setFlashdata($pesan);
            return redirect()->to('/kategori');

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function getLaporankategori()
    {
        $model = new Modelkategori();
        $data['data'] = $model->getLaporan()->getResultArray();

        return view('kategori/laporankategori', $data);
    }


}


