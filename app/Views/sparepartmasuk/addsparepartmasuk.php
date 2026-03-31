<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Input Sparepart Masuk</b></h3>
<?= $this->endSection('judul') ?>


<?= $this->section('subjudul') ?>

<button type="button" class="btn btn-sm btn-warning" onclick="location.href=('/sparepartmasuk/data')">
    <i class="fa fa-backward mr-2"></i>Kembali
</button>

<?= $this->endSection('subjudul') ?>


<?= $this->section('isi') ?>

<div class="d-flex justify-content-end mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/sparepartmasuk/data') ?>">Sparepartmasuk</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        </ol>
    </nav>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Input Faktur Sparepart Masuk</label>
        <input type="text" class="form-control" placeholder="No. Faktur" name="faktur" id="faktur" value="<?= $fakturbaru ?>" readonly>
    </div>
    <div class="form-group col-md-6">
        <label>Tanggal Faktur <span class="text-danger">*</span></label>
        <input type="date" class="form-control" name="tglfaktur" id="tglfaktur" value="<?= date('Y-m-d') ?>">
    </div>
</div>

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
                    </button>&nbsp;
                    <button type="button" class="btn btn-sm btn-warning" title="Reload Data" id="tombolReload">
                        <i class="fa fa-sync-alt"></i>
                    </button>
                </div>

            </div>
        </div>

        <div class="row" id="tampilDataTemp"></div>
        <div class="row justify-content-end">
            <button type="button" class="btn btn-lg btn-success" id="tombolSelesaiSparepart">
                <i class="fa fa-save me-2"></i> Selesai Transaksi
            </button>
        </div>

    </div>
</div>

<div class="modalcarisparepart" style="display: none;"></div>

<script>
    function dataTemp() {
        let faktur = $('#faktur').val();

        $.ajax({
            type: "post",
            url: "/sparepartmasuk/dataTemp",
            data: {
                faktur: faktur
            },
            dataType: "json",
            success: function (response) {
                if (response.data) {
                    $('#tampilDataTemp').html(response.data);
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
        dataTemp();

        $('#kdsparepart').keydown(function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                ambilDataSparepart();
            }
        });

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
                    url: "/sparepartmasuk/simpanTemp",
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
            dataTemp();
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

        $('#tombolSelesaiSparepart').click(function (e) {
            e.preventDefault();
            let faktur = $('#faktur').val();
            let kodesparepart = $('#kdsparepart').val();
            let hargabeli = $('#hargabeli').val();
            let jumlah = $('#jumlah').val();
            let hargajual = $('#hargajual').val();

            if (faktur.length == 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pesan',
                    text: 'Maaf, Faktur tidak Boleh Kosong'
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
                            url: "/sparepartmasuk/selesaiTransaksi",
                            data: {
                                faktur: faktur,
                                tglfaktur: $('#tglfaktur').val()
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