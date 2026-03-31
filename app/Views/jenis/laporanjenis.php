<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Laporan Data Jenis Servis</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-md btn-warning" onclick="location.href=('/jenis')">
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
                <h5><b>Laporan Data Jenis Servis</b></h5>
                <?php if (!empty($selectedKategori)): ?>
                    <?php
                    // Ambil nama kategori yang dipilih
                    $kategoriNama = '';
                    foreach ($kategorilist as $kat) {
                        if ($kat['idkategori'] == $selectedKategori) {
                            $kategoriNama = $kat['namakategori'];
                            break;
                        }
                    }
                    ?>
                    <p class="mt-2"><b>Kategori:</b> <?= $kategoriNama ?></p>
                <?php endif; ?>

            </div>
        </div>

        <div class="no-print">
            <form method="get" action="<?= base_url('jenis/getlaporanjenis') ?>">
                <div class="form-group">
                    <label for="kategori">Filter Kategori:</label>
                    <select name="kategori" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Semua --</option>
                        <?php foreach ($kategorilist as $kat): ?>
                            <option value="<?= $kat['idkategori'] ?>" <?= $selectedKategori == $kat['idkategori'] ? 'selected' : '' ?>>
                                <?= $kat['namakategori'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>

        <!-- Tabel Laporan -->
        <div class="row">
            <div class="col-12 table-responsive">
                <?php $totalJenisServis = count($data); ?>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr style="text-align: center;">
                            <th>No</th>
                            <th>Kode Jenis</th>
                            <th>Nama Jenis</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($data as $val): ?>
                            <tr style="text-align: center;">
                                <td><?= $no++ ?></td>
                                <td><?= $val['jeniskode'] ?></td>
                                <td><?= $val['jenisnama'] ?></td>
                                <td><?= $val['namakategori'] ?></td>
                                <td>Rp. <?= number_format($val['jenisharga'], 0); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (!empty($data)): ?>
                    <div class="mt-3" style="text-align: left;">
                        <b>Total Data Jenis Servis: <?= $totalJenisServis ?></b>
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
            <a href="<?= site_url('jenis/downloadLaporanJenis') ?>" class="btn btn-danger" target="_blank">
                <i class="fa fa-download mr-2"></i> Unduh PDF
            </a>
        </div>
    </div>
</div>

<?= $this->endSection('isi') ?>