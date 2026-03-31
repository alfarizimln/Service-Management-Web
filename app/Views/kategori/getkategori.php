<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Data Kategori</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<?= form_button('', '<i class="fa fa-plus-circle"> </i> Tambah', [
    'class' => 'btn btn-primary',
    'onclick' => "location.href=('" . site_url('kategori/addkategori') . "')"
]) ?>

<!-- <?= form_button('', '<i class="fa fa-print"> </i> Laporan', [
    'class' => 'btn btn-danger',
    'onclick' => "location.href=('" . site_url('kategori/getlaporankategori') . "')"
]) ?> -->

<?= $this->endSection('subjudul') ?>


<?= $this->section('isi') ?>

<div id="mainContent">

    <div class="d-flex justify-content-end mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kategori</li>
            </ol>
        </nav>
    </div>

    <?= session()->getFlashdata('sukses') ?>
    <?= form_open('kategori') ?>

    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Cari Data Kategori" aria-label="Recipient's username"
            aria-describedby="button-addon2" name="cari" value="<?= $cari; ?>">
        <div class="input-group-append">
            <button class="btn btn-outline-primary" type="submit" id="tombolcari" name="tombolcari">
                <i class="fa fa-search"></i>
            </button>
        </div>
    </div>
    <?= form_close(); ?>

    <span class="badge badge-success">
        <h6><?= "Total Data : $totaldata"; ?></h6>
    </span>
    <br>
    <br>

    <table class="table table-striped table-bordered" style="width: 100%;">
        <thead>
            <tr align="center">
                <th style="width: 5%;">No</th>
                <th>Nama Kategori</th>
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
                    <td><?= $row['namakategori']; ?></td>
                    <td>
                        <button type="button" class="btn btn-info" title="Edit Data"
                            onclick="edit('<?= $row['idkategori'] ?>')">
                            <i class="fa fa-edit"></i>
                        </button>

                        <form method="POST" action="/kategori/hapus/<?= $row['idkategori'] ?>" style="display: inline;"
                            onsubmit="return hapus();">
                            <input type="hidden" value="DELETE" name="_method">
                            <button type="submit" class="btn btn-danger" title="Hapus Data">
                                <i class="fa fa-trash-alt"></i>
                            </button>
                        </form>

                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>
    <br>
    <div class="float center">
        <?= $pager->links('kategori', 'paging'); ?>
    </div>
</div>


<script>
    function edit(id) {
        window.location = ('/kategori/edit/' + id);
    }

    function hapus() {
        let pesan = confirm('Yakin Data Kategori Dihapus?');
        return pesan; // Jika OK, return true (form submit). Jika Cancel, return false (batal submit).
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