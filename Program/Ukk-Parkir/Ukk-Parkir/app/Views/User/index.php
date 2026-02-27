<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3 class="mb-4">Data User</h3>

<a href="/user/create" class="btn btn-primary mb-3">+ Tambah User</a>
<a href="/user/trash" class="btn btn-danger mb-3">Trash</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th width="150">Aksi</th>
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
                <?php if($u['status_aktif']): ?>
                    <span class="badge bg-success">Aktif</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Nonaktif</span>
                <?php endif ?>
            </td>
            <td>
                <a href="/user/edit/<?= $u['id_user'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/user/delete/<?= $u['id_user'] ?>" 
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