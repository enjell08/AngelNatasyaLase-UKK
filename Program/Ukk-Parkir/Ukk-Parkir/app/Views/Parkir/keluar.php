<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="card shadow">
    <div class="card-header text-white">
        🚪 Kendaraan Keluar
    </div>

    <div class="card-body">

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="/parkir/prosesKeluar" method="post">

            <div class="mb-3">
                <label class="form-label">Input Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" required>
            </div>

            <button class="btn btn-primary">
                Cari Kendaraan
            </button>

        </form>

    </div>
</div>

<?= $this->endSection() ?>