<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">Tambah Mobil</h4>
        <a href="<?= base_url('cars') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="<?= base_url('cars/insert') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">

                <!-- Plat + Tahun -->
                <div class="col-md-6">
                    <label class="form-label">Plat Nomor</label>
                    <input type="text" name="plate_number" class="form-control form-control-sm" 
                        placeholder="A 123 AA" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="year" class="form-control form-control-sm" value="<?= date('Y') ?>" required>
                </div>

                <!-- Brand + Model -->
                <div class="col-md-6">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control form-control-sm"
                           placeholder="Toyota" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Model</label>
                    <input type="text" name="model" class="form-control form-control-sm"
                           placeholder="Avanza" required>
                </div>

                <!-- Harga + Status -->
                <div class="col-md-6">
                    <label class="form-label">Harga / Hari</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="daily_rate" class="form-control form-control-sm" step="0.01" min="0" placeholder="Masukkan harga">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status Mobil</label>
                    <select name="status" name="status" class="form-select form-select-sm">
                        <option value="available">Available</option>
                        <option value="rented">Rented</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                <!-- Image -->
                <div class="col-12">
                    <label class="form-label">Gambar Mobil</label>
                    <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                    <div class="form-text">Pilih gambar mobil (opsional)</div>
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
