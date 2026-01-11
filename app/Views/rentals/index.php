<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<?php 
    $currentPage = $pager->getCurrentPage('rentals');
    $perPage = $perPage ?? 10;
    $noAwal = 1 + ($perPage * ($currentPage - 1));
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Data Transaksi Rental </h4>

    <!-- form pencarian-->
    <div class="d-flex gap-2">
        <form action="<?= base_url('customers') ?>" class="d-flex" method="get" >
            <div class="input-group input-group-sm">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="keyword" class="form-control" value="<?= $keyword ?? '' ?>">
            </div>
        </form>
        <a href="<?= base_url('rentals/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi- bi-plus-circle me-1"></i> Tambah Transaksi Rental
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
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Driver</th>
                        <th>Tanggal</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = $noAwal; ?>
                    <?php foreach($rentals as $r => $row): ?>
                    <tr>
                        <td><?= $no ++ ?></td>
                        <td><?= esc($row['rental_code']) ?></td>
                        <td><?= esc($row['customer_name']) ?></td>
                        <td><?= $row['driver_name'] ?? '-' ?></td>
                        <td><?= esc($row['start_date']) ?> - <?= esc($row['end_date']) ?></td>
                        <td class="fw-bold text-end">
                            Rp <?= number_format($row['total_cost'], 0, ',', '.') ?>
                        </td>
                        <td><?= ucfirst (esc($row['status'])) ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('rentals/detail/' . $row['rental_id']) ?>"
                            class="btn btn-sm btn-info">
                                Detail
                            </a>
                            <a href="<?= base_url('rentals/delete/' . $row['rental_id']) ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus transaksi ini? Semua data mobil terkait juga akan terhapus!')">
                                Hapus
                            </a>
                        </td>
                        
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($rentals)) : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">belum ada data transaksi rental.</td>
                        </tr>
                        <?php endif; ?>
                </tbody>
            </table>
            <div class="mt-3">
                <?= $pager->links('rentals', 'bootstrap'); ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endsection(); ?>