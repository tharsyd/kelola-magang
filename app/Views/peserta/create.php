<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header py-3">
        <i class="bi bi-person-plus me-2"></i>Tambah Peserta Magang
    </div>
    <div class="card-body">
        <form action="/peserta/store" method="POST">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= old('nama') ?>" placeholder="Nama lengkap peserta" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">NIM / NRP</label>
                    <input type="text" name="nim" class="form-control"
                           value="<?= old('nim') ?>" placeholder="Nomor Induk Mahasiswa">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Universitas / Instansi <span class="text-danger">*</span></label>
                    <input type="text" name="universitas" class="form-control"
                           value="<?= old('universitas') ?>" placeholder="Nama universitas" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jurusan / Program Studi</label>
                    <input type="text" name="jurusan" class="form-control"
                           value="<?= old('jurusan') ?>" placeholder="Nama jurusan">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Divisi / Unit Kerja <span class="text-danger">*</span></label>
                    <select name="divisi" class="form-select" required>
                        <option value="">-- Pilih Divisi --</option>
                        <?php foreach (['PUSDIKLAT','IT','Keuangan','HRD','Produksi','Pemasaran','Logistik','Engineering'] as $d): ?>
                        <option value="<?= $d ?>" <?= old('divisi') === $d ? 'selected' : '' ?>><?= $d ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Pembimbing <span class="text-danger">*</span></label>
                    <input type="text" name="pembimbing" class="form-control"
                           value="<?= old('pembimbing') ?>" placeholder="Nama pembimbing" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                           value="<?= old('tanggal_masuk') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Keluar <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_keluar" class="form-control"
                           value="<?= old('tanggal_keluar') ?>" required>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan
                </button>
                <a href="/peserta" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>