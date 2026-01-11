<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<?php 
    $currentPage = $pager->getCurrentPage('drivers');
    $perPage = $perPage ?? 5;
    $noAwal = 1 + ($perPage * ($currentPage - 1));
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Data Drivers</h4>
    <!-- form pencarian-->
    <div class="d-flex gap-2">
        <form action="<?= base_url('drivers') ?>" class="d-flex" method="get" >
            <div class="input-group input-group-sm">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="keyword" class="form-control" value="<?= $keyword ?? '' ?>">
            </div>
        </form>
        <a href="<?= base_url('drivers/create') ?>" class="btn btn-primary btn-sm">
                <i class="bi- bi-plus-circle me-1"></i> Tambah Driver
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Driver</th>
                        <th>Nomor Hp</th>
                        <th>Nomor SIM</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = $noAwal; ?>
                    <?php foreach($drivers as $d => $row): ?>
                    <tr>
                        <td><?= $no ++ ?></td>
                        <td><?= esc($row['name']); ?></td>
                        <td><?= esc($row['phone']); ?></td>
                        <td><?= esc($row['license_number']); ?></td>
                        <td><?= ucfirst (esc($row['status'])); ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= base_url('drivers/edit/' .$row['driver_id'])?>" class="btn btn-edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= base_url('drivers/delete/' .$row['driver_id'])?>" class="btn btn-delete" title="Delete"
                                    onclick="return confirm('Yakin Hapus data?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <?php endforeach; ?>
                    <?php if(empty($drivers)) : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">belum ada data drivers./td>
                        </tr>
                        <?php endif; ?>
                </tbody>
            </table>
            <div class="mt-3">
                <?= $pager->links('drivers', 'bootstrap'); ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endsection(); ?>