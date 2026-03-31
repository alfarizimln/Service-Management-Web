<div class="table-responsive">
    <?php if (isset($debug_count)): ?>
        <div class="alert alert-info">
            Jumlah data ditemukan: <?= $debug_count ?>
        </div>
    <?php endif; ?>

    <table class="table table-sm table-striped table-hover">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Kode Sparepart</th>
                <th>Nama Sparepart</th>
                <th>Kategori Sparepart</th>
                <th>Jumlah</th>
                <th>Harga Jual</th>
                <th>Jenis Servis</th>
                <th>Kategori Servis</th>
                <th>Biaya Servis</th>
                <th>Sub Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            $totalBayar = 0;

            if ($datadetail->getNumRows() > 0):
                foreach ($datadetail->getResultArray() as $row):
                    $totalBayar += $row['detsubtotal'];
                    $isSparepart = ($row['detsprkode'] != null && $row['detsprkode'] != '');
                    ?>
                    <tr class="text-center <?= !$isSparepart ? 'table-light' : '' ?>">
                        <td><?= $nomor++; ?></td>
                        <td><?= $isSparepart ? $row['detsprkode'] : '-'; ?></td>
                        <td><?= $row['sprnama']; ?></td>
                        <td><?= $row['kategorisparepart']; ?></td>
                        <td><?= $isSparepart ? $row['detjml'] : '-'; ?></td>
                        <td><?= $isSparepart ? 'Rp.' . number_format($row['dethargajual'], 0, ",", ".") : '-'; ?></td>
                        <td><strong><?= $row['jenisnama']; ?></strong></td>
                        <td><?= $row['kategorijenis']; ?></td>
                        <td>Rp.<?= number_format($row['detbiaya'], 0, ",", "."); ?></td>
                        <td>Rp.<?= number_format($row['detsubtotal'], 0, ",", "."); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                onclick="hapusItem('<?= $row['iddetail'] ?>')">
                                <i class="fa fa-trash-alt"></i>
                            </button>

                            <button type="button" class="btn btn-sm btn-outline-info"
                                onclick="editItem('<?= $row['iddetail'] ?>')">
                                <i class="fa fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    <?php
                endforeach;
            else:
                ?>
                <tr>
                    <td colspan="11" class="text-center py-4">
                        <h5>- Belum Ada Data -</h5>
                        <p class="small">Silahkan tambahkan sparepart dan jenis servis terlebih dahulu</p>
    </div>
    </td>
    </tr>
<?php endif; ?>

<?php if ($datadetail->getNumRows() > 0): ?>
    <tr>
        <td colspan="9" class="text-right"><b>Total Bayar</b></td>
        <td class="text-center">Rp.<?= number_format($totalBayar, 0, ",", "."); ?></td>
        <td>&nbsp;</td>
    </tr>
<?php endif; ?>
</tbody>
</table>
</div>

<script>
    function editItem(id) {
        $('#iddetail').val(id);

        $.ajax({
            type: "post",
            url: "/transaksi/editItem",
            data: {
                iddetail: id
            },
            dataType: "json",
            success: function (response) {
                console.log('Response:', response);

                if (response.sukses) {
                    let data = response.sukses;

                    // Isi form dengan data yang benar sesuai field name
                    $('#kdsparepart').val(data.kodesparepart || '');
                    $('#namasparepart').val(data.namasparepart || '');
                    $('#hargajual').val(data.hargajual || '');
                    $('#jumlah').val(data.jumlah || '');

                    // Untuk jenis servis
                    $('#kdjenis').val(data.kodejenis || '');
                    $('#namajenis').val(data.namajenis || '');
                    $('#biaya').val(data.biaya || '');

                    // Ubah tombol untuk mode edit
                    $('#tombolEditItem').fadeIn();
                    $('#tombolReload').fadeIn();
                    $('#tombolTambahItem').fadeOut();

                    // Optional: Focus ke field pertama
                    $('#kdsparepart').focus();

                } else {
                    console.log('Tidak ada data sukses dalam response');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Data tidak ditemukan'
                    });
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                console.log('Error detail:', xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan: ' + xhr.status + ' - ' + thrownError
                });
            }
        });
    }


    function hapusItem(id) {
        Swal.fire({
            title: 'Hapus Item',
            text: "Yakin menghapus item ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "post",
                    url: "/transaksi/hapusDetail",
                    data: {
                        id: id,
                        faktur: $('#faktur').val() // Tambahkan parameter faktur
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.sukses) {
                            dataTemp(); // Refresh data
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.sukses
                            });
                        }
                        if (response.error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.error
                            });
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        console.error('Error Details:', {
                            status: xhr.status,
                            responseText: xhr.responseText,
                            thrownError: thrownError
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan: ' + xhr.status + ' - ' + thrownError
                        });
                    }
                });
            }
        });
    }
</script>