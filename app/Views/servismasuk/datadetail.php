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

                        <button type="button" class="btn btn-sm btn-outline-info" onclick="editItem('<?= $row['iddetail'] ?>')">
                            <i class="fa fa-edit"></i>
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

    function editItem(id) {
        $('#iddetail').val(id);

        $.ajax({
            type: "post",
            url: "/servismasuk/editItem", // Pastikan URL ini benar
            data: {
                iddetail: id  // Konsisten menggunakan 'iddetail'
            },
            dataType: "json",
            success: function (response) {
                console.log('Response:', response); // Untuk debugging

                if (response.sukses) {
                    let data = response.sukses;

                    // Isi form dengan data yang diterima
                    $('#namaperangkat').val(data.namaperangkat);
                    $('#kendala').val(data.kendala);
                    $('#kdkategori').val(data.kdkategori);

                    // Ubah tombol
                    $('#tombolEditItem').fadeIn();
                    $('#tombolReload').fadeIn();
                    $('#tombolTambahItem').fadeOut();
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
                alert('Error: ' + xhr.status + '\n' + thrownError);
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
                    url: "/servismasuk/hapusItemDetail",
                    data: {
                        id: id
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