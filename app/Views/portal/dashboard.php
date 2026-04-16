<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Peserta - <?= esc($peserta['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .portal-header {
            background: linear-gradient(135deg, #1a3a2a, #2d5a3d);
            color: white; padding: 30px 0;
        }
        .nav-portal { background: #fff; border-bottom: 2px solid #e2e8f0; }
        .nav-portal .nav-link { color: #4a5568; font-weight: 500; padding: 12px 20px; }
        .nav-portal .nav-link.active { color: #22c55e; border-bottom: 2px solid #22c55e; }
        .nav-portal .nav-link:hover { color: #22c55e; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 12px; }
        .stat-card { border-radius: 12px; padding: 20px; color: #fff; }
        .progress { height: 10px; border-radius: 5px; }
        .avatar-lg {
            width: 70px; height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="portal-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-lg"><?= strtoupper(substr($peserta['nama'], 0, 1)) ?></div>
                <div>
                    <h4 class="fw-bold mb-0"><?= esc($peserta['nama']) ?></h4>
                    <small class="opacity-75"><?= esc($peserta['universitas']) ?> — <?= esc($peserta['jurusan']) ?></small>
                    <div class="mt-1">
                        <span class="badge" style="background:rgba(255,255,255,0.2);">
                            <i class="bi bi-briefcase me-1"></i><?= esc($peserta['divisi']) ?>
                        </span>
                        <span class="badge ms-1" style="background:rgba(255,255,255,0.2);">
                            <i class="bi bi-person-check me-1"></i><?= esc($peserta['pembimbing']) ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <div class="small opacity-75">Sisa waktu magang</div>
                <div class="fs-3 fw-bold"><?= $sisaHari ?> hari</div>
                <div class="small opacity-75"><?= date('d M Y', strtotime($peserta['tanggal_keluar'])) ?></div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mt-3">
            <div class="d-flex justify-content-between small opacity-75 mb-1">
                <span>Mulai: <?= date('d M Y', strtotime($peserta['tanggal_masuk'])) ?></span>
                <span>Progress Magang: <?= $progress ?>%</span>
                <span>Selesai: <?= date('d M Y', strtotime($peserta['tanggal_keluar'])) ?></span>
            </div>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:<?= $progress ?>%"></div>
            </div>
        </div>
    </div>
</div>

<!-- Nav -->
<div class="nav-portal">
    <div class="container">
        <div class="d-flex">
            <a href="/portal/<?= $peserta['id'] ?>" class="nav-link active">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            <a href="/portal/absensi" class="nav-link">
                <i class="bi bi-calendar-check me-1"></i>Absensi Saya
            </a>
            <a href="/portal/jadwal" class="nav-link">
                <i class="bi bi-calendar3 me-1"></i>Jadwal
            </a>
            <a href="/portal/nilai" class="nav-link">
                <i class="bi bi-star me-1"></i>Nilai
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="/dashboard" class="nav-link small">
                    <i class="bi bi-grid me-1"></i>Admin
                </a>
                <a href="/logout" class="nav-link text-danger small">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Content -->
<div class="container py-4">

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="background:linear-gradient(135deg,#22c55e,#16a34a);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Hadir Bulan Ini</div>
                        <div class="fs-3 fw-bold"><?= $statsAbsensi['hadir'] ?? 0 ?></div>
                    </div>
                    <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Izin</div>
                        <div class="fs-3 fw-bold"><?= $statsAbsensi['izin'] ?? 0 ?></div>
                    </div>
                    <i class="bi bi-calendar-minus fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background:linear-gradient(135deg,#ef4444,#dc2626);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Alpha</div>
                        <div class="fs-3 fw-bold"><?= $statsAbsensi['alpha'] ?? 0 ?></div>
                    </div>
                    <i class="bi bi-x-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <?php if ($penilaian): ?>
            <div class="stat-card" style="background:linear-gradient(135deg,#6366f1,#4f46e5);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Nilai Akhir</div>
                        <div class="fs-3 fw-bold"><?= $penilaian['nilai_akhir'] ?> <small>(<?= $penilaian['predikat'] ?>)</small></div>
                    </div>
                    <i class="bi bi-star fs-1 opacity-50"></i>
                </div>
            </div>
            <?php else: ?>
            <div class="stat-card" style="background:linear-gradient(135deg,#6b7280,#4b5563);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small opacity-75">Nilai Akhir</div>
                        <div class="fs-5 fw-bold">Belum Dinilai</div>
                    </div>
                    <i class="bi bi-hourglass fs-1 opacity-50"></i>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Absensi Terbaru -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-calendar-check me-2"></i>Absensi Terbaru</span>
                    <a href="/portal/absensi" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 small">
                        <thead class="table-light">
                            <tr><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($absensi)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data absensi</td></tr>
                            <?php else: ?>
                            <?php foreach ($absensi as $a): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                                <td><?= $a['jam_masuk'] ? substr($a['jam_masuk'], 0, 5) : '-' ?></td>
                                <td><?= $a['jam_keluar'] ? substr($a['jam_keluar'], 0, 5) : '-' ?></td>
                                <td>
                                    <?php $sc = ['hadir'=>'success','izin'=>'warning','sakit'=>'info','alpha'=>'danger']; ?>
                                    <span class="badge bg-<?= $sc[$a['status']] ?? 'secondary' ?>"><?= $a['status'] ?></span>
                                </td>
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
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <span><i class="bi bi-calendar3 me-2"></i>Jadwal Mendatang</span>
                    <a href="/portal/jadwal" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <?php if (empty($jadwal)): ?>
                    <p class="text-muted text-center small">Tidak ada jadwal mendatang</p>
                    <?php else: ?>
                    <?php foreach ($jadwal as $j): ?>
                    <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                        <div class="text-center" style="min-width:40px;">
                            <div class="fw-bold text-success"><?= date('d', strtotime($j['tanggal'])) ?></div>
                            <div class="small text-muted"><?= date('M', strtotime($j['tanggal'])) ?></div>
                        </div>
                        <div>
                            <div class="fw-semibold small"><?= esc($j['judul']) ?></div>
                            <div class="small text-muted">
                                <i class="bi bi-clock me-1"></i><?= $j['jam_mulai'] ? substr($j['jam_mulai'], 0, 5) : '-' ?>
                                <?php if ($j['lokasi']): ?>
                                <i class="bi bi-geo-alt ms-2 me-1"></i><?= esc($j['lokasi']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>