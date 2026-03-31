<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Form Edit Kategori</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<?= form_button('', '<i class="fa fa-backward"> </i>  Kembali', [
    'class' => 'btn btn-warning',
    'onclick' => "location.href=('" . site_url('kategori') . "')"
]) ?>

<?= $this->endSection('subjudul') ?>


<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/kategori') ?>">Kategori</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<?= form_open('kategori/updatedata') ?>
<input type="hidden" name="idkategori" value="<?= $id ?>">

<div class="form-group">
    <label for="namakategori">Nama Kategori <span class="text-danger">*</span></label>
    <?= form_input('namakategori', $nama, [
        'class' => 'form-control',
        'id' => 'namakategori',
        'autofocus' => true,
        'placeholder' => 'Isikan Nama kategori'
    ]) ?>

    <small class="text-danger"><?= session()->getFlashdata('validation')?->getError('namakategori'); ?></small>
</div>

<div class="form-group mt-3">
    <?= form_submit('', 'Update', [
        'class' => 'btn btn-success'
    ]) ?>
</div>
<?= form_close(); ?>


<?= $this->endSection('isi') ?>