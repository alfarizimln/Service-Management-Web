<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Sparepart</th>
            <th>Nama Sparepart</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Stok</th>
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
                <td><?= $row['sprkode'] ?></td>
                <td><?= $row['sprnama'] ?></td>
                <td><?= $row['namakategori'] ?></td>
                <td>Rp.<?= number_format($row['sprharga'], 0, ',', '.') ?></td>
                <td><?= number_format($row['sprstok'], 0, ',', '.') ?></td>
                <td>
                    <button type="button" class="btn btn-sm btn-info" onclick="pilih('<?= $row['sprkode'] ?>')">
                        Pilih
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>
<script>
    function pilih(kode) {
        $('#kdsparepart').val(kode);
        $('#modalcarisparepart').on('hidden.bs.modal', function (event) {
            ambilDataSparepart();
        })
        $('#modalcarisparepart').modal('hide');
    }
</script>