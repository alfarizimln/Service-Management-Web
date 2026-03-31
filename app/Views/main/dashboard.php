<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><i class="fas fa-tachometer-alt mr-2"></i><b>Dashboard</b></h3>
<?= $this->endSection() ?>

<?= $this->section('subjudul') ?>
<div class="text-muted">
    <i class="fas fa-home mr-1"></i> Selamat datang di Sistem Informasi Jasa Servis
</div>
<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div id="mainContent">
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <?php if ($levelUser == 1): ?>
                <!-- Dashboard untuk level 1 (Admin) -->

                <!-- Summary Cards -->
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Pelanggan</span>
                                <span class="info-box-number">
                                    <h3><b><?= $totalPelanggan ?></b></h3>
                                </span>
                                <a href="<?= site_url('pelanggan') ?>" class="small-box-footer text-info">
                                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-list"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Kategori</span>
                                <span class="info-box-number">
                                    <h3><b><?= $totalKategori ?></b></h3>
                                </span>
                                <a href="<?= site_url('kategori') ?>" class="small-box-footer text-success">
                                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-cogs"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Sparepart</span>
                                <span class="info-box-number">
                                    <h3><b><?= $totalSparepart ?></b></h3>
                                </span>
                                <a href="<?= site_url('sparepart') ?>" class="small-box-footer text-warning">
                                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-tools"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Jenis Servis</span>
                                <span class="info-box-number">
                                    <h3><b><?= $totalJenisServis ?></b></h3>
                                </span>
                                <a href="<?= site_url('jenis') ?>" class="small-box-footer text-danger">
                                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Service Card -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-secondary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-wrench mr-1"></i> Total Semua Servis</h3>
                            </div>
                            <div class="card-body text-center">
                                <h1 class="text-secondary"><?= $totalServismasuk ?></h1>
                                <p>Total keseluruhan servis yang masuk ke sistem</p>
                                <a href="<?= site_url('servismasuk/data') ?>" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-eye mr-1"></i> Lihat Semua Data
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service Status Cards -->
                <div class="row">
                    <!-- Card 1: Belum Diproses -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card card-danger">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-clock mr-1"></i> Belum Diproses</h3>
                            </div>
                            <div class="card-body text-center">
                                <h1 class="text-danger"><?= $totalBelumProses ?></h1>
                                <p>Servis belum diproses</p>
                                <a href="<?= site_url('servismasuk/data') ?>" class="btn btn-danger btn-sm">
                                    <i class="fas fa-eye mr-1"></i> Lihat Data
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Sedang Proses -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card card-warning">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-spinner mr-1"></i> Sedang Proses</h3>
                            </div>
                            <div class="card-body text-center">
                                <h1 class="text-warning"><?= $totalSedangProses ?></h1>
                                <p>Servis sedang dikerjakan</p>
                                <a href="<?= site_url('servismasuk/data') ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-eye mr-1"></i> Lihat Data
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Selesai -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-check-circle mr-1"></i> Selesai</h3>
                            </div>
                            <div class="card-body text-center">
                                <h1 class="text-primary"><?= $totalSelesai ?></h1>
                                <p>Servis selesai, siap diambil</p>
                                <a href="<?= site_url('servismasuk/data') ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye mr-1"></i> Lihat Data
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Sudah Diambil -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card card-success">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-handshake mr-1"></i> Sudah Diambil</h3>
                            </div>
                            <div class="card-body text-center">
                                <h1 class="text-success"><?= $totalDiambil ?></h1>
                                <p>Sudah diambil & dibayar</p>
                                <a href="<?= site_url('servismasuk/data') ?>" class="btn btn-success btn-sm">
                                    <i class="fas fa-eye mr-1"></i> Lihat Data
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service Progress Chart (Optional Enhancement) -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Status Servis</h3>
                            </div>
                            <div class="card-body">
                                <div class="progress-group">
                                    <span
                                        class="float-right"><b><?= $totalBelumProses ?></b>/<?= $totalServismasuk ?></span>
                                    <span class="progress-text">Belum Diproses</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-danger"
                                            style="width: <?= $totalServismasuk > 0 ? ($totalBelumProses / $totalServismasuk) * 100 : 0 ?>%">
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-group">
                                    <span
                                        class="float-right"><b><?= $totalSedangProses ?></b>/<?= $totalServismasuk ?></span>
                                    <span class="progress-text">Sedang Proses</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-warning"
                                            style="width: <?= $totalServismasuk > 0 ? ($totalSedangProses / $totalServismasuk) * 100 : 0 ?>%">
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-group">
                                    <span class="float-right"><b><?= $totalSelesai ?></b>/<?= $totalServismasuk ?></span>
                                    <span class="progress-text">Selesai</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-primary"
                                            style="width: <?= $totalServismasuk > 0 ? ($totalSelesai / $totalServismasuk) * 100 : 0 ?>%">
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-group">
                                    <span class="float-right"><b><?= $totalDiambil ?></b>/<?= $totalServismasuk ?></span>
                                    <span class="progress-text">Sudah Diambil</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-success"
                                            style="width: <?= $totalServismasuk > 0 ? ($totalDiambil / $totalServismasuk) * 100 : 0 ?>%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Ringkasan Status</h3>
                            </div>
                            <div class="card-body">
                                <div class="callout callout-info">
                                    <h5><i class="fas fa-info mr-1"></i> Status Aktif</h5>
                                    <p>Servis yang sedang dalam proses:
                                        <strong><?= $totalBelumProses + $totalSedangProses + $totalSelesai ?></strong></p>
                                </div>
                                <div class="callout callout-success">
                                    <h5><i class="fas fa-check mr-1"></i> Servis Selesai</h5>
                                    <p>Servis yang telah selesai dan sudah diambil: <strong><?= $totalDiambil ?></strong>
                                    </p>
                                </div>
                                <?php if ($totalBelumProses > 0): ?>
                                    <div class="callout callout-warning">
                                        <h5><i class="fas fa-exclamation-triangle mr-1"></i> Perhatian</h5>
                                        <p>Ada <strong><?= $totalBelumProses ?></strong> servis yang belum diproses!</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>


            <?php else: ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-info text-white text-center">
                                <h3 class="mb-0">
                                    <i class="fas fa-smile-beam mr-2"></i> Selamat Datang
                                    <strong><?= session()->get('namauser') ?>!</strong>
                                </h3>
                            </div>
                            <div class="card-body text-center">
                                <p class="lead">
                                    Anda login sebagai Pelanggan<br>
                                    Silakan gunakan menu yang tersedia untuk melihat data servis Anda.
                                </p>

                                <hr class="my-4">

                                <div class="row justify-content-center">
                                    <div class="col-md-4">
                                        <a href="<?= site_url('/dashboard/pelanggan') ?>"
                                            class="btn btn-outline-info btn-block btn-lg">
                                            <i class="fas fa-clipboard-list mr-2"></i> Informasi Data Servis
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-light text-muted text-center small">
                                Sistem Layanan Servis
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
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

<?= $this->endSection(); ?>