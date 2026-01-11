<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Detail Transaksi Rental</h4>
    <a href="<?= base_url('rentals') ?>" class="btn btn-sm btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<!-- ================= HEADER RENTAL ================= -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-7">
                <p><strong>Kode Rental:</strong> <?= esc($rental['rental_code']) ?></p>
                <p><strong>Customer:</strong> <?= esc($rental['customer_name']) ?></p>
                <p><strong>Driver:</strong> <?= $rental['driver_name'] ?? '-' ?></p>
                <p><strong>Tanggal:</strong> 
                    <?= esc($rental['start_date']) ?> s/d <?= esc($rental['end_date']) ?>
                </p>

                <!-- STATUS + BUTTON -->
                <p class="d-flex align-items-center gap-2">
                    <strong>Status:</strong>

                    <?php 
                        $status = $rental['status'];
                        $badgeMap = [
                            'pending' => 'bg-secondary',
                            'ongoing' => 'bg-primary',
                            'completed' => 'bg-success',
                            'cancelled' => 'bg-danger'
                        ];
                        $badge = $badgeMap[$status] ?? 'bg-secondary';
                    ?>

                    <span class="badge <?= $badge ?>"><?= ucfirst($status) ?></span>

                    <!-- TOMBOL AKSI SESUAI STATUS -->
                    <?php if ($status == 'pending'): ?>
                        <a href="<?= base_url('rentals/start/' . $rental['rental_id']) ?>"
                           class="btn btn-sm btn-primary"
                           onclick="return confirm('Mulai rental ini?')">Mulai</a>

                        <a href="<?= base_url('rentals/cancel/' . $rental['rental_id']) ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Batalkan rental ini?')">Batal</a>

                    <?php elseif ($status == 'ongoing'): ?>
                        <a href="<?= base_url('rentals/complete/'.$rental['rental_id']) ?>"
                        class="btn btn-success btn-sm"
                        onclick="return confirm('Selesaikan rental?')">
                        Selesai
                        </a>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- ================= DAFTAR MOBIL ================= -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Daftar Mobil</span>

        <?php if ($status == 'pending'): ?>
            <a href="<?= base_url('rentalcars/create/' . $rental['rental_id']) ?>"
               class="btn btn-sm btn-primary">
               + Tambah Mobil
            </a>
        <?php endif; ?>
    </div>

    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Mobil</th>
                    <th>Plat</th>
                    <th>Harga / Hari</th>
                    <th>Lama Sewa</th>
                    <th>Subtotal</th>
                    <?php if ($status == 'pending'): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rentalCars)): ?>
                    <tr>
                        <td colspan="<?= $status == 'pending' ? '7' : '6' ?>" class="text-center text-muted py-3">
                            Belum ada mobil ditambahkan
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rentalCars as $i => $car): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($car['brand']) ?> <?= esc($car['model']) ?></td>
                            <td><?= esc($car['plate_number']) ?></td>
                            <td>Rp <?= number_format($car['daily_rate'], 0, ',', '.') ?></td>
                            <td><?= esc($car['days']) ?> hari</td>
                            <td>Rp <?= number_format($car['daily_rate'] * $car['days'], 0, ',', '.') ?></td>

                            <?php if ($status == 'pending'): ?>
                                <td>
                                    <a href="<?= base_url('rentalcars/delete/' . $car['rental_car_id']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus mobil dari rental ini?')">
                                       Hapus
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================= TOTAL BIAYA ================= -->
<div class="card">
    <div class="card-body text-end">
        <h5 class="fw-bold">
            Total Biaya: Rp <?= number_format($rental['total_cost'], 0, ',', '.') ?>
        </h5>
    </div>
</div>

<?= $this->endSection(); ?>
