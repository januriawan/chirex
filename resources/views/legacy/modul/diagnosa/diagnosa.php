<?php

use Illuminate\Support\Facades\DB;

$symptoms = DB::table('gejala')->orderBy('kode_gejala')->get();
$conditions = DB::table('kondisi')->orderBy('id')->get()->groupBy(
    static fn ($condition) => match (true) {
        $condition->id < 5 => 'Ya',
        $condition->id == 5 => 'Tidak tahu',
        default => 'Tidak',
    }
);
?>
<header class="page-heading">
    <h1>Diagnosis penyakit</h1>
    <p>Pilih tingkat kepastian untuk gejala yang Anda amati. Biarkan gejala lainnya tanpa pilihan.</p>
</header>

<?php if ($symptoms->isEmpty() || $conditions->isEmpty()): ?>
    <p class="surface empty-state">Belum ada data gejala dan kondisi untuk memulai diagnosis.</p>
<?php else: ?>
    <form class="surface symptom-form" action="diagnosa" method="post" id="diagnosis-form" data-pending="Menghitung hasil…">
        <?= $csrfField ?>
        <div class="symptom-table-heading" aria-hidden="true"><span>Gejala</span><span>Tingkat kepastian</span></div>
        <?php foreach ($symptoms as $symptom): ?>
            <div class="symptom-row">
                <label id="symptom-label-<?= e($symptom->kode_gejala) ?>" for="symptom-<?= e($symptom->kode_gejala) ?>">
                    <span class="symptom-code">G<?= e(str_pad($symptom->kode_gejala, 3, '0', STR_PAD_LEFT)) ?></span>
                    <?= e($symptom->nama_gejala) ?>
                </label>
                <select class="form-select" name="kondisi[]" id="symptom-<?= e($symptom->kode_gejala) ?>">
                    <option value="0">Pilih kondisi</option>
                    <?php foreach ($conditions as $group => $choices): ?>
                        <optgroup label="<?= e($group) ?>">
                            <?php foreach ($choices as $condition): ?>
                                <option value="<?= e($symptom->kode_gejala.'_'.$condition->id) ?>" data-condition-level="<?= e($condition->id) ?>"><?= e($condition->kondisi) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
        <div class="form-actions">
            <span id="symptom-count" aria-live="polite">Belum ada gejala dipilih</span>
            <button class="btn btn-primary" type="submit">
                <i class="fa-solid fa-eye me-2" aria-hidden="true"></i><span data-submit-label>Lihat hasil diagnosis</span>
            </button>
        </div>
    </form>
<?php endif; ?>
