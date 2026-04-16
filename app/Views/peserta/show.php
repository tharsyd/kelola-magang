<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Info Peserta -->
    <div class="col-md-4">
        <div class="card text-center p-4 mb-4">
            <div class="mb-3">
                <div style="width:80px;height:80px;background:linear-gradient(135deg,#22c55e,#16a34a);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:2rem;color:white;">
                    <?= strtoupper(substr($peserta['nama'], 0, 1)) ?>
                </div>
            </div>
            <h5 class="fw-bold"><?= esc($peserta['nama']) ?></h5>
            <p class="text-muted small"><?= esc($peserta['nim']) ?></p>
            <?php $sc = ['aktif'=>'success','selesai'=>'primary','dibatalkan'=>'danger']; ?>
            <span class="badge bg-<?= $sc[$peserta['status']] ?? 'secondary' ?> mb-3">
                <?= ucfirst($peserta['status']) ?>
            </span>
            <hr>
            <div class="text-start small">
                <div class="mb-2"><i class="bi bi-building me-2 text-success"></i><?= esc($peserta['universitas']) ?></div>
                <div class="mb-2"><i class="bi bi-book me-2 text-success"></i><?= esc($peserta['jurusan']) ?></div>
                <div class="mb-2"><i class="bi bi-briefcase me-2 text-success"></i><?= esc($peserta['divisi']) ?></div>
                <div class="mb-2"><i class="bi bi-person-check me-2 text-success"></i><?= esc($peserta['pembimbing']) ?></div>
                <div class="mb-2"><i class="bi bi-calendar-event me-2 text-success"></i><?= date('d M Y', strtotime($peserta['tanggal_masuk'])) ?></div>
                <div><i class="bi bi-calendar-x me-2 text-success"></i><?= date('d M Y', strtotime($peserta['tanggal_keluar'])) ?></div>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <a href="/peserta/edit/<?= $peserta['id'] ?>" class="btn btn-warning btn-sm w-100">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <?php if (!$penilaian && $peserta['status'] === 'aktif'): ?>
                <a href="/penilaian/create/<?= $peserta['id'] ?>" class="btn btn-success btn-sm w-100">
                    <i class="bi bi-star me-1"></i>Nilai
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistik Absensi -->
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-bar-chart me-2"></i>Statistik Absensi</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="small">Hadir</span>
                    <span class="badge bg-success"><?= $statsAbsensi['hadir'] ?> hari</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small">Izin</span>
                    <span class="badge bg-warning"><?= $statsAbsensi['izin'] ?> hari</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small">Sakit</span>
                    <span class="badge bg-info"><?= $statsAbsensi['sakit'] ?> hari</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="small">Alpha</span>
                    <span class="badge bg-danger"><?= $statsAbsensi['alpha'] ?> hari</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Penilaian -->
        <?php if ($penilaian): ?>
        <div class="card mb-4">
            <div class="card-header py-3"><i class="bi bi-star me-2"></i>Penilaian Akhir</div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col">
                        <div class="fs-3 fw-bold text-success"><?= $penilaian['nilai_akhir'] ?></div>
                        <small class="text-muted">Nilai Akhir</small>
                    </div>
                    <div class="col">
                        <div class="fs-3 fw-bold text-primary"><?= $penilaian['predikat'] ?></div>
                        <small class="text-muted">Predikat</small>
                    </div>
                </div>
                <div class="row g-2">
                    <?php $components = ['kedisiplinan'=>'Kedisiplinan','kemampuan_teknis'=>'Kemampuan Teknis','komunikasi'=>'Komunikasi','inisiatif'=>'Inisiatif','kerjasama'=>'Kerjasama']; ?>
                    <?php foreach ($components as $key => $label): ?>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= $label ?></span>
                            <span class="fw-bold"><?= $penilaian[$key] ?></span>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar bg-success" style="width:<?= $penilaian[$key] ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if ($penilaian['catatan']): ?>
                <div class="mt-3 p-3 bg-light rounded small">
                    <strong>Catatan:</strong> <?= esc($penilaian['catatan']) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Riwayat Absensi -->
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-calendar-check me-2"></i>Riwayat Absensi</div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height:300px;overflow-y:auto;">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light sticky-top">
                            <tr><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Status</th><th>Keterangan</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($absensi)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data absensi</td></tr>
                            <?php else: ?>
                            <?php foreach ($absensi as $a): ?>
                            <tr>
                                <td class="small"><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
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
</div>

<?= $this->endSection() ?>