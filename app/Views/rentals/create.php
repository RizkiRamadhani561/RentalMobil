<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">Tambah Transaksi Rental</h4>
        <a href="<?= base_url('rentals') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="<?= base_url('rentals/insert') ?>" method="post">
            <?= csrf_field() ?>

           
            <!-- CUSTOMER -->
            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Pilih Customer --</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['customer_id'] ?>">
                            <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <!-- DRIVER (OPSIONAL) -->
            <div class="mb-3">
                <label class="form-label">Driver (Opsional)</label>
                <select name="driver_id" id="driver_id" class="form-select">
                    <option value="">-- Pilih Driver --</option>
                    <?php foreach ($drivers as $d): ?>
                        <option value="<?= $d['driver_id'] ?>">
                            <?= esc($d['name']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <small class="text-muted">
                    Kosongkan jika customer nyetir sendiri
                </small>
            </div>

            <!-- TANGGAL -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                <button type="reset" class="btn btn-outline-secondary btn-sm">Reset</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>
