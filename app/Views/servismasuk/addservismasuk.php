<?= $this->extend('main/layout') ?>


<?= $this->section('judul') ?>
<h3><b>Input Servis Masuk</b></h3>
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
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        </ol>
    </nav>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label>Input Faktur Servis Masuk</label> <!-- Tidak wajib, readonly -->
        <input type="text" class="form-control" placeholder="No. Faktur" name="faktur" id="faktur"
            value="<?= $fakturbaru ?>" readonly>
    </div>
    <div class="form-group col-md-4">
        <label>Pelanggan <span class="text-danger">*</span></label> <!-- Tambahan: Wajib diisi -->
        <div class="input-group mb-3">
            <!-- INPUT UNTUK MENAMPILKAN NAMA -->
            <input type="text" class="form-control" placeholder="Nama Pelanggan" name="namapelanggan" id="namapelanggan"
                readonly>

            <!-- TOMBOL CARI -->
            <div class="input-group-append">
                <button class="btn btn-outline-primary" type="button" id="tombolCariPelanggan">
                    <i class="fa fa-search"></i>
                </button>
            </div>
        </div>

        <!-- INPUT HIDDEN UNTUK SIMPAN ID -->
        <input type="hidden" name="kdpelanggan" id="kdpelanggan">
    </div>

    <div class="form-group col-md-4">
        <label>Tanggal Servis Masuk <span class="text-danger">*</span></label> <!-- Tambahan: Wajib diisi -->
        <input type="date" class="form-control" name="tglservismasuk" id="tglservismasuk" value="<?= date('Y-m-d') ?>">
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary">
        Input Data Unit
    </div>
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Nama Perangkat <span class="text-danger">*</span></label> <!-- Tambahan: Wajib diisi -->
                <input type="text" class="form-control" name="namaperangkat" id="namaperangkat">
            </div>
            <div class="form-group col-md-2">
                <label>Kategori <span class="text-danger">*</span></label> <!-- Tambahan: Wajib diisi -->
                <select id="kdkategori_select" class="form-control">
                    <option value="">--Pilih--</option>
                    <?php foreach ($kategori as $row): ?>
                        <option value="<?= $row['idkategori']; ?>" data-nama="<?= $row['namakategori']; ?>">
                            <?= $row['namakategori']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <!-- input untuk simpan ID -->
                <input type="hidden" name="kdkategori" id="kdkategori">
            </div>

            <div class="form-group col-md-4">
                <label>Kendala <span class="text-danger">*</span></label> <!-- Tambahan: Wajib diisi -->
                <input type="text" class="form-control" name="kendala" id="kendala">
            </div>
            <div class="form-group col-md-2">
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
            <button type="button" class="btn btn-lg btn-success" id="tombolSelesaiServis">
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
            url: "/servismasuk/dataTemp",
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
        $('#namaperangkat').val('');
        $('#kdkategori').val(''); // Clear the hidden input
        $('#kdkategori_select').val(''); // Reset dropdown to --Pilih--
        $('#kendala').val('');
        $('#namaperangkat').focus();
    }

    function pilih(id) {
        $('#kdpelanggan').val(id); // simpan ID-nya

        // Ambil nama pelanggan via AJAX berdasarkan ID
        $.ajax({
            type: "POST",
            url: "/sparepartmasuk/ambilDataPelanggan",
            data: {
                kodepelanggan: id
            },
            dataType: "json",
            success: function (response) {
                if (response.sukses) {
                    $('#namapelanggan').val(response.sukses.namapelanggan); // tampil nama
                } else if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.error
                    });
                }
            },
            error: function (xhr, status, error) {
                alert(xhr.status + '\n' + error);
            }
        });

        $('#modalcarisparepart').modal('hide');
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
            let namaperangkat = $('#namaperangkat').val();
            let kdkategori = $('#kdkategori').val();
            let kendala = $('#kendala').val();

            if (faktur.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Maaf, Faktur tidak boleh kosong'
                });
            } else if (namaperangkat.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Nama perangkat wajib diisi'
                });
            } else if (kdkategori.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Kategori wajib dipilih'
                });
            } else if (kendala.length == 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Kendala wajib diisi'
                });
            } else {
                $.ajax({
                    type: "post",
                    url: "/servismasuk/simpanTemp",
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
                                text: response.sukses,
                            });
                            kosong(); // fungsi kosong() untuk reset form
                            dataTemp(); // reload data temp
                        }
                    },
                    error: function (xhr, ajaxOption, thrownError) {
                        alert(xhr.status + '\n' + thrownError);
                    }
                });
            }
        });


        $('#tombolReload').click(function (e) {
            e.preventDefault();
            dataTemp();
        });

        $('#tombolCariPelanggan').click(function (e) {
            e.preventDefault();
            $.ajax({
                type: "post",
                url: "/servismasuk/cariDataPelanggan",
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

        $('#kdkategori_select').on('change', function () {
            let selectedOption = $(this).find('option:selected');
            let id = selectedOption.val(); // ambil ID kategori
            $('#kdkategori').val(id); // simpan ke hidden input
        });



        $('#tombolSelesaiServis').click(function (e) {
            e.preventDefault();

            let faktur = $('#faktur').val();
            let tglservismasuk = $('#tglservismasuk').val();
            let kdpelanggan = $('#kdpelanggan').val();

            // Validasi input
            if (faktur.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pesan',
                    text: 'Maaf, Faktur tidak boleh kosong.'
                });
                return;
            }

            if (kdpelanggan.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pesan',
                    text: 'Pelanggan belum dipilih.'
                });
                return;
            }

            // Konfirmasi sebelum simpan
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
                        type: "POST",
                        url: "/servismasuk/selesaiTransaksi",
                        data: {
                            faktur: faktur,
                            tglservismasuk: tglservismasuk,
                            kdpelanggan: kdpelanggan
                        },
                        dataType: "json",
                        success: function (response) {
                            if (response.error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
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
                                        // Cetak faktur
                                        window.open("/servismasuk/printfaktur/" + faktur, "_blank");

                                        // Kembali ke halaman daftar servis
                                        window.location.href = "/servismasuk/data";
                                    }
                                });
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.status + '\n' + thrownError);
                        }
                    });
                }
            });
        });


    });

</script>

<?= $this->endSection('isi') ?>