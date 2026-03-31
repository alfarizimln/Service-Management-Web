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
    <title>Laporan Data Jenis Servis</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }

        th {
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

    <h3>Laporan Data Sparepart</h3>

    <table>
        <<thead>
            <tr style="text-align: center;">
                <th>No</th>
                <th>Kode Sparepart</th>
                <th>Nama Sparepart</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($sparepart as $val): ?>
                    <tr style="text-align: center;">
                        <td><?= $no++ ?></td>
                        <td><?= $val['sprkode'] ?></td>
                        <td><?= $val['sprnama'] ?></td>
                        <td><?= $val['namakategori'] ?></td>
                        <td><?= $val['namasatuan'] ?></td>
                        <td>Rp. <?= number_format($val['sprharga'], 0); ?></td>
                        <td><?= number_format($val['sprstok'], 0); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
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