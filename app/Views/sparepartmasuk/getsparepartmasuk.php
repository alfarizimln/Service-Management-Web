<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Data Transaksi Sparepart Masuk</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-md btn-primary" onclick="location.href=('/sparepartmasuk')">
    <i class="fa fa-plus-circle mr-1"></i>Input Transaksi
</button>

<?= $this->endSection('subjudul') ?>


<?= $this->section('isi') ?>

<div id="mainContent">

    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Sparepart Masuk</li>
            </ol>
        </nav>
    </div>

    <?= form_open('sparepartmasuk/data') ?>
    <span class="badge badge-success">
        <h6><?= "Total Data : $totaldata"; ?></h6>
    </span>
    <br>
    <br>
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Cari Berdasarkan Faktur" name="cari" autofocus="true"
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
                <th>Tanggal</th>
                <th>Total Harga(Rp)</th>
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
                    <td><?= date('d-m-Y', strtotime($row['tglfaktur'])); ?></td>
                    <td>Rp.<?= number_format($row['totalharga'], 0, ",", "."); ?></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-info" title="Edit Transaksi"
                            onclick="edit('<?= sha1($row['faktur']) ?>')">
                            <i class="fa fa-edit"></i>
                        </button>&nbsp;

                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Transaksi"
                            onclick="hapusTransaksi('<?= sha1($row['faktur']) ?>')">
                            <i class="fa fa-trash-alt"></i>
                        </button>&nbsp;

                        <button type="button" class="btn btn-sm btn-outline-secondary" title="Detail Transaksi"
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
        <?= $pager->links('sparepartmasuk', 'paging') ?>
    </div>

</div>

<script>

    function hapusTransaksi(faktur) {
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
                    url: "/sparepartmasuk/hapusTransaksi",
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
        window.location.href = ('/sparepartmasuk/edit/') + faktur;
    }
    function detailItem(faktur) {
        $.ajax({
            type: "post",
            url: "/sparepartmasuk/detailItem",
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