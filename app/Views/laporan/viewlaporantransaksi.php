<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Laporan Transaksi</b></h3>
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

    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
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

        .detail-header {
            background-color: #e9ecef !important;
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .group-header {
            background-color: #f1f3f4 !important;
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .month-header {
            background-color: #d1ecf1 !important;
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
    }

    .table-header-alt {
        border: 3px solid #000 !important;
        font-weight: bold !important;
        text-align: center !important;
    }

    .month-header {
        background-color: #d1ecf1;
        font-weight: bold;
        border-left: 4px solid #17a2b8;
    }

    .month-section {
        margin-bottom: 20px;
    }
</style>

<!-- Tampilkan Error/Success Message -->
<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa fa-exclamation-triangle mr-2"></i>
        <?= $error ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div id="alertSuccess" class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check mr-2"></i>
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<!-- Form Pencarian -->
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card custom-card shadow-sm">
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center">
                <i class="fa fa-calendar-alt mr-2"></i> Pencarian Data Transaksi
            </div>
            <div class="card-body bg-white">
                <form method="post" action="<?= site_url('/laporan/cetak-transaksi-periode') ?>">

                    <!-- Pilihan Jenis Laporan -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="custom-label">Jenis Laporan</label>
                            <div class="form-check-group">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_laporan" id="per_faktur"
                                        value="faktur" <?= (isset($jenis_laporan) && $jenis_laporan == 'faktur') ? 'checked' : (empty($jenis_laporan) ? 'checked' : '') ?>>
                                    <label class="form-check-label" for="per_faktur">Per Faktur</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_laporan" id="per_tanggal"
                                        value="periode" <?= (isset($jenis_laporan) && $jenis_laporan == 'periode') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="per_tanggal">Per Tanggal</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_laporan" id="per_bulan"
                                        value="bulanan" <?= (isset($jenis_laporan) && $jenis_laporan == 'bulanan') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="per_bulan">Per Bulan</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_laporan" id="per_tahun"
                                        value="tahunan" <?= (isset($jenis_laporan) && $jenis_laporan == 'tahunan') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="per_tahun">Per Tahun</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <div class="row">
                        <!-- No. Faktur -->
                        <div class="col-md-4" id="form_faktur">
                            <div class="form-group">
                                <label class="custom-label" for="faktur">No. Faktur <span class="text-danger">*</span></label>
                                <input type="text" name="faktur" id="faktur" class="form-control"
                                    placeholder="Masukkan nomor faktur" value="<?= isset($faktur) ? $faktur : '' ?>">
                                <small class="text-muted">Contoh: TRX20250625-001</small>
                            </div>
                        </div>

                        <!-- Tanggal Awal -->
                        <div class="col-md-3" id="form_tgl_awal" style="display: none;">
                            <div class="form-group">
                                <label class="custom-label" for="tgl_awal">Tanggal Awal <span class="text-danger">*</span></label>
                                <input type="date" name="tgl_awal" id="tgl_awal" class="form-control"
                                    value="<?= isset($tgl_awal) ? $tgl_awal : '' ?>">
                            </div>
                        </div>

                        <!-- Tanggal Akhir -->
                        <div class="col-md-3" id="form_tgl_akhir" style="display: none;">
                            <div class="form-group">
                                <label class="custom-label" for="tgl_akhir">Tanggal Akhir <span class="text-danger">*</span></label>
                                <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control"
                                    value="<?= isset($tgl_akhir) ? $tgl_akhir : '' ?>">
                            </div>
                        </div>

                        <!-- Bulan -->
                        <div class="col-md-3" id="form_bulan" style="display: none;">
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
                                        $selected = (isset($bulan) && $bulan == $i) ? 'selected' : '';
                                        echo "<option value='$i' $selected>{$bulanIndo[$i]}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Tahun -->
                        <div class="col-md-3" id="form_tahun">
                            <div class="form-group">
                                <label class="custom-label" for="tahun">Tahun <span class="text-danger">*</span></label>
                                <select name="tahun" id="tahun" class="form-control">
                                    <option value="">-- Pilih Tahun --</option>
                                    <?php
                                    $tahunSekarang = date('Y');
                                    for ($t = $tahunSekarang; $t >= $tahunSekarang - 10; $t--) {
                                        $selected = (isset($tahun) && $tahun == $t) ? 'selected' : '';
                                        echo "<option value='$t' $selected>$t</option>";
                                    }
                                    ?>
                                </select>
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

<!-- Hasil Laporan -->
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
                    <h5><b>Laporan Data Transaksi</b></h5>
                    <?php if (isset($jenis_laporan)): ?>
                        <?php if ($jenis_laporan == 'faktur' && isset($faktur) && !empty($faktur)): ?>
                            <p><b>Faktur: <?= $faktur ?></b></p>
                        <?php elseif ($jenis_laporan == 'periode'): ?>
                            <p><b>Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> -
                                    <?= date('d F Y', strtotime($tgl_akhir)) ?></b></p>
                        <?php elseif ($jenis_laporan == 'bulanan'): ?>
                            <p><b>Bulan: <?= isset($bulanNama) ? $bulanNama : '' ?>             <?= isset($tahun) ? $tahun : '' ?></b></p>
                        <?php elseif ($jenis_laporan == 'tahunan'): ?>
                            <p><b>Tahun: <?= isset($tahun) ? $tahun : '' ?></b></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Informasi Total -->
            <?php if (isset($totalTransaksi) && isset($grandTotal)): ?>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="alert no-print alert-info">
                            <strong>Ringkasan:</strong> Ditemukan <?= $totalTransaksi ?> transaksi sparepart masuk dengan total
                            keseluruhan <strong>Rp. <?= number_format($grandTotal, 0) ?></strong>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tabel Laporan -->
            <div class="row">
                <div class="col-12 table-responsive">

                    <?php if (isset($jenis_laporan) && $jenis_laporan == 'tahunan' && isset($showExpandedFormat) && $showExpandedFormat): ?>
                        <!-- Laporan Per Tahun (Format Expanded - Langsung Terkelompok Per Bulan) -->
                        <?php if (!empty($dataPerBulan)): ?>
                            <?php foreach ($dataPerBulan as $bulanNum => $dataBulan): ?>
                                <?php if ($dataBulan['jumlah_transaksi'] > 0): // Hanya tampilkan bulan yang ada datanya ?>
                                    <div class="month-section">
                                        <!-- Header Bulan -->
                                        <div class="month-header p-2 mb-2">
                                            <h6 class="mb-0"><strong>Detail <?= $dataBulan['nama_bulan'] ?>                     <?= $tahun ?></strong></h6>
                                        </div>

                                        <!-- Tabel Detail Transaksi Per Bulan -->
                                        <table class="table table-bordered table-striped mb-4">
                                            <thead>
                                                <tr class="detail-header" style="text-align: center;">
                                                    <th>No</th>
                                                    <th>Faktur</th>
                                                    <th>Tanggal</th>
                                                    <th>Total Harga</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = 1; ?>
                                                <?php foreach ($dataBulan['transaksi'] as $transaksi): ?>
                                                    <tr style="text-align: center;">
                                                        <td class="text-center"><?= $no++ ?></td>
                                                        <td><?= $transaksi['faktur'] ?></td>
                                                        <td><?= date('d/m/Y', strtotime($transaksi['tglfaktur'])) ?></td>
                                                        <td class="text-right">Rp. <?= number_format($transaksi['totalharga'], 0) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot>
                                                <tr class="table-total">
                                                    <th colspan="3" class="text-center">Total <?= $dataBulan['nama_bulan'] ?></th>
                                                    <th class="text-right">Rp. <?= number_format($dataBulan['total_harga'], 0) ?></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <!-- Total Keseluruhan Tahun -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <table class="table table-bordered">
                                        <tr class="table-header" style="background-color: #4e73df; color: black;">
                                            <th class="text-center" colspan="2">TOTAL KESELURUHAN TAHUN <?= $tahun ?></th>
                                        </tr>
                                        <tr>
                                            <td class="text-center"><strong>Total Transaksi</strong></td>
                                            <td class="text-center"><strong><?= $totalTransaksi ?> Transaksi</strong></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center"><strong>Total Nilai</strong></td>
                                            <td class="text-center"><strong>Rp. <?= number_format($grandTotal, 0) ?></strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fa fa-exclamation-triangle mr-2"></i>
                                Tidak ada data sparepart masuk untuk tahun <?= $tahun ?>.
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <!-- Laporan Normal (Faktur, Periode, Bulanan) -->
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="table-header" style="background-color: #4e73df; color: black; text-align: center;">
                                    <th>No</th>
                                    <th>Faktur</th>
                                    <th>Tanggal</th>
                                    <th>Kode Sparepart</th>
                                    <th>Nama Sparepart</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Kode Jenis</th>
                                    <th>Nama Jenis</th>
                                    <th>Biaya</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($datalaporan as $item): ?>
                                    <tr class="text-center">
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= $item['faktur'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($item['tglfaktur'])) ?></td>
                                        <td><?= $item['kode_sparepart'] ?? "-" ?></td>
                                        <td><?= $item['nama_sparepart'] ?? "-" ?></td>
                                        <td class="text-center">
                                            <?= ($item['jumlah'] > 0) ? $item['jumlah'] : "-" ?>
                                        </td>
                                        <td class="text-right">
                                            <?= ($item['harga'] > 0) ? "Rp. " . number_format($item['harga'], 0) : "-" ?>
                                        </td>
                                        <td><?= $item['kode_jenis'] ?? "-" ?></td>
                                        <td><?= $item['nama_jenis'] ?? "-" ?></td>
                                        <td class="text-right">
                                            <?= ($item['biaya_jenis'] > 0) ? "Rp. " . number_format($item['biaya_jenis'], 0) : "-" ?>
                                        </td>
                                        <td class="text-right">
                                            <?php
                                            $subtotal = ($item['harga'] * $item['jumlah']) + $item['biaya_jenis'];
                                            echo ($subtotal > 0) ? "Rp. " . number_format($subtotal, 0) : "-";
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>

                            <tfoot>
                                <tr class="table-total" style="background-color: #f8f9fc;">
                                    <th colspan="10" class="text-center">TOTAL KESELURUHAN</th>
                                    <th class="text-right">Rp. <?= number_format($grandTotal, 0) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    <?php endif; ?>
                    <!-- Tanda Tangan -->
                    <div class="mt-5" style="width: 300px; float: right; text-align: center;">
                        Padang, <?= date('d F Y') ?><br><br>
                        <b>Pimpinan</b><br><br><br><br>
                        <u><b>Difo.Com</b></u>
                    </div>
                </div>
            </div><br><br>
            <!-- Tombol Aksi -->
            <div class="row no-print mt-4">
                <div class="col-12">
                    <div class="float-right">
                        <button type="button" class="btn btn-success shadow-sm" onclick="printDiv('div1')">
                            <i class="fa fa-print mr-2"></i> Cetak Laporan
                        </button>

                        <button onclick="tutupLaporan()" class="btn btn-secondary ml-2">
                            <i class="fa fa-times mr-2"></i> Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif (isset($success) && $success && empty($datalaporan)): ?>
        <!-- Pesan jika tidak ada data -->
        <div class="alert alert-warning mt-4">
            <i class="fa fa-exclamation-triangle mr-2"></i>
            Tidak ada data transaksi untuk periode tersebut
        </div>
    <?php endif; ?>

    <script>
        $(document).ready(function () {
            // Fungsi untuk show/hide form berdasarkan jenis laporan
            function toggleFormFields() {
                const jenisLaporan = $('input[name="jenis_laporan"]:checked').val();

                // Hide semua form field terlebih dahulu
                $('#form_faktur, #form_tgl_awal, #form_tgl_akhir, #form_bulan, #form_tahun').hide();

                // Show form field sesuai jenis laporan
                switch (jenisLaporan) {
                    case 'faktur':
                        $('#form_faktur').show();
                        break;
                    case 'periode':
                        $('#form_tgl_awal, #form_tgl_akhir').show();
                        break;
                    case 'bulanan':
                        $('#form_bulan, #form_tahun').show();
                        break;
                    case 'tahunan':
                        $('#form_tahun').show();
                        break;
                }
            }

            // Jalankan fungsi saat halaman dimuat
            toggleFormFields();

            // Event listener untuk radio button
            $('input[name="jenis_laporan"]').change(function () {
                toggleFormFields();
            });

            // Validasi form sebelum submit
            $('form').submit(function (e) {
                const jenisLaporan = $('input[name="jenis_laporan"]:checked').val();
                let valid = true;
                let errorMsg = '';

                switch (jenisLaporan) {
                    case 'faktur':
                        if ($('#faktur').val().trim() === '') {
                            valid = false;
                            errorMsg = 'Nomor faktur harus diisi';
                        }
                        break;
                    case 'periode':
                        if ($('#tgl_awal').val() === '' || $('#tgl_akhir').val() === '') {
                            valid = false;
                            errorMsg = 'Tanggal awal dan akhir harus diisi';
                        } else if ($('#tgl_awal').val() > $('#tgl_akhir').val()) {
                            valid = false;
                            errorMsg = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir';
                        }
                        break;
                    case 'bulanan':
                        if ($('#bulan').val() === '' || $('#tahun').val() === '') {
                            valid = false;
                            errorMsg = 'Bulan dan tahun harus diisi';
                        }
                        break;
                    case 'tahunan':
                        if ($('#tahun').val() === '') {
                            valid = false;
                            errorMsg = 'Tahun harus diisi';
                        }
                        break;
                }

                if (!valid) {
                    e.preventDefault();
                    alert(errorMsg);
                    return false;
                }
            });

            // Auto hide alert setelah 5 detik
            setTimeout(function () {
                $('#alertSuccess').fadeOut('slow');
            }, 5000);
        });

        // Fungsi reset form
        function resetForm() {
            // Reset radio (set ke "Per Faktur" default)
            document.getElementById('per_faktur').checked = true;

            // Kosongkan semua input
            document.getElementById('faktur').value = '';
            document.getElementById('tgl_awal').value = '';
            document.getElementById('tgl_akhir').value = '';
            document.getElementById('bulan').selectedIndex = 0;
            document.getElementById('tahun').selectedIndex = 0;

            // Sembunyikan hasil laporan jika ada
            const laporanDiv = document.getElementById('div1');
            if (laporanDiv) {
                laporanDiv.style.display = 'none';
                laporanDiv.innerHTML = '';
            }

            // Sembunyikan pesan sukses jika ada
            const alertSuccess = document.querySelector('.alert-success');
            if (alertSuccess) {
                alertSuccess.style.display = 'none';
            }

            // Sembunyikan pesan error jika ada
            const alertError = document.querySelector('.alert-danger');
            if (alertError) {
                alertError.style.display = 'none';
            }

            // Sembunyikan alert warning jika ada
            const alertWarning = document.querySelector('.alert-warning');
            if (alertWarning) {
                alertWarning.style.display = 'none';
            }

            // Reset tampilan field yang muncul sesuai default
            toggleFormFields();
        }

        // Print optimization
        window.addEventListener('beforeprint', function () {
            // Sembunyikan elemen yang tidak perlu dicetak
            $('.no-print').hide();
        });

        window.addEventListener('afterprint', function () {
            // Tampilkan kembali elemen setelah cetak
            $('.no-print').show();
        });

        function tutupLaporan() {
            const laporanDiv = document.getElementById('div1');
            if (laporanDiv) {
                laporanDiv.style.display = 'none';
                laporanDiv.innerHTML = ''; // Opsional: Hapus isinya juga
            }

            // Sembunyikan alert primary jika ada
            const alertprimary = document.getElementById('alertprimary');
            if (alertprimary) {
                alertprimary.style.display = 'none';
            }

            // Juga reset kontainer detail jika sedang ditampilkan
            const detailContainer = document.getElementById('detailContainer');
            if (detailContainer) {
                detailContainer.style.display = 'none';
                document.getElementById('detailservismasukBody').innerHTML = '';
            }
        }


        // Fungsi untuk print
        function printDiv(id) {
            const printContent = document.getElementById(id).innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
        }
    </script>

    <?= $this->endSection('isi') ?>