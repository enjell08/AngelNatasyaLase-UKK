<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="card shadow">
    <div class="card-header text-white">
        📊 Kendaraan Sedang Parkir
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Plat Nomor</th>
                    <th>Waktu Masuk</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($parkir as $p): ?>
                <tr>
                    <td><?= $p['plat_nomor']; ?></td>
                    <td><?= $p['waktu_masuk']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<?= $this->endSection() ?>