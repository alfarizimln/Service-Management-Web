<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Form Tambah Jenis</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/jenis')">
    <i class="fa fa-backward mr-2"></i>Kembali
</button>

<?= $this->endSection('subjudul') ?>



<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/jenis') ?>">Jenis</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        </ol>
    </nav>
</div>

<?= form_open_multipart('jenis/simpandata') ?>
<?= session()->getFlashdata('error');?>
<?= session()->getFlashdata('sukses');?>
<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label">Kode Jenis <span class="text-danger">*</span></label>
    <div class="col-sm-8">
        <input type="text" class="form-control" id="kodejenis" name="kodejenis" autofocus>
    </div>
</div>

<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label">Nama Jenis <span class="text-danger">*</span></label>
    <div class="col-sm-8">
        <input type="text" class="form-control" id="namajenis" name="namajenis">
    </div>
</div>

<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label">Pilih Kategori <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <select name="kategori" id="kategori" class="form-control">
            <option selected value="">=Pilih=</option>
            <?php foreach ($datakategori as $kat): ?>
                <option value="<?= $kat['idkategori'] ?>"><?= $kat['namakategori'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label">Harga <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="harga" name="harga">
    </div>
</div>

<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label"></label>
    <div class="col-sm-4">
        <input type="submit" value="Simpan" class="btn btn-success"">
    </div>
</div>
<?= form_close(); ?>

<?= $this->endSection('isi') ?>