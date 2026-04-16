<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header py-3">
        <i class="bi bi-star me-2"></i>Penilaian Peserta: <strong><?= esc($peserta['nama']) ?></strong>
    </div>
    <div class="card-body">
        <div class="alert alert-info small mb-4">
            <i class="bi bi-info-circle me-2"></i>
            Nilai dalam skala <strong>0 - 100</strong>. Nilai akhir dihitung otomatis dari rata-rata semua komponen.
        </div>

        <form action="/penilaian/store" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="peserta_id" value="<?= $peserta['id'] ?>">

            <div class="row">
                <?php
                $components = [
                    'kedisiplinan'     => ['label' => 'Kedisiplinan',     'icon' => 'bi-clock',        'desc' => 'Ketepatan waktu & kepatuhan aturan'],
                    'kemampuan_teknis' => ['label' => 'Kemampuan Teknis', 'icon' => 'bi-tools',        'desc' => 'Kompetensi & skill teknis'],
                    'komunikasi'       => ['label' => 'Komunikasi',       'icon' => 'bi-chat-dots',    'desc' => 'Kemampuan berkomunikasi & presentasi'],
                    'inisiatif'        => ['label' => 'Inisiatif',        'icon' => 'bi-lightbulb',    'desc' => 'Proaktif & kreatif dalam bekerja'],
                    'kerjasama'        => ['label' => 'Kerjasama',        'icon' => 'bi-people',       'desc' => 'Kemampuan bekerja dalam tim'],
                ];
                ?>
                <?php foreach ($components as $key => $comp): ?>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi <?= $comp['icon'] ?> me-1 text-success"></i>
                        <?= $comp['label'] ?> <span class="text-danger">*</span>
                    </label>
                    <small class="text-muted d-block mb-2"><?= $comp['desc'] ?></small>
                    <div class="d-flex align-items-center gap-3">
                        <input type="range" name="<?= $key ?>" id="<?= $key ?>"
                               class="form-range flex-grow-1" min="0" max="100" value="80"
                               oninput="document.getElementById('val_<?= $key ?>').textContent = this.value">
                        <span class="badge bg-success fs-6" id="val_<?= $key ?>" style="min-width:50px;">80</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan / Komentar</label>
                <textarea name="catatan" class="form-control" rows="3"
                          placeholder="Catatan tambahan untuk peserta..."></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Penilaian
                </button>
                <a href="/peserta/<?= $peserta['id'] ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>