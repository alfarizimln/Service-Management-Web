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
                <th>Keterangan</th>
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

            if ($datatemp->getNumRows() > 0):
                foreach ($datatemp->getResultArray() as $row):
                    $totalBayar += $row['detsubtotal'];
                    $isSparepart = ($row['detsprkode'] != null && $row['detsprkode'] != '');
                    ?>
                    <tr class="text-center <?= !$isSparepart ? 'table-light' : '' ?>">
                        <td><?= $nomor++; ?></td>
                        <td><?= $isSparepart ? $row['detsprkode'] : '-'; ?></td>
                        <td><?= $row['sprnama']; ?></td>
                        <td><?= $row['kategorisparepart']; ?></td>
                        <td><?= $isSparepart ? $row['detjml'] : '-'; ?></td>
                        <td><?= $isSparepart ? $row['keterangan'] : '-'; ?></td>
                        <td><?= $isSparepart ? 'Rp.' . number_format($row['dethargajual'], 0, ",", ".") : '-'; ?></td>
                        <td><strong><?= !empty($row['jenisnama']) ? $row['jenisnama'] : '-'; ?></strong></td>
                        <td><?= !empty($row['kategorijenis']) ? $row['kategorijenis'] : '-'; ?></td>
                        <td>Rp.<?= number_format($row['detbiaya'], 0, ",", "."); ?></td>
                        <td>Rp.<?= number_format($row['detsubtotal'], 0, ",", "."); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" onclick="hapusItem('<?= $row['iddetail']; ?>')">
                                <i class="fa fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                <?php
                endforeach;
            else:
                ?>
                <tr>
                    <td colspan="12" class="text-center py-4">
                            <h5>- Belum Ada Data -</h5>
                            <p class="small">Silahkan tambahkan sparepart dan jenis servis terlebih dahulu</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>

            <?php if ($datatemp->getNumRows() > 0): ?>
                <tr>
                    <td colspan="10" class="text-right"><b>Total Bayar</b></td>
                    <td class="text-center">Rp.<?= number_format($totalBayar, 0, ",", "."); ?></td>
                    <td>&nbsp;</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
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
                    url: "/transaksi/hapusTemp",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.sukses) {
                            dataTemp();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.sukses
                            });
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.status + '\n' + thrownError);
                    }
                });
            }
        });
    }
</script>