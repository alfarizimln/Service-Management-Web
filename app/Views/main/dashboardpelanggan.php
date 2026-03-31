<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Data Servis Anda</b></h3>
<?= $this->endSection() ?>

<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/dashboard')">
    <i class="fa fa-backward mr-2"></i>Kembali
</button>

<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<?php if (!empty($dataServis)): ?>

    <div id="mainContent">
        <!-- Info Box -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i> Informasi Servis</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-info"><i class="far fa-calendar-alt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Tanggal Masuk</span>
                                <span class="info-box-number"><?= esc($dataServis[0]['tglservismasuk']) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-warning"><i class="fas fa-file-invoice"></i></span>
                            <div class="info-box-content">

                                <span class="info-box-text">No Faktur</span>
                                <span class="info-box-number"><?= esc($dataServis[0]['faktur']) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-success"><i class="fas fa-user"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Nama Pelanggan</span>
                                <span class="info-box-number"><?= esc($dataServis[0]['nama_pelanggan']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Perangkat -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-laptop-medical mr-2"></i> Detail Perangkat</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="text-black">
                            <tr>
                                <th>No</th>
                                <th>Perangkat</th>
                                <th>Kategori</th>
                                <th>Kendala</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            $hasComplainableItem = false;
                            foreach ($dataServis as $row):
                                $status = strtolower($row['status']);
                                if ($status === 'sudah diambil (sudah dibayar)') {
                                    $hasComplainableItem = true;
                                }
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-mobile-alt mr-2 text-success"></i>
                                            <strong><?= esc($row['detnamaperangkat']) ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info"><?= esc($row['namakategori']) ?></span>
                                    </td>
                                    <td><?= esc($row['detkendala']) ?></td>
                                    <td>
                                        <?php
                                        $status = strtolower($row['status']);
                                        if ($status === 'belum diproses') {
                                            echo '<span class="badge badge-danger" style="font-size: 14px;">Belum Diproses</span>';
                                        } elseif ($status === 'sedang diproses') {
                                            echo '<span class="badge badge-warning text-dark" style="font-size: 14px;">Sedang Diproses</span>';
                                        } elseif (
                                            $status === 'sudah bisa diambil' ||
                                            $status === 'selesai, siap diambil' ||
                                            $status === 'selesai'
                                        ) {
                                            echo '<span class="badge badge-primary" style="font-size: 14px;">Sudah Bisa Diambil</span>';
                                        } elseif (
                                            $status === 'sudah diambil' ||
                                            $status === 'sudah diambil (sudah dibayar)'
                                        ) {
                                            echo '<span class="badge badge-success" style="font-size: 14px;">Sudah Diambil (sudah dibayar)</span>';
                                        } else {
                                            echo '<span class="badge badge-secondary" style="font-size: 14px;">' . esc($row['status']) . '</span>';
                                        }
                                        ?>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Komplain -->
                <div class="mt-3 text-right">
                    <?php if ($hasComplainableItem): ?>
                        <button type="button" class="btn btn-danger"
                            onclick="showComplainModal('<?= $dataServis[0]['faktur'] ?>')">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Ajukan Komplain
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-secondary" disabled
                            title="Komplain hanya dapat diajukan setelah perangkat sudah diambil">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Ajukan Komplain
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Tampilan jika tidak ada servis -->
        <div class="card">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-tools fa-4x text-muted"></i>
                </div>
                <h4>Belum Ada Data Servis</h4>
                <p class="text-muted">Saat ini belum ada riwayat servis yang terdaftar atas nama Anda.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Komplain -->
<div class="modal fade" id="complainModal" tabindex="-1" role="dialog" aria-labelledby="complainModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="complainModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Ajukan Komplain
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formKomplain" method="post">
                <input type="hidden" name="idfaktur" id="idfaktur" value="">

                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        Silakan jelaskan keluhan Anda mengenai hasil servis perangkat yang sudah diambil.
                    </div>

                    <div class="form-group">
                        <label for="complainType">Jenis Komplain <span class="text-danger">*</span></label>
                        <select class="form-control" id="complain_type" name="complain_type" required>
                            <option value="">-- Pilih Jenis Komplain --</option>
                            <option value="Perangkat tidak berfungsi dengan baik">Perangkat tidak berfungsi dengan baik
                            </option>
                            <option value="Masalah yang sama muncul kembali">Masalah yang sama muncul kembali</option>
                            <option value="Kerusakan baru setelah servis">Kerusakan baru setelah servis</option>
                            <option value="Kualitas perbaikan kurang memuaskan">Kualitas perbaikan kurang memuaskan
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="complainDetail">Detail Komplain <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="complain_detail" name="complain_detail" rows="5"
                            placeholder="Jelaskan secara detail masalah yang Anda alami..." required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="btnSubmitKomplain">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Komplain
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    // Tambahkan script ini di bagian bawah view Anda
    $(document).ready(function () {
        // Handler untuk tombol submit komplain
        $('#btnSubmitKomplain').on('click', function (e) {
            e.preventDefault();

            // Validasi form
            var complainType = $('#complain_type').val();
            var complainDetail = $('#complain_detail').val();
            var idfaktur = $('#idfaktur').val();

            if (!complainType || !complainDetail) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Mohon lengkapi semua field yang diperlukan!'
                });
                return;
            }

            // Tampilkan loading
            Swal.fire({
                title: 'Mengirim Komplain...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // AJAX request
            $.ajax({
                url: '/dashboard/submitKomplain', // Sesuaikan dengan route Anda
                type: 'POST',
                data: {
                    idfaktur: idfaktur,
                    complain_type: complainType,
                    complain_detail: complainDetail
                },
                dataType: 'json',
                success: function (response) {
                    Swal.close();

                    if (response.sukses) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.sukses
                        }).then(() => {
                            $('#complainModal').modal('hide');
                            // Reset form
                            $('#formKomplain')[0].reset();
                            // Reload halaman untuk menampilkan data terbaru
                            location.reload();
                        });
                    } else if (response.error) {
                        var errorMsg = '';
                        if (typeof response.error === 'object') {
                            $.each(response.error, function (key, value) {
                                errorMsg += value + '\n';
                            });
                        } else {
                            errorMsg = response.error;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: errorMsg
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.close();
                    console.log('AJAX Error:', xhr.responseText);

                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: 'Gagal mengirim komplain. Silakan coba lagi.'
                    });
                }
            });
        });
    });

</script>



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

<script>
    function showComplainModal(faktur) {
        $('#idfaktur').val(faktur); // set nilai input hidden
        $('#complainModal').modal('show'); // buka modal
    }
</script>


<?= $this->endSection() ?>