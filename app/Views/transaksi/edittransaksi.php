<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Edit Transaksi</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/transaksi/data')">
    <i class="fa fa-backward mr-1"></i>Kembali
</button>

<?= $this->endSection('subjudul') ?>


<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/transaksi/data') ?>">Transaksi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<table class="table table-sm table-striped table-hover" style="width: 100%;">

    <tr>
        <td style="width: 10%;">No. Faktur</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= $nofaktur ?></td>

        </td><input type="hidden" id="faktur" value="<?= $nofaktur ?>">
    </tr>
    <tr>
        <td style="width: 10%;">Faktur Masuk</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= $fmasuktrs ?></td>
    </tr>
    <tr>
        <td style="width: 10%;">Tanggal Transaksi</td>
        <td style="width: 2%;">:</td>
        <td style="width: 28%;"><?= date('d-m-Y', strtotime($tgltransaksi)) ?></td>
    </tr>

</table>
<br>
<div class="card">
    <div class="card-header bg-primary">
        Input Sparepart dan Jenis Servis
    </div>
    <div class="card-body">
        <div class="form-row">
            <input type="hidden" id="iddetail" value="">
            <div class="form-group col-md-3">
                <label>Kode Sparepart</label>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Kode Sparepart" name="kdsparepart"
                        id="kdsparepart">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="button" id="tombolCariSparepart">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-3">
                <label>Nama Sparepart</label>
                <input type="text" class="form-control" name="namasparepart" id="namasparepart" readonly>
            </div>
            <div class="form-group col-md-3">
                <label>Harga Jual</label>
                <input type="text" class="form-control" name="hargajual" id="hargajual" readonly>
            </div>
            <div class="form-group col-md-2">
                <label>Jumlah</label>
                <input type="number" class="form-control" name="jumlah" id="jumlah">
            </div>

        </div>

        <div class="form-row">
            <div class="form-group col-md-3">
                <label>Kode Jenis Servis</label>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Kode Jenis Servis" name="kdjenis" id="kdjenis">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="button" id="tombolCariJenis">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-4">
                <label>Nama Servis</label>
                <input type="text" class="form-control" name="namajenis" id="namajenis" readonly>
            </div>
            <div class="form-group col-md-4">
                <label>Biaya</label>
                <input type="text" class="form-control" name="biaya" id="biaya" readonly>
            </div>
            <div class="form-group col-md-1">
                <label>Aksi</label>
                <div class="input-group">
                    <button type="button" class="btn btn-sm btn-info" title="Tambah Item" id="tombolTambahItem">
                        <i class="fa fa-plus-square"></i>
                    </button>&nbsp;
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
        <div class="viewDataDetail"></div>

    </div>
</div>

<div class="modalcarisparepart" style="display: none;"></div>
<div class="modalcarijenis" style="display: none;"></div>

