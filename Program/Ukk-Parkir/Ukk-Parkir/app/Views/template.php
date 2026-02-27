<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $title ?? 'Nagoya Hill Superblock' ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="icon" type="image/png" href="<?= base_url('foto/icon.jpg') ?>">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* GLOBAL */
body {
    background: #0f0f0f;
    font-family: 'Segoe UI', sans-serif;
    color: #eaeaea;
}

/* SIDEBAR */
.sidebar {
    height: 100vh;
    background: linear-gradient(180deg, #1a1a1a, #111);
    position: fixed;
    width: 260px;
    padding-top: 25px;
    border-right: 1px solid #2a2a2a;
}

.sidebar h4 {
    color: #FFD700;
    text-align: center;
    font-weight: bold;
    letter-spacing: 1px;
}

.sidebar hr {
    border-color: #2f2f2f;
    margin: 15px 20px;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #bdbdbd;
    text-decoration: none;
    border-radius: 10px;
    margin: 6px 12px;
    transition: all 0.3s ease;
    font-size: 15px;
}

.sidebar a:hover {
    background: #FFD700;
    color: #000;
    transform: translateX(5px);
}

.sidebar a.active {
    background: #FFD700;
    color: #000;
    font-weight: 600;
}

.sidebar a.text-danger:hover {
    background: #ff3b3b;
    color: #fff;
}

/* CONTENT */
.content {
    margin-left: 260px;
    padding: 35px;
}

/* TOPBAR */
.topbar {
    background: #1c1c1c;
    padding: 18px 25px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(255,215,0,0.05);
    margin-bottom: 30px;
}

/* CARD */
.card {
    background: #1b1b1b;
    border: 1px solid #2c2c2c;
    border-radius: 18px;
    color: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

/* TABLE */
.table {
    color: #f1f1f1;
}

.table thead {
    background: #FFD700;
    color: #000;
}

/* BUTTON GOLD */
.btn-gold {
    background: #FFD700;
    color: #000;
    font-weight: bold;
    border-radius: 10px;
    border: none;
    padding: 8px 18px;
}

.btn-gold:hover {
    background: #ffcc00;
}

/* SCROLLBAR */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-thumb {
    background: #444;
    border-radius: 10px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .sidebar {
        width: 200px;
    }

    .content {
        margin-left: 200px;
        padding: 20px;
    }
}

</style>
</head>
<body>

<!-- SIDEBAR -->
<?php $role = session()->get('role'); ?>

<div class="sidebar">

    <h4>NAGOYA HILL</h4>
    <hr>

    <!-- ================= ADMIN ================= -->
    <?php if($role == 'admin'): ?>

        <a href="<?= base_url('dashboard/admin_index') ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <hr>

        <a data-bs-toggle="collapse" href="#masterMenu">
            <i class="bi bi-database me-2"></i> Master Data
            <i class="bi bi-chevron-down float-end"></i>
        </a>

        <div class="collapse show" id="masterMenu">

            <a href="<?= base_url('user/index') ?>" class="ps-5">
                <i class="bi bi-people me-2"></i> Data User
            </a>

            <a href="<?= base_url('tarif/index') ?>" class="ps-5">
                <i class="bi bi-cash-stack me-2"></i> Data Tarif
            </a>

            <a href="<?= base_url('area/index') ?>" class="ps-5">
                <i class="bi bi-grid me-2"></i> Data Area Parkir
            </a>

            <a href="<?= base_url('kendaraan/index') ?>" class="ps-5">
                <i class="bi bi-car-front me-2"></i> Data Kendaraan
            </a>

        </div>

    <?php endif; ?>



    <!-- ================= PETUGAS ================= -->
    <?php if($role == 'petugas'): ?>

        <a href="<?= base_url('parkir/masukForm') ?>">
            <i class="bi bi-box-arrow-in-right me-2"></i> Kendaraan Masuk
        </a>

        <a href="<?= base_url('parkir/keluarForm') ?>">
            <i class="bi bi-box-arrow-right me-2"></i> Kendaraan Keluar
        </a>

        <a href="<?= base_url('parkir/aktif') ?>">
            <i class="bi bi-car-front me-2"></i> Sedang Parkir
        </a>

    <?php endif; ?>



    <!-- ================= OWNER ================= -->
    <?php if($role == 'owner'): ?>

        <a href="<?= base_url('laporan/index') ?>">
            <i class="bi bi-bar-chart-line me-2"></i> Laporan Pemasukan
        </a>

    <?php endif; ?>

    <hr>

    <a href="<?= base_url('home/logout') ?>" class="text-danger">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>

</div>

</div>

<!-- CONTENT -->
<div class="content">
    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>