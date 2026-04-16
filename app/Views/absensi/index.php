<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Form Input Absensi -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-plus-circle me-2"></i>Input Absensi</div>
            <div class="card-body">
                <form action="/absensi/store" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Peserta <span class="text-danger">*</span></label>
                        <select name="peserta_id" class="form-select" required>
                            <option value="">-- Pilih Peserta --</option>
                            <?php foreach ($peserta as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?> - <?= esc($p['divisi']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jam Masuk</label>
                        <input type="time" name="jam_masuk" class="form-control" value="08:00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jam Keluar</label>
                        <input type="time" name="jam_keluar" class="form-control" value="17:00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-save me-1"></i>Simpan Absensi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Absensi -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3">
                <form method="GET" action="/absensi" class="d-flex gap-2 align-items-center">
                    <i class="bi bi-calendar-check me-2"></i>
                    <strong>Absensi Tanggal:</strong>
                    <input type="date" name="tanggal" class="form-control form-control-sm" style="width:auto;" value="<?= $tanggal ?>">
                    <button type="submit" class="btn btn-success btn-sm">Tampilkan</button>
                </form>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Nama</th><th>Divisi</th><th>Jam Masuk</th><th>Jam Keluar</th><th>Status</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($absensi)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada absensi untuk tanggal ini</td></tr>
                        <?php else: ?>
                        <?php foreach ($absensi as $a): ?>
                        <tr>
                            <td class="fw-semibold small"><?= esc($a['nama']) ?></td>
                            <td><span class="badge bg-success"><?= esc($a['divisi']) ?></span></td>
                            <td class="small"><?= $a['jam_masuk'] ? substr($a['jam_masuk'], 0, 5) : '-' ?></td>
                            <td class="small"><?= $a['jam_keluar'] ? substr($a['jam_keluar'], 0, 5) : '-' ?></td>
                            <td>
                                <?php $sc = ['hadir'=>'success','izin'=>'warning','sakit'=>'info','alpha'=>'danger']; ?>
                                <span class="badge bg-<?= $sc[$a['status']] ?? 'secondary' ?>"><?= $a['status'] ?></span>
                            </td>
                            <td class="small text-muted"><?= esc($a['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>