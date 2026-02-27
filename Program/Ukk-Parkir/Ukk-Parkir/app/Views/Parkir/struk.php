

<h2>🧾 STRUK PEMBAYARAN</h2>

<hr>
Plat Nomor : <?= $parkir['plat_nomor']; ?><br>
Jenis Kendaraan : <?= $parkir['jenis_kendaraan']; ?><br>
Waktu Masuk : <?= $parkir['waktu_masuk']; ?><br>
Waktu Keluar : <?= $parkir['waktu_keluar']; ?><br>
Durasi : <?= $parkir['durasi_menit']; ?> menit<br>
Total Bayar : Rp <?= number_format($parkir['total_bayar']); ?><br>
<hr>

Terima kasih 🙏
<script>
    window.print();
</script>

