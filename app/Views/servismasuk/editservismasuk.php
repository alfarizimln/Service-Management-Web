<?= $this->extend('main/layout') ?>

<?= $this->section('judul') ?>
<h3><b>Edit Servis Masuk</b></h3>
<?= $this->endSection('judul') ?>

<?= $this->section('subjudul') ?>
<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/servismasuk/data')">
    <i class="fa fa-backward mr-2"></i>Kembali
</button>
<?= $this->endSection('subjudul') ?>

<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/servismasuk/data') ?>">Servismasuk</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<table class="table table-sm table-striped table-hover" style="width: 100%;">

    <tr>
        <td style="width: 20%;">No. Faktur</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= $nofaktur ?></td>
        <td style="vertical-align: middle; text-align: center; font-weight:bold ; font-size: 20px;" id="totalHarga">

        </td><input type="hidden" id="faktur" value="<?= $nofaktur ?>">
    </tr>
    <tr>
        <td style="width: 20%;">Tanggal Masuk</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= date('d-m-Y', strtotime($tanggal)) ?></td>
    </tr>

    <tr>
        <td style="width: 20%;">Pelanggan</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= $kdpelanggan ?></td>
        <td style="vertical-align: middle; text-align: center; font-weight:bold ; font-size: 20px;" id="totalHarga">
    </tr>
</table>
<br>
<br>

<div class="card">
    <div class="card-header bg-primary">Input Data Unit</div>
    <div class="card-body">
        <div class="form-row">
            <input type="hidden" name="iddetail" id="iddetail">
            <div class="form-group col-md-4">
                <label>Nama Perangkat <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="namaperangkat" id="namaperangkat">
            </div>
            <div class="form-group col-md-2">
                <label>Kategori <span class="text-danger">*</span></label>
                <select class="form-control" name="kdkategori" id="kdkategori">
                    <option value="">-Pilih-</option>
                    <?php foreach ($datakategori as $kat): ?>
                        <option value="<?= $kat['idkategori'] ?>"><?= $kat['namakategori'] ?></option>
                    <?php endforeach; ?>
                </select>

            </div>
            <div class="form-group col-md-4">
                <label>Kendala <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="kendala" id="kendala">
            </div>
            <div class="form-group col-md-2">
                <label>Aksi</label>
                <div class="input-group">
                    <button type="button" class="btn btn-sm btn-info" title="Tambah Item" id="tombolTambahItem">
                        <i class="fa fa-plus-square"></i>
                    </button>
                    <button style="display: none;" type="button" class="btn btn-sm btn-primary mr-1" title="Edit Item"
                        id="tombolEditItem">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button style="display: none;" type="button" class="btn btn-sm btn-secondary" title="Reload"
                        id="tombolReload">
                        <i class="fa fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Temp -->
    <div class="row" id="tampilDataTemp"></div>

    <!-- Tombol Selesai -->
</div>

<!-- Detail Transaksi -->
<div class="row" id="tampilDataDetail"></div>


<!-- Script JavaScript -->
<script>
    function dataDetail() {
        let faktur = $('#faktur').val();
        $.ajax({
            type: "post",
            url: "/servismasuk/dataDetail",
            data: { faktur: faktur },
            dataType: "json",
            success: function (response) {
                if (response.data) {
                    $('#tampilDataDetail').html(response.data);
                    $('#totalHarga').html(response.totalharga);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.status + '\n' + thrownError);
            }
        });
    }



    $(document).ready(function () {
        dataDetail();

        $('#tombolReload').click(function (e) {
            e.preventDefault();
            $('#iddetail').val('');
            $(this).hide();
            $('#tombolEditItem').hide();
            $('#tombolTambahItem').fadeIn();
            kosong();
        });

        $('#tombolTambahItem').click(function (e) {
            e.preventDefault();

            // Ambil nilai dari form
            let faktur = $('#faktur').val();
            let namaperangkat = $('#namaperangkat').val();
            let kdkategori = $('#kdkategori').val();
            let kendala = $('#kendala').val();

            // Validasi field wajib
            if (!faktur || !namaperangkat || !kdkategori || !kendala) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Semua field wajib diisi!'
                });
                return;
            }

            // Kirim data via AJAX
            $.ajax({
                type: "post",
                url: "/servismasuk/simpanDetail",
                data: {
                    faktur: faktur,
                    namaperangkat: namaperangkat,
                    kdkategori: kdkategori,
                    kendala: kendala
                },
                dataType: "json",
                success: function (response) {
                    if (response.sukses) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil",
                            text: response.sukses
                        });
                        kosong(); // Reset form
                        dataDetail(); // Refresh data
                    } else if (response.error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.error
                        });
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log('Error:', xhr.responseText);  // Untuk debugging
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan: ' + thrownError
                    });
                }
            });
        });

        // Perbaiki juga fungsi kosong()
        function kosong() {
            $('#namaperangkat').val('');
            $('#kdkategori').val('');
            $('#kendala').val('');
            $('#namaperangkat').focus();
        }

        $('#tombolEditItem').click(function (e) {
            e.preventDefault();

            let iddetail = $('#iddetail').val();
            let faktur = $('#faktur').val();
            let namaperangkat = $('#namaperangkat').val().trim();
            let kdkategori = $('#kdkategori').val();
            let kendala = $('#kendala').val().trim();

            // Validasi Nama Perangkat
            if (namaperangkat === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi',
                    text: 'Nama Perangkat Wajib Diisi'
                });
                return;
            }

            // Validasi Kategori
            if (kdkategori === '' || kdkategori === null) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi',
                    text: 'Kategori Wajib Dipilih'
                });
                return;
            }

            // Validasi Kendala
            if (kendala === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi',
                    text: 'Kendala Wajib Diisi'
                });
                return;
            }

            // Kirim data via AJAX jika validasi lolos
            $.ajax({
                type: "post",
                url: "/servismasuk/updateItem",
                data: {
                    iddetail: iddetail,
                    faktur: faktur,
                    namaperangkat: namaperangkat,
                    kdkategori: kdkategori,
                    kendala: kendala
                },
                dataType: "json",
                success: function (response) {
                    if (response.sukses) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil",
                            text: "Item Berhasil diupdate",
                        });
                        kosong();
                        dataDetail();
                    }
                },
                error: function (xhr, ajakOption, thrownError) {
                    alert(xhr.status + '\n' + thrownError);
                }
            });
        });


    });
</script>

<?= $this->endSection('isi') ?>