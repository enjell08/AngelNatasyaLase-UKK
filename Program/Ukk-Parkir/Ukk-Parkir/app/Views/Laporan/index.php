<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<h3>📊 Laporan Pemasukan</h3>

<form action="/laporan/filter" method="post" class="row g-3 mb-4">

    <div class="col-md-4">
        <label>Dari Tanggal</label>
        <input type="date" name="from" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Sampai Tanggal</label>
        <input type="date" name="to" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>&nbsp;</label>
        <button class="btn btn-primary w-100">Tampilkan</button>
    </div>

</form>

<?php if(isset($laporan)): ?>

<?php
$total = 0;
foreach($laporan as $l){
    $total += $l['total_bayar'];
}
?>

<div class="alert alert-success">
    Total Pemasukan: <b>Rp <?= number_format($total); ?></b>
</div>

<table class="table table-bordered">
    <tr>
        <th>Tanggal</th>
        <th>Plat</th>
        <th>Total</th>
    </tr>

    <?php foreach($laporan as $l): ?>
    <tr>
        <td><?= $l['waktu_keluar']; ?></td>
        <td><?= $l['id_kendaraan']; ?></td>
        <td>Rp <?= number_format($l['total_bayar']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<canvas id="chart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            <?php foreach($laporan as $l): ?>
                "<?= date('d-m-Y', strtotime($l['waktu_keluar'])) ?>",
            <?php endforeach; ?>
        ],
        datasets: [{
            label: 'Pemasukan',
            data: [
                <?php foreach($laporan as $l): ?>
                    <?= $l['total_bayar']; ?>,
                <?php endforeach; ?>
            ]
        }]
    }
});
</script>

<a href="/laporan/exportPdf?from=<?= $from ?>&to=<?= $to ?>" class="btn btn-danger mt-3">Export PDF</a>
<a href="/laporan/exportExcel?from=<?= $from ?>&to=<?= $to ?>" class="btn btn-success mt-3">Export Excel</a>

<?php endif; ?>

<?= $this->endSection() ?>