<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<h5 class="fw-bold mb-3">Tambah Mobil ke Rental</h5>

<form action="<?= base_url('rentalcars/insert') ?>" method="post" class="card">
    <div class="card-body">

        <input type="hidden" name="rental_id" value="<?= esc($rental_id) ?>">

        <div class="mb-3">
            <label class="form-label">Mobil</label>
            <select name="car_id" id="carSelect" class="form-select" required>
                <option value="">-- Pilih Mobil --</option>
                <?php foreach ($cars as $car): ?>
                    <option value="<?= $car['car_id'] ?>"
                        data-rate="<?= $car['daily_rate'] ?>">
                        <?= esc($car['brand']) ?> <?= esc($car['model']) ?>
                        (<?= esc($car['plate_number']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga / Hari</label>
            <input type="number" name="daily_rate" id="dailyRate"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="note" class="form-control" rows="2"></textarea>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('rentals/detail/' . $rental_id) ?>"
               class="btn btn-secondary">
                Batal
            </a>
        </div>

    </div>
</form>

<script>
document.getElementById('carSelect').addEventListener('change', function () {
    const rate = this.options[this.selectedIndex].dataset.rate || '';
    document.getElementById('dailyRate').value = rate;
});
</script>

<?= $this->endSection(); ?>
