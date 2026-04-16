<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header py-3"><i class="bi bi-bar-chart me-2"></i>Rekap Absensi</div>
    <div class="card-body border-bottom">
        <form method="GET" action="/absensi/rekap" class="row g-2">
            <div class="col-md-2">
                <select name="bulan" class="form-select">
                    <?php $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; ?>
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= $bulan == $m ? 'selected' : '' ?>><?= $namaBulan[$m] ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="tahun" class="form-select">
                    <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                    <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="peserta_id" class="form-select">
                    <option value="">Semua Peserta</option>
                    <?php foreach ($peserta as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $pesertaId == $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Divisi</th>
                    <th class="text-center text-success">Hadir</th>
                    <th class="text-center text-warning">Izin</th>
                    <th class="text-center text-info">Sakit</th>
                    <th class="text-center text-danger">Alpha</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">% Hadir</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rekap)): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data absensi</td></tr>
                <?php else: ?>
                <?php foreach ($rekap as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= esc($r['nama']) ?></td>
                    <td><span class="badge bg-success"><?= esc($r['divisi']) ?></span></td>
                    <td class="text-center"><span class="badge bg-success"><?= $r['hadir'] ?></span></td>
                    <td class="text-center"><span class="badge bg-warning"><?= $r['izin'] ?></span></td>
                    <td class="text-center"><span class="badge bg-info"><?= $r['sakit'] ?></span></td>
                    <td class="text-center"><span class="badge bg-danger"><?= $r['alpha'] ?></span></td>
                    <td class="text-center fw-bold"><?= $r['total'] ?></td>
                    <td class="text-center">
                        <?php $pct = $r['total'] > 0 ? round(($r['hadir'] / $r['total']) * 100) : 0; ?>
                        <span class="badge bg-<?= $pct >= 80 ? 'success' : ($pct >= 60 ? 'warning' : 'danger') ?>">
                            <?= $pct ?>%
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>