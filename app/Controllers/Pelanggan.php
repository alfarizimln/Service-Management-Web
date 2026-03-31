<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelpelanggan;
use App\Models\Modellogin;
use Dompdf\Dompdf;
use Dompdf\Options;

class Pelanggan extends BaseController
{
    public function __construct()
    {
        $this->pelanggan = new Modelpelanggan();
    }
    public function index()
    {
        $tombolcari = $this->request->getPost('tombolcari');

        if (isset($tombolcari)) {
            $cari = $this->request->getPost('cari');
            session()->set('cari_pelanggan', $cari);
            redirect()->to('/pelanggan');
        } else {
            $cari = session()->get('cari_pelanggan');
        }

        $totaldata = $cari ? $this->pelanggan->cariData($cari)->countAllResults() : $this->pelanggan->countAllResults();


        $dataPelanggan = $cari ? $this->pelanggan->cariData($cari)->paginate(5, 'pelanggan') : $this->pelanggan->paginate(5, 'pelanggan');

        $nohalaman = $this->request->getVar('page_pelanggan') ? $this->request->getVar('page_pelanggan') : 1;
        $data = [
            'tampildata' => $dataPelanggan,
            'pager' => $this->pelanggan->pager,
            'nohalaman' => $nohalaman,
            'totaldata' => $totaldata,
            'cari' => $cari
        ];
        return view('pelanggan/getpelanggan', $data);
    }

    public function formtambah()
    {
        return view('pelanggan/addpelanggan');
    }

