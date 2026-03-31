<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $nomor = 1;
        foreach ($tampildata->getResultArray() as $row):
            ?>
            <tr>
                <td><?= $nomor++; ?></td>
                <td><?= $row['nama_pelanggan'] ?></td>
                <td><?= $row['alamat_pelanggan'] ?></td>
                <td><?= $row['nohp_pelanggan'] ?></td>
                <td>
                    <button type="button" class="btn btn-sm btn-info"
                        onclick="pilih('<?= $row['id_pelanggan'] ?>', '<?= $row['nama_pelanggan'] ?>')">
                        Pilih
                    </button>

                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>
<script>
    function pilih(id, nama) {
        $('#kdpelanggan').val(id); // ID disimpan di input hidden
        $('#namapelanggan').val(nama); // Nama tampil di input readonly
        $('#modalcarisparepart').modal('hide');
    }

</script>