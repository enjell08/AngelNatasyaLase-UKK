<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h2>💰 Pembayaran Parkir</h2>

<hr>
Plat Nomor : <?= $kendaraan['plat_nomor']; ?><br>
Jenis : <?= $kendaraan['jenis_kendaraan']; ?><br>
Waktu Masuk : <?= $parkir['waktu_masuk']; ?><br>
Durasi : <?= $durasi; ?> menit<br>
<hr>

<h3>Total Bayar : Rp <?= number_format($total); ?></h3>

<form action="/parkir/selesaiBayar/<?= $parkir['id_parkir']; ?>" method="post">
    <button type="submit">Selesai & Cetak Struk</button>
</form>

<?= $this->endSection() ?>