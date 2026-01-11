<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">Ubah Customer</h4>
        <a href="<?= base_url('customers') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-3">
    <form action="<?= base_url('customers/update/' .$customers['customer_id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <form>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control from-control-sm" value="<?= $customers ['name']?>" required>
            </div>

            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control from-control-sm" placeholder="email@example.com" 
                    value="<?= $customers ['email']?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="phone" class="form-control from-control-sm" placeholder="08xxxxxxxxxx" maxlength="12"
                    value="<?= $customers ['phone']?>" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Nomor SIM</label>
                    <input type="text" name="license_number" class="form-control from-control-sm" placeholder="210111111100" maxlength="12"
                    value="<?= $customers ['license_number']?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="address" rows="3" required><?= esc($customers['address']) ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm">Simpan</button>
                <button class="btn btn-outline-secondary btn-sm">Reset</button>
            </div>
        </form>

    </div>
</div>


<?= $this->endsection(); ?>