<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Data Transaksi Servis</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<button type="button" class="btn btn-md btn-primary" onclick="location.href=('/transaksi')">
    <i class="fa fa-plus-circle mr-1"></i>Input Transaksi
</button>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div id="mainContent">

    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
            </ol>
        </nav>
    </div>

    <?= form_open('transaksi/data') ?>
    <span class="badge badge-success">
        <h6><?= "Total Data : $totaldata"; ?></h6>
    </span>
    <br>
    <br>
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Cari Berdasarkan Faktur, Nama" name="cari" autofocus="true"
            value="<?= $cari ?>">
        <div class="input-group-append">
            <button class="btn btn-outline-primary" type="submit" name="tombolcari">
                <i class="fa fa-search"></i>
            </button>
        </div>
    </div>
    <?= form_close(); ?>

    <table class="table table-striped table-bordered" style="width: 100%;">
        <thead>
            <tr align="center">
                <th>No</th>
                <th>Faktur Transaksi</th>
                <th>Tanggal Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Total Tagihan (Rp)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1 + (($nohalaman - 1) * 10);
            foreach ($tampildata as $row):
                $statusClass = '';
                $statusText = ucfirst($row['status']);

                // Tentukan class untuk badge status
                if ($row['status'] == 'Selesai, siap diambil') {
                    $statusClass = 'badge bg-info'; // Biru
                } elseif ($row['status'] == 'Sedang diproses') {
                    $statusClass = 'badge bg-warning'; // Kuning
                } elseif ($row['status'] == 'Sudah diambil (sudah dibayar)') {
                    $statusClass = 'badge bg-success'; // Hijau
                } else {
                    $statusClass = 'badge bg-danger'; // Default (Belum Diproses)
                }

                // Cek apakah tombol edit dan hapus bisa diklik
                $canEditDelete = ($row['status'] == 'Belum Diproses' || $row['status'] == 'belum diproses');
                ?>
                <tr align="center">
                    <td><?= $nomor++; ?></td>
                    <td><?= $row['idtransaksi']; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tgltransaksi'])); ?></td>
                    <td><?= $row['nama_pelanggan']; ?></td>
                    <td>Rp.<?= number_format($row['totalharga'], 0, ",", "."); ?></td>
                    <td><span class="<?= $statusClass; ?>"><?= $statusText; ?></span></td>
                    <td>
                        <!-- Tombol Edit - Hanya aktif jika status "Belum Diproses" -->

                        <button type="button" class="btn btn-sm btn-outline-info" title="Edit Transaksi"
                            onclick="edit('<?= sha1($row['idtransaksi']) ?>')">
                            <i class="fa fa-edit"></i>
                        </button>

                        <!-- Tombol Hapus - Hanya aktif jika status "Belum Diproses" -->

                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Transaksi"
                            onclick="hapus('<?= sha1($row['idtransaksi']) ?>')">
                            <i class="fa fa-trash"></i>
                        </button>

                        <!-- Tombol Cetak - Selalu aktif -->
                        <button type="button" class="btn btn-sm btn-outline-success" title="Cetak Transaksi"
                            onclick="printFaktur('<?= $row['idtransaksi'] ?>')">
                            <i class="fa fa-print"></i>
                        </button>

                        <!-- Tombol Detail - Selalu aktif -->
                        <button type="button" class="btn btn-sm btn-outline-secondary" title="Detail Transaksi"
                            onclick="detailItem('<?= $row['idtransaksi'] ?>')">
                            <i class="fa fa-info-circle"></i>
                        </button>

                        <?php if ($row['status'] == 'Selesai, siap diambil'): ?>
                            <button type="button" class="btn btn-sm btn-outline-success" title="WhatsApp: Beri tahu pelanggan"
                                onclick="kirimWaSelesai('<?= $row['idtransaksi'] ?>')">
                                <i class="fab fa-whatsapp"></i> WA Selesai
                            </button>
                        <?php endif; ?>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Ubah Status
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#"
                                    onclick="ubahStatus('<?= $row['fmasuktrs'] ?>', 'proses')">Proses</a>
                                <a class="dropdown-item" href="#"
                                    onclick="ubahStatus('<?= $row['fmasuktrs'] ?>', 'selesai')">Selesai</a>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="viewmodal" style="display: none;"></div>

    <div class="float-left mt-4">
        <?= $pager->links('transaksi', 'paging') ?>
    </div>

</div>

<script>
    function edit(faktur) {
        window.location.href = ('/transaksi/edit/') + faktur;
    }

    function detailItem(faktur) {
        $.ajax({
            type: "post",
            url: "/transaksi/detailItem",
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
        let windowCetak = window.open('/transaksi/printtransaksi/' + faktur, '_blank');
        if (windowCetak) {
            windowCetak.focus();
        } else {
            alert('Pop-up terblokir! Izinkan pop-up untuk situs ini.');
        }
    }

    function ubahStatus(faktur, status) {
        $.ajax({
            type: "POST",
            url: "/transaksi/ubahstatus",
            data: {
                fmasuktrs: faktur,
                status: status
            },
            dataType: "json",
            success: function (response) {
                if (response.sukses) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.sukses
                    }).then(() => {
                        window.location.reload();
                    });
                }
            },
            error: function (xhr, status, error) {
                alert(xhr.status + "\n" + error);
            }
        });
    }

    /* buka di TAB BARU */
    function kirimWaSelesai(id) {
        /* buka di tab baru */
        window.open('/transaksi/kirimWaSelesai/' + id, '_blank');
    }




    function hapus(idtransaksi) {
        Swal.fire({
            title: "Hapus Transaksi",
            text: "Yakin Menghapus Transaksi Ini ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Hapus"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "post",
                    url: "/transaksi/hapusTransaksi",
                    data: {
                        idtransaksi: idtransaksi
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.sukses) {
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: response.sukses,
                            }).then((result) => {
                                window.location.reload();
                            })
                        }
                    }, error: function (xhr, ajakOption, thrownError) {
                        alert(xhr.status + '\n' + thrownError);
                    }
                });
            }
        });
    }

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

<?= $this->endSection('isi') ?>