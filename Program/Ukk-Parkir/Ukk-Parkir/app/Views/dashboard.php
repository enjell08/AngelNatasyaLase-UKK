<?= $this->extend('template') ?>

<?= $this->section('content') ?>

<!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0">Dashboard Admin</h4>
            <small class="text-secondary">Monitoring Sistem Parkir Nagoya Hill</small>
        </div>
        <div>
            <span class="badge bg-warning text-dark p-2">
                <i class="bi bi-person-circle"></i>
                <?= session()->get('nama'); ?>
            </span>
        </div>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="row g-4 mt-2">

        <!-- USER -->
        <div class="col-md-4">
            <div class="card dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total User</h6>
                        <h2><?= $total_user ?? 0 ?></h2>
                        <small class="text-secondary">Admin, Petugas & Owner</small>
                    </div>
                    <div class="icon-box bg-gold">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- KENDARAAN -->
        <div class="col-md-4">
            <div class="card dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Kendaraan</h6>
                        <h2><?= $total_kendaraan ?? 0 ?></h2>
                        <small class="text-secondary">Terdaftar di sistem</small>
                    </div>
                    <div class="icon-box bg-blue">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- AREA -->
        <div class="col-md-4">
            <div class="card dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Area Parkir</h6>
                        <h2><?= $total_area ?? 0 ?></h2>
                        <small class="text-secondary">Area aktif tersedia</small>
                    </div>
                    <div class="icon-box bg-green">
                        <i class="bi bi-grid-fill"></i>
                    </div>
                </div>
            </div>
        </div>


<?= $this->endSection() ?>

