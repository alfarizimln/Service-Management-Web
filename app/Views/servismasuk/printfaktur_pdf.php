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
    <title>Faktur Servis Masuk</title>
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

    <h3>Faktur Servis Masuk</h3>

    <div class="info-section">
        <div class="info-item">
            <strong>No. Faktur</strong>: <?= $header['faktur'] ?>
        </div>
        <div class="info-item">
            <strong>Tanggal</strong>: <?= date('d-m-Y', strtotime($header['tglservismasuk'])) ?>
        </div>
        <div class="info-item">
            <strong>Nama Pelanggan</strong>: <?= $header['nama_pelanggan'] ?? '-' ?>
        </div>
        <div class="info-item">
            <strong>Nomor HP</strong>: <?= $header['nohp_pelanggan'] ?? '-' ?>
        </div>
        <div class="info-item">
            <strong>Alamat</strong>: <?= $header['alamat_pelanggan'] ?? '-' ?>
        </div>
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perangkat</th>
                <th>Kategori</th>
                <th>Kerusakan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detail as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $row['detnamaperangkat'] ?></td>
                    <td><?= $row['namakategori'] ?></td>
                    <td><?= $row['detkendala'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h5>
        <strong>Username:</strong>
        <strong><?= $header['kode_pelanggan'] ?? '-' ?></strong>
        <br>
        <strong>Password:</strong>
        <strong><?= $header['password_pelanggan'] ?? '-' ?></strong>
    </h5>

    <h5><i>*Silakan login dengan username dan password untuk melihat informasi servis</i></h5>

    </div>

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