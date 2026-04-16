<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kelola Magang PT Semen Padang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a3a2a 0%, #2d5a3d 50%, #1a3a2a 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .login-wrapper {
            display: flex; width: 900px; min-height: 520px;
            border-radius: 20px; overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #22c55e, #16a34a, #15803d);
            padding: 50px 40px;
            display: flex; flex-direction: column; justify-content: center; color: white;
        }
        .login-left .logo {
            width: 60px; height: 60px;
            background: rgba(255,255,255,0.2);
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin-bottom: 30px;
        }
        .login-left .feature-item {
            display: flex; align-items: center; gap: 12px; margin-bottom: 15px; opacity: 0.9;
        }
        .login-left .feature-icon {
            width: 35px; height: 35px;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .login-right { width: 400px; background: #fff; padding: 50px 40px; display: flex; flex-direction: column; justify-content: center; }
        .form-control { border: 2px solid #e2e8f0; border-radius: 10px; padding: 12px 15px; }
        .form-control:focus { border-color: #22c55e; box-shadow: 0 0 0 3px rgba(34,197,94,0.15); }
        .btn-login {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none; border-radius: 10px; padding: 13px;
            font-weight: 600; color: white; width: 100%;
        }
        .btn-login:hover { background: linear-gradient(135deg, #16a34a, #15803d); color: white; }
        .mini-apps-badge {
            background: #f0fdf4; border: 1px solid #bbf7d0;
            border-radius: 8px; padding: 10px 15px;
            font-size: 0.8rem; color: #15803d; margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-left">
        <div class="logo">🏭</div>
        <h1 class="fs-3 fw-bold mb-2">Kelola Magang</h1>
        <p class="mb-1 fw-semibold">PT Semen Padang</p>
        <p class="opacity-75 small mb-4">Sistem manajemen peserta magang terintegrasi</p>
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-person-badge"></i></div>
            <span>Data Peserta Magang</span>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-calendar-check"></i></div>
            <span>Absensi & Jadwal</span>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-star"></i></div>
            <span>Penilaian & Laporan</span>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
            <span>Terintegrasi Mini Apps</span>
        </div>
    </div>

    <div class="login-right">
        <h2 class="fw-bold mb-1" style="color:#1a3a2a;">Selamat Datang 👋</h2>
        <p class="text-muted small mb-3">Masuk menggunakan akun Mini Apps</p>

        <div class="mini-apps-badge">
            <i class="bi bi-shield-check me-2"></i>
            Login diverifikasi oleh <strong>Mini Apps</strong> (localhost:8080)
        </div>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" style="border-radius:10px;font-size:0.875rem;">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text" style="border:2px solid #e2e8f0;border-right:none;background:#f7fafc;border-radius:10px 0 0 10px;">
                        <i class="bi bi-person text-muted"></i>
                    </span>
                    <input type="text" name="username" class="form-control"
                           style="border-left:none;border-radius:0 10px 10px 0;"
                           value="<?= old('username') ?>" placeholder="Username Mini Apps" autofocus required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="border:2px solid #e2e8f0;border-right:none;background:#f7fafc;border-radius:10px 0 0 10px;">
                        <i class="bi bi-lock text-muted"></i>
                    </span>
                    <input type="password" name="password" id="pwd"
                           class="form-control"
                           style="border-left:none;border-right:none;"
                           placeholder="Password" required>
                    <button class="btn btn-outline-secondary" type="button"
                            onclick="togglePwd()"
                            style="border:2px solid #e2e8f0;border-left:none;border-radius:0 10px 10px 0;background:#f7fafc;">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login btn">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="text-center text-muted mt-4" style="font-size:0.75rem;">
            © <?= date('Y') ?> PT Semen Padang
        </div>
    </div>
</div>

<script>
function togglePwd() {
    const pwd  = document.getElementById('pwd');
    const icon = document.getElementById('eyeIcon');
    pwd.type   = pwd.type === 'password' ? 'text' : 'password';
    icon.className = pwd.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
</body>
</html>