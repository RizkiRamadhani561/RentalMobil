<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<?php 
    $currentPage = $pager->getCurrentPage('customers');
    $perPage = $perPage ?? 5;
    $noAwal = 1 + ($perPage * ($currentPage - 1));
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Data Customer</h4>
    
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
        <a href="<?= base_url('customers/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi- bi-plus-circle me-1"></i> Tambah Customer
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
                        <th>Nama</th>
                        <th>Nomor Hp</th>
                        <th>Email</th>
                        <th>Nomor SIM</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = $noAwal; ?>
                    <?php foreach($customers as $c => $row): ?>
                    <tr>
                        <td><?= $no ++ ?></td>
                        <td><?= esc($row['name']); ?></td>
                        <td><?= esc($row['phone']); ?></td>
                        <td><?= esc($row['email']); ?></td>
                        <td><?= !empty($row['license_number']) ? esc($row['license_number']) : '-' ?></td>
                        <td><?= esc($row['address']); ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= base_url('customers/edit/' .$row['customer_id'])?>" class="btn btn-edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= base_url('customers/delete/' .$row['customer_id'])?>" class="btn btn-delete" title="Delete"
                                    onclick="return confirm('Yakin Hapus data?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($customers)) : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">belum ada data customer.</td>
                        </tr>
                        <?php endif; ?>
                </tbody>
            </table>
            <div class="mt-3">
                <?= $pager->links('customers', 'bootstrap'); ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endsection(); ?>