
<?php
$path = FCPATH . 'dist/img/logo.png';
$type = pathinfo($path, PATHINFO_EXTENSION);
$logoBinary = file_get_contents($path);
$logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoBinary);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Faktur Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }

        .kop-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 20px;
            position: relative;
        }

        .logo-section {
            position: absolute;
            left: 0;
        }

        .logo {
            width: 80px;
            height: auto;
        }

        .kop-tengah {
            text-align: center;
            flex: 1;
        }

        .kop-tengah h2 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .kop-tengah small {
            font-size: 12px;
            color: #666;
            line-height: 1.4;
        }

        hr {
            border: none;
            border-top: 2px solid #000;
            margin: 20px 0;
        }

        h3 {
            text-align: center;
            margin: 30px 0 20px 0;
            font-size: 18px;
            font-weight: bold;
        }

        .info-section {
            margin: 20px 0;
            line-height: 1.6;
        }

        .info-item {
            margin: 5px 0;
        }

        .info-item strong {
            display: inline-block;
            width: 150px;
            vertical-align: top;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 40px 0;
        }

        .detail-table th,
        .detail-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }

        .detail-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        .signature-section {
            width: 100%;
            display: table;
            margin-top: 40px;
        }

        .signature-left {
            display: table-cell;
            width: 50%;
        }

        .signature-right {
            display: table-cell;
            width: 50%;
            text-align: right;
        }

        .signature-content {
            display: inline-block;
            text-align: center;
            font-size: 12px;
        }

        .signature-content br {
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="kop-container">
        <div class="logo-section">
            <img src="<?= $logoBase64 ?>" class="logo" alt="Logo">
        </div>
        <div class="kop-tengah">
            <h2>DIFO.COM SERVICE</h2>
            <small>Jl. Singgalang 1 No.2A, Gunung Pangilun, Padang<br>089531934568</small>
        </div>
    </div>

    <hr>

    <h3>Faktur Transaksi</h3>

    <table class="info-table">
        <tr>
            <td><strong>No. Faktur</strong></td>
            <td>: <?= $header['idtransaksi'] ?></td>
        </tr>
        <tr>
            <td><strong>Tanggal Servis Masuk</strong></td>
            <td>: <?= date('d-m-Y', strtotime($header['tglservismasuk'])) ?></td>
        </tr>
        <tr>
            <td><strong>Tanggal Transaksi</strong></td>
            <td>: <?= date('d-m-Y', strtotime($header['tgltransaksi'])) ?></td>
        </tr>
        <tr>
            <td><strong>Nama Pelanggan</strong></td>
            <td>: <?= $header['nama_pelanggan'] ?? '-' ?></td>
        </tr>
    </table>

    <h4><b>Data Perangkat</b></h4>
    <table class="detail-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perangkat</th>
                <th>Kategori</th>
                <th>Kendala</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataperangkat as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $p['detnamaperangkat'] ?></td>
                    <td><?= $p['namakategori'] ?></td>
                    <td><?= $p['detkendala'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h4><b>Detail Transaksi</b></h4>
    <table class="detail-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Sparepart</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Jenis Servis</th>
                <th>Kategori</th>
                <th>Biaya Servis</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $totalSparepart = 0;
            $totalServis = 0;
            foreach ($tampildatadetail as $row):
                $sub = $row['dethargajual'] * $row['detjml'];
                $totalSparepart += $sub;
                $totalServis += $row['detbiaya'] ?? 0;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['sprnama'] ?? '-' ?></td>
                    <td><?= $row['kategorispr'] ?? '-' ?></td>
                    <td>Rp.<?= number_format($row['dethargajual'] ?? 0, 0, ",", ".") ?></td>
                    <td><?= $row['detjml'] ?></td>
                    <td><?= $row['jenisnama']  ?? '-' ?></td>
                    <td><?= $row['kategorijenis'] ?? '-' ?></td>
                    <td>Rp.<?= number_format($row['detbiaya'] ?? 0, 0, ",", ".") ?></td>
                    <td>Rp.<?= number_format($row['detsubtotal'], 0, ",", ".") ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <table class="info-table">
        <tr>
            <td><strong>Total Biaya Sparepart</strong></td>
            <td>: Rp.<?= number_format($totalSparepart, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td><strong>Total Biaya Servis</strong></td>
            <td>: Rp.<?= number_format($totalServis, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td><strong><b>Total Transaksi</b></strong></td>
            <td><strong>: Rp.<?= number_format($totalSparepart + $totalServis, 0, ",", ".") ?></strong></td>
        </tr>
        <br><br>
            <strong> <i>Catatan:</i></strong><br>
            <strong><b><i>*Klaim Garansi/Komplain 1 Minggu dari tanggal Pengembalian</i></b></strong>

    </table>

    <div class="signature-section">
        <div class="signature-left">
            <!-- Kosong untuk sisi kiri -->
        </div>
        <div class="signature-right">
            <div class="signature-content">
                Padang, <?= date('d F Y') ?><br><br>
                <strong>Pimpinan</strong><br><br><br><br>
                <u><strong>Difo.Com</strong></u>
            </div>
        </div>
    </div>

</body>

</html>