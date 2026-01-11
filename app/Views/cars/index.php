<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<?php 
    $currentPage = $pager->getCurrentPage('cars');
    $perPage = $perPage ?? 5;
    $noAwal = 1 + ($perPage * ($currentPage - 1));
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Data Mobil</h4>

     <!-- form pencarian-->
    <div class="d-flex gap-2">
        <form action="<?= base_url('cars') ?>" class="d-flex" method="get" >
            <div class="input-group input-group-sm">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="keyword" class="form-control" value="<?= $keyword ?? '' ?>">
            </div>
        </form>
        <a href="<?= base_url('cars/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi- bi-plus-circle me-1"></i> Tambah Mobil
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
                        <th>Plat Nomor</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Year</th>
                        <th>Harga / Hari</th>
                        <th>Status</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = $noAwal; ?>
                    <?php foreach($cars as $c => $row): ?>
                    <tr>
                        <td><?= $no ++; ?></td>
                        <td><?= esc($row['plate_number']); ?></td>
                        <td><?= esc($row['brand']); ?></td>
                        <td><?= esc($row['model']); ?></td>
                        <td><?= esc($row['year']); ?></td>
                        <td>Rp <?= number_format($row['daily_rate'], 0, ',', '.'); ?></td>
                        <td><?= ucfirst (esc($row['status'])); ?></td>
                        <td>
                            <?php if ($row['image']): ?>
                                <img src="<?= base_url('uploads/cars/' . $row['image']) ?>" alt="Car Image" class="img-thumbnail" style="max-width: 80px; max-height: 60px;">
                            <?php else: ?>
                                <span class="text-muted">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= base_url('cars/edit/' .$row['car_id'])?>" class="btn btn-edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= base_url('cars/delete/' .$row['car_id'])?>" class="btn btn-delete" title="Delete"
                                    onclick="return confirm('Yakin Hapus data?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <?php endforeach; ?>
                    <?php if(empty($cars)) : ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">belum ada data mobil.</td>
                        </tr>
                        <?php endif; ?>
                </tbody>
            </table>
            <div class="mt-3">
                <?= $pager->links('cars', 'bootstrap'); ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endsection(); ?>