<script>
    function dataTemp() {
        $.ajax({
            type: "post",
            url: "/transaksi/dataDetail",
            data: {
                faktur: $('#faktur').val()
            },
            dataType: "json",
            success: function (response) {
                $('.viewDataDetail').html(response.data);
                $('#totalharga').val(response.totalharga);
            }
        });
    }


    function kosong() {
        $('#kdsparepart').val('');
        $('#namasparepart').val('');
        $('#hargajual').val('');
        $('#kdjenis').val('');
        $('#namajenis').val('');
        $('#biaya').val('');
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

    // Saat klik tombol edit di tabel detail
    $(document).on('click', '.btn-edit-item', function () {
        let iddetail = $(this).data('iddetail');
        $('#iddetail').val(iddetail);

        // Tampilkan tombol edit, sembunyikan tombol tambah
        $('#tombolTambahItem').hide();
        $('#tombolEditItem').show();
        $('#tombolReload').show();
    });

    function ambilDataJenis() {
        let kodejenis = $('#kdjenis').val();

        $.ajax({
            type: "post",
            url: "/transaksi/ambilDataJenis",
            data: {
                kodejenis: kodejenis
            },
            dataType: "json",
            success: function (response) {
                if (response.sukses) {
                    let data = response.sukses;
                    $('#namajenis').val(data.namajenis);
                    $('#biaya').val(data.biaya);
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

    function ambilDataServis() {
        let kodeservis = $('#kdservis').val();

        $.ajax({
            type: "post",
            url: "/transaksi/ambilDataServis",
            data: {
                kodeservis: kodeservis
            },
            dataType: "json",
            success: function (response) {
                if (response.sukses) {
                    let data = response.sukses;
                    $('#namaservis').val(data.namaservis);
                }
                if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Maaf, Kode Servis Masuk Tidak Ditemukan'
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
        dataTemp();

        $('#kdsparepart').keydown(function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                ambilDataSparepart();
            }
        });
        $('#kdjenis').keydown(function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                ambilDataJenis();
            }
        });

        $('#tombolTambahItem').click(function (e) {
            e.preventDefault();
            let faktur = $('#faktur').val();
            let kodesparepart = $('#kdsparepart').val();
            let jumlah = $('#jumlah').val();
            let hargajual = $('#hargajual').val();
            let kodejenis = $('#kdjenis').val();
            let biaya = $('#biaya').val();

            if (faktur.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Faktur tidak Boleh Kosong'
                });
            } else if (kodejenis.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Kode Jenis tidak boleh kosong'
                });
            } else if (biaya.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Biaya tidak boleh kosong'
                });
            } else {
                $.ajax({
                    type: "post",
                    url: "/transaksi/simpanDetail",
                    data: {
                        faktur: faktur,
                        kodesparepart: kodesparepart,
                        kodejenis: kodejenis,
                        hargajual: hargajual,
                        biaya: biaya,
                        jumlah: jumlah,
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
                            dataTemp();
                        }

                    }, error: function (xhr, ajakOption, thrownError) {
                        alert(xhr.status + '\n' + thrownError);
                    }
                });
            }
        });

        $('#tombolReload').click(function (e) {
            e.preventDefault();
            $('#iddetail').val('');
            $(this).hide();
            $('#tombolEditItem').hide();
            $('#tombolTambahItem').fadeIn();
            kosong();
        });

        $('#tombolEditItem').click(function (e) {
            e.preventDefault();

            // Ambil semua data yang dibutuhkan sesuai dengan backend
            let iddetail = $('#iddetail').val();
            let faktur = $('#faktur').val();
            let kodesparepart = $('#kdsparepart').val(); // atau $('#kodesparepart').val() jika ada
            let kodejenis = $('#kdjenis').val();

            // Tambahkan field yang hilang - sesuaikan dengan form Anda
            let hargajual = $('#hargajual').val() || 0;
            let jumlah = $('#jumlah').val() || 0;
            let biaya = $('#biaya').val() || 0;

            $.ajax({
                type: "post",
                url: "/transaksi/updateItem",
                data: {
                    iddetail: iddetail,
                    faktur: faktur,
                    kodesparepart: kodesparepart,  // sesuai dengan backend
                    kodejenis: kodejenis,          // sesuai dengan backend
                    hargajual: hargajual,          // field yang hilang
                    jumlah: jumlah,                // field yang hilang
                    biaya: biaya,            // jika backend perlu kendala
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
                        dataTemp();
                    }
                },
                error: function (xhr, ajaxOption, thrownError) {
                    console.log('Error:', xhr.responseText); // untuk debugging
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

        $('#tombolCariJenis').click(function (e) {
            e.preventDefault();
            $.ajax({
                type: "post",
                url: "/transaksi/cariDataJenis",
                dataType: "json",
                success: function (response) {
                    if (response.data) {
                        $('.modalcarijenis').html(response.data).show();
                        $('#modalcarijenis').modal('show');
                    }
                }, error: function (xhr, ajakOption, thrownError) {
                    alert(xhr.status + '\n' + thrownError);
                }
            });
        });

        $('#tombolCariServis').click(function (e) {
            e.preventDefault();
            $.ajax({
                type: "post",
                url: "/transaksi/cariDataServis",
                dataType: "json",
                success: function (response) {
                    if (response.data) {
                        $('.modalcariservis').html(response.data).show();
                        $('#modalcariservis').modal('show');
                    }
                }, error: function (xhr, ajakOption, thrownError) {
                    alert(xhr.status + '\n' + thrownError);
                }
            });
        });

        $('#tombolSelesaiTransaksi').click(function (e) {
            e.preventDefault();
            let faktur = $('#faktur').val();
            let kodeservis = $('#kdservis').val();

            if (faktur.length == 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pesan',
                    text: 'Maaf, Faktur tidak Boleh Kosong'
                });
            } else if (kodeservis.length == 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pesan',
                    text: 'Maaf, Servis tidak Boleh Kosong'
                });
            } else {
                Swal.fire({
                    title: "Selesai Transaksi?",
                    text: "Yakin transaksi ini disimpan?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Simpan"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "post",
                            url: "/transaksi/selesaiTransaksi",
                            data: {
                                faktur: faktur,
                                kodeservis: kodeservis,
                                tgltransaksi: $('#tgltransaksi').val()
                            },
                            dataType: "json",
                            success: function (response) {
                                if (response.error) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'error',
                                        text: response.error
                                    });
                                }
                                if (response.sukses) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: response.sukses
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.reload();
                                        }
                                    })
                                }
                            }, error: function (xhr, ajakOption, thrownError) {
                                alert(xhr.status + '\n' + thrownError);
                            }
                        });
                    }
                });
            }
        });

    });

</script>


<?= $this->endSection('isi') ?>