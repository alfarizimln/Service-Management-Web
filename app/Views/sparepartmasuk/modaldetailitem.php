<div class="modal fade" id="modalitem" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><b>Detail Item</b></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr align="center">
                            <th>No</th>
                            <th>Kode Sparepart</th>
                            <th>Nama Sparepart</th>
                            <th>Harga Masuk</th>
                            <th>Harga Jual</th>
                            <th>Jumlah</th>
                            <th>Sub Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $nomor = 1;
                        foreach ($tampildatadetail->getResultArray() as $row):
                            ?>
                            <tr align="center">
                                <td><?= $nomor++; ?></td>
                                <td><?= $row['detsprkode'] ?></td>
                                <td><?= $row['sprnama'] ?></td>
                                <td>Rp.<?= number_format($row['dethargamasuk'], 0, ",", ".") ?></td>
                                <td>Rp.<?= number_format($row['dethargajual'], 0, ",", ".") ?></td>
                                <td><?= number_format($row['detjml'], 0, ",", ".") ?></td>
                                <td>Rp.<?= number_format($row['detsubtotal'], 0, ",", ".") ?></td>

                            </tr>

                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>