<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3>Tambah Kendaraan</h3>

<form action="/kendaraan/store" method="post">

    <div class="mb-3">
        <label>Plat Nomor</label>
        <input type="text" name="plat_nomor" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jenis Kendaraan</label>
        <select name="jenis_kendaraan" class="form-control" required>
            <option value="">-- Pilih --</option>
            <option value="motor">Motor</option>
            <option value="mobil">Mobil</option>
            <option value="lainnya">Lainnya</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Warna</label>
        <input type="text" name="warna" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama Pemilik</label>
        <input type="text" name="pemilik" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>User</label>
        <select name="id_user" class="form-control">
            <option value="">-- Pilih User --</option>
            <?php foreach($users as $u): ?>
                <option value="<?= $u['id_user'] ?>">
                    <?= $u['nama_lengkap'] ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/kendaraan" class="btn btn-secondary">Kembali</a>

</form>

<?= $this->endSection() ?>