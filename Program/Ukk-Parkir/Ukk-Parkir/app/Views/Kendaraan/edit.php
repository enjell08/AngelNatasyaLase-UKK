<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3>Edit Kendaraan</h3>

<form action="/kendaraan/update/<?= $kendaraan['id_kendaraan'] ?>" method="post">

    <div class="mb-3">
        <label>Plat Nomor</label>
        <input type="text" name="plat_nomor" 
               value="<?= $kendaraan['plat_nomor'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jenis Kendaraan</label>
        <select name="jenis_kendaraan" class="form-control" required>
            <option value="motor" <?= $kendaraan['jenis_kendaraan']=='motor'?'selected':'' ?>>Motor</option>
            <option value="mobil" <?= $kendaraan['jenis_kendaraan']=='mobil'?'selected':'' ?>>Mobil</option>
            <option value="lainnya" <?= $kendaraan['jenis_kendaraan']=='lainnya'?'selected':'' ?>>Lainnya</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Warna</label>
        <input type="text" name="warna" 
               value="<?= $kendaraan['warna'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama Pemilik</label>
        <input type="text" name="pemilik" 
               value="<?= $kendaraan['pemilik'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>User</label>
        <select name="id_user" class="form-control">
            <option value="">-- Pilih User --</option>
            <?php foreach($users as $u): ?>
                <option value="<?= $u['id_user'] ?>"
                    <?= $kendaraan['id_user']==$u['id_user']?'selected':'' ?>>
                    <?= $u['nama_lengkap'] ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <button class="btn btn-warning">Update</button>
    <a href="/kendaraan" class="btn btn-secondary">Kembali</a>

</form>

<?= $this->endSection() ?>