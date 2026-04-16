<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nilai Magang Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; }
        .nav-portal { background:#fff; border-bottom:2px solid #e2e8f0; padding:0 20px; }
        .nav-portal .nav-link { color:#4a5568; font-weight:500; padding:12px 15px; text-decoration:none; }
        .nav-portal .nav-link.active { color:#22c55e; border-bottom:2px solid #22c55e; }
        .card { border:none; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-radius:12px; }
        .nilai-circle {
            width: 150px; height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            margin: 0 auto; color: white;
        }
    </style>
</head>
<body>
<div class="nav-portal d-flex align-items-center">
    <a href="/portal" class="nav-link"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
    <a href="/portal/absensi" class="nav-link">Absensi Saya</a>
    <a href="/portal/jadwal" class="nav-link">Jadwal</a>
    <a href="/portal/nilai" class="nav-link active">Nilai</a>
    <a href="/logout" class="nav-link text-danger ms-auto">Logout</a>
</div>

<div class="container py-4">
    <?php if (!$penilaian): ?>
    <div class="card text-center p-5">
        <div style="font-size:4rem;">⏳</div>
        <h4 class="fw-bold mt-3">Nilai Belum Tersedia</h4>
        <p class="text-muted">Penilaian akan diberikan oleh pembimbing setelah masa magang selesai.</p>
    </div>
    <?php else: ?>
    <div class="row g-4 justify-content-center">
        <div class="col-md-4 text-center">
            <div class="card p-4">
                <div class="nilai-circle mb-3">
                    <div class="fs-2 fw-bold"><?= $penilaian['nilai_akhir'] ?></div>
                    <div class="small opacity-75">Nilai Akhir</div>
                </div>
                <?php $pc = ['A+'=>'success','A'=>'success','B+'=>'primary','B'=>'primary','C'=>'warning','D'=>'danger']; ?>
                <span class="badge bg-<?= $pc[$penilaian['predikat']] ?? 'secondary' ?> fs-4 px-4 py-2 mb-3">
                    <?= $penilaian['predikat'] ?>
                </span>
                <?php if ($penilaian['catatan']): ?>
                <div class="alert alert-success text-start small mt-2">
                    <strong><i class="bi bi-chat-quote me-1"></i>Catatan Pembimbing:</strong><br>
                    <?= esc($penilaian['catatan']) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card p-4">
                <h5 class="fw-bold mb-4"><i class="bi bi-bar-chart me-2 text-success"></i>Detail Penilaian</h5>
                <?php
                $components = [
                    'kedisiplinan'     => 'Kedisiplinan',
                    'kemampuan_teknis' => 'Kemampuan Teknis',
                    'komunikasi'       => 'Komunikasi',
                    'inisiatif'        => 'Inisiatif',
                    'kerjasama'        => 'Kerjasama',
                ];
                ?>
                <?php foreach ($components as $key => $label): ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold"><?= $label ?></span>
                        <span class="fw-bold text-success"><?= $penilaian[$key] ?>/100</span>
                    </div>
                    <div class="progress" style="height:10px;border-radius:5px;">
                        <div class="progress-bar bg-success"
                             style="width:<?= $penilaian[$key] ?>%;border-radius:5px;">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
</body>
</html>