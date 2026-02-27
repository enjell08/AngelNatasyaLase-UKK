<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3>Tambah Tarif</h3>

<form action="/tarif/store" method="post">

    <div class="mb-3">
        <label class="form-label">Jenis Kendaraan</label>
        <select name="jenis_kendaraan" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="motor">Motor</option>
            <option value="mobil">Mobil</option>
            <option value="lainnya">Lainnya</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Tarif per Jam</label>
        <input type="number" name="tarif_per_jam" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/tarif" class="btn btn-secondary">Kembali</a>

</form>

<?= $this->endSection() ?>