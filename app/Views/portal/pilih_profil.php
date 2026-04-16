<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Profil - Kelola Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg,#1a3a2a,#2d5a3d); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .card-peserta { cursor:pointer; transition:all 0.2s; border:2px solid transparent; }
        .card-peserta:hover { border-color:#22c55e; transform:translateY(-3px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }
        .avatar { width:60px; height:60px; background:linear-gradient(135deg,#22c55e,#16a34a); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.5rem; color:white; font-weight:bold; margin:0 auto 10px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="text-white fw-bold">🏭 Portal Peserta Magang</h2>
        <p class="text-white opacity-75">Pilih profil magang kamu</p>
        <small class="text-white opacity-50">Login sebagai: <strong><?= esc(session()->get('name')) ?></strong></small>
    </div>

    <div class="row g-4 justify-content-center">
        <?php foreach ($peserta as $p): ?>
        <div class="col-md-3">
            <a href="/portal/<?= $p['id'] ?>" class="text-decoration-none">
                <div class="card card-peserta text-center p-4">
                    <div class="avatar"><?= strtoupper(substr($p['nama'], 0, 1)) ?></div>
                    <h6 class="fw-bold mb-1"><?= esc($p['nama']) ?></h6>
                    <small class="text-muted"><?= esc($p['universitas']) ?></small>
                    <div class="mt-2">
                        <span class="badge bg-success"><?= esc($p['divisi']) ?></span>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
        <a href="/dashboard" class="btn btn-outline-light btn-sm">
            <i class="bi bi-grid me-1"></i>Kembali ke Dashboard Admin
        </a>
        <a href="/logout" class="btn btn-outline-danger btn-sm ms-2">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
        </a>
    </div>
</div>
</body>
</html>