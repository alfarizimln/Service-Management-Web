<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Form Edit Satuan</b></h3>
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
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<?= form_open('satuan/updatedata') ?>
<input type="hidden" name="idsatuan" value="<?= $id ?>">

<div class="form-group">
    <label for="namasatuan">Nama satuan <span class="text-danger">*</span></label>
    <?= form_input('namasatuan', $nama, [
        'class' => 'form-control',
        'id' => 'namasatuan',
        'autofocus' => true,
        'placeholder' => 'Isikan Nama satuan'
    ]) ?>

    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('namasatuan'); ?></small>
</div>

<div class="form-group mt-3">
    <?= form_submit('', 'Update', [
        'class' => 'btn btn-success'
    ]) ?>
</div>
<?= form_close(); ?>


<?= $this->endSection('isi') ?>