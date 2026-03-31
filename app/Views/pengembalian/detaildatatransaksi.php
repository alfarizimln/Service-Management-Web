<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Id transaksi</th>
            <th>Faktur Masuk</th>
            <th style="text-align: center;">Tanggal Transaksi</th>
            <th style="text-align: center;">Pelanggan</th>
            <th style="text-align: center;">Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $nomor = 1;
        foreach ($tampildata as $row): // tanpa getResultArray()

            ?>
            <tr>
                <td><?= $nomor++; ?></td>
                <td style="text-align: center;"><?= $row['idtransaksi'] ?></td>
                <td style="text-align: center;"><?= $row['fmasuktrs'] ?></td>
                <td style="text-align: center;"><?= $row['tgltransaksi'] ?></td>
                <td style="text-align: center;"><?= $row['nama_pelanggan'] ?></td>
                <td style="text-align: center;"><?= $row['status'] ?></td>
                <td>
                    <button type="button" class="btn btn-sm btn-info" onclick="pilih('<?= $row['idtransaksi'] ?>', '<?= $row['fmasuktrs'] ?>')">
                        Pilih
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>
<script>
    function pilih(kode,kode2) {
        $('#kdtransaksi').val(kode);
        $('#kdfaktur').val(kode2);
        $('#modalcaritransaksi').on('hidden.bs.modal', function (event) {
            ambilDataServis();
        })
        $('#modalcaritransaksi').modal('hide');
    }
</script>