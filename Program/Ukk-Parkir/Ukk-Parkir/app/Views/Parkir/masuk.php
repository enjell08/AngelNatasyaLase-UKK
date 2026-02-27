<?= $this->extend('template'); ?>
<?= $this->section('content'); ?>

<div class="card">
    <div class="card-header text-white">
        🚗 Kendaraan Masuk
    </div>
    <div class="card-body">

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="/parkir/masuk" method="post">

            <div class="mb-3">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Area</label>
                <select name="id_area" class="form-control" required>
                    <option value="">-- Pilih Area --</option>
                    <?php foreach($area as $a): ?>
                        <option value="<?= $a['id_area']; ?>">
                            <?= $a['nama_area']; ?> 
                            (<?= $a['terisi']; ?>/<?= $a['kapasitas']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn btn-success">Masukkan Kendaraan</button>

        </form>
    </div>
</div>

<?= $this->endSection(); ?>