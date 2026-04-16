<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header py-3">
        <i class="bi bi-pencil-square me-2"></i>Edit Peserta Magang
    </div>
    <div class="card-body">
        <form action="/peserta/update/<?= $peserta['id'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= old('nama', $peserta['nama']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">NIM / NRP</label>
                    <input type="text" name="nim" class="form-control"
                           value="<?= old('nim', $peserta['nim']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Universitas <span class="text-danger">*</span></label>
                    <input type="text" name="universitas" class="form-control"
                           value="<?= old('universitas', $peserta['universitas']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control"
                           value="<?= old('jurusan', $peserta['jurusan']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Divisi <span class="text-danger">*</span></label>
                    <select name="divisi" class="form-select" required>
                        <?php foreach (['PUSDIKLAT','IT','Keuangan','HRD','Produksi','Pemasaran','Logistik','Engineering'] as $d): ?>
                        <option value="<?= $d ?>" <?= old('divisi', $peserta['divisi']) === $d ? 'selected' : '' ?>><?= $d ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Pembimbing <span class="text-danger">*</span></label>
                    <input type="text" name="pembimbing" class="form-control"
                           value="<?= old('pembimbing', $peserta['pembimbing']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                           value="<?= old('tanggal_masuk', $peserta['tanggal_masuk']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" class="form-control"
                           value="<?= old('tanggal_keluar', $peserta['tanggal_keluar']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="aktif"      <?= $peserta['status'] === 'aktif'       ? 'selected' : '' ?>>Aktif</option>
                        <option value="selesai"    <?= $peserta['status'] === 'selesai'     ? 'selected' : '' ?>>Selesai</option>
                        <option value="dibatalkan" <?= $peserta['status'] === 'dibatalkan'  ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Update
                </button>
                <a href="/peserta/<?= $peserta['id'] ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>