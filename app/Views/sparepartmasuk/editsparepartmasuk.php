<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Edit Sparepart Masuk</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/sparepartmasuk/data')">
    <i class="fa fa-backward mr-1"></i>Kembali
</button>

<?= $this->endSection('subjudul') ?>


<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/sparepartmasuk/data') ?>">Sparepartmasuk</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<table class="table table-sm table-striped table-hover" style="width: 100%;">

    <tr>
        <td style="width: 20%;">No. Faktur</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= $nofaktur ?></td>
        <td rowspan="3" style="vertical-align: middle; text-align: center; font-weight:bold ; font-size: 20px;"
            id="totalHarga">

        </td><input type="hidden" id="faktur" value="<?= $nofaktur ?>">
    </tr>
    <tr>
        <td style="width: 20%;">Tanggal Faktur</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= date('d-m-Y', strtotime($tanggal)) ?></td>
    </tr>

</table>
<br>
<div class="card">
    <div class="card-header bg-primary">
        Input Sparepart
    </div>
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-3">
                <label>Kode Sparepart <span class="text-danger">*</span></label>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Kode Sparepart" name="kdsparepart"
                        id="kdsparepart">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="button" id="tombolCariSparepart">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
                <input type="hidden" name="iddetail" id="iddetail">
            </div>
            <div class="form-group col-md-3">
                <label>Nama Sparepart</label>
                <input type="text" class="form-control" name="namasparepart" id="namasparepart" readonly>
            </div>
            <div class="form-group col-md-2">
                <label>Harga Jual</label>
                <input type="text" class="form-control" name="hargajual" id="hargajual" readonly>
            </div>
            <div class="form-group col-md-2">
                <label>Harga Beli <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="hargabeli" id="hargabeli">
            </div>
            <div class="form-group col-md-1">
                <label>Jumlah <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="jumlah" id="jumlah">
            </div>
            <div class="form-group col-md-1">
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

        <div class="row" id="tampilDataDetail"></div>

    </div>
</div>

<div class="modalcarisparepart" style="display: none;"></div>

<script>

    function dataDetail() {
        let faktur = $('#faktur').val();

        $.ajax({
            type: "post",
            url: "/sparepartmasuk/dataDetail",
            data: {
                faktur: faktur
            },
            dataType: "json",
            success: function (response) {
                if (response.data) {
                    $('#tampilDataDetail').html(response.data);
                    $('#totalHarga').html(response.totalharga)
                }

            },
            error: function (xhr, ajakOption, thrownError) {
                alert(xhr.status + '\n' + thrownError);
            }
        });
    }

    function kosong() {
        $('#kdsparepart').val('');
        $('#namasparepart').val('');
        $('#hargajual').val('');
        $('#hargabeli').val('');
        $('#jumlah').val('');
        $('#kdsparepart').focus();
    }

    function ambilDataSparepart() {
        let kodesparepart = $('#kdsparepart').val();

        $.ajax({
            type: "post",
            url: "/sparepartmasuk/ambilDataSparepart",
            data: {
                kodesparepart: kodesparepart
            },
            dataType: "json",
            success: function (response) {
                if (response.sukses) {
                    let data = response.sukses;
                    $('#namasparepart').val(data.namasparepart);
                    $('#hargajual').val(data.hargajual);
                    $('#hargabeli').focus();
                }
                if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Maaf, Kode Sparepart Tidak Ditemukan'
                    });
                    kosong();
                }
            },
            error: function (xhr, ajakOption, thrownError) {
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
        })

        $('#tombolTambahItem').click(function (e) {
            e.preventDefault();
            let faktur = $('#faktur').val();
            let kodesparepart = $('#kdsparepart').val();
            let hargabeli = $('#hargabeli').val();
            let jumlah = $('#jumlah').val();
            let hargajual = $('#hargajual').val();

            if (faktur.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Faktur tidak Boleh Kosong'
                });
            } else if (kodesparepart.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Kode Sparepart Wajib Diisi'
                });
            } else if (hargabeli.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Harga Beli Wajib Diisi'
                });
            } else if (jumlah == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Jumlah Wajib Diisi'
                });
            } else {
                $.ajax({
                    type: "post",
                    url: "/sparepartmasuk/simpanDetail",
                    data: {
                        faktur: faktur,
                        kodesparepart: kodesparepart,
                        hargabeli: hargabeli,
                        hargajual: hargajual,
                        jumlah: jumlah
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.sukses) {
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: response.sukses,
                            });
                            kosong();
                            dataDetail();
                        }

                    }, error: function (xhr, ajakOption, thrownError) {
                        alert(xhr.status + '\n' + thrownError);
                    }
                });
            }
        });

        $('#tombolEditItem').click(function (e) {
            e.preventDefault();

            let faktur = $('#faktur').val();
            let kodesparepart = $('#kdsparepart').val();
            let hargabeli = $('#hargabeli').val();
            let jumlah = $('#jumlah').val();
            let hargajual = $('#hargajual').val();
            let iddetail = $('#iddetail').val();

            // Validasi Harga Beli
            if (hargabeli === '' || hargabeli === null || parseFloat(hargabeli) <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi',
                    text: 'Harga Beli Harga Beli Wajib Diisi'
                });
                return;
            }

            // Validasi Jumlah
            if (jumlah === '' || jumlah === null || parseInt(jumlah) <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi',
                    text: 'Jumlah Wajib Diisi'
                });
                return;
            }

            $.ajax({
                type: "post",
                url: "/sparepartmasuk/updateItem",
                data: {
                    iddetail: iddetail,
                    faktur: faktur,
                    kodesparepart: kodesparepart,
                    hargabeli: hargabeli,
                    hargajual: hargajual,
                    jumlah: jumlah
                },
                dataType: "json",
                success: function (response) {
                    if (response.sukses) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil",
                            text: response.sukses,
                        });
                        kosong(); // fungsi reset field
                        dataDetail(); // reload tabel detail
                    }
                },
                error: function (xhr, ajakOption, thrownError) {
                    alert(xhr.status + '\n' + thrownError);
                }
            });
        });



        $('#tombolCariSparepart').click(function (e) {
            e.preventDefault();
            $.ajax({
                type: "post",
                url: "/sparepartmasuk/cariDataSparepart",
                dataType: "json",
                success: function (response) {
                    if (response.data) {
                        $('.modalcarisparepart').html(response.data).show();
                        $('#modalcarisparepart').modal('show');
                    }
                }, error: function (xhr, ajakOption, thrownError) {
                    alert(xhr.status + '\n' + thrownError);
                }
            });
        });

    });

</script>


<?= $this->endSection('isi') ?>