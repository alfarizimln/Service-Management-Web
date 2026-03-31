<div class="modal fade" id="modalitem" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><b>Detail Transaksi Servis</b></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <?php if ($tampildatadetail):
                    // Ambil data baris pertama untuk informasi header
                    $header = $tampildatadetail[0];
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th>Tanggal Servis Masuk</th>
                                    <td>: <?= date('d-m-Y', strtotime($header['tglservismasuk'])) ?></td>
                                </tr>
                                <tr>
                                    <th>Pelanggan</th>
                                    <td>: <?= $header['nama_pelanggan'] ?></td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-12">
                            <h6><b>Detail Perangkat:</b></h6>
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Perangkat</th>
                                        <th>Kategori</th>
                                        <th>Kendala</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $totalServis = 0;
                                    $totalSparepart = 0;
                                    foreach ($tampildatadetail as $row) {
                                        $totalServis += $row['detbiaya'] ?? 0;
                                        $totalSparepart += $row['dethargajual'] * $row['detjml'];
                                    }
                                    ?>

                                    <?php $no = 1;
                                    foreach ($dataperangkat as $dp): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $dp['detnamaperangkat'] ?></td>
                                            <td><?= $dp['namakategori'] ?></td>
                                            <td><?= $dp['detkendala'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                <?php endif; ?>

                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr align="center">
                            <th>No</th>
                            <th>Kode Sparepart</th>
                            <th>Nama Sparepart</th>
                            <th>Kategori Sparepart</th>
                            <th>Harga Sparepart</th>
                            <th>Jumlah</th>
                            <th>Jenis Servis</th>
                            <th>Kategori Servis</th>
                            <th>Biaya Servis</th>
                            <th>Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor = 1;
                        foreach ($tampildatadetail as $row):
                            ?>
                            <tr align="center">
                                <td><?= $nomor++; ?></td>
                                <td><?= $row['detsprkode'] ?? '-' ?></td>
                                <td><?= $row['sprnama'] ?? '-' ?></td>
                                <td><?= $row['kategorispr'] ?? '-' ?></td>
                                <td>Rp.<?= number_format($row['dethargajual'] ?? 0, 0, ",", ".") ?></td>
                                <td><?= number_format($row['detjml'] ?? 1, 0, ",", ".") ?></td>
                                <td><?= $row['jenisnama']  ?? '-' ?></td>
                                <td><?= $row['kategorijenis']  ?? '-' ?></td> <!-- disesuaikan -->
                                <td>Rp.<?= number_format($row['detbiaya'] ?? 0, 0, ",", ".") ?></td>
                                <td>Rp.<?= number_format($row['detsubtotal'] ?? 0, 0, ",", ".") ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
                <div class="row mt-3">
                    <div class="col-md-6 offset-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Total Biaya Servis</th>
                                <td>: Rp.<?= number_format($totalServis, 0, ",", ".") ?></td>
                            </tr>
                            <tr>
                                <th>Total Biaya Sparepart</th>
                                <td>: Rp.<?= number_format($totalSparepart, 0, ",", ".") ?></td>
                            </tr>
                            <tr>
                                <th><b>Total Keseluruhan</b></th>
                                <td><b>: Rp.<?= number_format($totalServis + $totalSparepart, 0, ",", ".") ?></b></td>
                            </tr>
                        </table>
                    </div>
                </div>



            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>