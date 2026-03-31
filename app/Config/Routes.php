<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ['filter' => 'noauth']);
$routes->get('/login', 'Login::index', ['filter' => 'noauth']);
$routes->post('/login/cekUser', 'Login::cekUser', ['filter' => 'noauth']);
$routes->get('/dashboard', 'Main::index', ['filter' => 'auth']);
$routes->get('/dashboard/pelanggan', 'Main::dashboardpelanggan', ['filter' => 'auth']);
$routes->get('/register', 'Login::register');
$routes->get('/login/keluar', 'Login::keluar', ['filter' => 'auth']);
$routes->post('/register/simpan', 'Login::registerpelanggan');


$routes->group('', ['filter' => 'auth'], function ($routes) {
    //kategori
    $routes->get('/kategori', 'Kategori::index');
    $routes->get('/kategori/addkategori', 'Kategori::formtambah');
    $routes->post('/kategori/simpandata', 'Kategori::simpandata');
    $routes->get('/kategori/edit/(:any)', 'Kategori::formedit/$1');
    $routes->post('/kategori/updatedata', 'Kategori::updatedata');
    $routes->delete('/kategori/hapus/(:num)', 'Kategori::hapus/$1');
    $routes->get('/kategori/hapus/(:num)', 'Kategori::index');
    $routes->post('/kategori', 'Kategori::index');
    $routes->get('/kategori/getlaporankategori', 'Kategori::getLaporankategori');


    //satuan
    $routes->get('/satuan', 'Satuan::index');
    $routes->get('/satuan/addsatuan', 'Satuan::formtambah');
    $routes->post('/satuan/simpandata', 'Satuan::simpandata');
    $routes->get('/satuan/edit/(:any)', 'Satuan::formedit/$1');
    $routes->post('/satuan/updatedata', 'Satuan::updatedata');
    $routes->delete('/satuan/hapus/(:num)', 'Satuan::hapus/$1');
    $routes->get('/satuan/hapus/(:num)', 'Satuan::index');
    $routes->post('/satuan', 'Satuan::index');
    $routes->get('/satuan/getlaporansatuan', 'Satuan::getLaporansatuan');


    //sparepart
    $routes->get('/sparepart', 'Sparepart::index');
    $routes->get('/sparepart/addsparepart', 'Sparepart::formtambah');
    $routes->post('/sparepart/simpandata', 'Sparepart::simpandata');
    $routes->get('/sparepart/edit/(:any)', 'Sparepart::edit/$1');
    $routes->post('/sparepart/updatedata', 'Sparepart::updatedata');
    $routes->delete('/sparepart/hapus/(:any)', 'Sparepart::hapus/$1');
    $routes->get('/sparepart/hapus/(:num)', 'Sparepart::index');
    $routes->post('/sparepart', 'Sparepart::index');
    $routes->get('/sparepart/getlaporansparepart', 'Sparepart::getLaporansparepart');
    $routes->get('/sparepart/downloadLaporanSparepart', 'Sparepart::downloadLaporanSparepart');



    //Jenis
    $routes->get('/jenis', 'Jenis::index');
    $routes->get('/jenis/addjenis', 'Jenis::formtambah');
    $routes->post('/jenis/simpandata', 'Jenis::simpandata');
    $routes->get('/jenis/edit/(:any)', 'Jenis::edit/$1');
    $routes->post('/jenis/updatedata', 'Jenis::updatedata');
    $routes->delete('/jenis/hapus/(:any)', 'Jenis::hapus/$1');
    $routes->get('/jenis/hapus/(:num)', 'Jenis::index');
    $routes->post('/jenis', 'Jenis::index');
    $routes->get('/jenis/getlaporanjenis', 'Jenis::getLaporanjenis');
    $routes->get('/jenis/downloadLaporanJenis', 'Jenis::downloadLaporanJenis');



    //pelanggan
    $routes->get('/pelanggan', 'Pelanggan::index');
    $routes->get('/pelanggan/addpelanggan', 'Pelanggan::formtambah');
    $routes->post('/pelanggan/simpandata', 'Pelanggan::simpandata');
    $routes->get('/pelanggan/edit/(:any)', 'Pelanggan::formedit/$1');
    $routes->post('/pelanggan/updatedata', 'Pelanggan::updatedata');
    $routes->delete('/pelanggan/hapus/(:num)', 'Pelanggan::hapus/$1');
    $routes->get('/pelanggan/downloadLaporanPelanggan', 'Pelanggan::downloadLaporanPelanggan');
    $routes->get('/pelanggan/hapus/(:num)', 'Pelanggan::index');
    $routes->post('/pelanggan', 'Pelanggan::index');
    $routes->get('/pelanggan/getlaporanpelanggan', 'Pelanggan::getLaporanpelanggan');


    //add sparepartmasuk
    $routes->get('/sparepartmasuk', 'Sparepartmasuk::index');
    $routes->post('/sparepartmasuk/dataTemp', 'Sparepartmasuk::dataTemp');
    $routes->post('/sparepartmasuk/ambilDataSparepart', 'Sparepartmasuk::ambilDataSparepart');
    $routes->post('/sparepartmasuk/simpanTemp', 'Sparepartmasuk::simpanTemp');
    $routes->post('/sparepartmasuk/hapusTemp', 'Sparepartmasuk::hapus');
    $routes->post('/sparepartmasuk/cariDataSparepart', 'Sparepartmasuk::cariDataSparepart');
    $routes->post('/sparepartmasuk/detailCariSparepart', 'Sparepartmasuk::detailCariSparepart');
    $routes->post('/sparepartmasuk/selesaiTransaksi', 'Sparepartmasuk::simpanTransaksi');


    //update Sparepartmasuk
    $routes->get('/sparepartmasuk/data', 'Sparepartmasuk::data');
    $routes->post('/sparepartmasuk/data', 'Sparepartmasuk::data');
    $routes->post('/sparepartmasuk/detailItem', 'Sparepartmasuk::detailItem');
    $routes->get('/sparepartmasuk/edit/(:any)', 'Sparepartmasuk::edit/$1');
    $routes->post('/sparepartmasuk/dataDetail', 'Sparepartmasuk::dataDetail');
    $routes->post('/sparepartmasuk/editItem', 'Sparepartmasuk::editItem');
    $routes->post('/sparepartmasuk/simpanDetail', 'Sparepartmasuk::simpanDetail');
    $routes->post('/sparepartmasuk/updateItem', 'Sparepartmasuk::updateItem');
    $routes->post('/sparepartmasuk/hapusItemDetail', 'Sparepartmasuk::hapusItemDetail');
    $routes->post('/sparepartmasuk/hapusTransaksi', 'Sparepartmasuk::hapusTransaksi');


    //Servis masuk
    $routes->get('/servismasuk', 'Servismasuk::index');
    $routes->post('/servismasuk/dataTemp', 'Servismasuk::dataTemp');
    $routes->post('/servismasuk/cariDataPelanggan', 'Servismasuk::cariDataPelanggan');
    $routes->post('/servismasuk/detailCariPelanggan', 'Servismasuk::detailCariPelanggan');
    $routes->post('/servismasuk/ambilDataPelanggan', 'Servismasuk::ambilDataPelanggan');
    $routes->post('/servismasuk/simpanTemp', 'Servismasuk::simpanTemp');
    $routes->post('/servismasuk/hapusTemp', 'Servismasuk::hapus');
    $routes->post('/servismasuk/selesaiTransaksi', 'Servismasuk::simpanTransaksi');
    $routes->get('/servismasuk/edit/(:any)', 'Servismasuk::edit/$1');
    $routes->post('/servismasuk/hapusItemDetail', 'Servismasuk::hapusItemDetail');
    $routes->post('/servismasuk/hapusServismasuk', 'Servismasuk::hapusTransaksi');
    $routes->post('/servismasuk/editItem', 'Servismasuk::editItem');
    $routes->post('/servismasuk/updateItem', 'Servismasuk::updateItem');
    $routes->get('/servismasuk/data', 'Servismasuk::data');
    $routes->post('/servismasuk/data', 'Servismasuk::data');
    $routes->post('/servismasuk/detailItem', 'Servismasuk::detailItem');
    $routes->get('/servismasuk/printfaktur/(:any)', 'Servismasuk::cetakFaktur/$1');
    $routes->post('/servismasuk/hapusServismasuk', 'Servismasuk::hapusTransaksi');
    $routes->post('/servismasuk/simpanDetail', 'Servismasuk::simpanDetail');


    //transaksi
    $routes->get('/transaksi', 'Transaksi::index');
    $routes->post('/transaksi/dataTemp', 'Transaksi::dataTemp');
    $routes->post('/transaksi/cariDataJenis', 'Transaksi::cariDataJenis');
    $routes->post('/transaksi/detailCariJenis', 'Transaksi::detailCariJenis');
    $routes->post('/transaksi/ambilDataJenis', 'Transaksi::ambilDataJenis');
    $routes->post('/transaksi/cariDataServis', 'Transaksi::cariDataServis');
    $routes->post('/transaksi/detailDataServis', 'Transaksi::detailCariServismasuk');
    $routes->post('/transaksi/ambilDataServis', 'Transaksi::ambilDataServis');
    $routes->post('/transaksi/detailCariSparepart', 'Transaksi::detailCariSparepart');
    $routes->post('/transaksi/simpanTemp', 'Transaksi::simpanTemp');
    $routes->post('/transaksi/hapusTemp', 'Transaksi::hapus');
    $routes->post('/transaksi/selesaiTransaksi', 'Transaksi::simpanTransaksi');
    $routes->get('/transaksi/data', 'Transaksi::data');
    $routes->post('/transaksi/data', 'Transaksi::data');
    $routes->post('/transaksi/detailItem', 'Transaksi::detailItem');
    $routes->get('/transaksi/printtransaksi/(:any)', 'Transaksi::printTransaksi/$1');
    $routes->post('/transaksi/hapusTransaksi', 'Transaksi::hapusTransaksi');
    $routes->post('/transaksi/ubahstatus', 'Transaksi::ubahStatus');
    $routes->post('/transaksi/hapus', 'Transaksi::hapus');
    $routes->post('/servismasuk/dataDetail', 'Servismasuk::dataDetail');
    $routes->get('/transaksi/edit/(:any)', 'Transaksi::edit/$1');
    $routes->post('/transaksi/dataDetail', 'Transaksi::dataDetail');
    $routes->post('/transaksi/simpanDetail', 'Transaksi::simpanDetail');
    $routes->post('/transaksi/hapusDetail', 'Transaksi::hapusItemDetail');
    $routes->post('/transaksi/editItem', 'Transaksi::editItem');
    $routes->post('/transaksi/updateItem', 'Transaksi::updateItem');
    $routes->post('/transaksi/hapusTransaksi', 'Transaksi::hapusTransaksi');
    $routes->get('/transaksi/printfaktur/(:segment)', 'Transaksi::cetakFaktur/$1');

    // app/Config/Routes.php
    $routes->get('transaksi/kirimWaSelesai/(:segment)', 'Transaksi::kirimWaSelesai/$1');



    //komplain
    $routes->get('/komplain', 'Servismasuk::komplain');
    $routes->post('/komplain', 'Servismasuk::komplain');
    $routes->get('/komplain/laporankomplain', 'Servismasuk::getLaporankomplain');


    //pengembalian
    $routes->get('/pengembalian/data', 'Pengembalian::data');
    $routes->get('/pengembalian', 'Pengembalian::index');
    $routes->post('/pengembalian/detailDataTransaksi', 'Pengembalian::detailCariTransaksi');
    $routes->post('/pengembalian/cariDataTransaksi', 'Pengembalian::cariDataTransaksi');
    $routes->post('/pengembalian/simpan', 'Pengembalian::simpan');
    $routes->post('/pengembalian/data', 'Pengembalian::data');
    $routes->post('dashboard/submitKomplain', 'Servismasuk::submitKomplain');
    $routes->post('/pengembalian/delete/(:any)', 'Pengembalian::delete/$1');
    $routes->post('/pengembalian/detailItem', 'Transaksi::detailItem1');


    //user
    $routes->get('/user', 'User::index');
    $routes->get('/user/adduser', 'User::formtambah');
    $routes->post('/user/simpandata', 'User::simpandata');
    $routes->get('/user/edit/(:any)', 'User::formedit/$1');
    $routes->post('/user/updatedata', 'User::updatedata');
    $routes->get('/user/hapus/(:any)', 'User::hapus/$1');
    $routes->post('/user', 'user::index');
    $routes->get('/user/getlaporanuser', 'User::getLaporanuser');
    $routes->get('/user/downloadLaporanUser', 'User::downloadLaporanUser');
    $routes->get('/user/status/(:segment)/(:segment)', 'User::ubahStatus/$1/$2');


    //laporan sparepartmasuk
    $routes->get('/laporan', 'Laporan::index');
    $routes->get('/laporan/cetak-sparepart-masuk/(:num)/(:num)', 'Laporan::cetak_sparepart_masuk/$1/$2');
    $routes->post('/laporan/cetak-sparepart-masuk-periode', 'Laporan::cetak_sparepart_masuk_periode');
    $routes->get('/laporan/get-detail-sparepart/(:any)', 'Laporan::get_detail_sparepart/$1');
    $routes->get('/laporan/cetak-sparepart-masuk', 'Laporan::laporansparepartmasuk');
    $routes->get('/laporan/get_detail_sparepart/(:any)', 'Laporan::get_detail_sparepart/$1');


    //laporan transaksi
    $routes->get('/laporan', 'Laporan::index');
    $routes->get('/laporan/cetak-transaksi/(:num)/(:num)', 'Laporan::cetak_transaksi/$1/$2');
    $routes->post('/laporan/cetak-transaksi-periode', 'Laporan::cetak_transaksi_periode');
    $routes->get('/laporan/get-detail-transaksi/(:any)', 'Laporan::get_detail_transaksi/$1');
    $routes->get('/laporan/cetak-transaksi', 'Laporan::laporantransaksi');
    $routes->get('/laporan/get_detail_transaksi/(:any)', 'Laporan::get_detail_transaksi/$1');



    //laporan servis masuk
    $routes->get('/laporan', 'Laporan::index');
    $routes->get('/laporan/cetak-servis-masuk/(:num)/(:num)', 'Laporan::cetak_servis_masuk/$1/$2');
    $routes->post('/laporan/cetak-servis-masuk-periode', 'Laporan::cetak_servis_masuk_periode');
    $routes->get('/laporan/get-detail-servis/(:any)', 'Laporan::get_detail_servis_masuk/$1');
    $routes->get('/laporan/cetak-servis-masuk', 'Laporan::laporanservismasuk');
    $routes->get('/laporan/get_detail_servismasuk/(:any)', 'Laporan::get_detail_servis_masuk/$1');



    //laporan pemakaian sparepart
    $routes->get('/laporan', 'Laporan::index');
    $routes->get('/laporan/cetak-pemakaian-sparepart/(:num)/(:num)', 'Laporan::cetak_pemakaian_sparepart/$1/$2');
    $routes->post('/laporan/cetak-pemakaian-sparepart-periode', 'Laporan::cetak_pemakaian_sparepart_periode');
    $routes->get('/laporan/get-detail-pemakaian-sparepart/(:any)', 'Laporan::get_detail_pemakaian_sparepart/$1');
    $routes->get('/laporan/cetak-pemakaian-sparepart', 'Laporan::laporanpemakaiansparepart');

    $routes->get('/laporan/pemakaian-sparepart', 'Laporan::laporanpemakaiansparepart');
    $routes->post('/laporan/cetak-pemakaian-sparepart-periode', 'Laporan::cetak_pemakaian_sparepart_periode');
    $routes->get('/laporan/cetak-pemakaian-sparepart-periode', 'Laporan::cetak_pemakaian_sparepart_periode');
    $routes->post('/laporan/export-excel-sparepart', 'Laporan::export_excel');

});

$routes->get('/', 'Home::index', ['filter' => 'noauth']);
$routes->get('/about', 'Home::about', ['filter' => 'noauth']);
$routes->get('/service', 'Home::service', ['filter' => 'noauth']);
$routes->get('/team', 'Home::team', ['filter' => 'noauth']);
$routes->get('/contact', 'Home::contact', ['filter' => 'noauth']);
$routes->get('/appointment', 'Home::appointment', ['filter' => 'noauth']);
$routes->get('/testimonial', 'Home::testimonial', ['filter' => 'noauth']);
$routes->get('/feature', 'Home::feature', ['filter' => 'noauth']);












