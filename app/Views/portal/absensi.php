<?php // portal/absensi.php ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; }
        .nav-portal { background:#fff; border-bottom:2px solid #e2e8f0; padding:0 20px; }
        .nav-portal .nav-link { color:#4a5568; font-weight:500; padding:12px 15px; text-decoration:none; }
        .nav-portal .nav-link.active { color:#22c55e; border-bottom:2px solid #22c55e; }
        .card { border:none; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-radius:12px; }
    </style>
</head>
<body>
<div class="nav-portal d-flex align-items-center">
    <a href="/portal" class="nav-link"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
    <a href="/portal/absensi" class="nav-link active">Absensi Saya</a>
    <a href="/portal/jadwal" class="nav-link">Jadwal</a>
    <a href="/portal/nilai" class="nav-link">Nilai</a>
    <a href="/logout" class="nav-link text-danger ms-auto">Logout</a>
</div>

<div class="container py-4">
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="/portal/absensi" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Bulan</label>
                    <select name="bulan" class="form-select">
                        <?php $nm = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; ?>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= $bulan == $m ? 'selected' : '' ?>><?= $nm[$m] ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Tahun</label>
                    <select name="tahun" class="form-select">
                        <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <?php
        $statsData = [
            ['label'=>'Hadir','key'=>'hadir','color'=>'success','icon'=>'bi-check-circle'],
            ['label'=>'Izin', 'key'=>'izin', 'color'=>'warning','icon'=>'bi-calendar-minus'],
            ['label'=>'Sakit','key'=>'sakit','color'=>'info',   'icon'=>'bi-heart-pulse'],
            ['label'=>'Alpha','key'=>'alpha','color'=>'danger', 'icon'=>'bi-x-circle'],
        ];
        ?>
        <?php foreach ($statsData as $s): ?>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <i class="bi <?= $s['icon'] ?> fs-2 text-<?= $s['color'] ?> mb-2"></i>
                <div class="fs-3 fw-bold text-<?= $s['color'] ?>"><?= $stats[$s['key']] ?? 0 ?></div>
                <div class="small text-muted"><?= $s['label'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Tabel Absensi -->
    <div class="card">
        <div class="card-header py-3"><i class="bi bi-calendar-check me-2"></i>Riwayat Absensi</div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Tanggal</th><th>Hari</th><th>Jam Masuk</th><th>Jam Keluar</th><th>Status</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($absensi)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data absensi bulan ini</td></tr>
                    <?php else: ?>
                    <?php foreach ($absensi as $a): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                        <td class="text-muted small"><?= date('l', strtotime($a['tanggal'])) ?></td>
                        <td><?= $a['jam_masuk'] ? substr($a['jam_masuk'], 0, 5) : '-' ?></td>
                        <td><?= $a['jam_keluar'] ? substr($a['jam_keluar'], 0, 5) : '-' ?></td>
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
</body>
</html>