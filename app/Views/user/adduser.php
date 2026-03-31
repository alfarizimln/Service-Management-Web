<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Form Tambah User</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/user')">
    <i class="fa fa-backward mr-2"></i>Kembali
</button>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/user') ?>">User</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        </ol>
    </nav>
</div>

<?= form_open('user/simpandata') ?>

<?= session()->getFlashdata('sukses'); ?>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">Username <span class="text-danger">*</span></label>
    <div class="col-sm-8">
        <input type="text" class="form-control" name="kodeuser" value="<?= old('kodeuser') ?>"  placeholder="Masukkan username" autofocus>
        <small class="text-danger">
            <?= session()->getFlashdata('validation')?->getError('kodeuser'); ?>
        </small>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">Nama User <span class="text-danger">*</span></label>
    <div class="col-sm-8">
        <input type="text" class="form-control" name="namauser" value="<?= old('namauser') ?>" placeholder="Masukkan Nama User">
        <small class="text-danger">
            <?= session()->getFlashdata('validation')?->getError('namauser'); ?>
        </small>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">Password <span class="text-danger">*</span></label>
    <div class="col-sm-8">
        <input type="password" class="form-control" name="userpassword" placeholder="Masukkan Password">
        <small class="text-danger">
            <?= session()->getFlashdata('validation')?->getError('userpassword'); ?>
        </small>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">User Level <span class="text-danger">*</span></label>
    <div class="col-sm-8">
        <select name="level" class="form-control">
            <option value="">-- Pilih Level --</option>
            <option value="1" <?= old('level') == '1' ? 'selected' : '' ?>>Administrator</option>
            <option value="3" <?= old('level') == '3' ? 'selected' : '' ?>>Pimpinan</option>
        </select>
        <small class="text-danger">
            <?= session()->getFlashdata('validation')?->getError('level'); ?>
        </small>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label"></label>
    <div class="col-sm-8">
        <button type="submit" class="btn btn-success">
             Simpan
        </button>
    </div>
</div>

<?= form_close(); ?>

<?= $this->endSection('isi') ?>