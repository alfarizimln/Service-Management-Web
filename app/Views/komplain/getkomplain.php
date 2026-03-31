<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Daftar Komplain</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>

<!-- Tombol kembali atau cetak jika diperlukan -->
<?= form_button('', '<i class="fa fa-print"> </i> Cetak Laporan', [
    'class' => 'btn btn-danger',
    'onclick' => "location.href=('" . site_url('komplain/laporankomplain') . "')"
]) ?>

<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div id="mainContent">

    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Komplain</li>
            </ol>
        </nav>
    </div>

    <?= session()->getFlashdata('sukses') ?>
    <?= form_open('komplain') ?>

    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Cari Nama Pelanggan" name="cari" value="<?= $cari; ?>">
        <div class="input-group-append">
            <button class="btn btn-outline-primary" type="submit" id="tombolcari" name="tombolcari">
                <i class="fa fa-search"></i>
            </button>
        </div>
    </div>
    <?= form_close(); ?>

    <span class="badge badge-success">
        <h6><?= "Total Data : $totaldata"; ?></h6>
    </span>
    <br><br>

    <table class="table table-striped table-bordered" style="width: 100%;">
        <thead>
            <tr align="center">
                <th style="width: 5%;">No</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Komplain</th>
                <th>Komplain</th>
                <th>Detail Komplain</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tampildata)): ?>
                <tr style="text-align: center;">
                    <td colspan="5">- Tidak ada data komplain -</td>
                </tr>
            <?php else: ?>
                <?php $no = 1;
                foreach ($tampildata as $row): ?>
                    <tr style="text-align: center;">
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_pelanggan'] ?: '-' ?></td>
                        <td><?= !empty($row['tglkomplain']) ? date('d-m-Y', strtotime($row['tglkomplain'])) : '-' ?></td>
                        <td><?= $row['komplain'] ?: '-' ?></td>
                        <td><?= $row['detailkomplain'] ?: '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="float-center">
        <?= $pager->links('komplain', 'paging'); ?>
    </div>
</div>

<!-- Animasi Loading -->
<div id="loadingOverlay" style="
    position: fixed;
    z-index: 9999;
    top: 0;
    left: 0;
    height: 100vh;
    width: 100vw;
    background: white;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
">
    <div class="spinner-border text-success" style="width: 4rem; height: 4rem;" role="status">
        <span class="sr-only">Loading...</span>
    </div>
    <p class="mt-3"></p>
</div>

<style>
    #mainContent {
        display: none;
    }
</style>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            document.getElementById('loadingOverlay').style.display = 'none';
            document.getElementById('mainContent').style.display = 'block';
        }, 1500);
    });
</script>

<?= $this->endSection('isi') ?>