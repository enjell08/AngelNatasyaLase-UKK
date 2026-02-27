<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3 class="mb-4">Edit User</h3>

<form action="/user/update/<?= $user['id_user'] ?>" method="post">

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" 
               value="<?= $user['nama_lengkap'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" 
               value="<?= $user['username'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password (Kosongkan jika tidak diubah)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="petugas" <?= $user['role']=='petugas'?'selected':'' ?>>Petugas</option>
            <option value="owner" <?= $user['role']=='owner'?'selected':'' ?>>Owner</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status_aktif" class="form-select">
            <option value="1" <?= $user['status_aktif']==1?'selected':'' ?>>Aktif</option>
            <option value="0" <?= $user['status_aktif']==0?'selected':'' ?>>Nonaktif</option>
        </select>
    </div>

    <button type="submit" class="btn btn-warning">Update</button>
    <a href="/user" class="btn btn-secondary">Kembali</a>

</form>

<?= $this->endSection() ?>