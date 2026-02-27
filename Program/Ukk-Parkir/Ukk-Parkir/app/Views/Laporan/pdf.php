<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pemasukan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th {
            background-color: #f2f2f2;
            padding: 6px;
        }

        td {
            padding: 5px;
            text-align: center;
        }

        .total {
            margin-top: 15px;
            text-align: right;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>
<body>

<h2>LAPORAN PEMASUKAN PARKIR</h2>

<div class="periode">
    Periode: <?= $from ?? '' ?> s/d <?= $to ?? '' ?>
</div>

<?php 
$total = 0;
?>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Waktu Keluar</th>
            <th>Total Bayar</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($laporan as $l): ?>
        <?php $total += $l['total_bayar']; ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $l['waktu_keluar']; ?></td>
            <td>Rp <?= number_format($l['total_bayar']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="total">
    TOTAL PEMASUKAN: Rp <?= number_format($total); ?>
</div>

<div class="footer">
    Dicetak pada: <?= date('d-m-Y H:i'); ?>
</div>

</body>
</html>