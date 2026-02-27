<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3>Data Kendaraan</h3>

<a href="/kendaraan/create" class="btn btn-primary mb-3">+ Tambah</a>
<a href="/kendaraan/trash" class="btn btn-danger mb-3">Trash</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Plat</th>
            <th>Jenis</th>
            <th>Warna</th>
            <th>Pemilik</th>
            <th>User</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($kendaraan as $k): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $k['plat_nomor'] ?></td>
            <td><?= $k['jenis_kendaraan'] ?></td>
            <td><?= $k['warna'] ?></td>
            <td><?= $k['pemilik'] ?></td>
            <td><?= $k['nama_lengkap'] ?? '-' ?></td>
            <td>
                <a href="/kendaraan/edit/<?= $k['id_kendaraan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/kendaraan/delete/<?= $k['id_kendaraan'] ?>" 
                   onclick="return confirm('Yakin hapus?')" 
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>