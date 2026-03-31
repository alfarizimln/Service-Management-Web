<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Input & Data Pengembalian Servis</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/pengembalian/data')">
        <i class="fa fa-sync"></i> Refresh
    </button>
    <span class="badge badge-success" style="font-size: 1rem; padding: 8px 16px; margin-left: 10px;">
        <strong>Total Data: <?= $totaldata ?></strong>
    </span>
</div>

<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div id="mainContent">

    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pengembalian</li>
            </ol>
        </nav>
    </div>

    <!-- Form Input -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            Form Input Pengembalian
        </div>
        <div class="card-body">
            <form id="formPengembalian">
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Faktur Pengembalian</label>
                        <input type="text" class="form-control" name="idkembali" value="<?= $idkembali ?>" readonly>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Cari Transaksi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Transaksi" name="kdtransaksi"
                                id="kdtransaksi" readonly>
                            <input type="hidden" name="kdfaktur" id="kdfaktur">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary" type="button" id="tombolCariTransaksi">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Tanggal Pengembalian <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tglkembali" value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-sm btn-primary mt-2">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </form>
        </div>
    </div>

    <!-- Form Pencarian -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <?= form_open('pengembalian/data') ?>
            <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Cari Berdasarkan Faktur, Nama" name="cari"
                    value="<?= $cari ?>">
                <div class="input-group-append">
                    <button class="btn btn-outline-primary" type="submit" name="tombolcari">
                        <i class="fa fa-search"></i> Cari
                    </button>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered text-center">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Faktur Kembali</th>
                        <th>Id Transaksi</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Faktur Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($tampildata)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data pengembalian</td>
                        </tr>
                    <?php else:
                        $no = 1 + (($nohalaman - 1) * 10);
                        foreach ($tampildata as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['idkembali']; ?></td>
                                <td><?= $row['idtransaksi']; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tglkembali'])); ?></td>
                                <td><?= $row['faktur']; ?></td>
                                <td><?= $row['nama_pelanggan']; ?></td>
                                <td><span class="badge badge-success"><?= $row['status']; ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus Transaksi"
                                        onclick="hapusItem('<?= $row['idkembali'] ?>')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" title="Detail Transaksi"
                                        onclick="detailItem('<?= $row['idtransaksi'] ?>')">
                                        <i class="fa fa-info-circle"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach;
                    endif; ?>
                </tbody>

            </table>

            <!-- Pagination -->
            <div class="d-flex justify-content-between mt-3">
                <div>
                    <?= $pager->links('pengembalian', 'paging') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modalcaritransaksi" style="display: none;"></div>
    <div class="viewmodal" style="display: none;"></div>


</div>


<!-- SCRIPT -->
<script>
    function detailItem(faktur) {
        $.ajax({
            type: "post",
            url: "/pengembalian/detailItem",
            data: {
                faktur: faktur
            },
            dataType: "json",
            success: function (response) {
                if (response.data) {
                    $('.viewmodal').html(response.data).show();
                    $('#modalitem').modal('show');
                }
            },
            error: function (xhr, ajaxOption, thrownError) {
                alert(xhr.status + '\n' + thrownError);
            }
        });
    }

    function printFaktur(faktur) {
        let win = window.open('/transaksi/printtransaksi/' + faktur, '_blank');
        if (win) {
            win.focus();
        } else {
            alert("Izinkan pop-up untuk situs ini.");
        }
    }

    $('#tombolCariTransaksi').click(function (e) {
        e.preventDefault();
        $.ajax({
            type: "post",
            url: "/pengembalian/cariDataTransaksi",
            dataType: "json",
            success: function (response) {
                if (response.data) {
                    $('.modalcaritransaksi').html(response.data).show();
                    $('#modalcaritransaksi').modal('show');
                }
            }, error: function (xhr, ajakOption, thrownError) {
                alert(xhr.status + '\n' + thrownError);
            }
        });
    });

    function hapusItem(idkembali) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Yakin ingin menghapus pengembalian ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "post",
                    url: "/pengembalian/delete/" + idkembali,
                    dataType: "json",
                    success: function (response) {
                        if (response.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.sukses
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.status + "\n" + error);
                    }
                });
            }
        });
    }


    function pilih(id) {
        $('#kdtransksi').val(id); // simpan ID-nya

        $.ajax({
            type: "POST",
            url: "/pengembalian/ambilDataTransaksi",
            data: { kodetransaksi: id },
            dataType: "json",
            success: function (response) {
                if (response.sukses) {
                    $('#kdtransaksi').val(response.sukses.kodetransaksi);
                    $('#kdfaktur').val(response.sukses.faktur);
                } else if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.error
                    });
                }
            },
            error: function (xhr, status, error) {
                alert(xhr.status + '\n' + error);
            }
        });

        $('#modalcaritransaksi').modal('hide');
    }

    $('#formPengembalian').submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: "post",
            url: "<?= site_url('pengembalian/simpan') ?>",
            data: $(this).serialize(),
            dataType: "json",
            success: function (response) {
                if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: "Silahkan Pilih Transaksi terlebih dahulu"
                    });
                }

                if (response.sukses) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.sukses
                    }).then(() => {
                        window.location.href = "<?= site_url('pengembalian/data') ?>";
                    });
                }
            },
            error: function (xhr, status, error) {
                alert(xhr.status + "\n" + error);
            }
        });
    });
</script>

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

<?= $this->endSection() ?>