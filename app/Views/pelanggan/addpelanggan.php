<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Form Tambah Pelanggan</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<?= form_button('', '<i class="fa fa-backward"> </i>  Kembali', [
    'class' => 'btn btn-warning',
    'onclick' => "location.href=('" . site_url('pelanggan') . "')"
]) ?>

<?= $this->endSection('subjudul') ?>


<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/pelanggan') ?>">Pelanggan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        </ol>
    </nav>
</div>

<?= form_open('pelanggan/simpandata') ?>

<div class="form-group">
    <label for="kode_pelanggan">Username <span class="text-danger">*</span></label>
    <?= form_input('kode_pelanggan', set_value('kode_pelanggan'), [
        'class' => 'form-control',
        'id' => 'kode_pelanggan',
        'placeholder' => 'Isikan Username',
        'autofocus'=> true
    ]) ?>
    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('kode_pelanggan'); ?></small>
</div>

<div class="form-group mt-3">
    <label for="nama_pelanggan">Nama Pelanggan <span class="text-danger">*</span></label>
    <?= form_input('nama_pelanggan', set_value('nama_pelanggan'), [
        'class' => 'form-control',
        'id' => 'nama_pelanggan',
        'placeholder' => 'Isikan Nama Pelanggan'
    ]) ?>
    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('nama_pelanggan'); ?></small>
</div>

<div class="form-group mt-3">
    <label for="password_pelanggan">Password <span class="text-danger">*</span></label>
    <?= form_password('password_pelanggan', '', [
        'class' => 'form-control',
        'id' => 'password_pelanggan',
        'placeholder' => 'Masukkan Password'
    ]) ?>
    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('password_pelanggan'); ?></small>
</div>

<div class="form-group mt-3">
    <label for="alamat_pelanggan">Alamat <span class="text-danger">*</span></label>
    <?= form_textarea('alamat_pelanggan', set_value('alamat_pelanggan'), [
        'class' => 'form-control',
        'id' => 'alamat_pelanggan',
        'placeholder' => 'Masukkan Alamat',
        'rows' => 3
    ]) ?>
    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('alamat_pelanggan'); ?></small>
</div>

<div class="form-group mt-3">
    <label for="nohp_pelanggan">No HP <span class="text-danger">*</span></label>
    <?= form_input('nohp_pelanggan', set_value('nohp_pelanggan'), [
        'class' => 'form-control',
        'id' => 'nohp_pelanggan',
        'placeholder' => 'Masukkan No HP'
    ]) ?>
    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('nohp_pelanggan'); ?></small>
</div>

<div class="form-group mt-3">
    <?= form_submit('', 'Simpan', [
        'class' => 'btn btn-success'
    ]) ?>
</div>
<?= form_close(''); ?>

<?= $this->endSection('isi') ?>