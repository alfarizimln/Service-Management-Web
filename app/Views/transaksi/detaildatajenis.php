<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Jenis</th>
            <th>Nama Jenis Servis</th>
            <th>Kategori</th>
            <th>Harga</th>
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
                <td><?= $row['jeniskode'] ?></td>
                <td><?= $row['jenisnama'] ?></td>
                <td><?= $row['namakategori'] ?></td>
                <td>RP.<?= number_format($row['jenisharga'], 0, ',', '.') ?></td>
                <td>
                    <button type="button" class="btn btn-sm btn-info" onclick="pilih('<?= $row['jeniskode'] ?>')">
                        Pilih
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>
<script>
    function pilih(kode) {
        $('#kdjenis').val(kode);
        $('#modalcarijenis').on('hidden.bs.modal', function (event) {
            ambilDataJenis();
        })
        $('#modalcarijenis').modal('hide');
    }
</script>