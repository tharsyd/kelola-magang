<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header py-3">
        <i class="bi bi-pencil-square me-2"></i>Edit Penilaian: <strong><?= esc($penilaian['nama']) ?></strong>
    </div>
    <div class="card-body">
        <form action="/penilaian/update/<?= $penilaian['id'] ?>" method="POST">
            <?= csrf_field() ?>

            <div class="row">
                <?php
                $components = [
                    'kedisiplinan'     => ['label' => 'Kedisiplinan',     'icon' => 'bi-clock'],
                    'kemampuan_teknis' => ['label' => 'Kemampuan Teknis', 'icon' => 'bi-tools'],
                    'komunikasi'       => ['label' => 'Komunikasi',       'icon' => 'bi-chat-dots'],
                    'inisiatif'        => ['label' => 'Inisiatif',        'icon' => 'bi-lightbulb'],
                    'kerjasama'        => ['label' => 'Kerjasama',        'icon' => 'bi-people'],
                ];
                ?>
                <?php foreach ($components as $key => $comp): ?>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi <?= $comp['icon'] ?> me-1 text-success"></i>
                        <?= $comp['label'] ?>
                    </label>
                    <div class="d-flex align-items-center gap-3">
                        <input type="range" name="<?= $key ?>" id="<?= $key ?>"
                               class="form-range flex-grow-1" min="0" max="100"
                               value="<?= $penilaian[$key] ?>"
                               oninput="document.getElementById('val_<?= $key ?>').textContent = this.value">
                        <span class="badge bg-success fs-6" id="val_<?= $key ?>" style="min-width:50px;">
                            <?= $penilaian[$key] ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan</label>
                <textarea name="catatan" class="form-control" rows="3"><?= esc($penilaian['catatan'] ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Update Penilaian
                </button>
                <a href="/penilaian" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>