<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Laporan Pemakaian Sparepart</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<button type="button" class="btn btn-sm btn-warning shadow-sm" onclick="location.href='<?= site_url('/laporan') ?>'">
    <i class="fa fa-arrow-left mr-2"></i>Kembali
</button>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<style>
    .custom-card {
        border: 1px solid #e3e6f0;
        border-radius: 10px;
        transition: 0.3s ease;
    }

    .custom-card:hover {
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    .custom-label {
        font-weight: 600;
        color: #4e73df;
    }

    .form-group-conditional {
        display: none;
    }

    /* Style khusus untuk print */
    @media print {
        .table-header {
            background-color: #4e73df !important;
            color: white !important;
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .table-total {
            background-color: #f8f9fc !important;
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .no-print {
            display: none !important;
        }

        .table,
        .table th,
        .table td {
            border: 1px solid #000 !important;
        }

        .table th {
            font-weight: bold !important;
            border: 2px solid #000 !important;
        }

        .sub-table {
            margin-top: 10px !important;
            border: 1px solid #000 !important;
        }

        .sub-table th,
        .sub-table td {
            border: 1px solid #000 !important;
            font-size: 0.85em !important;
            padding: 4px !important;
        }
    }

    .table-header-alt {
        border: 3px solid #000 !important;
        font-weight: bold !important;
        text-align: center !important;
    }

    .table-header-alt th {
        text-align: center !important;
        vertical-align: middle !important;
    }

    .badge-rank {
        font-size: 0.9em;
        padding: 0.5em 0.8em;
    }

    /* Style untuk sub tabel */
    .sub-table {
        width: 100%;
        margin-top: 15px;
        margin-bottom: 15px;
        font-size: 0.9em;
        border: 1px solid #dee2e6;
    }

    .sub-table thead th {
        background-color: #e9ecef;
        color: #495057;
        text-align: center;
        font-weight: bold;
        padding: 8px;
        border: 1px solid #dee2e6;
        font-size: 0.85em;
    }

    .sub-table tbody td {
        text-align: center;
        padding: 6px 8px;
        border: 1px solid #dee2e6;
        vertical-align: middle;
        font-size: 0.85em;
    }

    .sub-table tbody tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    /* Style untuk row bulan */
    .month-row {
        background-color: #f1f3f4;
        font-weight: bold;
    }

    .month-row td {
        padding: 12px 8px;
        border-top: 2px solid #4e73df;
        border-bottom: 1px solid #dee2e6;
    }

    /* Style untuk detail row */
    .detail-section {
        background-color: #fafbfc;
        padding: 15px;
    }

    .detail-info {
        margin-bottom: 10px;
        font-weight: 600;
        color: #495057;
        font-size: 0.9em;
    }

    /* Responsive untuk mobile */
    @media (max-width: 768px) {
        .sub-table {
            font-size: 0.8em;
        }

        .sub-table th,
        .sub-table td {
            padding: 4px 6px;
            font-size: 0.75em;
        }
    }

    /* Style untuk ranking badge */
    .rank-1 {
        background-color: #ffd700;
        color: #000;
    }

    .rank-2 {
        background-color: #c0c0c0;
        color: #000;
    }

    .rank-3 {
        background-color: #cd7f32;
        color: #fff;
    }

    .rank-top {
        background-color: #28a745;
        color: #fff;
    }

    .rank-bottom {
        background-color: #dc3545;
        color: #fff;
    }

    .rank-middle {
        background-color: #6c757d;
        color: #fff;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card custom-card shadow-sm">
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center">
                <i class="fa fa-calendar-alt mr-2"></i> Pencarian Data Pemakaian Sparepart
            </div>
            <div class="card-body bg-white">
                <form method="post" action="<?= site_url('/laporan/cetak-pemakaian-sparepart-periode') ?>">

                    <!-- Pilihan Jenis Laporan -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="custom-label" for="jenis_laporan">Jenis Laporan</label>
                                <select name="jenis_laporan" id="jenis_laporan" class="form-control" required>
                                    <option value="">-- Pilih Jenis Laporan --</option>
                                    <option value="tanggal" <?= (set_value('jenis_laporan') == 'tanggal') ? 'selected' : '' ?>>Per Tanggal</option>
                                    <option value="bulan" <?= (set_value('jenis_laporan') == 'bulan') ? 'selected' : '' ?>>
                                        Per Bulan</option>
                                    <option value="tahun" <?= (set_value('jenis_laporan') == 'tahun') ? 'selected' : '' ?>>
                                        Per Tahun</option>
                                    <option value="paling_sering" <?= (set_value('jenis_laporan') == 'paling_sering') ? 'selected' : '' ?>>Paling Sering Digunakan</option>
                                    <option value="paling_sedikit" <?= (set_value('jenis_laporan') == 'paling_sedikit') ? 'selected' : '' ?>>Paling Sedikit Digunakan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Form Per Tanggal -->
                    <div id="form-tanggal" class="form-group-conditional">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="custom-label" for="tanggal_mulai">Tanggal Awal <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                        value="<?= set_value('tanggal_mulai') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="custom-label" for="tanggal_selesai">Tanggal Akhir <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                        value="<?= set_value('tanggal_selesai') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Per Bulan -->
                    <div id="form-bulan" class="form-group-conditional">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="custom-label" for="bulan">Bulan <span class="text-danger">*</span></label>
                                    <select name="bulan" id="bulan" class="form-control">
                                        <option value="">-- Pilih Bulan --</option>
                                        <?php
                                        $bulanIndo = [
                                            1 => 'Januari',
                                            2 => 'Februari',
                                            3 => 'Maret',
                                            4 => 'April',
                                            5 => 'Mei',
                                            6 => 'Juni',
                                            7 => 'Juli',
                                            8 => 'Agustus',
                                            9 => 'September',
                                            10 => 'Oktober',
                                            11 => 'November',
                                            12 => 'Desember'
                                        ];
                                        for ($i = 1; $i <= 12; $i++) {
                                            $selected = (set_value('bulan') == $i) ? 'selected' : '';
                                            echo "<option value='$i' $selected>{$bulanIndo[$i]}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="custom-label" for="tahun_bulan">Tahun <span class="text-danger">*</span></label>
                                    <select name="tahun" id="tahun_bulan" class="form-control">
                                        <option value="">-- Pilih Tahun --</option>
                                        <?php
                                        $tahunSekarang = date('Y');
                                        for ($t = $tahunSekarang; $t >= $tahunSekarang - 10; $t--) {
                                            $selected = (set_value('tahun') == $t) ? 'selected' : '';
                                            echo "<option value='$t' $selected>$t</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Per Tahun -->
                    <div id="form-tahun" class="form-group-conditional">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="custom-label" for="tahun_only">Tahun <span class="text-danger">*</span></label>
                                    <select name="tahun" id="tahun_only" class="form-control">
                                        <option value="">-- Pilih Tahun --</option>
                                        <?php
                                        for ($t = $tahunSekarang; $t >= $tahunSekarang - 10; $t--) {
                                            $selected = (set_value('tahun') == $t) ? 'selected' : '';
                                            echo "<option value='$t' $selected>$t</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary shadow-sm" name="caridata">
                            <i class="fa fa-search mr-2"></i> Cari Data
                        </button>
                        <button type="button" class="btn btn-secondary ml-2" onclick="resetForm()">
                            <i class="fa fa-sync-alt mr-2"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (isset($datalaporan) && !empty($datalaporan)): ?>
    <div class="card card-outline mt-4" id="div1">
        <div class="invoice p-3 mb-3">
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
                    <h5><b><?= isset($judulLaporan) ? $judulLaporan : 'Laporan Pemakaian Sparepart' ?></b></h5>
                </div>
            </div>

            <!-- Informasi Total -->
            <?php if (isset($totalItem)): ?>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="alert alert-info no-print">
                            <strong>Ringkasan:</strong>
                            <?php if (in_array($jenisLaporan, ['paling_sering', 'paling_sedikit'])): ?>
                                Menampilkan <?= $totalItem ?> sparepart dengan total penggunaan <?= $totalJumlah ?> unit
                            <?php else: ?>
                                Total <?= $totalItem ?>             <?= ($jenisLaporan == 'tahun') ? 'bulan' : 'transaksi' ?> dengan total
                                penggunaan <?= $totalJumlah ?> unit sparepart
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tabel Laporan -->
            <div class="row">
                <div class="col-12 table-responsive">
                    <?php if (in_array($jenisLaporan, ['paling_sering', 'paling_sedikit'])): ?>
                        <!-- Tabel untuk Analisis Penggunaan -->
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="table-header table-header-alt">
                                    <th style="width: 8%;"><strong>Ranking</strong></th>
                                    <th style="width: 15%;"><strong>Kode Sparepart</strong></th>
                                    <th style="width: 35%;"><strong>Nama Sparepart</strong></th>
                                    <th style="width: 20%;"><strong>Kategori</strong></th>
                                    <th style="width: 12%;"><strong>Total Digunakan</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($datalaporan)): ?>
                                    <?php
                                    $no = 1;
                                    foreach ($datalaporan as $val):
                                        // Tentukan badge class berdasarkan ranking
                                        $badgeClass = '';
                                        $rankText = $no;

                                        if ($jenisLaporan == 'paling_sering') {
                                            if ($no == 1) {
                                                $badgeClass = 'rank-1';
                                                $rankText = '' . $no;
                                            } elseif ($no == 2) {
                                                $badgeClass = 'rank-2';
                                                $rankText = '' . $no;
                                            } elseif ($no == 3) {
                                                $badgeClass = 'rank-3';
                                                $rankText = '' . $no;
                                            } elseif ($no <= 5) {
                                                $badgeClass = 'rank-top';
                                            } else {
                                                $badgeClass = 'rank-middle';
                                            }
                                        } else {
                                            // Untuk paling sedikit, ranking rendah adalah "masalah"
                                            if ($no <= 3) {
                                                $badgeClass = 'rank-bottom';
                                            } elseif ($no <= 5) {
                                                $badgeClass = 'rank-middle';
                                            } else {
                                                $badgeClass = 'rank-top';
                                            }
                                        }
                                        ?>
                                        <tr class="text-align-center">
                                            <td style="text-align: center;">
                                                <span class="badge badge-rank <?= $badgeClass ?>"><?= $rankText ?></span>
                                            </td>
                                            <td style="text-align: center; font-weight: bold;"><?= $val['detsprkode'] ?? 'N/A' ?></td>
                                            <td style="font-weight: 500;"><?= $val['sprnama'] ?? 'Nama tidak tersedia' ?></td>
                                            <td style="text-align: center;"><?= $val['namakategori'] ?? 'Tidak ada kategori' ?></td>
                                            <td style="text-align: center; font-weight: bold; color: black;">
                                                <?= number_format($val['total_digunakan'] ?? 0) ?> unit
                                            </td>
                                        </tr>
                                        <?php $no++; ?>
                                    <?php endforeach; ?>

                                    <!-- Row Total -->
                                    <tr class="table-total" style="font-weight: bold; background-color: #f8f9fc;">
                                        <td colspan="4" style="text-align: center; font-size: 1.1em;">
                                            <strong>TOTAL KESELURUHAN</strong>
                                        </td>
                                        <td style="text-align: center; font-size: 1.1em; color: black;">
                                            <strong><?= number_format($totalJumlah ?? 0) ?> unit</strong>
                                        </td>
                                        
                                    </tr>

                                    <!-- Row Statistik Tambahan -->
                                    
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center" style="padding: 30px; color: #7f8c8d;">
                                            <i class="fa fa-info-circle mr-2"></i>
                                            Tidak ada data sparepart untuk analisis
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <!-- Insight Box untuk Analisis -->
                        <?php if (!empty($datalaporan)): ?>
                            <div class="row mt-4 no-print">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0"><i class="fa fa-chart-bar mr-2"></i>Insight Analisis</h6>
                                        </div>
                                        <div class="card-body">
                                            <?php if ($jenisLaporan == 'paling_sering'): ?>
                                                <div class="alert alert-success">
                                                    <strong>Sparepart Terfavorit:</strong>
                                                    <em><?= $datalaporan[0]['sprnama'] ?? 'N/A' ?></em>
                                                    (<?= $datalaporan[0]['detsprkode'] ?? 'N/A' ?>)
                                                    telah digunakan sebanyak
                                                    <strong><?= number_format($datalaporan[0]['total_digunakan'] ?? 0) ?> unit</strong>
                                                    dalam <strong><?= $datalaporan[0]['frekuensi_penggunaan'] ?? 0 ?>
                                                        transaksi</strong>.
                                                </div>
                                                <p class="text-muted">
                                                    <i class="fa fa-lightbulb mr-1"></i>
                                                    <strong>Rekomendasi:</strong> Pertimbangkan untuk meningkatkan stok sparepart yang
                                                    sering digunakan
                                                    untuk menghindari kehabisan stok.
                                                </p>
                                            <?php else: ?>
                                                <div class="alert alert-warning">
                                                    <strong>Sparepart Jarang Digunakan:</strong>
                                                    <em><?= $datalaporan[0]['sprnama'] ?? 'N/A' ?></em>
                                                    (<?= $datalaporan[0]['detsprkode'] ?? 'N/A' ?>)
                                                    hanya digunakan sebanyak
                                                    <strong><?= number_format($datalaporan[0]['total_digunakan'] ?? 0) ?> unit</strong>
                                                    dalam <strong><?= $datalaporan[0]['frekuensi_penggunaan'] ?? 0 ?>
                                                        transaksi</strong>.
                                                </div>
                                                <p class="text-muted">
                                                    <i class="fa fa-lightbulb mr-1"></i>
                                                    <strong>Rekomendasi:</strong> Evaluasi apakah sparepart dengan penggunaan rendah
                                                    masih perlu
                                                    disimpan dalam jumlah besar, atau pertimbangkan strategi pemasaran untuk
                                                    meningkatkan penjualan.
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        </tbody>
                        </table>

                    <?php elseif ($jenisLaporan == 'tahun'): ?>
                        <!-- Tabel untuk Laporan Per Tahun (Langsung tampilkan semua detail) -->
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-header table-header-alt text-center">
                                    <th><strong>No</strong></th>
                                    <th><strong>Tanggal</strong></th>
                                    <th><strong>Bulan</strong></th>
                                    <th><strong>Kode Sparepart</strong></th>
                                    <th><strong>Nama Sparepart</strong></th>
                                    <th><strong>Jumlah</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($datalaporan)): ?>
                                    <?php
                                    $no = 1;
                                    $currentMonth = '';
                                    $monthlyTotal = 0;

                                    // Kumpulkan semua detail dari setiap bulan
                                    $allDetails = [];
                                    foreach ($datalaporan as $monthData) {
                                        if (isset($monthData['sparepart_details']) && !empty($monthData['sparepart_details'])) {
                                            foreach ($monthData['sparepart_details'] as $detail) {
                                                $detail['bulan_nama'] = isset($bulanIndo[$monthData['bulan_num']]) ?
                                                    $bulanIndo[$monthData['bulan_num']] : $monthData['nama_bulan'];
                                                $detail['bulan_num'] = $monthData['bulan_num'];
                                                $allDetails[] = $detail;
                                            }
                                        }
                                    }

                                    // Urutkan berdasarkan bulan dan tanggal
                                    usort($allDetails, function ($a, $b) {
                                        $monthCompare = $a['bulan_num'] - $b['bulan_num'];
                                        if ($monthCompare == 0) {
                                            return strcmp($a['tanggal'], $b['tanggal']);
                                        }
                                        return $monthCompare;
                                    });

                                    foreach ($allDetails as $detail):
                                        $monthName = $detail['bulan_nama'];

                                        // Tampilkan subtotal bulan sebelumnya jika bulan berubah
                                        if ($currentMonth != '' && $currentMonth != $monthName && $monthlyTotal > 0):
                                            ?>
                                            <tr style="background-color: #e9ecef; font-weight: bold;">
                                                <td colspan="5" style="text-align: left;"><strong>Subtotal <?= $currentMonth ?>
                                                        <?= $tahun ?>:</strong></td>
                                                <td style="text-align: center;"><strong><?= number_format($monthlyTotal) ?></strong></td>
                                            </tr>
                                            <?php
                                            $monthlyTotal = 0;
                                        endif;

                                        // Tampilkan header bulan jika berbeda
                                        if ($currentMonth != $monthName):
                                            $currentMonth = $monthName;
                                            ?>
                                            <tr class="month-row">
                                                <td colspan="7" style="text-align: left; font-size: 1.1em;">
                                                    <i class="mr-2"></i><strong><?= $monthName ?>                     <?= $tahun ?></strong>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <tr>
                                            <td style="text-align: center;"><?= $no++ ?></td>
                                            <td style="text-align: center;"><?= date('d/m/Y', strtotime($detail['tanggal'])) ?></td>
                                            <td style="text-align: center;"><?= $monthName ?></td>
                                            <td style="text-align: center;"><?= $detail['kode'] ?></td>
                                            <td><?= $detail['nama'] ?></td>
                                            <td style="text-align: center;"><?= number_format($detail['jumlah']) ?></td>
                                        </tr>

                                        <?php
                                        // Akumulasi total per bulan
                                        $monthlyTotal += $detail['jumlah'];
                                        ?>
                                    <?php endforeach; ?>

                                    <?php
                                    // Tampilkan subtotal untuk bulan terakhir
                                    if ($monthlyTotal > 0):
                                        ?>
                                        <tr style="background-color: #e9ecef; font-weight: bold;">
                                            <td colspan="5" style="text-align: left;"><strong>Subtotal <?= $currentMonth ?>
                                                    <?= $tahun ?>:</strong></td>
                                            <td style="text-align: center;"><strong><?= number_format($monthlyTotal) ?></strong></td>
                                        </tr>
                                    <?php endif; ?>

                                    <!-- Total keseluruhan -->
                                    <tr class="table-total" style="font-weight: bold;">
                                        <td colspan="5" style="text-align: center;"><strong>TOTAL KESELURUHAN <?= $tahun ?></strong>
                                        </td>
                                        <td style="text-align: center;"><strong><?= number_format($totalJumlah) ?></strong></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data pemakaian sparepart untuk tahun
                                            <?= $tahun ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                    <?php else: ?>
                        <!-- Tabel untuk Laporan Detail (tanggal, bulan) -->
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="table-header table-header-alt text-align-center">
                                    <th><strong>No</strong></th>
                                    <th><strong>Tanggal Pemakaian</strong></th>
                                    <th><strong>Kode Sparepart</strong></th>
                                    <th><strong>Nama Sparepart</strong></th>
                                    <th><strong>Kategori</strong></th>
                                    <th><strong>Jumlah</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($datalaporan)): ?>
                                    <?php
                                    $no = 1;
                                    foreach ($datalaporan as $val):
                                        ?>
                                        <tr>
                                            <td style="text-align: center;"><?= $no++ ?></td>
                                            <td style="text-align: center;"><?= date('d F Y', strtotime($val['tanggalpemakaian'])) ?>
                                            </td>
                                            <td style="text-align: center;"><?= $val['detsprkode'] ?></td>
                                            <td style="text-align: center !important;"><?= $val['sprnama'] ?></td>
                                            <td style="text-align: center;"><?= $val['namakategori'] ?></td>
                                            <td style="text-align: center;"><?= number_format($val['detjml']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="table-total" style="font-weight: bold;">
                                        <td colspan="5" style="text-align: center;"><strong>TOTAL JUMLAH PEMAKAIAN</strong></td>
                                        <td style="text-align: center;"><strong><?= number_format($totalJumlah) ?></strong></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data pemakaian sparepart untuk kriteria yang
                                            dipilih</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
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
                    <button onclick="printContent('div1')" class="btn btn-success">
                        <i class="fa fa-print mr-2"></i> Cetak
                    </button>
                    <button onclick="tutupLaporan()" class="btn btn-secondary ml-2">
                        <i class="fa fa-times mr-2"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php elseif (isset($datalaporan)): ?>
    <div class="alert alert-warning mt-4">
        <i class="fa fa-exclamation-triangle mr-2"></i>
        Tidak ada data pemakaian sparepart untuk kriteria yang dipilih.
    </div>
<?php endif; ?>

<script>
    // Fungsi untuk menampilkan form sesuai jenis laporan
    document.getElementById('jenis_laporan').addEventListener('change', function () {
        // Sembunyikan semua form
        const forms = document.querySelectorAll('.form-group-conditional');
        forms.forEach(form => {
            form.style.display = 'none';
        });

        // Tampilkan form sesuai pilihan
        const jenisLaporan = this.value;
        switch (jenisLaporan) {
            case 'tanggal':
                document.getElementById('form-tanggal').style.display = 'block';
                break;
            case 'bulan':
                document.getElementById('form-bulan').style.display = 'block';
                break;
            case 'tahun':
                document.getElementById('form-tahun').style.display = 'block';
                break;
            case 'paling_sering':
            case 'paling_sedikit':
                document.getElementById('form-analisis').style.display = 'block';
                break;
        }
    });

    // Trigger change event saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function () {
        const jenisLaporan = document.getElementById('jenis_laporan').value;
        if (jenisLaporan) {
            document.getElementById('jenis_laporan').dispatchEvent(new Event('change'));
        }
    });


    function printContent(el) {
        var restorepage = document.body.innerHTML;
        var printcontent = document.getElementById(el).innerHTML;
        document.body.innerHTML = printcontent;
        window.print();
        document.body.innerHTML = restorepage;

        // Reload halaman setelah print untuk mengembalikan event listeners
        location.reload();
    }

    function resetForm() {
        // Reset dropdown jenis laporan
        document.getElementById('jenis_laporan').selectedIndex = 0;

        // Reset semua input tanggal
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');
        if (tanggalMulai) tanggalMulai.value = '';
        if (tanggalSelesai) tanggalSelesai.value = '';

        // Reset dropdown bulan dan tahun
        const bulan = document.getElementById('bulan');
        const tahunBulan = document.getElementById('tahun_bulan');
        const tahunOnly = document.getElementById('tahun_only');

        if (bulan) bulan.selectedIndex = 0;
        if (tahunBulan) tahunBulan.selectedIndex = 0;
        if (tahunOnly) tahunOnly.selectedIndex = 0;

        // Sembunyikan semua form conditional
        const forms = document.querySelectorAll('.form-group-conditional');
        forms.forEach(form => {
            form.style.display = 'none';
        });

        // Sembunyikan hasil laporan jika ada
        const laporanDiv = document.getElementById('div1');
        if (laporanDiv) {
            laporanDiv.style.display = 'none';
        }

        // Sembunyikan semua alert
        const alerts = document.querySelectorAll('.alert-success, .alert-danger, .alert-warning');
        alerts.forEach(alert => {
            alert.style.display = 'none';
        });

        // Clear form values yang mungkin di-set oleh CodeIgniter
        const form = document.querySelector('form');
        if (form) {
            // Reset semua input dalam form
            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                if (input.type === 'text' || input.type === 'date') {
                    input.value = '';
                } else if (input.tagName === 'SELECT') {
                    input.selectedIndex = 0;
                }
            });
        }

        console.log('Form berhasil direset');
    }

    function tutupLaporan() {
        const laporanDiv = document.getElementById('div1');
        if (laporanDiv) {
            laporanDiv.style.display = 'none';
            laporanDiv.innerHTML = '';
        }
    }

    function exportToExcel() {
        // Ambil tabel
        const table = document.querySelector('#div1 table');
        if (!table) {
            alert('Tidak ada data untuk diekspor');
            return;
        }

        // Buat workbook baru
        let csv = '';
        const rows = table.querySelectorAll('tr');

        rows.forEach(row => {
            const cols = row.querySelectorAll('th, td');
            const rowData = [];
            cols.forEach(col => {
                // Bersihkan data dari HTML tags dan format
                let cellData = col.textContent.trim();
                cellData = cellData.replace(/"/g, '""'); // Escape quotes
                rowData.push('"' + cellData + '"');
            });
            csv += rowData.join(',') + '\n';
        });

        // Download file
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', 'laporan_pemakaian_sparepart_' + new Date().getTime() + '.csv');
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // Validasi form sebelum submit
    document.querySelector('form').addEventListener('submit', function (e) {
        const jenisLaporan = document.getElementById('jenis_laporan').value;

        if (!jenisLaporan) {
            e.preventDefault();
            alert('Silakan pilih jenis laporan terlebih dahulu');
            return;
        }

        // Validasi berdasarkan jenis laporan
        switch (jenisLaporan) {
            case 'faktur':
                const faktur = document.getElementById('faktur').value;
                if (!faktur.trim()) {
                    e.preventDefault();
                    alert('Silakan masukkan nomor faktur');
                    return;
                }
                break;

            case 'tanggal':
                const tanggalMulai = document.getElementById('tanggal_mulai').value;
                const tanggalSelesai = document.getElementById('tanggal_selesai').value;
                if (!tanggalMulai || !tanggalSelesai) {
                    e.preventDefault();
                    alert('Silakan pilih tanggal mulai dan tanggal selesai');
                    return;
                }
                if (new Date(tanggalMulai) > new Date(tanggalSelesai)) {
                    e.preventDefault();
                    alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai');
                    return;
                }
                break;

            case 'bulan':
                const bulan = document.getElementById('bulan').value;
                const tahunBulan = document.getElementById('tahun_bulan').value;
                if (!bulan || !tahunBulan) {
                    e.preventDefault();
                    alert('Silakan pilih bulan dan tahun');
                    return;
                }
                break;

            case 'tahun':
                const tahunOnly = document.getElementById('tahun_only').value;
                if (!tahunOnly) {
                    e.preventDefault();
                    alert('Silakan pilih tahun');
                    return;
                }
                break;
        }
    });

    function toggleDetail(id) {
        const detailRow = document.getElementById(id);
        if (detailRow) {
            detailRow.classList.toggle('show');
        }
    }
</script>

<?= $this->endSection('isi') ?>