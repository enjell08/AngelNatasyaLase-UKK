<?= $this->extend('template') ?>

<?= $this->section('content') ?>


<h3>Tambah Area Parkir</h3>

<form action="/area/store" method="post">

    <div class="mb-3">
        <label class="form-label">Nama Area</label>
        <input type="text" name="nama_area" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kapasitas</label>
        <input type="number" name="kapasitas" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/area" class="btn btn-secondary">Kembali</a>

</form>


<?= $this->endSection() ?>