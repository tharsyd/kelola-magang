<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Form Tambah Jadwal -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-plus-circle me-2"></i>Tambah Jadwal</div>
            <div class="card-body">
                <form action="/jadwal/store" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Nama kegiatan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi kegiatan"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-semibold">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-semibold">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Lokasi kegiatan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Peserta (opsional)</label>
                        <select name="peserta_id" class="form-select">
                            <option value="">Semua Peserta</option>
                            <?php foreach ($peserta as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-save me-1"></i>Simpan Jadwal
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Jadwal -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-calendar3 me-2"></i>Daftar Jadwal Kegiatan</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Tanggal</th><th>Kegiatan</th><th>Waktu</th><th>Lokasi</th><th>Peserta</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($jadwal)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal</td></tr>
                        <?php else: ?>
                        <?php foreach ($jadwal as $j): ?>
                        <tr class="<?= strtotime($j['tanggal']) < strtotime('today') ? 'text-muted' : '' ?>">
                            <td>
                                <div class="fw-bold"><?= date('d', strtotime($j['tanggal'])) ?></div>
                                <div class="small"><?= date('M Y', strtotime($j['tanggal'])) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold small"><?= esc($j['judul']) ?></div>
                                <div class="small text-muted"><?= esc(substr($j['deskripsi'] ?? '', 0, 50)) ?></div>
                            </td>
                            <td class="small">
                                <?= $j['jam_mulai'] ? substr($j['jam_mulai'], 0, 5) . ' - ' . substr($j['jam_selesai'], 0, 5) : '-' ?>
                            </td>
                            <td class="small"><?= esc($j['lokasi'] ?? '-') ?></td>
                            <td class="small"><?= $j['nama_peserta'] ? esc($j['nama_peserta']) : '<span class="badge bg-secondary">Semua</span>' ?></td>
                            <td>
                                <a href="/jadwal/delete/<?= $j['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Hapus jadwal ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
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