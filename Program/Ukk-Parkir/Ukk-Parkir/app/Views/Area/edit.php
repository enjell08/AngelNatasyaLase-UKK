<?= $this->extend('template') ?>

<?= $this->section('content') ?>


<h3>Edit Area Parkir</h3>

<form action="/area/update/<?= $area['id_area'] ?>" method="post">

    <div class="mb-3">
        <label class="form-label">Nama Area</label>
        <input type="text" name="nama_area" 
               value="<?= $area['nama_area'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kapasitas</label>
        <input type="number" name="kapasitas" 
               value="<?= $area['kapasitas'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Terisi</label>
        <input type="number" name="terisi" 
               value="<?= $area['terisi'] ?>" 
               class="form-control" required>
    </div>

    <button type="submit" class="btn btn-warning">Update</button>
    <a href="/area" class="btn btn-secondary">Kembali</a>

</form>


<?= $this->endSection() ?>