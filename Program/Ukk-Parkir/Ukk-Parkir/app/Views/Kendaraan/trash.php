<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3>Data Kendaraan Terhapus</h3>

<a href="/kendaraan" class="btn btn-secondary mb-3">Kembali</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Plat</th>
            <th>Jenis</th>
            <th>Pemilik</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($kendaraan as $k): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $k['plat_nomor'] ?></td>
            <td><?= $k['jenis_kendaraan'] ?></td>
            <td><?= $k['pemilik'] ?></td>
            <td>
                <a href="/kendaraan/restore/<?= $k['id_kendaraan'] ?>" 
                   class="btn btn-success btn-sm"
                   onclick="return confirm('Restore data ini?')">
                   Restore
                </a>

                <a href="/kendaraan/delete-permanent/<?= $k['id_kendaraan'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus permanen?')">
                   Permanen
                </a>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>