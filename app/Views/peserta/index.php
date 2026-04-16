<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <span><i class="bi bi-person-badge me-2"></i>Data Peserta Magang</span>
        <a href="/peserta/create" class="btn btn-success btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Peserta
        </a>
    </div>

    <!-- Filter -->
    <div class="card-body border-bottom">
        <form method="GET" action="/peserta" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama, universitas, divisi..."
                       value="<?= esc($search ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif"      <?= ($status ?? '') === 'aktif'       ? 'selected' : '' ?>>Aktif</option>
                    <option value="selesai"    <?= ($status ?? '') === 'selesai'     ? 'selected' : '' ?>>Selesai</option>
                    <option value="dibatalkan" <?= ($status ?? '') === 'dibatalkan'  ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="/peserta" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Universitas / Jurusan</th>
                        <th>Divisi</th>
                        <th>Pembimbing</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($peserta)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data peserta</td></tr>
                    <?php else: ?>
                    <?php foreach ($peserta as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <a href="/peserta/<?= $p['id'] ?>" class="text-decoration-none fw-semibold">
                                <?= esc($p['nama']) ?>
                            </a>
                            <small class="text-muted d-block"><?= esc($p['nim']) ?></small>
                        </td>
                        <td>
                            <?= esc($p['universitas']) ?>
                            <small class="text-muted d-block"><?= esc($p['jurusan']) ?></small>
                        </td>
                        <td><span class="badge bg-success"><?= esc($p['divisi']) ?></span></td>
                        <td class="small"><?= esc($p['pembimbing']) ?></td>
                        <td class="small">
                            <?= date('d M Y', strtotime($p['tanggal_masuk'])) ?> —
                            <?= date('d M Y', strtotime($p['tanggal_keluar'])) ?>
                        </td>
                        <td>
                            <?php $statusColor = ['aktif'=>'success','selesai'=>'primary','dibatalkan'=>'danger']; ?>
                            <span class="badge bg-<?= $statusColor[$p['status']] ?? 'secondary' ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="/peserta/<?= $p['id'] ?>" class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/peserta/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="/peserta/delete/<?= $p['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus peserta <?= esc($p['nama']) ?>?')">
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

<?= $this->endSection() ?>