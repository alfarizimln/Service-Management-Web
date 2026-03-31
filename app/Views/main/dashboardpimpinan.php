<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Cetak Laporan</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<b>Pilih Laporan yang Ingin Dicetak</b>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div id="mainContent">

    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item active" aria-current="page">Laporan</li>
            </ol>
        </nav>
    </div>

</div>

<style>
    .report-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }

    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 24px;
        color: white;
        margin-bottom: 15px;
    }
</style>

<div class="row">
    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card report-card text-center p-3 shadow-sm"
            onclick="window.location='<?= site_url('laporan/cetak-sparepart-masuk') ?>'">
            <div class="icon-circle bg-success mx-auto">
                <i class="fa fa-cogs"></i>
            </div>
            <h5 class="font-weight-bold">Sparepart Masuk</h5>
            <p class="text-muted mb-0">Lihat & cetak data sparepart yang masuk</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card report-card text-center p-3 shadow-sm"
            onclick="window.location='<?= site_url('laporan/cetak-sparepart-masuk') ?>'">
            <div class="icon-circle bg-danger mx-auto">
                <i class="fa fa-tools fa-1x text-white"></i>
            </div>
            <h5 class="font-weight-bold mt-2">Pemakaian Sparepart</h5>
            <p class="text-muted mb-0">Lihat & cetak data sparepart yang masuk</p>
        </div>
    </div>


    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card report-card text-center p-3 shadow-sm"
            onclick="window.location='<?= site_url('laporan/cetak-servis-masuk') ?>'">
            <div class="icon-circle bg-warning mx-auto">
                <i class="fa fa-wrench"></i>
            </div>
            <h5 class="font-weight-bold">Servis Masuk</h5>
            <p class="text-muted mb-0">Laporan perangkat yang diservis</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card report-card text-center p-3 shadow-sm"
            onclick="window.location='<?= site_url('laporan/cetak-transaksi') ?>'">
            <div class="icon-circle bg-primary mx-auto">
                <i class="fa fa-money-bill"></i>
            </div>
            <h5 class="font-weight-bold">Transaksi</h5>
            <p class="text-muted mb-0">Laporan transaksi pembayaran servis</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card report-card text-center p-3 shadow-sm"
            onclick="window.location='<?= site_url('laporan/cetak-servis-selesai') ?>'">
            <div class="icon-circle bg-secondary mx-auto">
                <i class="fa fa-check-circle"></i>
            </div>
            <h5 class="font-weight-bold">Servis Selesai</h5>
            <p class="text-muted mb-0">Laporan perangkat yang sudah selesai</p>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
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

<!-- Sembunyikan isi dashboard saat loading -->
<style>
    #mainContent {
        display: none;
    }
</style>

<!-- Bungkus isi dashboard dengan ID -->
<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            document.getElementById('loadingOverlay').style.display = 'none';
            document.getElementById('mainContent').style.display = 'block';
        }, 1500); // 1.5 detik delay
    });
</script>

<?= $this->endSection('isi') ?>