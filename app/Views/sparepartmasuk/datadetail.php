<table class="table table-sm table-striped table-hover">

    <thead>
        <tr>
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
        $nomor = 1;
        foreach ($datadetail->getResultArray() as $row):
            ?>
            <tr>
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
                        <i class=" fa fa-trash-alt"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-outline-info" onclick="editItem('<?= $row['iddetail'] ?>')">
                        <i class="fa fa-edit"></i>
                    </button>
                </td>
            </tr>

        <?php endforeach; ?>
    </tbody>

</table>

<script>
    function editItem(id) {
        $('#iddetail').val(id);
        $.ajax({
            type: "post",
            url: "/sparepartmasuk/editItem",
            data: {
                iddetail: $('#iddetail').val()
            },
            dataType: "json",
            success: function (response) {
                if(response.sukses){
                    let data = response.sukses;

                    $('#kdsparepart').val(data.kodesparepart);
                    $('#namasparepart').val(data.namasparepart);
                    $('#hargajual').val(data.hargajual);
                    $('#hargabeli').val(data.hargamasuk);
                    $('#jumlah').val(data.jumlah);

                    $('#tombolEditItem').fadeIn();
                    $('#tombolReload').fadeIn();
                    $('#tombolTambahItem').fadeOut();
                }
            }, error: function (xhr, ajakOption, thrownError) {
                alert(xhr.status + '\n' + thrownError);
            }
        });
    }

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
                    url: "/sparepartmasuk/hapusItemDetail",
                    data: {
                        id: id,
                        faktur: $('#faktur').val()
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.sukses) {
                            dataDetail();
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