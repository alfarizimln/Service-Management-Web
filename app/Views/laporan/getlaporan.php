<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Laporan</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<b>Silakan pilih jenis laporan yang ingin dicetak</b>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Laporan</li>
        </ol>
    </nav>
</div>

<style>
    .report-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        border: none;
        min-width: 200px;
        flex: 1;
        margin: 0 10px;
    }

    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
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
        margin: 0 auto 15px auto;
    }

    .report-title {
        font-weight: 600;
        font-size: 18px;
    }

    .report-desc {
        font-size: 14px;
        color: #6c757d;
    }

    @media (max-width: 991.98px) {
        .report-container {
            flex-direction: column;
        }

        .report-card {
            margin-bottom: 20px;
        }
    }
</style>

<!-- Satu Baris Laporan -->
<div class="d-flex flex-wrap justify-content-between report-container">
    <div class="card report-card text-center p-4 shadow-sm"
        onclick="window.location='<?= site_url('laporan/cetak-sparepart-masuk') ?>'">
        <div class="icon-circle bg-success">
            <i class="fa fa-cogs"></i>
        </div>
        <div class="report-title">Sparepart Masuk</div>
        <div class="report-desc">Cetak data sparepart masuk</div>
    </div>

    <div class="card report-card text-center p-4 shadow-sm"
        onclick="window.location='<?= site_url('laporan/cetak-pemakaian-sparepart') ?>'">
        <div class="icon-circle bg-danger">
            <i class="fa fa-tools"></i>
        </div>
        <div class="report-title">Pemakaian Sparepart</div>
        <div class="report-desc">Cetak sparepart terpakai</div>
    </div>

    <div class="card report-card text-center p-4 shadow-sm"
        onclick="window.location='<?= site_url('laporan/cetak-servis-masuk') ?>'">
        <div class="icon-circle bg-warning">
            <i class="fa fa-wrench"></i>
        </div>
        <div class="report-title">Servis Masuk</div>
        <div class="report-desc">Perangkat yang diservis</div>
    </div>

    <div class="card report-card text-center p-4 shadow-sm"
        onclick="window.location='<?= site_url('laporan/cetak-transaksi') ?>'">
        <div class="icon-circle bg-primary">
            <i class="fa fa-money-bill"></i>
        </div>
        <div class="report-title">Transaksi</div>
        <div class="report-desc">Pembayaran servis</div>
    </div>
</div>

<?= $this->endSection('isi') ?>
