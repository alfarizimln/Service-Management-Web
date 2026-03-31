<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Modellogin;
use App\Models\Modelpelanggan;

class Login extends BaseController
{
    public function index()
    {
        return view('login/index');
    }

    public function cekUser()
    {
        $iduser = $this->request->getPost('iduser');
        $pass = $this->request->getPost('pass');

        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'iduser' => [
                'label' => 'Username',
                'rules' => 'required',
                'error' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'pass' => [
                'label' => 'Password',
                'rules' => 'required',
                'error' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],

        ]);

        if (!$valid) {
            $sessError = [
                'errIdUser' => $validation->getError('iduser'),
                'errPassword' => $validation->getError('pass')
            ];
            session()->setFlashdata($sessError);
            return redirect()->to('/login');
        } else {
            $modeLogin = new Modellogin();

            $cekUserLogin = $modeLogin->find($iduser);
            if ($cekUserLogin == null) {
                $sessError = [
                    'errIdUser' => 'Maaf User dan Password salah',
                ];
                session()->setFlashdata($sessError);
                return redirect()->to('/login');
            } else {
                $passwordUser = $cekUserLogin['userpassword'];

                if (password_verify($pass, $passwordUser)) {
                    if ($cekUserLogin['userstatus'] != 'Aktif') {
                        $sessError = [
                            'errIdUser' => 'Akun Anda sudah tidak aktif. Silakan hubungi administrator.'
                        ];
                        session()->setFlashdata($sessError);
                        return redirect()->to('/login');
                    }

                    $idlevel = $cekUserLogin['userlevelid'];

                    $simpan_session = [
                        'iduser' => $iduser,
                        'namauser' => $cekUserLogin['username'],
                        'idlevel' => $idlevel
                    ];
                    session()->set($simpan_session);
                    return redirect()->to('/dashboard');
                } else {
                    $sessError = [
                        'errPassword' => 'Username atau Password Anda Salah',
                    ];
                    session()->setFlashdata($sessError);
                    return redirect()->to('/login');
                }

            }
        }
    }

    public function keluar()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    public function register()
    {
        return view('login/registerpelanggan');
    }

    public function registerpelanggan()
    {
        $validation = \Config\Services::validation();

        $valid = $this->validate([
            'username' => [
                'rules' => 'required|max_length[15]|is_unique[pelanggan.kode_pelanggan]|is_unique[users.userid]',
                'label' => 'Username',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'max_length' => '{field} maksimal 15 karakter',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ],
            'namapelanggan' => [
                'rules' => 'required',
                'label' => 'Nama Pelanggan',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[5]',
                'label' => 'Password',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'min_length' => '{field} minimal 5 karakter'
                ]
            ],
            'alamat' => [
                'rules' => 'required',
                'label' => 'Alamat',
                'errors' => [
                    'required' => '{field} tidak boleh kosong'
                ]
            ],
            'notelp' => [
                'rules' => 'required|numeric|min_length[10]|max_length[13]',
                'label' => 'No HP',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} harus berupa angka',
                    'min_length' => '{field} minimal 10 digit',
                    'max_length' => '{field} maksimal 13 digit'
                ]
            ]
        ]);


        if (!$valid) {
            session()->setFlashdata('validation', $validation);
            return redirect()->to('/register')->withInput();
        } else {
            $kode = $this->request->getVar('username');
            $nama = $this->request->getVar('namapelanggan');
            $pass = $this->request->getVar('password');
            $alamat = $this->request->getVar('alamat');
            $nohp = $this->request->getVar('notelp');

            // Simpan ke tabel pelanggan
            $modelpelanggan = new Modelpelanggan();
            $modelpelanggan->insert([
                'kode_pelanggan' => $kode,
                'nama_pelanggan' => $nama,
                'password_pelanggan' => $pass,
                'alamat_pelanggan' => $alamat,
                'nohp_pelanggan' => $nohp
            ]);

            // Simpan ke tabel user
            $modeluser = new Modellogin();
            $modeluser->insert([
                'userid' => $kode,
                'username' => $nama,
                'userpassword' => password_hash($pass, PASSWORD_BCRYPT),
                'userlevelid' => 4
            ]);

            session()->setFlashdata('sukses', 'Registrasi berhasil. Silakan login.');
            return redirect()->to('/login');
        }
    }


}