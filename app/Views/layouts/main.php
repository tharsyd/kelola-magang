<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kelola Magang' ?> - PT Semen Padang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a3a2a 0%, #2d5a3d 100%);
            width: 250px;
            position: fixed;
            top: 0; left: 0; z-index: 100;
        }
        .sidebar .brand { padding: 20px; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .brand small { color: #a8d5b5; font-size: 0.7rem; }
        .sidebar .nav-link {
            color: #a8d5b5; padding: 10px 20px;
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; transition: all 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff; background: rgba(255,255,255,0.1);
            border-left: 3px solid #4ade80;
        }
        .sidebar .nav-section {
            color: rgba(255,255,255,0.4); font-size: 0.7rem;
            text-transform: uppercase; padding: 15px 20px 5px; letter-spacing: 1px;
        }
        .main-content { margin-left: 250px; min-height: 100vh; }
        .topbar {
            background: #fff; padding: 12px 25px;
            border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 99;
        }
        .content-area { padding: 25px; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid #e2e8f0; font-weight: 600; }
        .stat-card { border-radius: 10px; padding: 20px; color: #fff; }
        .avatar-sm {
            width: 35px; height: 35px;
            background: linear-gradient(135deg, #2d5a3d, #4ade80);
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; color: white; font-weight: bold;
        }
        .dropdown-menu { border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.1); border-radius: 10px; }
    </style>
</head>
<body>

<?php
$currentUri  = uri_string();
$userName    = session()->get('name') ?? 'User';
$userInitial = strtoupper(substr($userName, 0, 1));
?>

<div class="sidebar">
    <div class="brand">
        <div class="fw-bold fs-5">🏭 Kelola Magang</div>
        <small>PT Semen Padang</small>
    </div>
    <nav class="mt-2">
        <div class="nav-section">Main</div>
        <a href="/dashboard" class="nav-link <?= $currentUri === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Magang</div>
        <a href="/peserta" class="nav-link <?= str_starts_with($currentUri, 'peserta') ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i> Peserta Magang
        </a>
        <a href="/absensi" class="nav-link <?= $currentUri === 'absensi' ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> Absensi Harian
        </a>
        <a href="/absensi/rekap" class="nav-link <?= $currentUri === 'absensi/rekap' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart"></i> Rekap Absensi
        </a>
        <a href="/jadwal" class="nav-link <?= str_starts_with($currentUri, 'jadwal') ? 'active' : '' ?>">
            <i class="bi bi-calendar3"></i> Jadwal Kegiatan
        </a>

        <div class="nav-section">Evaluasi</div>
        <a href="/penilaian" class="nav-link <?= str_starts_with($currentUri, 'penilaian') ? 'active' : '' ?>">
            <i class="bi bi-star"></i> Penilaian
        </a>

        <div class="nav-section">Sistem</div>
        <a href="http://localhost:8080" target="_blank" class="nav-link">
            <i class="bi bi-shield-lock"></i> Mini Apps
            <i class="bi bi-box-arrow-up-right ms-auto small"></i>
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <h6 class="mb-0 fw-bold"><?= $title ?? 'Dashboard' ?></h6>
        <div class="dropdown">
            <button class="btn btn-light d-flex align-items-center gap-2 border"
                    type="button" data-bs-toggle="dropdown">
                <div class="avatar-sm"><?= $userInitial ?></div>
                <div class="text-start">
                    <div class="small fw-semibold"><?= esc($userName) ?></div>
                    <div style="font-size:0.7rem;" class="text-muted"><?= esc(session()->get('role')) ?></div>
                </div>
                <i class="bi bi-chevron-down small"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><h6 class="dropdown-header">Authenticated via Mini Apps</h6></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="/logout">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a></li>
            </ul>
        </div>
    </div>

    <div class="content-area">
        <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>