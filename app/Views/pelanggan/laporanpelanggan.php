<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Laporan Data Pelanggan</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-md btn-warning" onclick="location.href=('/pelanggan')">
    <i class="fa fa-backward mr-2"></i>Kembali
</button>

<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>
<div class="card card-outline">
    <div class="invoice p-3 mb-3" id="div1">
        <!-- Kop Surat -->
        <div class="row">
            <div class="col-12">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 20%;">
                            <img src="<?= base_url() ?>/dist/img/logo.png" width="100" alt="">
                        </td>
                        <td class="text-center" style="width: 60%;">
                            <h3 class="mb-0"><b>DIFO.COM SERVICE</b></h3>
                            <small>Jl. Singgalang 1 No.2A, Gunung Pangilun, Padang<br>089531934568</small>
                        </td>
                        <td style="width: 20%;"></td>
                    </tr>
                </table>
                <hr style="height: 5px; background-color: black; border: none;">
            </div>
        </div>

        <!-- Judul Laporan -->
        <div class="row mb-4 mt-4">
            <div class="col-12 text-center">
                <h5><b>Laporan Data Pelanggan</b></h5>
            </div>
        </div>

        <!-- Tabel Laporan -->
        <div class="row">
            <div class="col-12 table-responsive">
                <?php $totalPelanggan = count($data); ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr style="text-align: center;">
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>No.HP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($data as $val): ?>
                            <tr style="text-align: center;">
                                <td><?= $no++ ?></td>
                                <td><?= $val['kode_pelanggan'] ?></td>
                                <td><?= $val['nama_pelanggan'] ?></td>
                                <td><?= $val['alamat_pelanggan'] ?></td>
                                <td><?= $val['nohp_pelanggan'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (!empty($data)): ?>
                    <div class="mt-3" style="text-align: left;">
                        <b>Total Data Pelanggan: <?= $totalPelanggan ?></b>
                    </div>
                <?php endif; ?>

                <!-- Tanda Tangan -->
                <div class="mt-5" style="width: 300px; float: right; text-align: center;">
                    Padang, <?= date('d F Y') ?><br><br>
                    <b>Pimpinan</b><br><br><br><br>
                    <u><b>Difo.Com</b></u>
                </div>
            </div>
        </div>

        <!-- Tombol Print -->
        <div class="row no-print mt-5">
            <a href="<?= site_url('pelanggan/downloadLaporanPelanggan') ?>" class="btn btn-danger" target="_blank">
                <i class="fa fa-download mr-2"></i> Unduh PDF
            </a>
        </div>
    </div>
</div>

<?= $this->endSection('isi') ?>