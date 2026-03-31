<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Form Tambah Satuan</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>

<?= form_button('', '<i class="fa fa-backward"> </i>  Kembali', [
    'class' => 'btn btn-warning',
    'onclick' => "location.href=('" . site_url('satuan') . "')"
]) ?>

<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/satuan') ?>">Satuan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        </ol>
    </nav>
</div>

<?= form_open('satuan/simpandata') ?>

<div class="form-group">
    <label for="namasatuan">Nama satuan <span class="text-danger">*</span></label>
    <?= form_input('namasatuan', set_value('namasatuan'), [
        'class' => 'form-control',
        'id' => 'namasatuan',
        'placeholder' => 'Isikan Nama satuan',
        'autofocus' => true
    ]) ?>
    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('namasatuan'); ?></small>
</div>

<div class="form-group mt-3">
    <?= form_submit('', 'Simpan', [
        'class' => 'btn btn-success'
    ]) ?>
</div>

<?= form_close(); ?>

<?= $this->endSection('isi') ?>
