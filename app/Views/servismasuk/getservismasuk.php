<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Data Servis Masuk</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<button type="button" class="btn btn-md btn-primary" onclick="location.href=('/servismasuk')">
    <i class="fa fa-plus-circle mr-1"></i>Input Transaksi
</button>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div id="mainContent">

    <!-- Breadcrumb kanan -->
    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Servis Masuk</li>
            </ol>
        </nav>
    </div>


    <?= form_open('servismasuk/data') ?>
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
                <th>Faktur</th>
                <th>Tanggal Masuk</th>
                <th>Nama Pelanggan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1 + (($nohalaman - 1) * 10);
            foreach ($tampildata as $row):
                ?>
                <tr align="center">
                    <td><?= $nomor++; ?></td>
                    <td><?= $row['faktur']; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tglservismasuk'])); ?></td>
                    <td><?= $row['nama_pelanggan']; ?></td>
                    <td>
                        <?php
                        $status_lower = strtolower($row['status']);
                        if ($status_lower === 'belum diproses'): ?>
                            <span class="badge badge-danger"><?= $row['status']; ?></span>
                        <?php elseif ($status_lower === 'sedang diproses'): ?>
                            <span class="badge badge-warning"><?= $row['status']; ?></span>
                        <?php elseif (
                            strpos($status_lower, 'siap diambil') !== false ||
                            strpos($status_lower, 'sudah bisa diambil') !== false
                        ): ?>
                            <span class="badge badge-info"><?= $row['status']; ?></span>
                        <?php elseif (strpos($status_lower, 'sudah diambil') !== false): ?>
                            <span class="badge badge-success"><?= $row['status']; ?></span>
                        <?php else: ?>
                            <span class="badge badge-secondary"><?= $row['status']; ?></span>
                        <?php endif; ?>
                    </td>

                    <td>


                        <!-- Tombol Edit - Hanya aktif jika status "belum diproses" -->

                        <button type="button" class="btn btn-sm btn-outline-info" title="Edit Servis Masuk"
                            onclick="edit('<?= sha1($row['faktur']) ?>')">
                            <i class="fa fa-edit"></i>
                        </button>&nbsp;

                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Servis Masuk"
                            onclick="hapusTransaksi('<?= sha1($row['faktur']) ?>')">
                            <i class="fa fa-trash-alt"></i>
                        </button>&nbsp;

                        <!-- Tombol Cetak - Selalu aktif -->
                        <a href="<?= site_url('servismasuk/printfaktur/' . $row['faktur']) ?>" target="_blank"
                            class="btn btn-sm btn-outline-success" title="Cetak Faktur">
                            <i class="fa fa-print"></i>
                        </a>&nbsp;


                        <!-- Tombol Detail - Selalu aktif -->
                        <button type="button" class="btn btn-sm btn-outline-secondary" title="Detail Servis Masuk"
                            onclick="detailItem('<?= $row['faktur'] ?>')">
                            <i class="fa fa-info-circle"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="viewmodal" style="display: none;"></div>

    <div class="float-left mt-4">
        <?= $pager->links('servismasuk', 'paging') ?>
    </div>

</div>


<script>
    function hapusTransaksi(faktur) {
        Swal.fire({
            title: "Hapus Transaksi",
            text: "Yakin Menghapus Servis Masuk Ini ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Hapus"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "post",
                    url: "/servismasuk/hapusServismasuk",
                    data: {
                        faktur: faktur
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

    function edit(faktur) {
        window.location.href = ('/servismasuk/edit/') + faktur;
    }

    function detailItem(faktur) {
        $.ajax({
            type: "post",
            url: "/servismasuk/detailItem",
            data: {
                faktur: faktur
            },
            dataType: "json",
            success: function (response) {
                if (response.data) {
                    $('.viewmodal').html(response.data).show();
                    $('#modalitem').modal('show');
                }
            }, error: function (xhr, ajakOption, thrownError) {
                alert(xhr.status + '\n' + thrownError);
            }
        });
    }

    function printFaktur(faktur) {
        let windowCetak = window.open('/servismasuk/printfaktur/' + faktur, '_blank');
        if (windowCetak) {
            windowCetak.focus();
        } else {
            alert('Pop-up terblokir! Izinkan pop-up untuk situs ini.');
        }
    }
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

<?= $this->endSection('isi') ?>