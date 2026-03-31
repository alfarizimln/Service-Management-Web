<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modeluser;
use Dompdf\Dompdf;
use Dompdf\Options;

class User extends BaseController
{
    public function __construct()
    {
        $this->user = new Modeluser();
    }
    public function index()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_user', $cari);
            redirect()->to('/user');
        } else {
            $cari = session()->get('cari_user');
        }

        $totaldata = $cari ? $this->user->cariData($cari)->countAllResults() : $this->user->countAllResults();

        $datauser = $cari ? $this->user->cariData($cari)->paginate(5, 'user') : $this->user->paginate(5, 'user');

        $nohalaman = $this->request->getVar('page_user') ? $this->request->getVar('page_user') : 1;
        $data = [
            'tampildata' => $datauser,
            'pager' => $this->user->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('user/getuser', $data);
    }

    public function formtambah()
    {
        return view('user/adduser');
    }

    public function ubahStatus($id_user, $status)
    {
        $user = $this->user->find($id_user);
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        $newStatus = ($status == 'Aktif') ? 'Tidak Aktif' : 'Aktif';
        $this->user->update($id_user, ['userstatus' => $newStatus]);

        session()->setFlashdata('sukses', "Status user berhasil diubah menjadi $newStatus");
        return redirect()->to('/user')->with('sukses', 'Status user berhasil diperbarui');

    }

    public function simpandata()
    {
        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'kodeuser' => [
                'rules' => 'required|max_length[15]|is_unique[users.userid]',
                'label' => 'Username',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'max_length' => '{field} maksimal 15 karakter',
                    'is_unique' => '{field} sudah digunakan'
                ]
            ],
            'namauser' => [
                'rules' => 'required',
                'label' => 'Nama user',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'userpassword' => [
                'rules' => 'required|min_length[5]',
                'label' => 'Password',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'min_length' => '{field} Minimal 5 karakter'
                ]
            ],
            'level' => [
                'rules' => 'required|in_list[1,2,3,4]',
                'label' => 'User Level',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'in_list' => '{field} tidak valid'
                ]
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/user/adduser')->withInput()->with('validation', $validation);
        } else {
            $this->user->insert([
                'userid' => $this->request->getVar('kodeuser'),
                'username' => $this->request->getVar('namauser'),
                'userpassword' => password_hash($this->request->getVar('userpassword'), PASSWORD_DEFAULT),
                'userlevelid' => $this->request->getVar('level'),
                'userstatus' => 'Aktif'
            ]);

            session()->setFlashdata('success', '<div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                Data User Berhasil Disimpan.
                </div>');
            return redirect()->to('/user');

        }
    }

    public function formedit($id)
    {
        $rowData = $this->user->find($id);

        if ($rowData) {
            $data = [
                'id' => $id,
                'nama' => $rowData['username'],
                'password' => $rowData['userpassword'],
                'level' => $rowData['userlevelid'],
                'status' => $rowData['userstatus'], // sudah berbentuk string 'Aktif' / 'Tidak Aktif'
            ];

            return view('user/edituser', $data);
        } else {
            exit('Data Tidak Ditemukan');
        }
    }


    public function updatedata()
    {
        $iduser = $this->request->getVar('iduser');
        $username = $this->request->getVar('username');
        $namauser = $this->request->getVar('namauser');
        $password = $this->request->getVar('password');
        $level = $this->request->getVar('level');
        $status = $this->request->getVar('status'); // Aktif / Tidak Aktif

        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'namauser' => [
                'rules' => 'required',
                'label' => 'Nama user',
                'errors' => ['required' => '{field} tidak boleh kosong']
            ],
            'level' => [
                'rules' => 'required',
                'label' => 'Level',
                'errors' => ['required' => '{field} harus dipilih']
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/user/edit/' . $iduser)
                ->withInput()
                ->with('validation', $validation);
        }

        // Data yang akan diupdate
        $dataUpdate = [
            'username' => $namauser,
            'userlevelid' => $level
        ];

        // Jika ada input password baru, update juga password-nya
        if (!empty($password)) {
            $dataUpdate['userpassword'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Lakukan update ke database
        $this->user->update($iduser, $dataUpdate);

        session()->setFlashdata('sukses1', '
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
            Data User Berhasil Diupdate.
        </div>
    ');

        return redirect()->to('/user');
    }


    public function hapus($id)
    {
        $rowData = $this->user->find($id);

        if ($rowData) {
            $this->user->delete($id);

            $pesan = [
                'sukses2' => '<div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                      Data user Berhasil Dihapus.
                    </div>'
            ];

            session()->setFlashdata($pesan);
            return redirect()->to('/user');

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function getLaporanuser()
    {
        $model = new Modeluser();
        $data['data'] = $model->getLaporan();

        return view('user/laporanuser', $data);
    }

    public function downloadLaporanUser()
    {
        $model = new Modeluser();
        $data['users'] = $model->getLaporan();

        // Render HTML view ke string
        $html = view('user/laporanuser_pdf', $data); // Gunakan view khusus tanpa tombol print dan script JS

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true); // Agar gambar bisa dimuat

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Unduh file PDF
        $dompdf->stream("Laporan_Data_User_" . date('Ymd_His') . ".pdf", ["Attachment" => true]);
    }


}
