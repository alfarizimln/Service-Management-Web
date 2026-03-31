<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Laporan Daftar Komplain</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-md btn-warning" onclick="location.href=('/komplain')">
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
                <h5><b>Laporan Daftar Komplain</b></h5>
            </div>
        </div>

        <!-- Tabel Laporan -->
        <div class="row">
            <div class="col-12 table-responsive">
                <?php
                $totalKomplain = count($data); // total semua data
                $terisiKomplain = 0;

                foreach ($data as $val) {
                    if (!empty($val['komplain'])) {
                        $terisiKomplain++;
                    }
                }
                ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr style="text-align: center;">
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Tangggal Komplain</th>
                            <th>Komplain</th>
                            <th>Detail Komplain</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data)): ?>
                            <tr style="text-align: center;">
                                <td colspan="5">- Tidak ada data komplain -</td>
                            </tr>
                        <?php else: ?>

                            <?php $no = 1;
                            foreach ($data as $val): ?>
                                <tr style="text-align: center;">
                                    <td><?= $no++ ?></td>
                                    <td><?= $val['nama_pelanggan'] ?: '-' ?></td>
                                    <td><?= !empty($val['tglkomplain']) ? date('d-m-Y', strtotime($val['tglkomplain'])) : '-' ?>
                                    </td>
                                    <td><?= $val['komplain'] ?: '-' ?></td>
                                    <td><?= $val['detailkomplain'] ?: '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                <?php if (!empty($data)): ?>
                    <div class="mt-3" style="text-align: left;">
                        <p><b>Total Data Komplain:</b> <?= $terisiKomplain ?> Data</p>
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
            <div class="col-12">
                <button onclick="printContent('div1')" class="btn btn-primary"><i class="fa fa-print mr-2"></i>
                    Cetak</button>
            </div>
        </div>
    </div>
</div>

<script>
    function printContent(el) {
        var restorepage = document.body.innerHTML;
        var printcontent = document.getElementById(el).innerHTML;
        document.body.innerHTML = printcontent;
        window.print();
        document.body.innerHTML = restorepage;
    }
</script>
<?= $this->endSection('isi') ?>