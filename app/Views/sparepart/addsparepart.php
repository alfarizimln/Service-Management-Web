<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Form Tambah Sparepart</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/sparepart')">
    <i class="fa fa-backward mr-2"></i>Kembali
</button>

<?= $this->endSection('subjudul') ?>



<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/sparepart') ?>">Sparepart</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        </ol>
    </nav>
</div>

<?= form_open_multipart('sparepart/simpandata') ?>
<?= session()->getFlashdata('error');?>
<?= session()->getFlashdata('sukses');?>
<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label">Kode Sparepart <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="kodesparepart" name="kodesparepart" autofocus>
    </div>
</div>

<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label">Nama sparepart <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="namasparepart" name="namasparepart">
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
    <label for="" class="col-sm-4 col-form-label">Pilih Satuan <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <select name="satuan" id="satuan" class="form-control">
            <option selected value="">=Pilih=</option>
            <?php foreach ($datasatuan as $sat): ?>
                <option value="<?= $sat['idsatuan'] ?>"><?= $sat['namasatuan'] ?></option>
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
    <label for="" class="col-sm-4 col-form-label">Stok <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="stok" name="stok">
    </div>
</div>

<div class="form-group row">
    <label for="keterangan" class="col-sm-4 col-form-label">Keterangan</label>
    <div class="col-sm-4">
        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
    </div>
</div>


<div class="form-group row">
    <label for="" class="col-sm-4 col-form-label">Upload Gambar (<i>Jika Ada..</i>)</label>
    <div class="col-sm-4">
        <input type="file" id="gambar" name="gambar">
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