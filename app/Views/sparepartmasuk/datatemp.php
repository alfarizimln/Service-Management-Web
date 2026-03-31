<table class="table table-sm table-striped table-hover">
    <thead>
        <tr style="text-align: center;">
            <th>No</th>
            <th>Kode Sparepart</th>
            <th>Nama Sparepart</th>
            <th>Harga Jual (Rp)</th>
            <th>Harga Beli</th>
            <th>Jumlah</th>
            <th>Sub Total</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($datatemp->getNumRows() > 0) {
            $nomor = 1;
            $totalHarga = 0; // Variabel untuk menghitung total
            foreach ($datatemp->getResultArray() as $row):
                $totalHarga += $row['detsubtotal']; // Tambahkan ke total
                ?>
                <tr style="text-align: center;">
                    <td><?= $nomor++ ?></td>
                    <td><?= $row['sprkode']; ?></td>
                    <td><?= $row['sprnama']; ?></td>
                    <td>
                        Rp.<?= number_format($row['dethargajual'], 0, ",", ".") ?>
                    </td>
                    <td>
                        Rp.<?= number_format($row['dethargamasuk'], 0, ",", ".") ?>
                    </td>
                    <td>
                        <?= number_format($row['detjml'], 0, ",", ".") ?>
                    </td>
                    <td>
                        Rp.<?= number_format($row['detsubtotal'], 0, ",", ".") ?>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="hapusItem('<?= $row['iddetail'] ?>')">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach;

            // Tampilkan total jika data lebih dari 1
            if ($datatemp->getNumRows() > 1) { ?>
                <tr class="table-info">
                    <td colspan="6" class="text-end"><strong>Total:</strong></td>
                    <td style="text-align: center;"><strong>Rp.<?= number_format($totalHarga, 0, ",", ".") ?></strong></td>
                    <td></td>
                </tr>
            <?php }
        } else { ?>
            <tr>
                <td colspan="8" class="text-center">Tidak ada data</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
    function hapusItem(id) {
        Swal.fire({
            title: "Hapus Item",
            text: "Yakin Menghapus Item Ini ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Hapus"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "post",
                    url: "/sparepartmasuk/hapusTemp",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.sukses) {
                            dataTemp();
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: response.sukses,
                            });
                        }
                    }, error: function (xhr, ajakOption, thrownError) {
                        alert(xhr.status + '\n' + thrownError);
                    }
                });
            }
        });
    }
</script>