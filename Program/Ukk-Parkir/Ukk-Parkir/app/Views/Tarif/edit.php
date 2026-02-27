<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<h3>Edit Tarif</h3>

<form action="/tarif/update/<?= $tarif['id_tarif'] ?>" method="post">

    <div class="mb-3">
        <label class="form-label">Jenis Kendaraan</label>
        <select name="jenis_kendaraan" class="form-select" required>
            <option value="motor" <?= $tarif['jenis_kendaraan']=='motor'?'selected':'' ?>>Motor</option>
            <option value="mobil" <?= $tarif['jenis_kendaraan']=='mobil'?'selected':'' ?>>Mobil</option>
            <option value="lainnya" <?= $tarif['jenis_kendaraan']=='lainnya'?'selected':'' ?>>Lainnya</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Tarif per Jam</label>
        <input type="number" name="tarif_per_jam" 
               value="<?= $tarif['tarif_per_jam'] ?>" 
               class="form-control" required>
    </div>

    <button type="submit" class="btn btn-warning">Update</button>
    <a href="/tarif" class="btn btn-secondary">Kembali</a>

</form>

<?= $this->endSection() ?>