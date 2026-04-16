<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#22c55e,#16a34a);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small mb-1 opacity-75">Peserta Aktif</div>
                    <div class="fs-3 fw-bold"><?= $totalPeserta ?></div>
                </div>
                <i class="bi bi-person-badge fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#6366f1,#4f46e5);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small mb-1 opacity-75">Sudah Selesai</div>
                    <div class="fs-3 fw-bold"><?= $totalSelesai ?></div>
                </div>
                <i class="bi bi-patch-check fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small mb-1 opacity-75">Hadir Hari Ini</div>
                    <div class="fs-3 fw-bold"><?= $hadirHariIni ?></div>
                </div>
                <i class="bi bi-calendar-check fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#2563eb);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small mb-1 opacity-75">Jadwal Mendatang</div>
                    <div class="fs-3 fw-bold"><?= count($jadwalMendatang) ?></div>
                </div>
                <i class="bi bi-calendar3 fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Peserta Aktif -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span><i class="bi bi-people me-2"></i>Peserta Aktif</span>
                <a href="/peserta" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Nama</th><th>Universitas</th><th>Divisi</th><th>Masuk</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pesertaAktif)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada peserta aktif</td></tr>
                        <?php else: ?>
                        <?php foreach ($pesertaAktif as $p): ?>
                        <tr>
                            <td><a href="/peserta/<?= $p['id'] ?>" class="text-decoration-none fw-semibold"><?= esc($p['nama']) ?></a></td>
                            <td class="small text-muted"><?= esc($p['universitas']) ?></td>
                            <td><span class="badge bg-success"><?= esc($p['divisi']) ?></span></td>
                            <td class="small"><?= date('d M Y', strtotime($p['tanggal_masuk'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Jadwal Mendatang -->
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-header py-3">
                <i class="bi bi-calendar3 me-2"></i>Jadwal Mendatang
            </div>
            <div class="card-body">
                <?php if (empty($jadwalMendatang)): ?>
                <p class="text-muted text-center">Tidak ada jadwal mendatang</p>
                <?php else: ?>
                <?php foreach ($jadwalMendatang as $j): ?>
                <div class="d-flex gap-3 mb-3">
                    <div class="text-center" style="min-width:45px;">
                        <div class="fw-bold text-success"><?= date('d', strtotime($j['tanggal'])) ?></div>
                        <div class="small text-muted"><?= date('M', strtotime($j['tanggal'])) ?></div>
                    </div>
                    <div>
                        <div class="fw-semibold small"><?= esc($j['judul']) ?></div>
                        <div class="small text-muted">
                            <i class="bi bi-clock me-1"></i><?= substr($j['jam_mulai'], 0, 5) ?> - <?= substr($j['jam_selesai'], 0, 5) ?>
                            <i class="bi bi-geo-alt ms-2 me-1"></i><?= esc($j['lokasi']) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Absensi Hari Ini -->
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-calendar-check me-2"></i>Absensi Hari Ini
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <?php if (empty($absensiHariIni)): ?>
                    <tr><td class="text-center text-muted py-3">Belum ada absensi hari ini</td></tr>
                    <?php else: ?>
                    <?php foreach ($absensiHariIni as $a): ?>
                    <tr>
                        <td class="small"><?= esc($a['nama']) ?></td>
                        <td>
                            <?php $colors = ['hadir'=>'success','izin'=>'warning','sakit'=>'info','alpha'=>'danger']; ?>
                            <span class="badge bg-<?= $colors[$a['status']] ?? 'secondary' ?>"><?= $a['status'] ?></span>
                        </td>
                        <td class="small text-muted"><?= $a['jam_masuk'] ? substr($a['jam_masuk'], 0, 5) : '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>