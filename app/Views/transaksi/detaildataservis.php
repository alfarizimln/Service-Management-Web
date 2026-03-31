
<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Faktur</th>
            <th style="text-align: center;">Tanggal Servis Masuk</th>
            <th style="text-align: center;">Pelanggan</th>
            <th style="text-align: center;">Perangkat</th>
            <th style="text-align: center;">Kategori</th>
            <th style="text-align: center;">Kendala</th>
            <th style="text-align: center;">Status Servis</th>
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
                <td><?= $row['faktur'] ?></td>
                <td style="text-align: center;"><?= $row['tglservismasuk'] ?></td>
                <td style="text-align: center;"><?= $row['nama_pelanggan'] ?></td>
                <td style="text-align: center;"><?= $row['detnamaperangkat'] ?></td>
                <td style="text-align: center;"><?= $row['namakategori'] ?></td>
                <td style="text-align: center;"><?= $row['detkendala'] ?></td>
                <td style="text-align: center;"><?= $row['status'] ?></td>
                <td>
                    <button type="button" class="btn btn-sm btn-info" onclick="pilih('<?= $row['faktur'] ?>')">
                        Pilih
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>
<script>
    function pilih(kode) {
        $('#kdservis').val(kode);
        $('#modalcariservis').on('hidden.bs.modal', function (event) {
            ambilDataServis();
        })
        $('#modalcariservis').modal('hide');
    }
</script>