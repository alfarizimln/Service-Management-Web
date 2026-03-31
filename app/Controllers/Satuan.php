<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelsatuan;

class Satuan extends BaseController
{
    public function __construct()
    {
        $this->satuan = new Modelsatuan();
    }
    public function index()
    {
        $tombolcari=$this->request->getPost('tombolcari');

        if(isset($tombolcari)){
            $cari=$this->request->getPost('cari');
            session()->set('cari_satuan',$cari);
            redirect()->to('/satuan');
        }else{
            $cari = session()->get('cari_satuan');
        }

        $totaldata=$cari ? $this->satuan->cariData($cari)->countAllResults() : $this->satuan->countAllResults();

        $datasatuan=$cari ? $this->satuan->cariData($cari)->paginate(5,'satuan') : $this->satuan->paginate(5,'satuan');

        $nohalaman = $this->request->getVar('page_satuan') ? $this->request->getVar('page_satuan') : 1;
        $data = [
            'tampildata' => $datasatuan,
            'pager' => $this->satuan-> pager,
            'nohalaman' =>  $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('satuan/getsatuan', $data);
    }

    public function formtambah()
    {
        return view('satuan/addsatuan');
    }

    public function simpandata()
    {
        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'namasatuan' => [
                'rules' => 'required|is_unique[satuan.namasatuan]',
                'label' => 'Nama satuan',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/satuan/addsatuan')->withInput()->with('validation', $validation);
        } else {
            $this->satuan->insert([
                'namasatuan' => $this->request->getVar('namasatuan')
            ]);

            $pesan = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                  Data satuan Berhasil Disimpan.
                </div>'
            ];
            session()->setFlashdata($pesan);
            return redirect()->to('/satuan');
        }
    }


    public function formedit($id)
    {
        $rowData = $this->satuan->find($id);

        if ($rowData) {

            $data = [
                'id' => $id,
                'nama' => $rowData['namasatuan']
            ];

            return view('satuan/editsatuan', $data);

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function updatedata()
    {
        $idsatuan = $this->request->getVar('idsatuan');
        $namasatuan = $this->request->getVar('namasatuan');

        $validation = \config\Services::validation();

        $valid = $this->validate([
            'namasatuan' => [
                'rules' => 'required|is_unique[satuan.namasatuan]',
                'label' => 'Nama satuan',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/satuan/edit/' . $idsatuan)->withInput()->with('validation', $validation);
        } else {
            $this->satuan->update($idsatuan, [
                'namasatuan' => $namasatuan
            ]);

            $pesan = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                  Data satuan Berhasil Diupdate.
                </div>'
            ];

            session()->setFlashdata($pesan);
            return redirect()->to('/satuan');
        }
    }

    public function hapus($id)
    {
        $rowData = $this->satuan->find($id);

        if ($rowData) {
            $this->satuan->delete($id);

            $pesan = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                      Data Satuan Berhasil Dihapus.
                    </div>'
            ];

            session()->setFlashdata($pesan);
            return redirect()->to('/satuan');

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function getLaporansatuan()
    {
        $model = new Modelsatuan();
        $data['data'] = $model->getLaporan()->getResultArray();

        return view('satuan/laporansatuan', $data);
    }

}