    public function simpandata()
    {
        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'kode_pelanggan' => [
                'rules' => 'required|max_length[15]|is_unique[pelanggan.kode_pelanggan]',
                'label' => 'Username',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'max_length' => '{field} maksimal 15 karakter',
                    'is_unique' => '{field} sudah digunakan'
                ]
            ],
            'nama_pelanggan' => [
                'rules' => 'required',
                'label' => 'Nama Pelanggan',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong'
                ]
            ],
            'password_pelanggan' => [
                'rules' => 'required|min_length[5]',
                'label' => 'Password',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong',
                    'min_length' => '{field} Minimal 5 karakter'
                ]
            ],
            'alamat_pelanggan' => [
                'rules' => 'required',
                'label' => 'Alamat',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong'
                ]
            ],
            'nohp_pelanggan' => [
                'rules' => 'required|numeric|min_length[10]|max_length[13]',
                'label' => 'No HP',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong',
                    'numeric' => '{field} Harus Berupa Angka',
                    'min_length' => '{field} Minimal 10 digit',
                    'max_length' => '{field} Maksimal 13 digit'
                ]
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/pelanggan/addpelanggan')->withInput()->with('validation', $validation);
        } else {
            $this->pelanggan->insert([
                'kode_pelanggan' => $this->request->getVar('kode_pelanggan'),
                'nama_pelanggan' => $this->request->getVar('nama_pelanggan'),
                'password_pelanggan' => $this->request->getVar('password_pelanggan'),
                'alamat_pelanggan' => $this->request->getVar('alamat_pelanggan'),
                'nohp_pelanggan' => $this->request->getVar('nohp_pelanggan')
            ]);

            $modeluser = new Modellogin();
            $modeluser->insert([
                'userid' => $this->request->getVar('kode_pelanggan'),
                'username' => $this->request->getVar('nama_pelanggan'),
                'userpassword' => password_hash($this->request->getVar('password_pelanggan'), PASSWORD_BCRYPT),
                'userlevelid' => 4
            ]);

            $pesan = [
                'sukses' => '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
                  Data Pelanggan Berhasil Disimpan.
                </div>'
            ];
            session()->setFlashdata($pesan);
            return redirect()->to('/pelanggan');

        }
    }



    public function formedit($id)
    {
        $rowData = $this->pelanggan->find($id);

        if ($rowData) {

            $data = [
                'id' => $id,
                'kode' => $rowData['kode_pelanggan'],
                'nama' => $rowData['nama_pelanggan'],
                'password' => $rowData['password_pelanggan'],
                'alamat' => $rowData['alamat_pelanggan'],
                'nohp' => $rowData['nohp_pelanggan']
            ];

            return view('pelanggan/editpelanggan', $data);

        } else {
            exit('Data Tidak Ditemukan');
        }
    }

    public function updatedata()
    {
        $idpelanggan = $this->request->getVar('id_pelanggan');
        $kodepelanggan = $this->request->getVar('kode_pelanggan');
        $namapelanggan = $this->request->getVar('nama_pelanggan');
        $passwordpelanggan = $this->request->getVar('password_pelanggan');
        $alamatpelanggan = $this->request->getVar('alamat_pelanggan');
        $nohppelanggan = $this->request->getVar('nohp_pelanggan');
        $kodeLama = $this->request->getVar('kode_lama'); // userid lama dari tabel users

        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'kode_pelanggan' => [
                'rules' => 'required',
                'label' => 'Username',
                'errors' => ['required' => '{field} Tidak Boleh Kosong']
            ],
            'nama_pelanggan' => [
                'rules' => 'required',
                'label' => 'Nama Pelanggan',
                'errors' => ['required' => '{field} Tidak Boleh Kosong']
            ],
            'alamat_pelanggan' => [
                'rules' => 'required',
                'label' => 'Alamat',
                'errors' => ['required' => '{field} Tidak Boleh Kosong']
            ],
            'nohp_pelanggan' => [
                'rules' => 'required|numeric|min_length[10]|max_length[13]',
                'label' => 'No HP',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong',
                    'numeric' => '{field} Harus Berupa Angka',
                    'min_length' => '{field} Minimal 10 digit',
                    'max_length' => '{field} Maksimal 13 digit'
                ]
            ]
        ]);

        if (!$valid) {
            return redirect()->to('/pelanggan/edit/' . $idpelanggan)
                ->withInput()
                ->with('validation', $validation);
        }

        // === Ambil password lama dari tabel pelanggan jika password baru kosong ===
        $row = $this->pelanggan->find($idpelanggan);
        $passwordLama = $row['password_pelanggan'];

        $passwordBaru = !empty($passwordpelanggan) ? $passwordpelanggan : $passwordLama;

        // === Update tabel pelanggan ===
        $this->pelanggan->update($idpelanggan, [
            'kode_pelanggan' => $kodepelanggan,
            'nama_pelanggan' => $namapelanggan,
            'password_pelanggan' => $passwordBaru,
            'alamat_pelanggan' => $alamatpelanggan,
            'nohp_pelanggan' => $nohppelanggan
        ]);

        // === Update tabel users ===
        $modeluser = new Modellogin();

        $dataUserUpdate = [
            'userid' => $kodepelanggan,
            'username' => $namapelanggan
        ];

        if (!empty($passwordpelanggan)) {
            $dataUserUpdate['userpassword'] = password_hash($passwordpelanggan, PASSWORD_DEFAULT);
        }

        // Update berdasarkan userid lama
        $modeluser->where('userid', $kodeLama)->set($dataUserUpdate)->update();

        // === Flash sukses ===
        session()->setFlashdata('sukses', '
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <h5><i class="icon fas fa-check"></i> Berhasil !</h5>
        Data Pelanggan Berhasil Diupdate.
    </div>
    ');

        return redirect()->to('/pelanggan');
    }


    public function hapus($id)
    {
        // Cek apakah data pelanggan dengan ID tersebut ada
        $rowData = $this->pelanggan->find($id);

        if (!$rowData) {
            // Jika data tidak ditemukan
            session()->setFlashdata('error', '
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-times"></i> Gagal!</h5>
                Data pelanggan tidak ditemukan.
            </div>
        ');
            return redirect()->to('/pelanggan');
        }

        // Ambil kode_pelanggan untuk menghapus dari tabel users
        $kodePelanggan = $rowData['kode_pelanggan'];

        // Hapus dari tabel pelanggan
        $this->pelanggan->delete($id);

        // Hapus dari tabel users (login pelanggan)
        $modelUser = new Modellogin();
        $modelUser->where('userid', $kodePelanggan)->delete();

        // Flashdata pesan sukses
        session()->setFlashdata('sukses', '
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
            Data pelanggan dan user login berhasil dihapus.
        </div>
    ');

        return redirect()->to('/pelanggan');
    }



    public function getLaporanpelanggan()
    {
        $model = new Modelpelanggan();
        $data['data'] = $model->getLaporan()->getResultArray();

        return view('pelanggan/laporanpelanggan', $data);
    }

    public function downloadLaporanPelanggan()
    {
        $model = new Modelpelanggan();
        $data['pelanggan'] = $model->getLaporan()->getResultArray();

        // Render HTML view ke string
        $html = view('pelanggan/laporanpelanggan_pdf', $data); // Gunakan view khusus tanpa tombol print dan script JS

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true); // Agar gambar bisa dimuat

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Unduh file PDF
        $dompdf->stream("Laporan_Data_Pelanggan_" . date('Ymd_His') . ".pdf", ["Attachment" => true]);
    }
}
