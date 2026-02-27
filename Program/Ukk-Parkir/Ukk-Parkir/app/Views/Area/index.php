<?= $this->extend('template') ?>

<?= $this->section('content') ?>


<h3 class="mb-4">Data Area Parkir</h3>

<a href="/area/create" class="btn btn-primary mb-3">+ Tambah Area</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Area</th>
            <th>Kapasitas</th>
            <th>Terisi</th>
            <th>Sisa Slot</th>
            <th>Status</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($area as $a): 
            $sisa = $a['kapasitas'] - $a['terisi'];
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $a['nama_area'] ?></td>
            <td><?= $a['kapasitas'] ?></td>
            <td><?= $a['terisi'] ?></td>
            <td><?= $sisa ?></td>
            <td>
                <?php if($sisa > 0): ?>
                    <span class="badge bg-success">Tersedia</span>
                <?php else: ?>
                    <span class="badge bg-danger">Penuh</span>
                <?php endif ?>
            </td>
            <td>
                <a href="/area/edit/<?= $a['id_area'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/area/delete/<?= $a['id_area'] ?>" 
                   onclick="return confirm('Yakin hapus?')" 
                   class="btn btn-danger btn-sm">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>