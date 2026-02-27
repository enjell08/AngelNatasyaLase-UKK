<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3 class="mb-4">Data User Terhapus</h3>

<a href="/user" class="btn btn-secondary mb-3">Kembali</a>

<table class="table table-bordered table-striped">
    <thead class="table-danger">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th width="200">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($users as $u): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $u['nama_lengkap'] ?></td>
            <td><?= $u['username'] ?></td>
            <td><?= ucfirst($u['role']) ?></td>
            <td>
                <a href="/user/restore/<?= $u['id_user'] ?>" 
                   onclick="return confirm('Restore data ini?')" 
                   class="btn btn-success btn-sm">
                   Restore
                </a>

                <a href="/user/delete-permanent/<?= $u['id_user'] ?>" 
                   onclick="return confirm('Hapus permanen? Data tidak bisa kembali!')" 
                   class="btn btn-danger btn-sm">
                   Delete Permanen
                </a>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>