<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">Tambah Driver</h4>
        <a href="<?= base_url('drivers') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="<?= base_url('drivers/update/' .$drivers['driver_id']) ?>" method="post" enctype="multipart/form-data>
            <?= csrf_field() ?>

            <div class="row g-3">

                <!-- Plat + Tahun -->
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="<?= $drivers ['name']?>" required>
                </div>

                <div class="col-md-6">
                     <label class="form-label">Nomor HP</label>
                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="08xxxxxxxxxx" 
                        maxlength="12" value="<?= $drivers ['phone']?>">
                </div>

                <!-- Nomor SIM -->
                <div class="col-md-6">
                    <label class="form-label">Nomor SIM</label>
                    <input type="text" name="license_number" class="form-control form-control-sm" maxlength="12" value="<?= $drivers ['license_number']?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status Driver</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="available" <?= ($drivers['status'] == 'available') ? 'selected' : '' ?>>
                            Available
                        </option>
                        <option value="on duty" <?= ($drivers['status'] == 'on duty') ? 'selected' : '' ?>>
                            On Duty
                        </option>
                        <option value="inactive" <?= ($drivers['status'] == 'inactive') ? 'selected' : '' ?>>
                            Inactive
                        </option>
                    </select>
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
