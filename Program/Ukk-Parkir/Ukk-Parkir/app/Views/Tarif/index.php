<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3 class="mb-4">Data Tarif Parkir</h3>

<a href="/tarif/create" class="btn btn-primary mb-3">+ Tambah Tarif</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Jenis Kendaraan</th>
            <th>Tarif / Jam</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($tarif as $t): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= ucfirst($t['jenis_kendaraan']) ?></td>
            <td>Rp <?= number_format($t['tarif_per_jam'],0,',','.') ?></td>
            <td>
                <a href="/tarif/edit/<?= $t['id_tarif'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/tarif/delete/<?= $t['id_tarif'] ?>" 
                   onclick="return confirm('Yakin hapus?')" 
                   class="btn btn-danger btn-sm">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>