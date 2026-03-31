<table class="table table-sm table-striped table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Perangkat</th>
            <th>Kategori</th>
            <th>Kendala</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($datatemp->getNumRows() > 0) {
            $nomor = 1;
            foreach ($datatemp->getResultArray() as $row):
                ?>
                <tr>
                    <td><?= $nomor++ ?></td>
                    <td><?= $row['detnamaperangkat']; ?></td>
                    <td><?= $row['namakategori']; ?></td>
                    <td><?= $row['detkendala']; ?></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="hapusItem('<?= $row['iddetail'] ?>')">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach;
        } else { ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data</td>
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
                    url: "/servismasuk/hapusTemp",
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