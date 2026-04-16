<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header py-3"><i class="bi bi-star me-2"></i>Penilaian Peserta Magang</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Peserta</th>
                    <th>Universitas</th>
                    <th>Divisi</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Predikat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($penilaian)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data penilaian</td></tr>
                <?php else: ?>
                <?php foreach ($penilaian as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= esc($p['nama']) ?></td>
                    <td class="small text-muted"><?= esc($p['universitas']) ?></td>
                    <td><span class="badge bg-success"><?= esc($p['divisi']) ?></span></td>
                    <td class="text-center">
                        <span class="fw-bold fs-5 text-<?= $p['nilai_akhir'] >= 80 ? 'success' : ($p['nilai_akhir'] >= 70 ? 'warning' : 'danger') ?>">
                            <?= $p['nilai_akhir'] ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <?php $pc = ['A+'=>'success','A'=>'success','B+'=>'primary','B'=>'primary','C'=>'warning','D'=>'danger']; ?>
                        <span class="badge bg-<?= $pc[$p['predikat']] ?? 'secondary' ?> fs-6">
                            <?= $p['predikat'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="/penilaian/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>