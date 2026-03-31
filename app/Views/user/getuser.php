<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Data User</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<button type="button" class="btn btn-md btn-primary" onclick="location.href=('/user/adduser')" title="Tambah Data">
    <i class="fa fa-plus-circle mr-2"></i>Tambah
</button>

<button type="button" class="btn btn-md btn-danger" onclick="location.href=('/user/getlaporanuser')" title="Laporan">
    <i class="fa fa-print mr-2"></i>Laporan
</button>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div id="mainContent">

    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Users</li>
            </ol>
        </nav>
    </div>

    <!-- Flashdata via SweetAlert only, no HTML flashdata here -->

    <?= form_open('user') ?>
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Cari data berdasarkan Nama User"
            name="cari" value="<?= $cari ?>">
        <div class="input-group-append">
            <button class="btn btn-outline-primary" type="submit" name="tombolcari">
                <i class="fa fa-search"></i>
            </button>
        </div>
    </div>
    <?= form_close() ?>

    <span class="badge badge-success">
        <h6><?= "Total Data : $totaldata"; ?></h6>
    </span>

    <br><br>
    <?= session()->getFlashdata('success'); ?>
    <?= session()->getFlashdata('sukses1') ?>
    <?= session()->getFlashdata('sukses2') ?>

    <table class="table table-striped table-bordered" style="width: 100%;">
        <thead>
            <tr align="center">
                <th style="width: 5%;">No</th>
                <th>ID User</th>
                <th>Username</th>
                <th>User Level</th>
                <th>Status</th>
                <th style="width: 15%;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1 + (($nohalaman - 1) * 5);
            foreach ($tampildata as $row):
                ?>
                <tr align="center">
                    <td><?= $nomor++; ?></td>
                    <td><?= $row['userid']; ?></td>
                    <td><?= $row['username']; ?></td>
                    <td>
                        <?php
                        switch ($row['userlevelid']) {
                            case 1:
                                echo 'Administrator';
                                break;
                            case 2:
                                echo 'Kasir';
                                break;
                            case 3:
                                echo 'Pimpinan';
                                break;
                            case 4:
                                echo 'Pelanggan';
                                break;
                            default:
                                echo 'Tidak Diketahui';
                        }
                        ?>
                    </td>
                    <td>
                        <?php if ($row['userstatus'] == 'Aktif'): ?>
                            <span class="badge badge-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Tidak Aktif</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('user/edit/' . $row['userid']) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="<?= base_url('user/hapus/' . $row['userid']) ?>"
                            onclick="return confirm('Yakin hapus user ini?')" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i>
                        </a>
                        <a href="<?= base_url('user/status/' . $row['userid'] . '/' . $row['userstatus']) ?>"
                            class="btn btn-warning btn-sm">
                            <?= ($row['userstatus'] == 'Aktif') ? 'Nonaktifkan' : 'Aktifkan' ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="float-left mt-4">
        <?= $pager->links('user', 'paging') ?>
    </div>

</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if (session()->getFlashdata('sukses')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= session()->getFlashdata('sukses') ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php elseif (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= session()->getFlashdata('error') ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php endif; ?>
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