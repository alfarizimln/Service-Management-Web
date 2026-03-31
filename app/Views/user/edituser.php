<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Form Edit User</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/user')">
    <i class="fa fa-backward mr-2"></i> Kembali
</button>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/user') ?>">User</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<?= form_open('user/updatedata') ?>
<input type="hidden" name="iduser" value="<?= $id ?>">

<?= session()->getFlashdata('validation') ? '<div class="alert alert-danger">' . session()->getFlashdata('validation')->listErrors() . '</div>' : '' ?>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">Username</label>
    <div class="col-sm-8">
        <input type="text" class="form-control" name="username" value="<?= $id ?>" placeholder="Masukkan Username"
            readonly>
        <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('username') ?></small>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">Nama User <span class="text-danger">*</span></label>
    <div class="col-sm-8">
        <input type="text" class="form-control" name="namauser" value="<?= $nama ?>" placeholder="Masukkan Nama User"
            required>
        <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('namauser') ?></small>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">Password</label>
    <div class="col-sm-8">
        <input type="password" class="form-control" name="password" placeholder="Isi jika ingin mengganti password">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label">Level</label>
    <div class="col-sm-4">
        <select name="level" class="form-control" required>
            <option value="">-- Pilih Level --</option>
            <option value="1" <?= $level == '1' ? 'selected' : '' ?>>Administrator</option>
            <option value="3" <?= $level == '3' ? 'selected' : '' ?>>Pimpinan</option>
        </select>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label"></label>
    <div class="col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>

<?= form_close() ?>

<?= $this->endSection('isi') ?>